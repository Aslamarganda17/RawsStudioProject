<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi RawsStudio</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #1a1a2e; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { font-size: 20px; color: #1a1a2e; }
        .header p { color: #666; font-size: 11px; margin-top: 5px; }
        .ringkasan { display: flex; gap: 15px; margin-bottom: 20px; }
        .stat-box { flex: 1; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; text-align: center; }
        .stat-box .angka { font-size: 22px; font-weight: bold; color: #1a1a2e; }
        .stat-box .label { font-size: 10px; color: #666; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a1a2e; color: white; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 8px; border-bottom: 1px solid #eee; font-size: 11px; }
        tr:nth-child(even) td { background: #f9f9f9; }
        .status { padding: 2px 8px; border-radius: 20px; font-size: 10px; font-weight: bold; }
        .status-lunas { background: #d1fae5; color: #065f46; }
        .status-dp { background: #dbeafe; color: #1e40af; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-batal { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 30px; text-align: right; color: #999; font-size: 10px; border-top: 1px solid #eee; padding-top: 10px; }
        @media print {
            body { padding: 10px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align:center;margin-bottom:20px;">
        <button onclick="window.print()" style="background:#1a1a2e;color:white;padding:10px 24px;border:none;border-radius:8px;cursor:pointer;font-size:14px;">
            🖨️ Print / Simpan PDF
        </button>
    </div>

    <div class="header">
        <h1>LAPORAN RESERVASI RAWSSTUDIO</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d F Y') }}</p>
        <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="ringkasan">
        <div class="stat-box">
            <div class="angka">{{ $ringkasan['total_reservasi'] }}</div>
            <div class="label">Total Reservasi</div>
        </div>
        <div class="stat-box">
            <div class="angka" style="color:#065f46">Rp {{ number_format($ringkasan['total_pendapatan'],0,',','.') }}</div>
            <div class="label">Total Pendapatan</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Customer</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Durasi</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservasi as $i => $r)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>#{{ str_pad($r->id,5,'0',STR_PAD_LEFT) }}</td>
                <td>{{ $r->user->name }}</td>
                <td>{{ $r->tanggal->format('d/m/Y') }}</td>
                <td>{{ substr($r->jam_mulai,0,5) }}-{{ substr($r->jam_selesai,0,5) }}</td>
                <td>{{ $r->durasi_jam }}j</td>
                <td>Rp {{ number_format($r->total_biaya,0,',','.') }}</td>
                <td>
                    <span class="status status-{{ $r->status === 'dp_terbayar' ? 'dp' : $r->status }}">
                        {{ $r->status_label }}
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#999;padding:20px">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>RawsStudio — Sistem Reservasi Studio</p>
        <p>Laporan ini digenerate otomatis oleh sistem</p>
    </div>
</body>
</html>
