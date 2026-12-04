<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Laporan Sewa {{ $bulanLabel }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { font-size: 18pt; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #777; padding: 6px; text-align: left; }
        th { background-color: #e8f3eb; }
    </style>
</head>
<body>
    <h1>Laporan Penyewaan Alat Camping</h1>
    <p>Periode: {{ $bulanLabel }}</p>
    <p>
        Jumlah transaksi: {{ $jumlahTransaksi }} |
        Pendapatan: Rp {{ number_format($totalPendapatan, 0, ',', '.') }} |
        Total denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}
    </p>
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
                    <td>{{ $trx->jumlah }}</td>
                    <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->denda, 0, ',', '.') }}</td>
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
