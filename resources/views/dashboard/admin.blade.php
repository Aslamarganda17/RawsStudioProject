<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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
        <div class="flex items-center gap-3">
            <a href="{{ route('notifikasi.index') }}" class="relative w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span id="notifBadge" class="hidden absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-white text-xs items-center justify-center font-bold"></span>
            </a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </nav>

    <div class="px-4 py-5 space-y-5">
        {{-- Stats --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-5 text-white">
            <p class="text-sm text-blue-200">Selamat datang, {{ auth()->user()->name }}</p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold">{{ $stats['total_reservasi'] }}</p>
                    <p class="text-xs text-blue-200">Total Reservasi</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold {{ $stats['pending_verifikasi'] > 0 ? 'text-yellow-300' : '' }}">{{ $stats['pending_verifikasi'] }}</p>
                    <p class="text-xs text-blue-200">Perlu Verifikasi</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold">Rp{{ number_format($stats['total_pemasukan']/1000000,1) }}jt</p>
                    <p class="text-xs text-blue-200">Total Pemasukan</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold">{{ $stats['reservasi_hari_ini'] }}</p>
                    <p class="text-xs text-blue-200">Hari Ini</p>
                </div>
            </div>
        </div>

        {{-- Grafik Reservasi --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Reservasi 7 Hari Terakhir</h3>
            <canvas id="chartReservasi" height="120"></canvas>
        </div>

        {{-- Grafik Pendapatan --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Pendapatan 7 Hari Terakhir</h3>
            <canvas id="chartPendapatan" height="120"></canvas>
        </div>

        {{-- Reservasi Terbaru --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Reservasi Terbaru</h3>
            @foreach($reservasiTerbaru as $r)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-700">{{ $r->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $r->tanggal->format('d/m/Y') }} • {{ substr($r->jam_mulai,0,5) }}</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $r->status_color }}">{{ $r->status_label }}</span>
            </div>
            @endforeach
        </div>

        {{-- Menu --}}
        <div class="grid grid-cols-2 gap-3">
            @php $menus = [
                ['route'=>'pembayaran.admin','label'=>'Verifikasi Bayar','color'=>'bg-green-500','badge'=>$stats['pending_verifikasi']],
                ['route'=>'transaksi.index','label'=>'Kelola Transaksi','color'=>'bg-blue-500','badge'=>null],
                ['route'=>'perlengkapan.index','label'=>'Perlengkapan','color'=>'bg-purple-500','badge'=>null],
                ['route'=>'laporan.index','label'=>'Laporan','color'=>'bg-orange-500','badge'=>null],
            ]; @endphp
            @foreach($menus as $m)
            <a href="{{ route($m['route']) }}" class="{{ $m['color'] }} hover:opacity-90 text-white rounded-2xl p-4 relative transition">
                @if($m['badge'] > 0)
                <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $m['badge'] }}</span>
                @endif
                <p class="font-semibold text-sm mt-2">{{ $m['label'] }}</p>
            </a>
            @endforeach
        </div>
    </div>
</div>

<script>
const grafikReservasi = @json($grafikReservasi);
const grafikPendapatan = @json($grafikPendapatan);

new Chart(document.getElementById('chartReservasi'), {
    type: 'bar',
    data: {
        labels: grafikReservasi.map(d => d.label),
        datasets: [{ label: 'Reservasi', data: grafikReservasi.map(d => d.value), backgroundColor: '#3B82F6', borderRadius: 6 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

new Chart(document.getElementById('chartPendapatan'), {
    type: 'line',
    data: {
        labels: grafikPendapatan.map(d => d.label),
        datasets: [{ label: 'Pendapatan', data: grafikPendapatan.map(d => d.value), borderColor: '#F97316', backgroundColor: 'rgba(249,115,22,0.1)', fill: true, tension: 0.4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

fetch('/notifikasi/count').then(r=>r.json()).then(d=>{
    if(d.count>0){const b=document.getElementById('notifBadge');b.textContent=d.count;b.classList.remove('hidden');b.classList.add('flex');}
});
</script>
</body></html>
