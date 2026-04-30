<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('dashboard.admin') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div><p class="font-semibold text-sm">Kelola Transaksi</p><p class="text-xs text-gray-300">{{ $reservasi->count() }} total reservasi</p></div>
    </nav>
    <div class="px-4 py-5 space-y-3">
        @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Filter --}}
        <div class="flex gap-2 overflow-x-auto pb-1">
            @foreach(['semua'=>'Semua','pending'=>'Pending','dp_terbayar'=>'DP','lunas'=>'Lunas','dibatalkan'=>'Batal'] as $val=>$label)
            <button onclick="filter('{{ $val }}')" data-f="{{ $val }}"
                class="filter-btn shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold border bg-white text-gray-600 border-gray-200">
                {{ $label }}
            </button>
            @endforeach
        </div>

        @forelse($reservasi as $r)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm card" data-status="{{ $r->status }}">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="font-semibold text-sm text-gray-800">{{ $r->user->name }}</p>
                    <p class="text-xs text-gray-400">#{{ str_pad($r->id,5,'0',STR_PAD_LEFT) }} • {{ $r->tanggal->format('d/m/Y') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $r->status_color }}">{{ $r->status_label }}</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-sm mb-3">
                <div><p class="text-gray-400 text-xs">Waktu</p><p class="font-medium">{{ substr($r->jam_mulai,0,5) }}-{{ substr($r->jam_selesai,0,5) }}</p></div>
                <div><p class="text-gray-400 text-xs">Total</p><p class="font-bold text-orange-600">Rp {{ number_format($r->total_biaya,0,',','.') }}</p></div>
                <div><p class="text-gray-400 text-xs">DP Dibayar</p><p class="font-medium text-green-600">Rp {{ number_format($r->dp_dibayar,0,',','.') }}</p></div>
                <div><p class="text-gray-400 text-xs">Sisa</p><p class="font-medium text-red-500">Rp {{ number_format($r->sisa_pembayaran,0,',','.') }}</p></div>
            </div>
            <div class="flex gap-2 pt-3 border-t border-gray-50">
                <a href="{{ route('transaksi.show', $r->id) }}"
                   class="flex-1 text-center text-xs font-semibold py-2 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200">Detail</a>
                <form method="POST" action="{{ route('transaksi.updateStatus', $r->id) }}" class="flex-1">
                    @csrf
                    <select name="status" onchange="this.form.submit()"
                        class="w-full text-xs font-semibold py-2 px-2 rounded-xl border border-gray-200 bg-white text-gray-700 focus:outline-none">
                        @foreach(['pending'=>'Pending','dp_terbayar'=>'DP Bayar','lunas'=>'Lunas','dibatalkan'=>'Batalkan'] as $v=>$l)
                        <option value="{{ $v }}" {{ $r->status===$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400"><p class="text-sm">Belum ada transaksi</p></div>
        @endforelse
    </div>
</div>
<script>
function filter(s){
    document.querySelectorAll('.card').forEach(c=>c.style.display=(s==='semua'||c.dataset.status===s)?'block':'none');
    document.querySelectorAll('.filter-btn').forEach(b=>b.className=`filter-btn shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold border ${b.dataset.f===s?'bg-orange-500 text-white border-orange-500':'bg-white text-gray-600 border-gray-200'}`);
}
filter('semua');
</script>
</body></html>
