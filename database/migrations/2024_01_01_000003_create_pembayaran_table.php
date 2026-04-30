<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel pembayaran
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // customer
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null'); // admin
            $table->enum('jenis', ['dp', 'pelunasan'])->default('dp');
            $table->decimal('jumlah', 10, 2);
            $table->enum('metode', ['qris', 'transfer_bca', 'transfer_mandiri', 'virtual_account'])->default('qris');
            $table->string('bukti_transfer')->nullable(); // path file bukti
            $table->enum('status', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        // Tabel notifikasi
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->text('pesan');
            $table->enum('tipe', ['pembayaran', 'reservasi', 'sistem'])->default('sistem');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('pembayaran');
    }
};
