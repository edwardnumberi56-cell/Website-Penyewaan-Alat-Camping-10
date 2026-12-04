<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Laporan Sewa {{ $bulanLabel }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; font-size: 10pt; }
        .brand { color: #14532d; font-size: 9pt; font-weight: bold; letter-spacing: 1pt; }
        h1 { color: #14532d; font-size: 20pt; margin-bottom: 4pt; }
        .period { color: #64748b; }
        .summary { width: 100%; margin: 16pt 0; border-collapse: separate; border-spacing: 6pt 0; }
        .summary td { width: 33.3%; padding: 10pt; border: 1px solid #dce8df; background: #f7fbf8; }
        .summary-label { color: #64748b; font-size: 8pt; }
        .summary-value { color: #14532d; font-size: 12pt; font-weight: bold; margin-top: 4pt; }
        table.report { width: 100%; border-collapse: collapse; }
        .report th, .report td { border: 1px solid #d8e1da; padding: 6pt; text-align: left; }
        .report th { background-color: #14532d; color: #fff; }
        .report tr:nth-child(even) td { background: #f8fafc; }
        .number { text-align: right !important; }
        .status { color: #14532d; font-weight: bold; }
        .footer { color: #64748b; font-size: 8pt; margin-top: 12pt; }
    </style>
</head>
<body>
    <div class="brand">CAMPRENT · LAPORAN ADMINISTRASI</div>
    <h1>Laporan Penyewaan Alat Camping</h1>
    <p class="period">Periode laporan: {{ $bulanLabel }}</p>
    <table class="summary">
        <tr>
            <td><div class="summary-label">JUMLAH TRANSAKSI</div><div class="summary-value">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">PENDAPATAN</div><div class="summary-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">TOTAL DENDA</div><div class="summary-value">Rp {{ number_format($totalDenda, 2, ',', '.') }}</div></td>
        </tr>
    </table>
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
