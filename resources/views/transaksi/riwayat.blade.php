@extends('layouts.app')

@section('title', 'Riwayat Penyewaan')

@section('content')
<h3 class="fw-bold mb-3">Riwayat Penyewaan Saya</h3>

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
                    <th>Status</th>
                    <th>Bukti Bayar &amp; Nota</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $trx)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $trx->alatCamping->nama_alat ?? '-' }}</td>
                        <td class="small">{{ $trx->tanggal_sewa }} s/d {{ $trx->tanggal_kembali }}</td>
                        <td>{{ $trx->jumlah }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($trx->denda, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $trx->status }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 mb-1">
                                <a href="{{ route('transaksi.nota', $trx) }}" class="btn btn-sm btn-outline-dark">Nota</a>
                                @if($trx->bukti_bayar)
                                    @php
                                        $buktiUrl = \Illuminate\Support\Str::startsWith($trx->bukti_bayar, ['http://', 'https://'])
                                            ? $trx->bukti_bayar
                                            : asset('storage/' . ltrim($trx->bukti_bayar, '/'));
                                    @endphp
                                    <a href="{{ $buktiUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat Bukti</a>
                                @endif
                            </div>

                            @if($trx->status === 'Menunggu Pembayaran')
                                <form method="POST" action="{{ route('transaksi.bayar', $trx) }}" enctype="multipart/form-data" class="d-flex gap-1">
                                    @csrf
                                    <input type="file" name="bukti_bayar" accept="image/*" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-sm btn-success">Upload</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi penyewaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection