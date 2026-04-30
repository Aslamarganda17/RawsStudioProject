<?php

namespace App\Http\Controllers;

use App\Models\Perlengkapan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    const HARGA_PER_JAM = 150000; // Rp 150.000/jam
    const DP_MINIMUM    = 0.5;    // 50%

    // ─── Sprint 2: Jadwal & Validasi ────────────────────────────

    /**
     * PBI-006: Tampilan jadwal studio real-time
     * PBI-007: Pengecekan konflik jadwal
     * PBI-009: Filter jadwal berdasarkan tanggal
     */
    public function jadwal(Request $request)
    {
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));

        // Ambil semua reservasi yang aktif pada tanggal tersebut
        $reservasiHari = Reservasi::where('tanggal', $tanggal)
            ->where('status', '!=', 'dibatalkan')
            ->orderBy('jam_mulai')
            ->with('user')
            ->get();

        // Generate slot waktu 08.00 - 22.00
        $slots = $this->generateSlots($tanggal, $reservasiHari);

        return view('reservasi.jadwal', compact('tanggal', 'reservasiHari', 'slots'));
    }

    /**
     * PBI-008: Cek ketersediaan jadwal via AJAX
     */
    public function cekKetersediaan(Request $request)
    {
        $request->validate([
            'tanggal'    => 'required|date|after_or_equal:today',
            'jam_mulai'  => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        $bentrok = Reservasi::cekBentrok(
            $request->tanggal,
            $request->jam_mulai,
            $request->jam_selesai
        );

        return response()->json([
            'tersedia' => !$bentrok,
            'pesan'    => $bentrok
                ? 'Jadwal sudah terisi. Pilih waktu lain.'
                : 'Jadwal tersedia!',
        ]);
    }

    // ─── Sprint 3: Proses Reservasi ─────────────────────────────

    /**
     * PBI-011: Form reservasi
     */
    public function create()
    {
        $perlengkapan = Perlengkapan::where('is_tersedia', true)->get();
        $hargaPerJam  = self::HARGA_PER_JAM;
        $tanggalMin   = now()->format('Y-m-d');

        return view('reservasi.create', compact('perlengkapan', 'hargaPerJam', 'tanggalMin'));
    }

    /**
     * PBI-011, PBI-012, PBI-013, PBI-014: Simpan reservasi + hitung biaya + invoice
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'          => 'required|date|after_or_equal:today',
            'jam_mulai'        => 'required|date_format:H:i',
            'durasi'           => 'required|integer|min:1|max:12',
            'perlengkapan'     => 'nullable|array',
            'perlengkapan.*'   => 'exists:perlengkapan,id',
            'catatan'          => 'nullable|string|max:500',
        ], [
            'tanggal.required'       => 'Tanggal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'jam_mulai.required'     => 'Jam mulai wajib diisi.',
            'durasi.required'        => 'Durasi wajib diisi.',
            'durasi.min'             => 'Durasi minimal 1 jam.',
            'durasi.max'             => 'Durasi maksimal 12 jam.',
        ]);

        // Hitung jam selesai
        $jamMulai   = $request->jam_mulai;
        $jamSelesai = date('H:i', strtotime($jamMulai . ' + ' . $request->durasi . ' hours'));

        // PBI-007: Cek double booking
        $bentrok = Reservasi::cekBentrok($request->tanggal, $jamMulai, $jamSelesai);
        if ($bentrok) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai' => 'Jadwal sudah terisi untuk waktu tersebut. Silakan pilih waktu lain.']);
        }

        // PBI-012: Hitung total biaya otomatis
        $totalStudio      = $request->durasi * self::HARGA_PER_JAM;
        $totalPerlengkapan = 0;
        $perlengkapanDipilih = [];

        if ($request->perlengkapan) {
            $items = Perlengkapan::whereIn('id', $request->perlengkapan)->get();
            foreach ($items as $item) {
                $totalPerlengkapan += $item->harga;
                $perlengkapanDipilih[$item->id] = ['harga_saat_reservasi' => $item->harga];
            }
        }

        $totalBiaya      = $totalStudio + $totalPerlengkapan;
        $dpMinimum       = ceil($totalBiaya * self::DP_MINIMUM);
        $sisaPembayaran  = $totalBiaya - $dpMinimum;

        // Simpan reservasi
        $reservasi = Reservasi::create([
            'user_id'            => Auth::id(),
            'tanggal'            => $request->tanggal,
            'jam_mulai'          => $jamMulai,
            'jam_selesai'        => $jamSelesai,
            'durasi_jam'         => $request->durasi,
            'harga_per_jam'      => self::HARGA_PER_JAM,
            'total_perlengkapan' => $totalPerlengkapan,
            'total_biaya'        => $totalBiaya,
            'dp_dibayar'         => 0,
            'sisa_pembayaran'    => $totalBiaya,
            'status'             => 'pending',
            'catatan'            => $request->catatan,
        ]);

        // Simpan perlengkapan yang dipilih
        if (!empty($perlengkapanDipilih)) {
            $reservasi->perlengkapan()->attach($perlengkapanDipilih);
        }

        // PBI-014: Redirect ke invoice
        return redirect()->route('reservasi.invoice', $reservasi->id)
            ->with('success', 'Reservasi berhasil dibuat! Silakan lakukan pembayaran DP.');
    }

    /**
     * PBI-014: Invoice otomatis setelah reservasi
     */
    public function invoice(Reservasi $reservasi)
    {
        // Pastikan hanya pemilik reservasi yang bisa lihat
        if ($reservasi->user_id !== Auth::id()) {
            abort(403);
        }

        $reservasi->load('perlengkapan', 'user');
        $dpMinimum = ceil($reservasi->total_biaya * self::DP_MINIMUM);

        return view('reservasi.invoice', compact('reservasi', 'dpMinimum'));
    }

    /**
     * Riwayat reservasi customer
     */
    public function riwayat()
    {
        $reservasi = Reservasi::where('user_id', Auth::id())
            ->with('perlengkapan')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('reservasi.riwayat', compact('reservasi'));
    }

    // ─── Helper ─────────────────────────────────────────────────

    private function generateSlots(string $tanggal, $reservasiHari): array
    {
        $slots = [];
        $jamBuka   = 8;
        $jamTutup  = 22;

        for ($jam = $jamBuka; $jam < $jamTutup; $jam++) {
            $waktuMulai  = sprintf('%02d:00', $jam);
            $waktuSelesai = sprintf('%02d:00', $jam + 1);
            $terisi = false;
            $reservasiSlot = null;

            foreach ($reservasiHari as $r) {
                $rMulai   = substr($r->jam_mulai, 0, 5);
                $rSelesai = substr($r->jam_selesai, 0, 5);

                if ($waktuMulai >= $rMulai && $waktuMulai < $rSelesai) {
                    $terisi = true;
                    $reservasiSlot = $r;
                    break;
                }
            }

            $slots[] = [
                'jam'       => $waktuMulai,
                'terisi'    => $terisi,
                'reservasi' => $reservasiSlot,
                'lewat'     => $tanggal === now()->format('Y-m-d') && $jam < now()->hour,
            ];
        }

        return $slots;
    }
}
