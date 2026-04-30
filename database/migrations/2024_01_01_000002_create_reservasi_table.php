<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel perlengkapan studio
        Schema::create('perlengkapan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_berbayar')->default(false);
            $table->decimal('harga', 10, 2)->default(0);
            $table->boolean('is_tersedia')->default(true);
            $table->timestamps();
        });

        // Tabel reservasi
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('durasi_jam');
            $table->decimal('harga_per_jam', 10, 2)->default(150000);
            $table->decimal('total_perlengkapan', 10, 2)->default(0);
            $table->decimal('total_biaya', 10, 2);
            $table->decimal('dp_dibayar', 10, 2)->default(0);
            $table->decimal('sisa_pembayaran', 10, 2)->default(0);
            $table->enum('status', ['pending', 'dp_terbayar', 'lunas', 'dibatalkan'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Tabel pivot reservasi_perlengkapan
        Schema::create('reservasi_perlengkapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->onDelete('cascade');
            $table->foreignId('perlengkapan_id')->constrained('perlengkapan')->onDelete('cascade');
            $table->decimal('harga_saat_reservasi', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_perlengkapan');
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('perlengkapan');
    }
};
