<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manajer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-orange-500 flex items-center justify-center font-bold text-sm">R</div>
            <span class="font-semibold text-sm">RawsStudio</span>
        </div>
        <div class="flex items-center gap-2">
            <p class="text-xs text-gray-300">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </nav>
    <div class="px-4 py-5 space-y-5">
        <div class="bg-gradient-to-r from-purple-600 to-purple-900 rounded-2xl p-5 text-white">
            <p class="text-sm text-purple-200">Panel Manajer</p>
            <h2 class="text-xl font-bold mt-1">{{ auth()->user()->name }}</h2>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold">{{ $stats['total_reservasi'] }}</p>
                    <p class="text-xs text-purple-200">Total Reservasi</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold">Rp{{ number_format($stats['total_pendapatan']/1000000,1) }}jt</p>
                    <p class="text-xs text-purple-200">Total Pendapatan</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold">{{ $stats['reservasi_bulan_ini'] }}</p>
                    <p class="text-xs text-purple-200">Bulan Ini</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold">{{ $stats['total_customer'] }}</p>
                    <p class="text-xs text-purple-200">Total Customer</p>
                </div>
            </div>
        </div>

        {{-- Grafik 6 Bulan --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Tren Reservasi 6 Bulan</h3>
            <canvas id="chartBulanan" height="130"></canvas>
        </div>

        {{-- Menu --}}
        <div class="space-y-2">
            <a href="{{ route('laporan.index') }}" class="w-full bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 bg-purple-50 text-purple-500 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="flex-1"><p class="font-semibold text-sm text-gray-800">Laporan & Export</p><p class="text-xs text-gray-400">Download PDF atau Excel</p></div>
                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('operasional.riwayat') }}" class="w-full bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 bg-teal-50 text-teal-500 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="flex-1"><p class="font-semibold text-sm text-gray-800">Kondisi Studio</p><p class="text-xs text-gray-400">Riwayat laporan kru</p></div>
                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>
<script>
const data = @json($grafikBulanan);
new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
        labels: data.map(d=>d.label),
        datasets: [
            { label: 'Reservasi', data: data.map(d=>d.reservasi), backgroundColor: '#7C3AED', borderRadius: 4 },
        ]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
</body></html>
