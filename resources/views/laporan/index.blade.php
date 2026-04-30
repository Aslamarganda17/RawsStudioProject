<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Reservasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="javascript:history.back()" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div><p class="font-semibold text-sm">Laporan Reservasi</p><p class="text-xs text-gray-300">{{ $tanggalMulai }} s/d {{ $tanggalAkhir }}</p></div>
    </nav>
    <div class="px-4 py-5 space-y-4">

        {{-- Filter Periode --}}
        <form method="GET" class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm space-y-3">
            <div class="flex gap-2 overflow-x-auto pb-1">
                @foreach(['harian'=>'Harian','mingguan'=>'Mingguan','bulanan'=>'Bulanan'] as $val=>$label)
                <button type="submit" name="periode" value="{{ $val }}"
                    class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition
                    {{ $periode === $val ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-600 border-gray-200' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="text-xs text-gray-500 mb-1 block">Dari</label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>
                <div class="flex-1">
                    <label class="text-xs text-gray-500 mb-1 block">Sampai</label>
                    <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-orange-500 text-white px-3 py-2 rounded-xl text-xs font-semibold">Cari</button>
                </div>
            </div>
        </form>

        {{-- Ringkasan --}}
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-4 text-white">
            <h3 class="font-semibold mb-3">Ringkasan Periode</h3>
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold">{{ $ringkasan['total_reservasi'] }}</p>
                    <p class="text-xs text-gray-300">Total Reservasi</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold text-green-400">Rp{{ number_format($ringkasan['total_pendapatan']/1000,0,',','.') }}rb</p>
                    <p class="text-xs text-gray-300">Pendapatan</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold text-green-400">{{ $ringkasan['total_lunas'] }}</p>
                    <p class="text-xs text-gray-300">Lunas</p>
                </div>
                <div class="bg-white/10 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold text-yellow-400">{{ $ringkasan['total_pending'] }}</p>
                    <p class="text-xs text-gray-300">Pending</p>
                </div>
            </div>
        </div>

        {{-- Export --}}
        <div class="flex gap-3">
            <a href="{{ route('laporan.pdf', ['tanggal_mulai'=>$tanggalMulai,'tanggal_akhir'=>$tanggalAkhir]) }}" target="_blank"
               class="flex-1 flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white font-semibold py-3 rounded-xl transition text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Export PDF
            </a>
            <a href="{{ route('laporan.excel', ['tanggal_mulai'=>$tanggalMulai,'tanggal_akhir'=>$tanggalAkhir]) }}"
               class="flex-1 flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl transition text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Excel
            </a>
        </div>

        {{-- Tabel Reservasi --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-50">
                <h3 class="font-semibold text-gray-700 text-sm">Daftar Reservasi ({{ $reservasi->count() }})</h3>
            </div>
            @forelse($reservasi as $r)
            <div class="px-4 py-3 border-b border-gray-50 last:border-0">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ $r->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $r->tanggal->format('d/m/Y') }} • {{ substr($r->jam_mulai,0,5) }}–{{ substr($r->jam_selesai,0,5) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-orange-600">Rp{{ number_format($r->total_biaya/1000,0,',','.') }}rb</p>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $r->status_color }}">{{ $r->status_label }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-4 py-8 text-center text-gray-400 text-sm">Tidak ada data untuk periode ini</div>
            @endforelse
        </div>
    </div>
</div>
</body></html>
