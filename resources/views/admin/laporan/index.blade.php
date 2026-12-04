@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
@php
    $routePrefix = auth()->user()->role === 'petugas' ? 'petugas.laporan.' : 'admin.laporan.';
@endphp
<section class="report-page">
    <header class="report-header">
        <div class="report-header__intro">
            <span class="report-eyebrow">Analitik CampRent</span>
            <h1>Laporan Bulanan</h1>
            <p>Rekap transaksi berdasarkan tanggal mulai sewa.</p>
        </div>
        <form method="GET" action="{{ route($routePrefix.'index') }}" class="report-month-filter">
            <label for="bulan">Bulan Laporan</label>
            <div class="report-month-filter__controls">
                <span aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="5" width="17" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M7.5 3v4m9-4v4M3.5 9.5h17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <input id="bulan" type="month" name="bulan" value="{{ $bulan }}" class="form-control" required>
                <button type="submit" class="btn btn-success">Tampilkan</button>
            </div>
        </form>
    </header>

    <div class="report-stats">
        <article class="report-stat report-stat--transactions">
            <span class="report-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M7 3.75h7l4 4V20a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5.75a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 4v4h4M8 12h8M8 15.5h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </span>
            <span class="report-stat__label">Jumlah Transaksi</span>
            <strong>{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong>
            <small>Transaksi pada periode terpilih</small>
        </article>
        <article class="report-stat report-stat--income">
            <span class="report-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.8"/><path d="M3 9h18M7 14h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="17" cy="14" r="1.5" fill="currentColor"/></svg>
            </span>
            <span class="report-stat__label">Pendapatan</span>
            <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
            <small>Sedang disewa dan selesai</small>
        </article>
        <article class="report-stat report-stat--penalties">
            <span class="report-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 2.8 19h18.4L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4.5m0 2.5v.1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </span>
            <span class="report-stat__label">Total Denda</span>
            <strong>Rp {{ number_format($totalDenda, 2, ',', '.') }}</strong>
            <small>Akumulasi denda transaksi</small>
        </article>
    </div>

    <section class="report-panel">
        <div class="report-table-heading">
            <div>
                <span class="report-eyebrow">Periode {{ $bulanLabel }}</span>
                <h2>Transaksi {{ $bulanLabel }}</h2>
                <p>{{ number_format($jumlahTransaksi, 0, ',', '.') }} transaksi tercatat</p>
            </div>
            <div class="report-export-actions">
                <a href="{{ route($routePrefix.'pdf', ['bulan' => $bulan]) }}" class="report-export report-export--pdf">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3.75h8l4 4V20a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V5.75a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 4v4h4M7.5 15h2a1.5 1.5 0 0 0 0-3h-2v5m5-5v5h1.2a2.5 2.5 0 0 0 0-5H12.5Zm5 5v-5H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Unduh PDF
                </a>
                <a href="{{ route($routePrefix.'word', ['bulan' => $bulan]) }}" class="report-export report-export--word">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3.75h8l4 4V20a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V5.75a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 4v4h4M7 12l1.2 5 1.5-3.5 1.4 3.5 1.3-5m1.7 5 1.3-5H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Unduh Word
                </a>
            </div>
        </div>
        <div class="report-table-scroll">
            <table class="table report-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Tanggal Sewa</th>
                        <th scope="col">Penyewa</th>
                        <th scope="col">Alat Camping</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Total Biaya</th>
                        <th scope="col">Denda</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                        @php
                            $reportStatusClass = [
                                'Selesai' => 'success',
                                'Sedang Disewa' => 'primary',
                                'Menunggu Pembayaran' => 'warning',
                                'Menunggu Verifikasi' => 'warning',
                                'Dibatalkan' => 'danger',
                            ][$trx->status] ?? 'secondary';
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($trx->tanggal_sewa)->format('d M Y') }}</td>
                            <td class="report-cell-primary">{{ $trx->user->name ?? '-' }}</td>
                            <td>{{ $trx->alat->nama_alat ?? '-' }}</td>
                            <td>{{ $trx->jumlah }} unit</td>
                            <td class="report-money">Rp {{ number_format((float) $trx->total_harga, 0, ',', '.') }}</td>
                            <td class="report-penalty">Rp {{ number_format((float) $trx->denda, 2, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ $reportStatusClass }}">{{ $trx->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="report-empty">Tidak ada transaksi untuk bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>
@endsection
