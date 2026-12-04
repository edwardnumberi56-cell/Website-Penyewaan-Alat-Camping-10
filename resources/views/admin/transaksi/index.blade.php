@extends('layouts.app')

@section('title', 'Kelola Transaksi Penyewaan')

@section('content')
@php
    $routePrefix = auth()->user()->role === 'petugas' ? 'petugas' : 'admin';
    $transactionStatusClasses = [
        'Menunggu Pembayaran' => 'warning',
        'Menunggu Verifikasi' => 'info',
        'Sedang Disewa' => 'primary',
        'Selesai' => 'success',
        'Dibatalkan' => 'danger',
    ];
    $paymentStatusLabels = [
        'belum_bayar' => 'Belum Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'dp' => 'DP',
        'lunas' => 'Lunas',
    ];
    $paymentStatusClasses = [
        'belum_bayar' => 'danger',
        'menunggu_verifikasi' => 'warning',
        'dp' => 'warning',
        'lunas' => 'success',
    ];
    $paymentMethodLabels = [
        'transfer_bank' => 'Transfer Bank',
        'qris' => 'QRIS',
        'bayar_di_toko' => 'Bayar di Toko',
        'tunai' => 'Tunai',
    ];
@endphp
<section class="rental-page">
    <header class="rental-header">
        <div>
            <span class="rental-eyebrow">Operasional CampRent</span>
            <h1>Kelola Transaksi Penyewaan</h1>
            <p>Pantau pembayaran, piutang, dan status penyewaan alat camping.</p>
        </div>
        <span class="rental-header__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><path d="M7 3.75h7l4 4V20a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5.75a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 4v4h4M8 12h8M8 15.5h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </span>
    </header>

    <div class="rental-stats">
        <article class="rental-stat rental-stat--income">
            <span class="rental-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.8"/><path d="M3 9h18M7 14h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="17" cy="14" r="1.5" fill="currentColor"/></svg>
            </span>
            <span class="rental-stat__label">Total Uang Masuk</span>
            <strong>Rp {{ number_format((float) $totalUangMasuk, 2, ',', '.') }}</strong>
            <small>Akumulasi pembayaran yang telah diterima</small>
        </article>
        <article class="rental-stat rental-stat--receivable">
            <span class="rental-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span class="rental-stat__label">Total Piutang</span>
            <strong>Rp {{ number_format((float) $totalPiutang, 2, ',', '.') }}</strong>
            <small>Sisa tagihan dari seluruh transaksi</small>
        </article>
    </div>

    <section class="rental-panel">
        <form method="GET" action="{{ route($routePrefix.'.transaksi.index') }}" class="rental-filters">
            <div>
                <label for="filter-tenant">Nama penyewa</label>
                <input id="filter-tenant" type="search" name="penyewa" class="form-control" value="{{ $filters['penyewa'] ?? '' }}" placeholder="Cari penyewa">
            </div>
            <div>
                <label for="filter-gear">Nama alat</label>
                <input id="filter-gear" type="search" name="alat" class="form-control" value="{{ $filters['alat'] ?? '' }}" placeholder="Cari alat">
            </div>
            <div>
                <label for="filter-status">Status transaksi</label>
                <select id="filter-status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach($statusOptions as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter-payment">Status pembayaran</label>
                <select id="filter-payment" name="status_pembayaran" class="form-select">
                    <option value="">Semua pembayaran</option>
                    @foreach($paymentStatusOptions as $paymentStatus)
                        <option value="{{ $paymentStatus }}" @selected(($filters['status_pembayaran'] ?? '') === $paymentStatus)>
                            {{ $paymentStatusLabels[$paymentStatus] ?? ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter-from">Periode sewa dari</label>
                <input id="filter-from" type="date" name="dari" class="form-control" value="{{ $filters['dari'] ?? '' }}">
            </div>
            <div>
                <label for="filter-until">Sampai</label>
                <input id="filter-until" type="date" name="sampai" class="form-control" value="{{ $filters['sampai'] ?? '' }}">
            </div>
            <div class="rental-filters__actions">
                <button type="submit" class="btn btn-success">Terapkan Filter</button>
                <a href="{{ route($routePrefix.'.transaksi.index') }}" class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="rental-table-heading">
            <div>
                <h2>Daftar Transaksi</h2>
                <p>{{ $transaksis->total() }} transaksi ditemukan</p>
            </div>
        </div>
        <div class="rental-table-scroll">
            <table class="table rental-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Penyewa</th>
                        <th scope="col">Alat &amp; Jumlah</th>
                        <th scope="col">Periode Sewa</th>
                        <th scope="col">Rincian Biaya</th>
                        <th scope="col">Pembayaran</th>
                        <th scope="col">Bukti</th>
                        <th scope="col">Status &amp; Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                        @php
                            $proofUrl = null;
                            if ($trx->bukti_pembayaran) {
                                $proofUrl = route('transaksi.payment-proof', $trx);
                            } elseif ($trx->bukti_bayar) {
                                $proofUrl = \Illuminate\Support\Str::startsWith($trx->bukti_bayar, ['http://', 'https://'])
                                    ? $trx->bukti_bayar
                                    : asset('storage/'.ltrim($trx->bukti_bayar, '/'));
                            }
                            $statusClass = $transactionStatusClasses[$trx->status] ?? 'secondary';
                            $paymentClass = $paymentStatusClasses[$trx->status_pembayaran] ?? 'secondary';
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $transaksis->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="rental-cell-primary">{{ $trx->user->name ?? '-' }}</div>
                                <div class="rental-cell-secondary">{{ $trx->user->no_hp ?? 'Nomor telepon belum tersedia' }}</div>
                                <button type="button" class="btn btn-sm btn-outline-success rental-detail-button"
                                        data-bs-toggle="modal" data-bs-target="#paymentDetail{{ $trx->id }}">
                                    Detail Pembayaran
                                </button>
                            </td>
                            <td>
                                <div class="rental-cell-primary">{{ $trx->alat->nama_alat ?? '-' }}</div>
                                <span class="rental-quantity">{{ $trx->jumlah }} unit</span>
                            </td>
                            <td class="rental-period">
                                <span>{{ \Illuminate\Support\Carbon::parse($trx->tanggal_sewa)->format('d M Y') }}</span>
                                <small>s/d {{ \Illuminate\Support\Carbon::parse($trx->tanggal_kembali)->format('d M Y') }}</small>
                            </td>
                            <td>
                                <dl class="rental-cost-list">
                                    <div><dt>Subtotal</dt><dd>Rp {{ number_format((float) $trx->total_harga, 0, ',', '.') }}</dd></div>
                                    @if($trx->denda > 0)
                                        <div><dt>Denda</dt><dd class="text-danger">Rp {{ number_format((float) $trx->denda, 2, ',', '.') }}</dd></div>
                                    @endif
                                    @if((float) $trx->biaya_kerusakan > 0)
                                        <div><dt>Kerusakan</dt><dd>Rp {{ number_format((float) $trx->biaya_kerusakan, 2, ',', '.') }}</dd></div>
                                    @endif
                                    <div class="rental-cost-list__total"><dt>Total</dt><dd>Rp {{ number_format((float) $trx->total_biaya, 2, ',', '.') }}</dd></div>
                                </dl>
                            </td>
                            <td>
                                <div class="rental-cell-secondary mb-1">Status Bayar</div>
                                <span class="badge text-bg-{{ $paymentClass }}">{{ $paymentStatusLabels[$trx->status_pembayaran] ?? ucfirst(str_replace('_', ' ', $trx->status_pembayaran)) }}</span>
                                <div class="rental-cell-secondary mt-2">{{ $paymentMethodLabels[$trx->metode_pembayaran] ?? 'Metode belum dipilih' }}</div>
                                <div class="rental-payment-amount">Dibayar: Rp {{ number_format((float) $trx->jumlah_dibayar, 2, ',', '.') }}</div>
                                <div class="rental-payment-balance">Sisa: Rp {{ number_format((float) $trx->sisa_tagihan, 2, ',', '.') }}</div>
                                @if((float) $trx->nominal_diajukan > 0)
                                    <div class="rental-payment-pending">Menunggu: Rp {{ number_format((float) $trx->nominal_diajukan, 2, ',', '.') }}</div>
                                @endif
                            </td>
                            <td>
                                @if($proofUrl)
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#paymentProof{{ $trx->id }}">
                                        Lihat Bukti
                                    </button>
                                @else
                                    <span class="badge text-bg-light">Belum Ada</span>
                                @endif
                            </td>
                            <td class="rental-actions-cell">
                                <span class="badge text-bg-{{ $statusClass }} mb-2">{{ $trx->status }}</span>
                                <form method="POST" action="{{ route($routePrefix.'.transaksi.status', $trx) }}" class="rental-status-form">
                                    @csrf
                                    @method('PATCH')
                                    @php($allowedStatuses = ['Sedang Disewa', 'Selesai', 'Dibatalkan'])
                                    <label class="visually-hidden" for="status{{ $trx->id }}">Status transaksi</label>
                                    <select id="status{{ $trx->id }}" name="status" class="form-select form-select-sm" required>
                                        <option value="" disabled @selected(!in_array($trx->status, $allowedStatuses, true))>Pilih status</option>
                                        @foreach($allowedStatuses as $status)
                                            <option value="{{ $status }}" @selected($trx->status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <label class="visually-hidden" for="denda{{ $trx->id }}">Denda minimum Rp1.000</label>
                                    <input id="denda{{ $trx->id }}" type="number" name="denda" value="{{ $trx->denda > 0 ? $trx->denda : '' }}" min="1000" step="1"
                                           class="form-control form-control-sm" placeholder="Denda min. Rp1.000">
                                    <label class="visually-hidden" for="kerusakan{{ $trx->id }}">Biaya kerusakan</label>
                                    <input id="kerusakan{{ $trx->id }}" type="number" name="biaya_kerusakan" value="{{ $trx->biaya_kerusakan }}" min="0" step="0.01"
                                           class="form-control form-control-sm" placeholder="Biaya kerusakan (Rp)">
                                    <button type="submit" class="btn btn-sm btn-success">Simpan Perubahan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="rental-empty">Belum ada transaksi yang sesuai dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transaksis->hasPages())
            <div class="rental-pagination">{{ $transaksis->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
</section>

@include('admin.transaksi._modals', [
    'transaksis' => $transaksis,
    'paymentMethodLabels' => $paymentMethodLabels,
    'paymentStatusLabels' => $paymentStatusLabels,
])
@endsection
