<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // PBI-021: Admin kelola status transaksi
    public function index()
    {
        $reservasi = Reservasi::with(['user', 'pembayaran'])
            ->orderByRaw("FIELD(status, 'pending', 'dp_terbayar', 'lunas', 'dibatalkan')")
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('transaksi.index', compact('reservasi'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'status' => 'required|in:pending,dp_terbayar,lunas,dibatalkan',
        ]);

        $statusLama = $reservasi->status;
        $reservasi->update(['status' => $request->status]);

        // Notifikasi ke customer
        Notifikasi::kirim(
            $reservasi->user_id,
            'Status Reservasi Diperbarui',
            "Status reservasi #{$reservasi->id} Anda telah diubah menjadi: {$reservasi->status_label}.",
            'reservasi'
        );

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function show(Reservasi $reservasi)
    {
        $reservasi->load(['user', 'pembayaran.verifiedBy', 'perlengkapan', 'laporanKondisi.kru']);
        return view('transaksi.show', compact('reservasi'));
    }
}
