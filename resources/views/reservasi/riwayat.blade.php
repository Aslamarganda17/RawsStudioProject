<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Reservasi — RawsStudio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
    </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">

    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('dashboard.customer') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <p class="font-semibold text-sm">Riwayat Reservasi</p>
            <p class="text-xs text-gray-300">{{ $reservasi->count() }} reservasi ditemukan</p>
        </div>
    </nav>

    <div class="px-4 py-5 space-y-3">

        @if($reservasi->isEmpty())
        <div class="text-center py-16">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-gray-500 font-medium">Belum ada reservasi</p>
            <p class="text-gray-400 text-sm mt-1">Buat reservasi pertama kamu sekarang!</p>
            <a href="{{ route('reservasi.create') }}"
               class="inline-block mt-4 bg-orange-500 text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-orange-600">
                Buat Reservasi
            </a>
        </div>
        @else
        @foreach($reservasi as $r)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="font-semibold text-gray-800 text-sm">#{{ str_pad($r->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-gray-500 text-xs mt-0.5">{{ $r->tanggal->format('d F Y') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $r->status_color }}">
                    {{ $r->status_label }}
                </span>
            </div>

            <div class="space-y-1.5 text-sm">
                <div class="flex items-center gap-2 text-gray-600">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ substr($r->jam_mulai, 0, 5) }} - {{ substr($r->jam_selesai, 0, 5) }} WIB ({{ $r->durasi_jam }} jam)
                </div>
                <div class="flex items-center gap-2 text-gray-600">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Total: <span class="font-semibold text-orange-600">Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</span>
                </div>
                @if($r->perlengkapan->count() > 0)
                <div class="flex items-center gap-2 text-gray-500 text-xs">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    {{ $r->perlengkapan->count() }} perlengkapan dipilih
                </div>
                @endif
            </div>

            @if($r->status === 'pending')
            <div class="mt-3 pt-3 border-t border-gray-50">
                <a href="{{ route('pembayaran.form', $r->id) }}" ...>Bayar DP Sekarang</a>
            </div>
            @endif
        </div>
        @endforeach
        @endif

        <a href="{{ route('reservasi.create') }}"
           class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl text-center transition shadow-lg shadow-orange-100 mt-4">
            + Buat Reservasi Baru
        </a>
    </div>
</div>
</body>
</html>
