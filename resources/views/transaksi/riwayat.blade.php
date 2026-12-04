@extends('layouts.app')

@section('title', 'Riwayat Penyewaan')

@section('content')
<h3 class="fw-bold mb-3">Riwayat Penyewaan Saya</h3>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Pembayaran Saya</div>
                <h4 class="fw-bold text-success mt-1 mb-0">Rp {{ number_format((float) $totalUangMasuk, 2, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-warning border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Sisa Tagihan Saya</div>
                <h4 class="fw-bold text-warning mt-1 mb-0">Rp {{ number_format((float) $totalPiutang, 2, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Alat Camping</th>
                    <th>Tanggal Sewa</th>
                    <th>Jumlah</th>
                    <th>Total Biaya</th>
                    <th>Denda</th>
                    <th>Status Bayar</th>
                    <th>Metode Pembayaran</th>
                    <th>Sisa Tagihan</th>
                    <th>Status</th>
                    <th>Detail, Bukti Bayar &amp; Nota</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $trx)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $trx->alat->nama_alat ?? '-' }}</td>
                        <td class="small">{{ $trx->tanggal_sewa }} s/d {{ $trx->tanggal_kembali }}</td>
                        <td>{{ $trx->jumlah }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($trx->denda, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusBayarClass = [
                                    'belum_bayar' => 'danger',
                                    'menunggu_verifikasi' => 'info',
                                    'dp' => 'warning',
                                    'lunas' => 'success',
                                ][$trx->status_pembayaran] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusBayarClass }}">{{ str_replace('_', ' ', $trx->status_pembayaran) }}</span>
                        </td>
                        <td>{{ $trx->metode_pembayaran ? ucwords(str_replace('_', ' ', $trx->metode_pembayaran)) : '—' }}</td>
                        <td class="fw-semibold">Rp {{ number_format((float) $trx->sisa_tagihan, 2, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $trx->status }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 mb-1">
                                <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-sm btn-outline-success">Detail Pembayaran</a>
                                <a href="{{ route('transaksi.nota', $trx) }}" class="btn btn-sm btn-outline-dark">Nota</a>
                                @if($trx->bukti_pembayaran)
                                    <a href="{{ route('transaksi.payment-proof', $trx) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat Bukti</a>
                                @elseif($trx->bukti_bayar)
                                    @php
                                        $buktiUrl = \Illuminate\Support\Str::startsWith($trx->bukti_bayar, ['http://', 'https://'])
                                            ? $trx->bukti_bayar
                                            : asset('storage/' . ltrim($trx->bukti_bayar, '/'));
                                    @endphp
                                    <a href="{{ $buktiUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat Bukti</a>
                                @endif
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">Belum ada transaksi penyewaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection