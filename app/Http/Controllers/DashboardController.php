<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function customer(): View
    {
        $user = Auth::user();
        $stats = [
            'total'   => Reservasi::where('user_id', $user->id)->count(),
            'selesai' => Reservasi::where('user_id', $user->id)->where('status', 'lunas')->count(),
            'pending' => Reservasi::where('user_id', $user->id)->where('status', 'pending')->count(),
        ];
        return view('dashboard.customer', compact('stats'));
    }

    // PBI-029 & PBI-030: Dashboard Admin dengan statistik
    public function admin(): View
    {
        $stats = [
            'total_reservasi'   => Reservasi::count(),
            'pending_verifikasi' => Reservasi::where('status', 'pending')->count(),
            'total_pemasukan'   => Reservasi::whereIn('status', ['dp_terbayar', 'lunas'])->sum('dp_dibayar'),
            'reservasi_hari_ini' => Reservasi::whereDate('tanggal', today())->count(),
        ];

        // Data grafik 7 hari terakhir
        $grafikReservasi = [];
        $grafikPendapatan = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('d/m');
            $grafikReservasi[] = [
                'label' => $label,
                'value' => Reservasi::whereDate('tanggal', $tgl)->count(),
            ];
            $grafikPendapatan[] = [
                'label' => $label,
                'value' => Reservasi::whereDate('created_at', $tgl)
                    ->whereIn('status', ['dp_terbayar', 'lunas'])->sum('dp_dibayar'),
            ];
        }

        $reservasiTerbaru = Reservasi::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)->get();

        return view('dashboard.admin', compact('stats', 'grafikReservasi', 'grafikPendapatan', 'reservasiTerbaru'));
    }

    public function kru(): View
    {
        $jadwalHariIni = Reservasi::where('tanggal', today())
            ->whereIn('status', ['dp_terbayar', 'lunas'])
            ->orderBy('jam_mulai')
            ->with('user')
            ->get();
        return view('dashboard.kru', compact('jadwalHariIni'));
    }

    // PBI-029: Dashboard Manajer
    public function manajer(): View
    {
        $stats = [
            'total_reservasi'    => Reservasi::count(),
            'total_pendapatan'   => Reservasi::whereIn('status', ['dp_terbayar', 'lunas'])->sum('dp_dibayar'),
            'reservasi_bulan_ini' => Reservasi::whereMonth('tanggal', now()->month)->count(),
            'total_customer'     => User::where('role', 'customer')->count(),
        ];

        $grafikBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $grafikBulanan[] = [
                'label' => $bulan->format('M Y'),
                'reservasi' => Reservasi::whereMonth('tanggal', $bulan->month)
                    ->whereYear('tanggal', $bulan->year)->count(),
                'pendapatan' => Reservasi::whereMonth('tanggal', $bulan->month)
                    ->whereYear('tanggal', $bulan->year)
                    ->whereIn('status', ['dp_terbayar', 'lunas'])->sum('dp_dibayar'),
            ];
        }

        return view('dashboard.manajer', compact('stats', 'grafikBulanan'));
    }
}
