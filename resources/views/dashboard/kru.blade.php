<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kru — RawsStudio</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
            <div class="text-right"><p class="text-xs text-gray-300">{{ auth()->user()->name }}</p><p class="text-xs text-orange-400 font-medium">Kru Studio</p></div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </nav>

    @if(session('success'))<div class="mx-4 mt-3 p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>@endif

    <div class="px-4 py-6 space-y-5">
        <div class="bg-gradient-to-r from-teal-600 to-teal-800 rounded-2xl p-5 text-white">
            <p class="text-sm text-teal-200">Selamat datang,</p>
            <h2 class="text-xl font-bold mt-1">{{ auth()->user()->name }} 👋</h2>
            <p class="text-teal-300 text-xs mt-1">Kru Studio</p>
            <div class="mt-3 bg-white/10 rounded-xl p-3 flex items-center gap-3">
                <svg class="w-5 h-5 text-teal-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <div><p class="text-xs text-teal-200">Hari ini</p><p class="font-bold text-sm">{{ $jadwalHariIni->count() }} sesi dijadwalkan</p></div>
            </div>
        </div>

        <div>
            <h3 class="font-semibold text-gray-700 mb-3">Menu Kru</h3>
            <div class="space-y-2">
                <a href="{{ route('operasional.jadwal') }}" class="w-full bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition">
                    <div class="w-11 h-11 bg-teal-50 text-teal-500 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="flex-1"><p class="font-semibold text-sm text-gray-800">Jadwal Reservasi Harian</p><p class="text-xs text-gray-400 mt-0.5">Lihat jadwal studio hari ini</p></div>
                    @if($jadwalHariIni->count() > 0)<span class="bg-teal-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $jadwalHariIni->count() }}</span>@endif
                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('operasional.riwayat') }}" class="w-full bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition">
                    <div class="w-11 h-11 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="flex-1"><p class="font-semibold text-sm text-gray-800">Riwayat Laporan Kondisi</p><p class="text-xs text-gray-400 mt-0.5">Lihat semua laporan yang dibuat</p></div>
                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        @if($jadwalHariIni->isNotEmpty())
        <div>
            <h3 class="font-semibold text-gray-700 mb-3">Sesi Hari Ini</h3>
            <div class="space-y-2">
                @foreach($jadwalHariIni as $r)
                <div class="bg-white rounded-2xl border border-teal-100 p-4 shadow-sm">
                    <div class="flex justify-between items-center mb-2">
                        <p class="font-bold text-gray-800">{{ substr($r->jam_mulai,0,5) }} – {{ substr($r->jam_selesai,0,5) }} WIB</p>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $r->status_color }}">{{ $r->status_label }}</span>
                    </div>
                    <p class="text-sm text-gray-600">{{ $r->user->name }}</p>
                    <a href="{{ route('operasional.laporan.form', $r->id) }}" class="mt-3 block w-full bg-teal-500 hover:bg-teal-600 text-white text-center text-xs font-semibold py-2 rounded-xl transition">Input Laporan Kondisi</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
</body></html>
