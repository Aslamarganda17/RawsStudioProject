<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    protected $fillable = [
        'user_id', 'tanggal', 'jam_mulai', 'jam_selesai',
        'durasi_jam', 'harga_per_jam', 'total_perlengkapan',
        'total_biaya', 'dp_dibayar', 'sisa_pembayaran', 'status', 'catatan',
    ];

    protected $casts = [
        'tanggal'            => 'date',
        'total_biaya'        => 'decimal:2',
        'dp_dibayar'         => 'decimal:2',
        'sisa_pembayaran'    => 'decimal:2',
        'harga_per_jam'      => 'decimal:2',
        'total_perlengkapan' => 'decimal:2',
    ];

    public function user()                { return $this->belongsTo(User::class); }
    public function pembayaran()          { return $this->hasMany(Pembayaran::class, 'reservasi_id'); }
    public function laporanKondisi()      { return $this->hasMany(LaporanKondisi::class, 'reservasi_id'); }

    public function pembayaranTerverifikasi()
    {
        return $this->hasMany(Pembayaran::class, 'reservasi_id')->where('status', 'terverifikasi');
    }

    public function perlengkapan()
    {
        return $this->belongsToMany(Perlengkapan::class, 'reservasi_perlengkapan')
            ->withPivot('harga_saat_reservasi')->withTimestamps();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'Menunggu Pembayaran',
            'dp_terbayar' => 'DP Terbayar',
            'lunas'       => 'Lunas',
            'dibatalkan'  => 'Dibatalkan',
            default       => '-',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'bg-yellow-100 text-yellow-700',
            'dp_terbayar' => 'bg-blue-100 text-blue-700',
            'lunas'       => 'bg-green-100 text-green-700',
            'dibatalkan'  => 'bg-red-100 text-red-700',
            default       => 'bg-gray-100 text-gray-700',
        };
    }

    public function getDpMinimumAttribute(): float
    {
        return ceil($this->total_biaya * 0.5);
    }

    public static function cekBentrok(string $tanggal, string $jamMulai, string $jamSelesai, ?int $excludeId = null): bool
    {
        $query = self::where('tanggal', $tanggal)
            ->where('status', '!=', 'dibatalkan')
            ->where(function ($q) use ($jamMulai, $jamSelesai) {
                $q->whereBetween('jam_mulai', [$jamMulai, $jamSelesai])
                  ->orWhereBetween('jam_selesai', [$jamMulai, $jamSelesai])
                  ->orWhere(fn($q2) => $q2->where('jam_mulai', '<=', $jamMulai)->where('jam_selesai', '>=', $jamSelesai));
            });
        if ($excludeId) $query->where('id', '!=', $excludeId);
        return $query->exists();
    }
}
