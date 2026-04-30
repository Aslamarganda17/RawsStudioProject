<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Laporan Kondisi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('operasional.jadwal') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div><p class="font-semibold text-sm">Laporan Kondisi Studio</p><p class="text-xs text-gray-300">Setelah sesi selesai</p></div>
    </nav>
    <div class="px-4 py-5 space-y-4">
        @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
        @endif

        {{-- Info Sesi --}}
        <div class="bg-teal-50 border border-teal-100 rounded-2xl p-4">
            <p class="text-sm font-semibold text-teal-800">Sesi #{{ str_pad($reservasi->id,5,'0',STR_PAD_LEFT) }}</p>
            <p class="text-xs text-teal-600 mt-1">{{ $reservasi->tanggal->format('d/m/Y') }} • {{ substr($reservasi->jam_mulai,0,5) }}–{{ substr($reservasi->jam_selesai,0,5) }} WIB</p>
            <p class="text-xs text-teal-600">Customer: {{ $reservasi->user->name }}</p>
        </div>

        <form method="POST" action="{{ route('operasional.laporan.simpan', $reservasi->id) }}" class="space-y-4">
            @csrf

            {{-- Kondisi --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-3">Kondisi Studio</h3>
                <div class="space-y-2">
                    @php
                    $kondisiList = [
                        ['val'=>'baik','label'=>'Baik','desc'=>'Semua peralatan berfungsi normal','color'=>'border-green-200 bg-green-50','dot'=>'bg-green-400'],
                        ['val'=>'perlu_perhatian','label'=>'Perlu Perhatian','desc'=>'Ada yang perlu diperiksa','color'=>'border-yellow-200 bg-yellow-50','dot'=>'bg-yellow-400'],
                        ['val'=>'rusak','label'=>'Rusak','desc'=>'Ada kerusakan yang perlu diperbaiki','color'=>'border-red-200 bg-red-50','dot'=>'bg-red-400'],
                    ];
                    @endphp
                    @foreach($kondisiList as $k)
                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:opacity-80 {{ $k['color'] }}">
                        <input type="radio" name="kondisi" value="{{ $k['val'] }}" class="w-4 h-4"
                            {{ old('kondisi', $sudahAda?->kondisi ?? 'baik') === $k['val'] ? 'checked' : '' }}>
                        <div class="w-2.5 h-2.5 rounded-full {{ $k['dot'] }}"></div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $k['label'] }}</p>
                            <p class="text-xs text-gray-500">{{ $k['desc'] }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Catatan --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-2">Catatan Detail</h3>
                <textarea name="catatan" rows="4"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-400 resize-none"
                    placeholder="Jelaskan kondisi studio secara detail...">{{ old('catatan', $sudahAda?->catatan) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Minimal 10 karakter</p>
            </div>

            <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold py-3.5 rounded-xl transition shadow-lg">
                {{ $sudahAda ? 'Perbarui Laporan' : 'Simpan Laporan' }}
            </button>
        </form>
    </div>
</div>
</body></html>
