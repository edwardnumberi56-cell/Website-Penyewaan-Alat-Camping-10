@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Laporan Bulanan</h3>
        <p class="text-muted mb-0">Rekap transaksi berdasarkan tanggal mulai sewa.</p>
    </div>
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="d-flex align-items-end gap-2">
        <div>
            <label for="bulan" class="form-label mb-1">Bulan laporan</label>
            <input id="bulan" type="month" name="bulan" value="{{ $bulan }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Tampilkan</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Jumlah Transaksi</div>
                <h4 class="fw-bold mt-1 mb-0">{{ $jumlahTransaksi }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Pendapatan (Sedang Disewa &amp; Selesai)</div>
                <h4 class="fw-bold text-success mt-1 mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Denda</div>
                <h4 class="fw-bold text-danger mt-1 mb-0">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h5 class="fw-bold mb-0">Transaksi {{ $bulanLabel }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.laporan.pdf', ['bulan' => $bulan]) }}" class="btn btn-danger btn-sm">Unduh PDF</a>
        <a href="{{ route('admin.laporan.word', ['bulan' => $bulan]) }}" class="btn btn-primary btn-sm">Unduh Word</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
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
                        <td><span class="badge bg-secondary">{{ $trx->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi untuk bulan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
