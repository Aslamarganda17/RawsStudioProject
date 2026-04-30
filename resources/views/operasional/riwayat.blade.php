<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kondisi Studio</title>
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
        <div><p class="font-semibold text-sm">Riwayat Kondisi Studio</p></div>
    </nav>
    <div class="px-4 py-5 space-y-3">
        @forelse($laporan as $l)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ $l->reservasi->tanggal->format('d/m/Y') }} • {{ substr($l->reservasi->jam_mulai,0,5) }}–{{ substr($l->reservasi->jam_selesai,0,5) }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Customer: {{ $l->reservasi->user->name }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $l->kondisi_color }}">{{ $l->kondisi_label }}</span>
            </div>
            <p class="text-sm text-gray-600 mb-2">{{ $l->catatan }}</p>
            <p class="text-xs text-gray-400">Dilaporkan oleh: {{ $l->kru->name }} • {{ $l->created_at->format('d/m/Y H:i') }}</p>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400"><p class="text-sm">Belum ada laporan kondisi</p></div>
        @endforelse
        <div class="mt-4">{{ $laporan->links() }}</div>
    </div>
</div>
</body></html>
