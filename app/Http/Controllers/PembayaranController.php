<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    const DP_MINIMUM = 0.5; // 50%

    // ─── PBI-016 & PBI-017: Form Bayar DP (Customer) ────────────

    public function form(Reservasi $reservasi)
    {
        // Pastikan hanya pemilik reservasi
        if ($reservasi->user_id !== Auth::id()) abort(403);

        // Hitung DP minimum
        $dpMinimum     = $reservasi->dp_minimum;
        $sudahDibayar  = $reservasi->dp_dibayar;
        $sisaBayar     = $reservasi->sisa_pembayaran;
        $jenisBayar    = $reservasi->status === 'dp_terbayar' ? 'pelunasan' : 'dp';

        $reservasi->load('perlengkapan', 'pembayaran');

        return view('pembayaran.form', compact(
            'reservasi',
            'dpMinimum',
            'sudahDibayar',
            'sisaBayar',
            'jenisBayar'
        ));
    }

    /**
     * PBI-016: Validasi DP minimal 50%
     * PBI-017: Terima metode pembayaran digital
     */
    public function bayar(Request $request, Reservasi $reservasi)
    {
        if ($reservasi->user_id !== Auth::id()) abort(403);

        $jenis = $reservasi->status === 'dp_terbayar' ? 'pelunasan' : 'dp';
        $minBayar = $jenis === 'dp'
            ? $reservasi->dp_minimum
            : $reservasi->sisa_pembayaran;

        $request->validate([
            'jumlah'        => "required|numeric|min:{$minBayar}",
            'metode'        => 'required|in:qris,transfer_bca,transfer_mandiri,virtual_account',
            'bukti_transfer' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'jumlah.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah.min'      => 'Jumlah pembayaran kurang dari minimum (Rp ' . number_format($minBayar, 0, ',', '.') . ').',
            'metode.required' => 'Pilih metode pembayaran.',
            'bukti_transfer.image' => 'File harus berupa gambar.',
            'bukti_transfer.max'   => 'Ukuran file maksimal 2MB.',
        ]);

        // Upload bukti transfer
        $pathBukti = null;
        if ($request->hasFile('bukti_transfer')) {
            $pathBukti = $request->file('bukti_transfer')
                ->store('bukti_transfer', 'public');
        }

        // Simpan pembayaran
        Pembayaran::create([
            'reservasi_id'   => $reservasi->id,
            'user_id'        => Auth::id(),
            'jenis'          => $jenis,
            'jumlah'         => $request->jumlah,
            'metode'         => $request->metode,
            'bukti_transfer' => $pathBukti,
            'status'         => 'menunggu',
        ]);

        // Notifikasi ke admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notifikasi::kirim(
                $admin->id,
                'Pembayaran Baru Masuk',
                "Customer {$reservasi->user->name} melakukan pembayaran {$jenis} sebesar Rp " .
                    number_format($request->jumlah, 0, ',', '.') .
                    " untuk reservasi #{$reservasi->id}. Mohon verifikasi.",
                'pembayaran'
            );
        }

        return redirect()->route('pembayaran.status', $reservasi->id)
            ->with('success', 'Pembayaran berhasil dikirim! Menunggu verifikasi admin.');
    }

    /**
     * Status pembayaran customer
     */
    public function status(Reservasi $reservasi)
    {
        if ($reservasi->user_id !== Auth::id()) abort(403);
        $reservasi->load('pembayaran.verifiedBy', 'perlengkapan');
        return view('pembayaran.status', compact('reservasi'));
    }

    // ─── PBI-018: Validasi Pembayaran oleh Admin ─────────────────

    public function listAdmin()
    {
        $pembayaran = Pembayaran::with(['reservasi.user', 'verifiedBy'])
            ->orderByRaw("CASE status WHEN 'menunggu' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pembayaran.admin-list', compact('pembayaran'));
    }

    /**
     * PBI-018: Admin verifikasi atau tolak pembayaran
     * PBI-019: Kirim notifikasi setelah verifikasi
     */
    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'aksi'          => 'required|in:terverifikasi,ditolak',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $pembayaran->update([
            'status'        => $request->aksi,
            'verified_by'   => Auth::id(),
            'verified_at'   => now(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        $reservasi = $pembayaran->reservasi;

        // PBI-012: Update status transaksi otomatis setelah verifikasi
        if ($request->aksi === 'terverifikasi') {
            $totalTerverifikasi = $reservasi->pembayaranTerverifikasi()->sum('jumlah');

            $reservasi->update([
                'dp_dibayar'      => $totalTerverifikasi,
                'sisa_pembayaran' => max(0, $reservasi->total_biaya - $totalTerverifikasi),
                'status'          => $totalTerverifikasi >= $reservasi->total_biaya
                    ? 'lunas'
                    : 'dp_terbayar',
            ]);

            // PBI-019: Notifikasi ke customer
            Notifikasi::kirim(
                $reservasi->user_id,
                '✅ Pembayaran Terverifikasi',
                "Pembayaran {$pembayaran->jenis_label} Anda sebesar Rp " .
                    number_format($pembayaran->jumlah, 0, ',', '.') .
                    " untuk reservasi #{$reservasi->id} telah diverifikasi. " .
                    ($reservasi->status === 'lunas' ? 'Reservasi Anda sudah LUNAS!' : 'Sisa pembayaran: Rp ' . number_format($reservasi->sisa_pembayaran, 0, ',', '.') . '.'),
                'pembayaran'
            );
        } else {
            // Notifikasi tolak
            Notifikasi::kirim(
                $reservasi->user_id,
                '❌ Pembayaran Ditolak',
                "Pembayaran Anda untuk reservasi #{$reservasi->id} ditolak." .
                    ($request->catatan_admin ? " Alasan: {$request->catatan_admin}" : '') .
                    " Silakan upload ulang bukti pembayaran.",
                'pembayaran'
            );
        }

        return back()->with('success', 'Pembayaran berhasil ' . ($request->aksi === 'terverifikasi' ? 'diverifikasi' : 'ditolak') . '!');
    }

    // ─── Notifikasi ───────────────────────────────────────────────

    public function notifikasi()
    {
        $notifikasi = Notifikasi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Tandai semua sebagai sudah dibaca
        Notifikasi::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('pembayaran.notifikasi', compact('notifikasi'));
    }

    public function jumlahNotifikasiBelumDibaca()
    {
        return response()->json([
            'count' => Notifikasi::where('user_id', Auth::id())
                ->where('is_read', false)
                ->count()
        ]);
    }
}
