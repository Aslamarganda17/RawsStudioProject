<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Harian Kru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('dashboard.kru') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div><p class="font-semibold text-sm">Jadwal Harian Studio</p><p class="text-xs text-gray-300">{{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</p></div>
    </nav>
    <div class="px-4 py-5 space-y-4">
        @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Filter Tanggal --}}
        <form method="GET" class="flex gap-2">
            <input type="date" name="tanggal" value="{{ $tanggal }}"
                class="flex-1 px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
            <button type="submit" class="bg-teal-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold">Cek</button>
        </form>

        @if($reservasi->isEmpty())
        <div class="text-center py-12 text-gray-400">
            <svg class="w-14 h-14 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-sm">Tidak ada sesi hari ini</p>
        </div>
        @else
        <p class="text-sm font-semibold text-gray-600">{{ $reservasi->count() }} sesi dijadwalkan</p>

        @foreach($reservasi as $r)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="font-bold text-gray-800">{{ substr($r->jam_mulai,0,5) }} – {{ substr($r->jam_selesai,0,5) }} WIB</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $r->durasi_jam }} jam • #{{ str_pad($r->id,5,'0',STR_PAD_LEFT) }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $r->status_color }}">{{ $r->status_label }}</span>
            </div>
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-600 font-bold text-xs">
                    {{ strtoupper(substr($r->user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">{{ $r->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $r->user->phone ?? $r->user->email }}</p>
                </div>
            </div>

            {{-- Cek laporan --}}
            @php $sudahLaporan = $r->laporanKondisi->isNotEmpty(); @endphp
            @if($sudahLaporan)
            <div class="flex items-center gap-2 p-2.5 bg-green-50 rounded-xl">
                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <p class="text-xs text-green-600 font-medium">Laporan sudah diisi</p>
            </div>
            @else
            <a href="{{ route('operasional.laporan.form', $r->id) }}"
               class="block w-full bg-teal-500 hover:bg-teal-600 text-white text-center text-xs font-semibold py-2.5 rounded-xl transition">
                + Input Laporan Kondisi
            </a>
            @endif
        </div>
        @endforeach
        @endif
    </div>
</div>
</body></html>
