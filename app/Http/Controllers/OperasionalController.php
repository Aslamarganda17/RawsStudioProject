<?php

namespace App\Http\Controllers;

use App\Models\LaporanKondisi;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperasionalController extends Controller
{
    // PBI-022: Jadwal harian untuk Kru
    public function jadwalHarian(Request $request)
    {
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));

        $reservasi = Reservasi::where('tanggal', $tanggal)
            ->whereIn('status', ['dp_terbayar', 'lunas'])
            ->orderBy('jam_mulai')
            ->with(['user', 'laporanKondisi'])
            ->get();

        return view('operasional.jadwal', compact('tanggal', 'reservasi'));
    }

    // PBI-023: Input laporan kondisi studio
    public function formLaporan(Reservasi $reservasi)
    {
        $sudahAda = LaporanKondisi::where('reservasi_id', $reservasi->id)
            ->where('kru_id', Auth::id())
            ->first();

        return view('operasional.laporan-form', compact('reservasi', 'sudahAda'));
    }

    public function simpanLaporan(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'kondisi' => 'required|in:baik,perlu_perhatian,rusak',
            'catatan' => 'required|string|min:10|max:1000',
        ], [
            'kondisi.required' => 'Pilih kondisi studio.',
            'catatan.required' => 'Catatan wajib diisi.',
            'catatan.min'      => 'Catatan minimal 10 karakter.',
        ]);

        LaporanKondisi::updateOrCreate(
            ['reservasi_id' => $reservasi->id, 'kru_id' => Auth::id()],
            ['kondisi' => $request->kondisi, 'catatan' => $request->catatan]
        );

        return redirect()->route('operasional.jadwal')
            ->with('success', 'Laporan kondisi studio berhasil disimpan.');
    }

    // PBI-024: Riwayat kondisi studio
    public function riwayatKondisi()
    {
        $laporan = LaporanKondisi::with(['reservasi.user', 'kru'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('operasional.riwayat', compact('laporan'));
    }
}
