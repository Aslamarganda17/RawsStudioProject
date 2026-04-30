<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item ? 'Edit' : 'Tambah' }} Perlengkapan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('perlengkapan.index') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <p class="font-semibold text-sm">{{ $item ? 'Edit' : 'Tambah' }} Perlengkapan</p>
    </nav>
    <div class="px-4 py-5">
        @if($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ $item ? route('perlengkapan.update', $item->id) : route('perlengkapan.store') }}" class="space-y-4">
            @csrf
            @if($item) @method('PUT') @endif

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Perlengkapan</label>
                    <input type="text" name="nama" value="{{ old('nama', $item?->nama) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="Nama perlengkapan..." required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                    <input type="text" name="deskripsi" value="{{ old('deskripsi', $item?->deskripsi) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="Deskripsi singkat...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis</label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-green-300">
                            <input type="radio" name="is_berbayar" value="0" onchange="toggleHarga(false)"
                                {{ old('is_berbayar', $item?->is_berbayar ?? false) == '0' ? 'checked' : '' }}>
                            <span class="text-sm font-medium">Gratis</span>
                        </label>
                        <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-orange-300">
                            <input type="radio" name="is_berbayar" value="1" onchange="toggleHarga(true)"
                                {{ old('is_berbayar', $item?->is_berbayar ?? false) == '1' ? 'checked' : '' }}>
                            <span class="text-sm font-medium">Berbayar</span>
                        </label>
                    </div>
                </div>
                <div id="hargaDiv" class="{{ old('is_berbayar', $item?->is_berbayar) ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm">Rp</span>
                        <input type="number" name="harga" value="{{ old('harga', $item?->harga) }}"
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                            placeholder="0" min="0">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl transition shadow-lg shadow-orange-100">
                {{ $item ? 'Simpan Perubahan' : 'Tambah Perlengkapan' }}
            </button>
        </form>
    </div>
</div>
<script>
function toggleHarga(show) {
    document.getElementById('hargaDiv').classList.toggle('hidden', !show);
}
</script>
</body></html>
