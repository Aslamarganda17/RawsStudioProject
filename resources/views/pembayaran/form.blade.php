<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bayar DP — RawsStudio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } .gradient-brand { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); } </style>
</head>
<body class="bg-gray-100">
<div class="min-h-screen max-w-md mx-auto bg-white shadow-2xl pb-10">
    <nav class="gradient-brand text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
        <a href="{{ route('reservasi.invoice', $reservasi->id) }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div><p class="font-semibold text-sm">Pembayaran</p><p class="text-xs text-gray-300">Reservasi #{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}</p></div>
    </nav>
    <div class="px-4 py-5 space-y-4">
        @if(session('success'))<div class="p-3 bg-green-100 border border-green-300 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">@foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach</div>@endif

        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <h3 class="font-semibold text-gray-700 mb-3">Ringkasan Reservasi</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Tanggal</span><span class="font-medium">{{ $reservasi->tanggal->format('d/m/Y') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Waktu</span><span class="font-medium">{{ substr($reservasi->jam_mulai,0,5) }} - {{ substr($reservasi->jam_selesai,0,5) }} WIB</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Total Biaya</span><span class="font-bold text-gray-800">Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}</span></div>
                @if($reservasi->dp_dibayar > 0)
                <div class="flex justify-between"><span class="text-gray-500">Sudah Dibayar</span><span class="font-medium text-green-600">Rp {{ number_format($reservasi->dp_dibayar, 0, ',', '.') }}</span></div>
                @endif
                <div class="flex justify-between border-t border-gray-100 pt-2">
                    <span class="text-gray-500 font-semibold">{{ $jenisBayar === 'dp' ? 'DP Minimum (50%)' : 'Sisa Pembayaran' }}</span>
                    <span class="font-bold text-orange-600 text-base">Rp {{ number_format($jenisBayar === 'dp' ? $dpMinimum : $sisaBayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('pembayaran.bayar', $reservasi->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2"><span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>Jumlah Pembayaran</h3>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 text-sm font-medium">Rp</span>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $jenisBayar === 'dp' ? $dpMinimum : $sisaBayar) }}"
                        min="{{ $jenisBayar === 'dp' ? $dpMinimum : $sisaBayar }}"
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400" required>
                </div>
                <p class="text-xs text-gray-400 mt-1.5">Minimum: Rp {{ number_format($jenisBayar === 'dp' ? $dpMinimum : $sisaBayar, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2"><span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>Metode Pembayaran</h3>
                <div class="space-y-2">
                    @foreach([['value'=>'qris','label'=>'QRIS','desc'=>'Scan QR Code di kasir studio','icon'=>'📱'],['value'=>'transfer_bca','label'=>'Transfer BCA','desc'=>'BCA: 1234567890 a/n RawsStudio','icon'=>'🏦'],['value'=>'transfer_mandiri','label'=>'Transfer Mandiri','desc'=>'Mandiri: 0987654321 a/n RawsStudio','icon'=>'🏦'],['value'=>'virtual_account','label'=>'Virtual Account','desc'=>'Kode VA dikirim via notifikasi','icon'=>'💳']] as $m)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 cursor-pointer hover:bg-orange-50 hover:border-orange-200 transition">
                        <input type="radio" name="metode" value="{{ $m['value'] }}" class="w-4 h-4 text-orange-500" {{ old('metode','qris') === $m['value'] ? 'checked' : '' }}>
                        <span class="text-xl">{{ $m['icon'] }}</span>
                        <div><p class="text-sm font-semibold text-gray-700">{{ $m['label'] }}</p><p class="text-xs text-gray-400">{{ $m['desc'] }}</p></div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2"><span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>Bukti Transfer <span class="text-gray-400 font-normal text-xs">(opsional)</span></h3>
                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-orange-400 hover:bg-orange-50 transition">
                    <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-sm text-gray-400">Klik untuk upload foto bukti</p>
                    <p class="text-xs text-gray-300 mt-1">JPG, PNG max 2MB</p>
                    <input type="file" name="bukti_transfer" class="hidden" accept="image/*" onchange="previewGambar(this)">
                </label>
                <div id="previewContainer" class="hidden mt-3"><img id="previewGambar" class="w-full rounded-xl object-cover max-h-48" src="" alt="Preview"></div>
            </div>

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl transition shadow-lg shadow-orange-100">Kirim Pembayaran</button>
        </form>
    </div>
</div>
<script>
function previewGambar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { document.getElementById('previewGambar').src = e.target.result; document.getElementById('previewContainer').classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
