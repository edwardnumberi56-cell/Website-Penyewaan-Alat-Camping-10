<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Penyewaan #{{ $transaksi->id }} - CampRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 680px;">
    <div class="d-flex justify-content-between mb-3 no-print">
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">← Kembali</a>
        <button onclick="window.print()" class="btn btn-success btn-sm">Cetak / Simpan PDF</button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
                <div>
                    <h4 class="fw-bold text-success mb-0">CampRent Outdoor</h4>
                    <small class="text-muted">Bukti Penyewaan Alat Camping</small>
                </div>
                <div class="text-end">
                    <div class="fw-bold">INVOICE #INV-{{ str_pad($transaksi->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <small class="text-muted">Tanggal: {{ $transaksi->created_at->format('d M Y') }}</small>
                </div>
            </div>

            <div class="row mb-4 small">
                <div class="col-6">
                    <div class="text-muted">Data Penyewa:</div>
                    <div class="fw-bold">{{ $transaksi->user->name }}</div>
                    <div>{{ $transaksi->user->email }}</div>
                    <div>{{ $transaksi->user->no_hp ?? '-' }}</div>
                </div>
                <div class="col-6 text-end">
                    <div class="text-muted">Status Transaksi:</div>
                    <span class="badge bg-dark">{{ $transaksi->status }}</span>
                </div>
            </div>

            <table class="table table-bordered small">
                <thead class="table-light">
                    <tr>
                        <th>Nama Alat</th>
                        <th>Periode Sewa</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga/Hari</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $transaksi->alat->nama_alat }}</td>
                        <td>{{ $transaksi->tanggal_sewa }} s/d {{ $transaksi->tanggal_kembali }}</td>
                        <td class="text-center">{{ $transaksi->jumlah }} unit</td>
                        <td class="text-end">Rp {{ number_format($transaksi->alat->harga_per_hari, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="row justify-content-end">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless small mb-0">
                        <tr>
                            <td>Subtotal Sewa</td>
                            <td class="text-end">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Denda Keterlambatan</td>
                            <td class="text-end">Rp {{ number_format($transaksi->denda, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Biaya Kerusakan</td>
                            <td class="text-end">Rp {{ number_format((float) $transaksi->biaya_kerusakan, 2, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top fw-bold fs-6">
                            <td>Total Akhir</td>
                            <td class="text-end text-success">Rp {{ number_format((float) $transaksi->total_biaya, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Sudah Dibayar</td>
                            <td class="text-end">Rp {{ number_format((float) $transaksi->jumlah_dibayar, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Sisa Tagihan</td>
                            <td class="text-end">Rp {{ number_format((float) $transaksi->sisa_tagihan, 2, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>
            <p class="small text-muted mb-0 text-center">Harap tunjukkan nota ini beserta identitas (KTP/KTM) saat pengambilan alat di basecamp.</p>
        </div>
    </div>
</div>
</body>
</html>