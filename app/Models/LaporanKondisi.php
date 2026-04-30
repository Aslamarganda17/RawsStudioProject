<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKondisi extends Model
{
    protected $table = 'laporan_kondisi';

    protected $fillable = ['reservasi_id', 'kru_id', 'kondisi', 'catatan'];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }
    public function kru()
    {
        return $this->belongsTo(User::class, 'kru_id');
    }

    public function getKondisiLabelAttribute(): string
    {
        return match ($this->kondisi) {
            'baik'             => 'Baik',
            'perlu_perhatian'  => 'Perlu Perhatian',
            'rusak'            => 'Rusak',
            default            => '-',
        };
    }

    public function getKondisiColorAttribute(): string
    {
        return match ($this->kondisi) {
            'baik'             => 'bg-green-100 text-green-700',
            'perlu_perhatian'  => 'bg-yellow-100 text-yellow-700',
            'rusak'            => 'bg-red-100 text-red-700',
            default            => 'bg-gray-100 text-gray-700',
        };
    }
}
