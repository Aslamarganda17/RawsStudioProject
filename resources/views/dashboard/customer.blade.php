<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — RawsStudio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
    </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl">

    <nav class="gradient-brand text-white px-4 py-3 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-orange-500 flex items-center justify-center font-bold text-sm">R</div>
            <span class="font-semibold text-sm">RawsStudio</span>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-xs text-gray-300">{{ auth()->user()->name }}</p>
                <p class="text-xs text-orange-400 font-medium">Customer</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </nav>

    @if(session('success'))
    <div class="mx-4 mt-3 p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">
        {{ session('success') }}
    </div>
    @endif

    <div class="px-4 py-6 space-y-5">

        <div class="gradient-brand rounded-2xl p-5 text-white">
            <p class="text-sm text-gray-300">Selamat datang,</p>
            <h2 class="text-xl font-bold mt-1">{{ auth()->user()->name }} 👋</h2>
            <p class="text-orange-300 text-xs mt-1">Customer</p>
            <div class="mt-4 flex gap-3">
                <div class="bg-white/10 rounded-xl px-4 py-3 flex-1 text-center">
                    <p class="text-2xl font-bold">{{ auth()->user()->reservasi()->count() ?? 0 }}</p>
                    <p class="text-xs text-gray-300 mt-0.5">Reservasi</p>
                </div>
                <div class="bg-white/10 rounded-xl px-4 py-3 flex-1 text-center">
                    <p class="text-2xl font-bold">{{ auth()->user()->reservasi()->where('status','lunas')->count() ?? 0 }}</p>
                    <p class="text-xs text-gray-300 mt-0.5">Selesai</p>
                </div>
                <div class="bg-white/10 rounded-xl px-4 py-3 flex-1 text-center">
                    <p class="text-2xl font-bold">{{ auth()->user()->reservasi()->where('status','pending')->count() ?? 0 }}</p>
                    <p class="text-xs text-gray-300 mt-0.5">Pending</p>
                </div>
            </div>
        </div>

        <div>
            <h3 class="font-semibold text-gray-700 mb-3">Aksi Cepat</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('reservasi.create') }}" class="bg-orange-500 text-white rounded-2xl p-4 text-left shadow-lg hover:bg-orange-600 transition">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-sm">Buat Reservasi</p>
                    <p class="text-xs text-orange-100 mt-0.5">Pesan studio sekarang</p>
                </a>
                <a href="{{ route('reservasi.jadwal') }}" class="bg-white border border-gray-100 rounded-2xl p-4 text-left shadow-sm hover:shadow-md transition">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-sm text-gray-700">Lihat Jadwal</p>
                    <p class="text-xs text-gray-400 mt-0.5">Cek ketersediaan</p>
                </a>
                <a href="{{ route('reservasi.riwayat') }}" class="bg-white border border-gray-100 rounded-2xl p-4 text-left shadow-sm hover:shadow-md transition">
                    <div class="w-9 h-9 bg-green-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-sm text-gray-700">Riwayat</p>
                    <p class="text-xs text-gray-400 mt-0.5">Reservasi saya</p>
                </a>
                <button class="bg-white border border-gray-100 rounded-2xl p-4 text-left shadow-sm hover:shadow-md transition">
                    <div class="w-9 h-9 bg-purple-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-sm text-gray-700">Profil</p>
                    <p class="text-xs text-gray-400 mt-0.5">Edit data saya</p>
                </button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
