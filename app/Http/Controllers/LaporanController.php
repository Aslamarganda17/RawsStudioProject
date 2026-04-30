<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class LaporanController extends Controller
{
    // PBI-032 & PBI-033: Generate laporan dengan filter periode
    public function index(Request $request)
    {
        $periode   = $request->get('periode', 'bulanan');
        $tanggalMulai = $request->get('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        // Auto-set tanggal berdasarkan periode
        if (!$request->has('tanggal_mulai')) {
            match ($periode) {
                'harian'   => [$tanggalMulai = now()->format('Y-m-d'), $tanggalAkhir = now()->format('Y-m-d')],
                'mingguan' => [$tanggalMulai = now()->startOfWeek()->format('Y-m-d'), $tanggalAkhir = now()->endOfWeek()->format('Y-m-d')],
                default    => [$tanggalMulai = now()->startOfMonth()->format('Y-m-d'), $tanggalAkhir = now()->endOfMonth()->format('Y-m-d')],
            };
        }

        $reservasi = Reservasi::with(['user', 'pembayaran', 'perlengkapan'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal')
            ->get();

        $ringkasan = [
            'total_reservasi'  => $reservasi->count(),
            'total_lunas'      => $reservasi->where('status', 'lunas')->count(),
            'total_dp'         => $reservasi->where('status', 'dp_terbayar')->count(),
            'total_pending'    => $reservasi->where('status', 'pending')->count(),
            'total_batal'      => $reservasi->where('status', 'dibatalkan')->count(),
            'total_pendapatan' => Pembayaran::whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
                ->where('status', 'terverifikasi')->sum('jumlah'),
        ];

        return view('laporan.index', compact(
            'reservasi', 'ringkasan', 'periode', 'tanggalMulai', 'tanggalAkhir'
        ));
    }

    // PBI-034: Export PDF
    public function exportPdf(Request $request)
    {
        $tanggalMulai = $request->get('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        $reservasi = Reservasi::with(['user', 'pembayaran'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal')
            ->get();

        $ringkasan = [
            'total_reservasi'  => $reservasi->count(),
            'total_pendapatan' => Pembayaran::whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
                ->where('status', 'terverifikasi')->sum('jumlah'),
        ];

        // Generate HTML untuk PDF (menggunakan print CSS)
        return view('laporan.pdf', compact('reservasi', 'ringkasan', 'tanggalMulai', 'tanggalAkhir'));
    }

    // PBI-035: Export Excel (CSV)
    public function exportExcel(Request $request)
    {
        $tanggalMulai = $request->get('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        $reservasi = Reservasi::with(['user', 'pembayaran'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal')
            ->get();

        $filename = 'laporan_reservasi_' . $tanggalMulai . '_sd_' . $tanggalAkhir . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($reservasi) {
            $file = fopen('php://output', 'w');
            // BOM untuk UTF-8 agar Excel bisa baca
            fputs($file, "\xEF\xBB\xBF");

            // Header kolom
            fputcsv($file, [
                'No', 'ID Reservasi', 'Nama Customer', 'Email',
                'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Durasi (Jam)',
                'Total Biaya', 'DP Dibayar', 'Sisa', 'Status',
            ]);

            // Data
            foreach ($reservasi as $i => $r) {
                fputcsv($file, [
                    $i + 1,
                    str_pad($r->id, 5, '0', STR_PAD_LEFT),
                    $r->user->name,
                    $r->user->email,
                    $r->tanggal->format('d/m/Y'),
                    substr($r->jam_mulai, 0, 5),
                    substr($r->jam_selesai, 0, 5),
                    $r->durasi_jam,
                    $r->total_biaya,
                    $r->dp_dibayar,
                    $r->sisa_pembayaran,
                    $r->status_label,
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
