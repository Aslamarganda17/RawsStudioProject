<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Reservasi — RawsStudio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
    </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">

    {{-- Navbar --}}
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('reservasi.jadwal') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <p class="font-semibold text-sm">Buat Reservasi</p>
            <p class="text-xs text-gray-300">Isi detail pemesanan studio</p>
        </div>
    </nav>

    <div class="px-4 py-5 space-y-4">

        {{-- Error --}}
        @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('reservasi.store') }}" class="space-y-4" id="formReservasi">
            @csrf

            {{-- Tanggal --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                    Pilih Tanggal & Waktu
                </h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal"
                            value="{{ request('tanggal', old('tanggal', now()->format('Y-m-d'))) }}"
                            min="{{ $tanggalMin }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jam Mulai</label>
                        <select name="jam_mulai" id="jam_mulai"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                            required>
                            @for($h = 8; $h <= 21; $h++)
                            <option value="{{ sprintf('%02d:00', $h) }}"
                                {{ request('jam', old('jam_mulai')) == sprintf('%02d:00', $h) ? 'selected' : '' }}>
                                {{ sprintf('%02d:00', $h) }} WIB
                            </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Durasi</label>
                        <select name="durasi" id="durasi"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                            required onchange="hitungBiaya()">
                            @for($d = 1; $d <= 8; $d++)
                            <option value="{{ $d }}" {{ old('durasi', 1) == $d ? 'selected' : '' }}>
                                {{ $d }} Jam
                            </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Status ketersediaan --}}
                    <div id="statusKetersediaan" class="hidden p-3 rounded-xl text-sm font-medium"></div>
                </div>
            </div>

            {{-- Perlengkapan --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                    Perlengkapan Tambahan
                </h3>

                {{-- Gratis --}}
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Gratis</p>
                <div class="space-y-2 mb-4">
                    @foreach($perlengkapan->where('is_berbayar', false) as $item)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="perlengkapan[]" value="{{ $item->id }}"
                            class="w-4 h-4 text-orange-500 rounded"
                            {{ in_array($item->id, old('perlengkapan', [])) ? 'checked' : '' }}>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-700">{{ $item->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $item->deskripsi }}</p>
                        </div>
                        <span class="text-xs font-semibold text-green-600">Gratis</span>
                    </label>
                    @endforeach
                </div>

                {{-- Berbayar --}}
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Berbayar</p>
                <div class="space-y-2">
                    @foreach($perlengkapan->where('is_berbayar', true) as $item)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="perlengkapan[]" value="{{ $item->id }}"
                            data-harga="{{ $item->harga }}"
                            class="w-4 h-4 text-orange-500 rounded perlengkapan-berbayar"
                            onchange="hitungBiaya()"
                            {{ in_array($item->id, old('perlengkapan', [])) ? 'checked' : '' }}>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-700">{{ $item->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $item->deskripsi }}</p>
                        </div>
                        <span class="text-xs font-semibold text-orange-600">
                            +Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Catatan --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                    Catatan (Opsional)
                </h3>
                <textarea name="catatan" rows="3"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                    placeholder="Catatan tambahan untuk studio...">{{ old('catatan') }}</textarea>
            </div>

            {{-- Ringkasan Biaya --}}
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-4 text-white">
                <h3 class="font-semibold mb-3">Ringkasan Biaya</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-300">Sewa Studio</span>
                        <span id="biayaStudio">Rp 150.000</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-300">Perlengkapan</span>
                        <span id="biayaPerlengkapan">Rp 0</span>
                    </div>
                    <div class="border-t border-gray-600 pt-2 flex justify-between font-semibold text-base">
                        <span>Total</span>
                        <span id="totalBiaya" class="text-orange-400">Rp 150.000</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-400">DP Minimum (50%)</span>
                        <span id="dpMinimum" class="text-yellow-400">Rp 75.000</span>
                    </div>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl transition shadow-lg shadow-orange-100">
                Buat Reservasi
            </button>
        </form>
    </div>
</div>

<script>
    const hargaPerJam = {{ $hargaPerJam }};

    function hitungBiaya() {
        const durasi = parseInt(document.getElementById('durasi').value) || 1;
        const biayaStudio = durasi * hargaPerJam;

        let biayaPerlengkapan = 0;
        document.querySelectorAll('.perlengkapan-berbayar:checked').forEach(el => {
            biayaPerlengkapan += parseFloat(el.dataset.harga) || 0;
        });

        const total = biayaStudio + biayaPerlengkapan;
        const dp = Math.ceil(total * 0.5);

        document.getElementById('biayaStudio').textContent = 'Rp ' + formatRupiah(biayaStudio);
        document.getElementById('biayaPerlengkapan').textContent = 'Rp ' + formatRupiah(biayaPerlengkapan);
        document.getElementById('totalBiaya').textContent = 'Rp ' + formatRupiah(total);
        document.getElementById('dpMinimum').textContent = 'Rp ' + formatRupiah(dp);
    }

    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Cek ketersediaan otomatis saat tanggal/jam berubah
    function cekKetersediaan() {
        const tanggal  = document.getElementById('tanggal').value;
        const jamMulai = document.getElementById('jam_mulai').value;
        const durasi   = document.getElementById('durasi').value;

        if (!tanggal || !jamMulai || !durasi) return;

        const jamInt     = parseInt(jamMulai.split(':')[0]);
        const jamSelesai = String(jamInt + parseInt(durasi)).padStart(2, '0') + ':00';

        const status = document.getElementById('statusKetersediaan');
        status.className = 'p-3 rounded-xl text-sm font-medium bg-gray-100 text-gray-500';
        status.textContent = 'Mengecek ketersediaan...';
        status.classList.remove('hidden');

        fetch(`/jadwal/cek?tanggal=${tanggal}&jam_mulai=${jamMulai}&jam_selesai=${jamSelesai}`)
            .then(r => r.json())
            .then(data => {
                if (data.tersedia) {
                    status.className = 'p-3 rounded-xl text-sm font-medium bg-green-50 text-green-700 border border-green-200';
                    status.textContent = '✓ ' + data.pesan;
                } else {
                    status.className = 'p-3 rounded-xl text-sm font-medium bg-red-50 text-red-700 border border-red-200';
                    status.textContent = '✗ ' + data.pesan;
                }
            });
    }

    document.getElementById('tanggal').addEventListener('change', cekKetersediaan);
    document.getElementById('jam_mulai').addEventListener('change', cekKetersediaan);
    document.getElementById('durasi').addEventListener('change', () => {
        hitungBiaya();
        cekKetersediaan();
    });

    // Hitung awal
    hitungBiaya();
</script>
</body>
</html>
