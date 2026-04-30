<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Reservasi — RawsStudio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
    </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">

    {{-- Navbar --}}
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('dashboard.customer') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <p class="font-semibold text-sm">Invoice Reservasi</p>
            <p class="text-xs text-gray-300">#{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
    </nav>

    @if(session('success'))
    <div class="mx-4 mt-3 p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">
        {{ session('success') }}
    </div>
    @endif

    <div class="px-4 py-5 space-y-4">

        {{-- Status Badge --}}
        <div class="text-center py-4">
            <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-800">Reservasi Berhasil Dibuat!</h2>
            <p class="text-sm text-gray-500 mt-1">Silakan lakukan pembayaran DP untuk konfirmasi</p>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $reservasi->status_color }}">
                {{ $reservasi->status_label }}
            </span>
        </div>

        {{-- Detail Reservasi --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Detail Reservasi</h3>
            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">No. Reservasi</span>
                    <span class="font-semibold">#{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Nama</span>
                    <span class="font-medium">{{ $reservasi->user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Tanggal</span>
                    <span class="font-medium">{{ $reservasi->tanggal->format('d/m/Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Waktu</span>
                    <span class="font-medium">
                        {{ substr($reservasi->jam_mulai, 0, 5) }} - {{ substr($reservasi->jam_selesai, 0, 5) }} WIB
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Durasi</span>
                    <span class="font-medium">{{ $reservasi->durasi_jam }} Jam</span>
                </div>
            </div>
        </div>

        {{-- Perlengkapan --}}
        @if($reservasi->perlengkapan->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Perlengkapan Dipilih</h3>
            <div class="space-y-2">
                @foreach($reservasi->perlengkapan as $item)
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-1.5 h-1.5 rounded-full bg-orange-400"></div>
                        <span class="text-gray-600">{{ $item->nama }}</span>
                    </div>
                    <span class="font-medium {{ $item->is_berbayar ? 'text-orange-600' : 'text-green-600' }}">
                        {{ $item->harga_formatted }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Rincian Biaya --}}
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-4 text-white">
            <h3 class="font-semibold mb-3">Rincian Biaya</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-300">Sewa Studio ({{ $reservasi->durasi_jam }} jam)</span>
                    <span>Rp {{ number_format($reservasi->durasi_jam * $reservasi->harga_per_jam, 0, ',', '.') }}</span>
                </div>
                @if($reservasi->total_perlengkapan > 0)
                <div class="flex justify-between">
                    <span class="text-gray-300">Perlengkapan</span>
                    <span>Rp {{ number_format($reservasi->total_perlengkapan, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="border-t border-gray-600 pt-2 flex justify-between font-bold text-base">
                    <span>Total</span>
                    <span class="text-orange-400">Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Informasi Pembayaran DP --}}
        <div class="bg-orange-50 border border-orange-200 rounded-2xl p-4">
            <h3 class="font-semibold text-orange-800 mb-3">💳 Pembayaran DP</h3>
            <p class="text-sm text-orange-700 mb-3">Bayar DP minimal 50% untuk mengkonfirmasi reservasi kamu.</p>
            <div class="bg-white rounded-xl p-3 space-y-2 text-sm">
                <div class="flex justify-between font-bold text-base">
                    <span class="text-gray-700">DP Minimum (50%)</span>
                    <span class="text-orange-600">Rp {{ number_format($dpMinimum, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Metode Pembayaran --}}
            <div class="mt-3 space-y-2">
                <p class="text-xs font-semibold text-orange-700 uppercase tracking-wide">Metode Pembayaran</p>
                <div class="bg-white rounded-xl p-3 text-sm space-y-1.5">
                    <p class="font-semibold text-gray-700">QRIS</p>
                    <p class="text-gray-500 text-xs">Scan QR code di kasir studio</p>
                </div>
                <div class="bg-white rounded-xl p-3 text-sm space-y-1.5">
                    <p class="font-semibold text-gray-700">Transfer Bank</p>
                    <p class="text-gray-500 text-xs">BCA: 1234567890 a/n RawsStudio</p>
                    <p class="text-gray-500 text-xs">Mandiri: 0987654321 a/n RawsStudio</p>
                </div>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="space-y-2">
            <a href="{{ route('reservasi.jadwal') }}"
               class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl text-center transition shadow-lg shadow-orange-100">
                Lihat Jadwal
            </a>
            <a href="{{ route('reservasi.riwayat') }}"
               class="block w-full bg-white border border-gray-200 text-gray-700 font-semibold py-3.5 rounded-xl text-center transition hover:bg-gray-50">
                Riwayat Reservasi
            </a>
        </div>
    </div>
</div>
</body>
</html>
