<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perlengkapan Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard.admin') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div><p class="font-semibold text-sm">Perlengkapan Studio</p><p class="text-xs text-gray-300">{{ $perlengkapan->count() }} item</p></div>
        </div>
        <a href="{{ route('perlengkapan.create') }}" class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </a>
    </nav>
    <div class="px-4 py-5 space-y-3">
        @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Gratis --}}
        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Perlengkapan Gratis</p>
        @foreach($perlengkapan->where('is_berbayar', false) as $item)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-sm text-gray-800">{{ $item->nama }}</p>
                <p class="text-xs text-gray-400">{{ $item->deskripsi ?? '-' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('perlengkapan.toggle', $item->id) }}">
                    @csrf
                    <button class="px-2 py-1 rounded-lg text-xs font-semibold {{ $item->is_tersedia ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $item->is_tersedia ? 'Tersedia' : 'Nonaktif' }}
                    </button>
                </form>
                <a href="{{ route('perlengkapan.edit', $item->id) }}" class="w-7 h-7 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <form method="POST" action="{{ route('perlengkapan.destroy', $item->id) }}" onsubmit="return confirm('Hapus perlengkapan ini?')">
                    @csrf @method('DELETE')
                    <button class="w-7 h-7 bg-red-50 rounded-lg flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @endforeach

        {{-- Berbayar --}}
        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mt-4">Perlengkapan Berbayar</p>
        @foreach($perlengkapan->where('is_berbayar', true) as $item)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-sm text-gray-800">{{ $item->nama }}</p>
                <p class="text-xs text-orange-600 font-semibold">Rp {{ number_format($item->harga,0,',','.') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('perlengkapan.toggle', $item->id) }}">
                    @csrf
                    <button class="px-2 py-1 rounded-lg text-xs font-semibold {{ $item->is_tersedia ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $item->is_tersedia ? 'Tersedia' : 'Nonaktif' }}
                    </button>
                </form>
                <a href="{{ route('perlengkapan.edit', $item->id) }}" class="w-7 h-7 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <form method="POST" action="{{ route('perlengkapan.destroy', $item->id) }}" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="w-7 h-7 bg-red-50 rounded-lg flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
</body></html>
