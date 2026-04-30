<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('transaksi.index') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div><p class="font-semibold text-sm">Detail Transaksi</p><p class="text-xs text-gray-300">#{{ str_pad($reservasi->id,5,'0',STR_PAD_LEFT) }}</p></div>
    </nav>
    <div class="px-4 py-5 space-y-4">

        {{-- Info Customer --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Info Customer</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Nama</span><span class="font-medium">{{ $reservasi->user->name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Email</span><span class="font-medium">{{ $reservasi->user->email }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">HP</span><span class="font-medium">{{ $reservasi->user->phone ?? '-' }}</span></div>
            </div>
        </div>

        {{-- Info Reservasi --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Detail Reservasi</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Tanggal</span><span class="font-medium">{{ $reservasi->tanggal->format('d/m/Y') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Waktu</span><span class="font-medium">{{ substr($reservasi->jam_mulai,0,5) }} - {{ substr($reservasi->jam_selesai,0,5) }} WIB</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Durasi</span><span class="font-medium">{{ $reservasi->durasi_jam }} Jam</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Status</span><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $reservasi->status_color }}">{{ $reservasi->status_label }}</span></div>
            </div>
        </div>

        {{-- Biaya --}}
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-4 text-white">
            <h3 class="font-semibold mb-3">Rincian Biaya</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-300">Sewa Studio</span><span>Rp {{ number_format($reservasi->durasi_jam * $reservasi->harga_per_jam,0,',','.') }}</span></div>
                @if($reservasi->total_perlengkapan > 0)
                <div class="flex justify-between"><span class="text-gray-300">Perlengkapan</span><span>Rp {{ number_format($reservasi->total_perlengkapan,0,',','.') }}</span></div>
                @endif
                <div class="border-t border-gray-600 pt-2 flex justify-between font-bold"><span>Total</span><span class="text-orange-400">Rp {{ number_format($reservasi->total_biaya,0,',','.') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Sudah Dibayar</span><span class="text-green-400">Rp {{ number_format($reservasi->dp_dibayar,0,',','.') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Sisa</span><span class="text-red-400">Rp {{ number_format($reservasi->sisa_pembayaran,0,',','.') }}</span></div>
            </div>
        </div>

        {{-- Riwayat Pembayaran --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Riwayat Pembayaran</h3>
            @forelse($reservasi->pembayaran as $p)
            <div class="border border-gray-100 rounded-xl p-3 mb-2">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold">{{ $p->jenis_label }}</p>
                        <p class="text-xs text-gray-400">{{ $p->metode_label }} • {{ $p->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm">Rp {{ number_format($p->jumlah,0,',','.') }}</p>
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $p->status_color }}">{{ $p->status_label }}</span>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-2">Belum ada pembayaran</p>
            @endforelse
        </div>

        {{-- Laporan Kondisi --}}
        @if($reservasi->laporanKondisi->isNotEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Laporan Kondisi Studio</h3>
            @foreach($reservasi->laporanKondisi as $l)
            <div class="border border-gray-100 rounded-xl p-3 mb-2">
                <div class="flex justify-between mb-1">
                    <p class="text-xs text-gray-500">Kru: {{ $l->kru->name }}</p>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $l->kondisi_color }}">{{ $l->kondisi_label }}</span>
                </div>
                <p class="text-sm text-gray-600">{{ $l->catatan }}</p>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Update Status --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Update Status Transaksi</h3>
            <form method="POST" action="{{ route('transaksi.updateStatus', $reservasi->id) }}" class="flex gap-2">
                @csrf
                <select name="status" class="flex-1 px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    @foreach(['pending'=>'Pending','dp_terbayar'=>'DP Terbayar','lunas'=>'Lunas','dibatalkan'=>'Dibatalkan'] as $v=>$l)
                    <option value="{{ $v }}" {{ $reservasi->status===$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-orange-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-orange-600">Simpan</button>
            </form>
        </div>
    </div>
</div>
</body></html>
