<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perlengkapan extends Model
{
    use HasFactory;

    protected $table = 'perlengkapan';

    protected $fillable = [
        'nama',
        'deskripsi',
        'is_berbayar',
        'harga',
        'is_tersedia',
    ];

    protected $casts = [
        'is_berbayar'  => 'boolean',
        'is_tersedia'  => 'boolean',
        'harga'        => 'decimal:2',
    ];

    public function reservasi()
    {
        return $this->belongsToMany(Reservasi::class, 'reservasi_perlengkapan')
            ->withPivot('harga_saat_reservasi')
            ->withTimestamps();
    }

    public function getHargaFormattedAttribute(): string
    {
        return $this->is_berbayar
            ? 'Rp ' . number_format($this->harga, 0, ',', '.')
            : 'Gratis';
    }
}
