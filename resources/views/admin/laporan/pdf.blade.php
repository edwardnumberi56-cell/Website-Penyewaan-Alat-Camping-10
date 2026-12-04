<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Sewa {{ $bulanLabel }}</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1f2937; }
        .brand { color: #14532d; font-size: 10px; font-weight: bold; letter-spacing: 1px; }
        h1 { color: #14532d; font-size: 20px; margin: 8px 0 4px; }
        p { color: #64748b; margin: 4px 0; }
        .summary { margin: 18px 0; }
        .summary-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; }
        .summary-table td { width: 33.3%; padding: 10px; border: 1px solid #dce8df; background: #f7fbf8; }
        .summary-label { color: #64748b; font-size: 8px; }
        .summary-value { color: #14532d; font-size: 12px; font-weight: bold; margin-top: 5px; }
        table.report { width: 100%; border-collapse: collapse; }
        .report th, .report td { border: 1px solid #d8e1da; padding: 7px 6px; text-align: left; }
        .report th { background: #14532d; color: #fff; font-size: 8px; }
        .report tr:nth-child(even) td { background: #f8fafc; }
        .number { text-align: right !important; white-space: nowrap; }
        .status { color: #14532d; font-weight: bold; }
        .footer { margin-top: 14px; color: #64748b; font-size: 8px; }
    </style>
</head>
<body>
    <div class="brand">CAMPRENT · LAPORAN ADMINISTRASI</div>
    <h1>Laporan Penyewaan Alat Camping</h1>
    <p>Periode laporan: {{ $bulanLabel }}</p>
    <div class="summary">
        <table class="summary-table">
            <tr>
                <td><div class="summary-label">JUMLAH TRANSAKSI</div><div class="summary-value">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</div></td>
                <td><div class="summary-label">PENDAPATAN</div><div class="summary-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div></td>
                <td><div class="summary-label">TOTAL DENDA</div><div class="summary-value">Rp {{ number_format($totalDenda, 2, ',', '.') }}</div></td>
            </tr>
        </table>
    </div>
    <table class="report">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal Sewa</th>
                <th>Penyewa</th>
                <th>Alat Camping</th>
                <th>Jumlah</th>
                <th>Total Biaya</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $i => $trx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($trx->tanggal_sewa)->format('d M Y') }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>{{ $trx->alat->nama_alat ?? '-' }}</td>
                    <td class="number">{{ $trx->jumlah }}</td>
                    <td class="number">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    <td class="number">Rp {{ number_format($trx->denda, 2, ',', '.') }}</td>
                    <td class="status">{{ $trx->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada transaksi untuk bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <p class="footer">Dokumen ini berisi ringkasan transaksi berdasarkan tanggal mulai sewa.</p>
</body>
</html>
