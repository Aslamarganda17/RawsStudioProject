<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
    </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">

    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('dashboard.admin') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <p class="font-semibold text-sm">Verifikasi Pembayaran</p>
            <p class="text-xs text-gray-300">{{ $pembayaran->where('status','menunggu')->count() }} menunggu verifikasi</p>
        </div>
    </nav>

    <div class="px-4 py-5 space-y-3">

        @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Filter Tab --}}
        <div class="flex gap-2 overflow-x-auto pb-1">
            @foreach(['semua' => 'Semua', 'menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak'] as $val => $label)
            <button onclick="filterStatus('{{ $val }}')"
                class="filter-btn shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition"
                data-status="{{ $val }}">
                {{ $label }}
                @if($val !== 'semua')
                <span class="ml-1">({{ $pembayaran->where('status', $val)->count() }})</span>
                @endif
            </button>
            @endforeach
        </div>

        {{-- List Pembayaran --}}
        @if($pembayaran->isEmpty())
        <div class="text-center py-12 text-gray-400">
            <p class="text-sm">Belum ada pembayaran masuk</p>
        </div>
        @endif

        @foreach($pembayaran as $p)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm pembayaran-card" data-status="{{ $p->status }}">

            {{-- Header --}}
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="font-semibold text-gray-800 text-sm">{{ $p->reservasi->user->name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Reservasi #{{ str_pad($p->reservasi_id, 5, '0', STR_PAD_LEFT) }} •
                        {{ $p->reservasi->tanggal->format('d/m/Y') }}
                    </p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $p->status_color }}">
                    {{ $p->status_label }}
                </span>
            </div>

            {{-- Detail --}}
            <div class="space-y-1.5 text-sm mb-3">
                <div class="flex justify-between">
                    <span class="text-gray-500">Jenis</span>
                    <span class="font-medium">{{ $p->jenis_label }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Metode</span>
                    <span class="font-medium">{{ $p->metode_label }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Jumlah</span>
                    <span class="font-bold text-orange-600">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Dikirim</span>
                    <span class="text-gray-600">{{ $p->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            {{-- Bukti Transfer --}}
            @if($p->bukti_transfer)
            <div class="mb-3">
                <p class="text-xs text-gray-500 mb-1.5">Bukti Transfer:</p>
                <a href="{{ Storage::url($p->bukti_transfer) }}" target="_blank">
                    <img src="{{ Storage::url($p->bukti_transfer) }}"
                         class="w-full h-32 object-cover rounded-xl border border-gray-100"
                         alt="Bukti Transfer">
                </a>
            </div>
            @else
            <div class="mb-3 p-2.5 bg-gray-50 rounded-xl text-center">
                <p class="text-xs text-gray-400">Tidak ada bukti transfer diunggah</p>
            </div>
            @endif

            {{-- Verifikasi (hanya jika menunggu) --}}
            @if($p->status === 'menunggu')
            <div class="border-t border-gray-50 pt-3 space-y-2">
                <textarea id="catatan_{{ $p->id }}" placeholder="Catatan admin (opsional)..."
                    class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none"
                    rows="2"></textarea>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('pembayaran.verifikasi', $p->id) }}" class="flex-1" onsubmit="setNotes(this, {{ $p->id }})">
                        @csrf
                        <input type="hidden" name="aksi" value="terverifikasi">
                        <input type="hidden" name="catatan_admin" id="notes_approve_{{ $p->id }}">
                        <button type="submit"
                            class="w-full bg-green-500 hover:bg-green-600 text-white text-xs font-semibold py-2.5 rounded-xl transition">
                            ✓ Verifikasi
                        </button>
                    </form>
                    <form method="POST" action="{{ route('pembayaran.verifikasi', $p->id) }}" class="flex-1" onsubmit="setNotes(this, {{ $p->id }}, 'tolak')">
                        @csrf
                        <input type="hidden" name="aksi" value="ditolak">
                        <input type="hidden" name="catatan_admin" id="notes_reject_{{ $p->id }}">
                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white text-xs font-semibold py-2.5 rounded-xl transition">
                            ✗ Tolak
                        </button>
                    </form>
                </div>
            </div>
            @elseif($p->verified_at)
            <div class="border-t border-gray-50 pt-3 text-xs text-gray-400">
                <p>Diverifikasi oleh: <span class="font-medium text-gray-600">{{ $p->verifiedBy?->name ?? 'Admin' }}</span></p>
                <p>Pada: {{ $p->verified_at->format('d/m/Y H:i') }}</p>
                @if($p->catatan_admin)
                <p class="mt-1 text-red-500">Catatan: {{ $p->catatan_admin }}</p>
                @endif
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>

<script>
function setNotes(form, id, type = 'approve') {
    const catatan = document.getElementById('catatan_' + id).value;
    const inputId = type === 'approve' ? 'notes_approve_' + id : 'notes_reject_' + id;
    document.getElementById(inputId).value = catatan;
}

function filterStatus(status) {
    document.querySelectorAll('.pembayaran-card').forEach(card => {
        card.style.display = (status === 'semua' || card.dataset.status === status) ? 'block' : 'none';
    });
    document.querySelectorAll('.filter-btn').forEach(btn => {
        const active = btn.dataset.status === status;
        btn.className = `filter-btn shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition ${active ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-600 border-gray-200'}`;
    });
}

// Default tampilkan semua
filterStatus('semua');
</script>
</body>
</html>
