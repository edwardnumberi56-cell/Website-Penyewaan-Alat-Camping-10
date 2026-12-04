@extends('layouts.app')

@section('title', 'Kelola Transaksi Penyewaan')

@section('content')
<h3 class="fw-bold mb-3">Kelola Transaksi Penyewaan</h3>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Uang Masuk</div>
                <h4 class="fw-bold text-success mt-1 mb-0">Rp {{ number_format((float) $totalUangMasuk, 2, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-warning border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Piutang</div>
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
                    <th>Penyewa</th>
                    <th>Alat Camping</th>
                    <th>Periode Sewa</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Status Bayar</th>
                    <th>Metode Pembayaran</th>
                    <th>Sudah Dibayar</th>
                    <th>Sisa Tagihan</th>
                    <th>Nominal Diajukan</th>
                    <th>Bukti Bayar</th>
                    <th>Status Saat Ini</th>
                    <th>Update Status, Denda &amp; Kerusakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $trx)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $trx->user->name ?? '-' }}</div>
                            <div class="small text-muted">{{ $trx->user->no_hp ?? '' }}</div>
                            <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-sm btn-outline-primary mt-1">Detail / Pembayaran</a>
                        </td>
                        <td>{{ $trx->alat->nama_alat ?? '-' }}</td>
                        <td class="small">{{ $trx->tanggal_sewa }} s/d {{ $trx->tanggal_kembali }}</td>
                        <td>{{ $trx->jumlah }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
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
                        <td>Rp {{ number_format((float) $trx->jumlah_dibayar, 2, ',', '.') }}</td>
                        <td class="fw-semibold">Rp {{ number_format((float) $trx->sisa_tagihan, 2, ',', '.') }}</td>
                        <td>Rp {{ number_format((float) $trx->nominal_diajukan, 2, ',', '.') }}</td>
                        <td>
                            @if($trx->bukti_pembayaran)
                                <a href="{{ route('transaksi.payment-proof', $trx) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat Bukti</a>
                            @elseif($trx->bukti_bayar)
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
                            @php($routePrefix = auth()->user()->role === 'petugas' ? 'petugas' : 'admin')
                            <form method="POST" action="{{ route($routePrefix . '.transaksi.status', $trx) }}" class="row g-1">
                                @csrf
                                @method('PATCH')
                                <div class="col-12">
                                    <select name="status" class="form-select form-select-sm" required>
                                        @foreach(['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Sedang Disewa', 'Selesai', 'Dibatalkan'] as $st)
                                            <option value="{{ $st }}" @selected($trx->status === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <input type="number" name="denda" value="{{ $trx->denda }}" min="0" step="1000"
                                           class="form-control form-control-sm" placeholder="Denda (Rp)">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="biaya_kerusakan" value="{{ $trx->biaya_kerusakan }}" min="0" step="0.01"
                                           class="form-control form-control-sm" placeholder="Kerusakan (Rp)">
                                </div>
                                <div class="col-12 d-grid">
                                    <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="text-center text-muted py-4">Belum ada data transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection