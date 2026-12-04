@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Admin</h3>
        <p class="text-muted small mb-0">Ringkasan operasional penyewaan alat camping</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.alat.create') }}" class="btn btn-success btn-sm">+ Tambah Alat</a>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-success btn-sm">Lihat Semua Transaksi</a>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-primary btn-sm">Laporan Bulanan</a>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark btn-sm">Kelola Role</a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Pendapatan</div>
                <h4 class="fw-bold text-success mt-1 mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-warning border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Perlu Verifikasi Bayar</div>
                <h4 class="fw-bold text-warning mt-1 mb-0">{{ $perluVerifikasi }} Transaksi</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-primary border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Sedang Disewa</div>
                <h4 class="fw-bold text-primary mt-1 mb-0">{{ $sedangDisewa }} Transaksi</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-dark border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Jenis Alat / Total Unit</div>
                <h4 class="fw-bold mt-1 mb-0">{{ $totalAlat }} Jenis <span class="fs-6 fw-normal text-muted">({{ $totalStok }} unit)</span></h4>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">5 Transaksi Terbaru</div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Penyewa</th>
                    <th>Alat</th>
                    <th>Jadwal Sewa</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $trx)
                    <tr>
                        <td>{{ $trx->user->name ?? '-' }}</td>
                        <td>{{ $trx->alat->nama_alat ?? '-' }} ({{ $trx->jumlah }}x)</td>
                        <td class="small">{{ $trx->tanggal_sewa }} s/d {{ $trx->tanggal_kembali }}</td>
                        <td class="fw-semibold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $trx->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection