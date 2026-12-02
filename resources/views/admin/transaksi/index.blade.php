@extends('layouts.app')

@section('title', 'Kelola Transaksi Penyewaan')

@section('content')
<h3 class="fw-bold mb-3">Kelola Transaksi Penyewaan</h3>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Penyewa</th>
                    <th>Alat Camping</th>
                    <th>Periode Sewa</th>
                    <th>Jumlah</th>
                    <th>Total Biaya</th>
                    <th>Bukti Bayar</th>
                    <th>Status Saat Ini</th>
                    <th width="290">Update Status &amp; Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $trx)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $trx->user->name ?? '-' }}</div>
                            <div class="small text-muted">{{ $trx->user->no_hp ?? '' }}</div>
                        </td>
                        <td>{{ $trx->alat->nama_alat ?? '-' }}</td>
                        <td class="small">{{ $trx->tanggal_sewa }} s/d {{ $trx->tanggal_kembali }}</td>
                        <td>{{ $trx->jumlah }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if($trx->bukti_bayar)
                                @php
                                    $buktiUrl = \Illuminate\Support\Str::startsWith($trx->bukti_bayar, ['http://', 'https://'])
                                        ? $trx->bukti_bayar
                                        : asset('storage/' . ltrim($trx->bukti_bayar, '/'));
                                @endphp
                                <a href="{{ $buktiUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat Bukti</a>
                            @else
                                <span class="text-muted small">Belum upload</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $trx->status }}</span>
                            @if($trx->denda > 0)
                                <div class="small text-danger mt-1">Denda: Rp {{ number_format($trx->denda, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.transaksi.status', $trx) }}" class="row g-1">
                                @csrf
                                @method('PATCH')
                                <div class="col-12">
                                    <select name="status" class="form-select form-select-sm" required>
                                        @foreach(['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Sedang Disewa', 'Selesai', 'Dibatalkan'] as $st)
                                            <option value="{{ $st }}" @selected($trx->status === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-7">
                                    <input type="number" name="denda" value="{{ $trx->denda }}" min="0" step="1000"
                                           class="form-control form-control-sm" placeholder="Denda (Rp)">
                                </div>
                                <div class="col-5 d-grid">
                                    <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection