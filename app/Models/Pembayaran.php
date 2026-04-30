<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'reservasi_id',
        'user_id',
        'verified_by',
        'jenis',
        'jumlah',
        'metode',
        'bukti_transfer',
        'status',
        'catatan_admin',
        'verified_at',
    ];

    protected $casts = [
        'jumlah'      => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ─── Helpers ─────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu'     => 'Menunggu Verifikasi',
            'terverifikasi'=> 'Terverifikasi',
            'ditolak'      => 'Ditolak',
            default        => '-',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'menunggu'     => 'bg-yellow-100 text-yellow-700',
            'terverifikasi'=> 'bg-green-100 text-green-700',
            'ditolak'      => 'bg-red-100 text-red-700',
            default        => 'bg-gray-100 text-gray-700',
        };
    }

    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode) {
            'qris'             => 'QRIS',
            'transfer_bca'     => 'Transfer BCA',
            'transfer_mandiri' => 'Transfer Mandiri',
            'virtual_account'  => 'Virtual Account',
            default            => '-',
        };
    }

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis) {
            'dp'         => 'Down Payment (DP)',
            'pelunasan'  => 'Pelunasan',
            default      => '-',
        };
    }
}
