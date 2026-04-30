<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Studio — RawsStudio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
    </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl">

    {{-- Navbar --}}
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ auth()->user()->role === 'customer' ? route('dashboard.customer') : route('dashboard.admin') }}"
           class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <p class="font-semibold text-sm">Jadwal Studio</p>
            <p class="text-xs text-gray-300">Ketersediaan real-time</p>
        </div>
    </nav>

    <div class="px-4 py-5 space-y-4">

        {{-- Filter Tanggal --}}
        <form method="GET" action="{{ route('reservasi.jadwal') }}" class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Tanggal</label>
            <div class="flex gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                    min="{{ now()->format('Y-m-d') }}"
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                <button type="submit" class="bg-orange-500 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-orange-600">
                    Cek
                </button>
            </div>
        </form>

        {{-- Info Tanggal --}}
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-gray-700">
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
            </p>
            <div class="flex items-center gap-3 text-xs">
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    <span class="text-gray-500">Tersedia</span>
                </div>
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                    <span class="text-gray-500">Terisi</span>
                </div>
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 rounded-full bg-gray-300"></div>
                    <span class="text-gray-500">Lewat</span>
                </div>
            </div>
        </div>

        {{-- Grid Jadwal --}}
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
            <div class="divide-y divide-gray-50">
                @foreach($slots as $slot)
                <div class="flex items-center px-4 py-3 {{ $slot['lewat'] ? 'opacity-40' : '' }}">
                    <div class="w-16 text-sm font-semibold text-gray-600">
                        {{ $slot['jam'] }}
                    </div>
                    @if($slot['terisi'])
                    <div class="flex-1 bg-red-50 border border-red-100 rounded-xl px-3 py-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-red-600">Terisi</p>
                                @if(auth()->user()->isAdmin() || auth()->user()->isKru() || auth()->user()->isManajer())
                                <p class="text-xs text-red-400 mt-0.5">{{ $slot['reservasi']->user->name }}</p>
                                @endif
                            </div>
                            <div class="w-2.5 h-2.5 rounded-full bg-red-400"></div>
                        </div>
                    </div>
                    @elseif($slot['lewat'])
                    <div class="flex-1 bg-gray-50 rounded-xl px-3 py-2">
                        <p class="text-xs text-gray-400">Sudah lewat</p>
                    </div>
                    @else
                    <div class="flex-1 bg-green-50 border border-green-100 rounded-xl px-3 py-2 flex items-center justify-between">
                        <p class="text-xs font-semibold text-green-600">Tersedia</p>
                        @if(auth()->user()->isCustomer())
                        <a href="{{ route('reservasi.create') }}?tanggal={{ $tanggal }}&jam={{ $slot['jam'] }}"
                           class="text-xs bg-green-500 text-white px-2.5 py-1 rounded-lg hover:bg-green-600">
                            Pesan
                        </a>
                        @endif
                        <div class="w-2.5 h-2.5 rounded-full bg-green-400"></div>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Tombol Buat Reservasi (Customer) --}}
        @if(auth()->user()->isCustomer())
        <a href="{{ route('reservasi.create') }}"
           class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl text-center transition shadow-lg shadow-orange-100">
            + Buat Reservasi Baru
        </a>
        @endif

    </div>
</div>
</body>
</html>
