<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Sewa {{ $bulanLabel }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p { margin: 4px 0; }
        .summary { margin: 16px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #777; padding: 6px; text-align: left; }
        th { background: #e8f3eb; }
        .number { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Penyewaan Alat Camping</h1>
    <p>Periode: {{ $bulanLabel }}</p>
    <div class="summary">
        <strong>Jumlah transaksi:</strong> {{ $jumlahTransaksi }} &nbsp; | &nbsp;
        <strong>Pendapatan:</strong> Rp {{ number_format($totalPendapatan, 0, ',', '.') }} &nbsp; | &nbsp;
        <strong>Total denda:</strong> Rp {{ number_format($totalDenda, 0, ',', '.') }}
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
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
                    <td>{{ $trx->tanggal_sewa }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>{{ $trx->alat->nama_alat ?? '-' }}</td>
                    <td class="number">{{ $trx->jumlah }}</td>
                    <td class="number">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    <td class="number">Rp {{ number_format($trx->denda, 0, ',', '.') }}</td>
                    <td>{{ $trx->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada transaksi untuk bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
