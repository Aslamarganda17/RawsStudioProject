<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PerlengkapanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Gratis
            ['nama' => 'Microphone Standard', 'deskripsi' => 'Microphone standar studio', 'is_berbayar' => false, 'harga' => 0, 'is_tersedia' => true],
            ['nama' => 'Headphone Monitor', 'deskripsi' => 'Headphone untuk monitoring', 'is_berbayar' => false, 'harga' => 0, 'is_tersedia' => true],
            ['nama' => 'Stand Microphone', 'deskripsi' => 'Stand mic standar', 'is_berbayar' => false, 'harga' => 0, 'is_tersedia' => true],
            ['nama' => 'Kabel XLR', 'deskripsi' => 'Kabel audio XLR', 'is_berbayar' => false, 'harga' => 0, 'is_tersedia' => true],

            // Berbayar
            ['nama' => 'Microphone Condenser Premium', 'deskripsi' => 'Mic condenser kualitas tinggi', 'is_berbayar' => true, 'harga' => 75000, 'is_tersedia' => true],
            ['nama' => 'MIDI Keyboard 61 Keys', 'deskripsi' => 'Keyboard MIDI 61 tuts', 'is_berbayar' => true, 'harga' => 100000, 'is_tersedia' => true],
            ['nama' => 'Audio Interface Tambahan', 'deskripsi' => 'Interface audio ekstra', 'is_berbayar' => true, 'harga' => 50000, 'is_tersedia' => true],
            ['nama' => 'Drum Pad Electronic', 'deskripsi' => 'Drum pad elektrik', 'is_berbayar' => true, 'harga' => 150000, 'is_tersedia' => true],
        ];

        DB::table('perlengkapan')->insert(array_map(function ($item) {
            return array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }, $data));
    }
}
