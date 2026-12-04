@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@php
    $dashboardRoutePrefix = auth()->user()->role === 'petugas' ? 'petugas.' : 'admin.';
@endphp

<div class="admin-dashboard">
    <header class="admin-dashboard__header">
        <div class="admin-dashboard__intro">
            <span class="admin-dashboard__eyebrow">Ruang Operasional</span>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan operasional penyewaan alat camping</p>
        </div>

        <nav class="admin-dashboard__actions" aria-label="Aksi dashboard">
            <a href="{{ route($dashboardRoutePrefix . 'alat.create') }}" class="btn btn-success dashboard-action dashboard-action--primary">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Tambah Alat</span>
            </a>
            <a href="{{ route($dashboardRoutePrefix . 'transaksi.index') }}" class="btn btn-outline-success dashboard-action">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 5h16v14H4zM8 9h8M8 13h8M8 17h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Lihat Semua Transaksi</span>
            </a>
            <a href="{{ route($dashboardRoutePrefix . 'laporan.index') }}" class="btn btn-outline-success dashboard-action">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 3h8l4 4v14H6zM14 3v5h5M9 13h6M9 17h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Laporan Bulanan</span>
            </a>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success dashboard-action">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-5A4.5 4.5 0 0 0 2 18.5V20M9 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM16 3.2a4 4 0 0 1 0 7.6M17 14h1.5a3.5 3.5 0 0 1 3.5 3.5V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                    <span>Kelola Role</span>
                </a>
            @endif
        </nav>
    </header>

    <section class="admin-dashboard__stats" aria-label="Ringkasan statistik">
        <div class="row g-3 g-xl-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="dashboard-stat-card dashboard-stat-card--revenue">
                    <div class="dashboard-stat-card__top">
                        <span class="dashboard-stat-card__label">Total Pendapatan</span>
                        <span class="dashboard-stat-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M3 7.5h15a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3v-10Z" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M3 8V6a3 3 0 0 1 3-3h12M16 14h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                <circle cx="16" cy="14" r="1" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>
                    <p class="dashboard-stat-card__value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    <p class="dashboard-stat-card__caption">Akumulasi transaksi berjalan dan selesai</p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <article class="dashboard-stat-card dashboard-stat-card--verification">
                    <div class="dashboard-stat-card__top">
                        <span class="dashboard-stat-card__label">Perlu Verifikasi Bayar</span>
                        <span class="dashboard-stat-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <p class="dashboard-stat-card__value">{{ $perluVerifikasi }} <span>Transaksi</span></p>
                    <p class="dashboard-stat-card__caption">Menunggu pemeriksaan pembayaran</p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <article class="dashboard-stat-card dashboard-stat-card--rented">
                    <div class="dashboard-stat-card__top">
                        <span class="dashboard-stat-card__label">Sedang Disewa</span>
                        <span class="dashboard-stat-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2.5" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </div>
                    <p class="dashboard-stat-card__value">{{ $sedangDisewa }} <span>Transaksi</span></p>
                    <p class="dashboard-stat-card__caption">Transaksi yang sedang berlangsung</p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <article class="dashboard-stat-card dashboard-stat-card--inventory">
                    <div class="dashboard-stat-card__top">
                        <span class="dashboard-stat-card__label">Jenis Alat / Total Unit</span>
                        <span class="dashboard-stat-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="m3 20 9-16 9 16H3Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="m8 20 4-7 4 7M12 13V4M3 20h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <p class="dashboard-stat-card__value">{{ $totalAlat }} <span>Jenis Alat</span></p>
                    <p class="dashboard-stat-card__caption">{{ number_format($totalStok) }} unit total dalam inventaris</p>
                </article>
            </div>
        </div>
    </section>

    <section class="dashboard-transactions" aria-labelledby="latest-transactions-title">
        <div class="dashboard-transactions__heading">
            <div>
                <span class="admin-dashboard__eyebrow">Aktivitas terbaru</span>
                <h2 id="latest-transactions-title">5 Transaksi Terbaru</h2>
                <p>Periksa status dan jadwal penyewaan terkini.</p>
            </div>
            <a href="{{ route($dashboardRoutePrefix . 'transaksi.index') }}" class="dashboard-transactions__link">
                Lihat semua transaksi
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>

        <div class="dashboard-transactions__card">
            <div class="dashboard-table-scroll">
                <table class="table dashboard-transactions__table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Penyewa</th>
                            <th scope="col">Alat</th>
                            <th scope="col">Jadwal Sewa</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $trx)
                            @php
                                $statusClass = match ($trx->status) {
                                    'Menunggu Pembayaran' => 'pending',
                                    'Menunggu Verifikasi' => 'verification',
                                    'Sedang Disewa' => 'rented',
                                    'Selesai' => 'completed',
                                    'Ditolak', 'Dibatalkan' => 'cancelled',
                                    default => 'other',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <span class="dashboard-table__primary">{{ $trx->user->name ?? '-' }}</span>
                                    <span class="dashboard-table__secondary">Penyewa</span>
                                </td>
                                <td>
                                    <span class="dashboard-table__primary">{{ $trx->alat->nama_alat ?? '-' }}</span>
                                    <span class="dashboard-table__secondary">{{ $trx->jumlah }} unit</span>
                                </td>
                                <td>
                                    <span class="dashboard-table__primary">{{ $trx->tanggal_sewa }} s/d</span>
                                    <span class="dashboard-table__secondary">{{ $trx->tanggal_kembali }}</span>
                                </td>
                                <td class="dashboard-table__amount">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="dashboard-status dashboard-status--{{ $statusClass }}">
                                        <span class="dashboard-status__dot" aria-hidden="true"></span>
                                        {{ $trx->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="dashboard-table__empty">
                                        <span class="dashboard-table__empty-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span>Belum ada transaksi untuk ditampilkan.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="dashboard-transactions__footer">
                Menampilkan {{ $transaksiTerbaru->count() }} transaksi terbaru
            </div>
        </div>
    </section>
</div>
@endsection
