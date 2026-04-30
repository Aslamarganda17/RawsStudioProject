<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran — RawsStudio</title>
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
            <p class="font-semibold text-sm">Status Pembayaran</p>
            <p class="text-xs text-gray-300">#{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
    </nav>

    <div class="px-4 py-5 space-y-4">

        @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Status Reservasi --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm text-center">
            @if($reservasi->status === 'lunas')
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-800">Reservasi Lunas! 🎉</h2>
            <p class="text-sm text-gray-500 mt-1">Pembayaran selesai. Sampai jumpa di studio!</p>
            @elseif($reservasi->status === 'dp_terbayar')
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-800">DP Terbayar ✅</h2>
            <p class="text-sm text-gray-500 mt-1">Sisa pembayaran: <span class="font-bold text-orange-600">Rp {{ number_format($reservasi->sisa_pembayaran, 0, ',', '.') }}</span></p>
            @else
            <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-800">Menunggu Verifikasi</h2>
            <p class="text-sm text-gray-500 mt-1">Admin sedang memverifikasi pembayaran Anda</p>
            @endif
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $reservasi->status_color }}">
                {{ $reservasi->status_label }}
            </span>
        </div>

        {{-- Riwayat Pembayaran --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Riwayat Pembayaran</h3>

            @if($reservasi->pembayaran->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Belum ada pembayaran</p>
            @else
            <div class="space-y-3">
                @foreach($reservasi->pembayaran as $p)
                <div class="border border-gray-100 rounded-xl p-3">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-sm font-semibold text-gray-700">{{ $p->jenis_label }}</p>
                            <p class="text-xs text-gray-400">{{ $p->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $p->status_color }}">
                            {{ $p->status_label }}
                        </span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">{{ $p->metode_label }}</span>
                        <span class="font-bold text-gray-800">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</span>
                    </div>
                    @if($p->bukti_transfer)
                    <div class="mt-2">
                        <a href="{{ Storage::url($p->bukti_transfer) }}" target="_blank"
                           class="text-xs text-blue-500 underline">Lihat Bukti Transfer</a>
                    </div>
                    @endif
                    @if($p->catatan_admin)
                    <div class="mt-2 p-2 bg-red-50 rounded-lg">
                        <p class="text-xs text-red-600">Catatan Admin: {{ $p->catatan_admin }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Tombol aksi --}}
        @if($reservasi->status === 'dp_terbayar')
        <a href="{{ route('pembayaran.form', $reservasi->id) }}"
           class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl text-center transition shadow-lg shadow-orange-100">
            Bayar Pelunasan
        </a>
        @elseif($reservasi->status === 'pending')
        <a href="{{ route('pembayaran.form', $reservasi->id) }}"
           class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl text-center transition shadow-lg shadow-orange-100">
            Bayar DP Sekarang
        </a>
        @endif

        <a href="{{ route('reservasi.riwayat') }}"
           class="block w-full bg-white border border-gray-200 text-gray-700 font-semibold py-3.5 rounded-xl text-center hover:bg-gray-50 transition">
            Kembali ke Riwayat
        </a>
    </div>
</div>
</body>
</html>
