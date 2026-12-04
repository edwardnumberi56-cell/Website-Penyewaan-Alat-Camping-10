@extends('layouts.app')

@section('title', 'Katalog Alat Camping')

@section('content')
<div class="catalog-page">
    <section class="catalog-hero" aria-labelledby="catalog-hero-title">
        <div class="catalog-hero__content">
            <p class="catalog-hero__eyebrow">
                <span class="catalog-hero__eyebrow-mark" aria-hidden="true"></span>
                Rental perlengkapan camping & outdoor
            </p>
            <h1 id="catalog-hero-title">Sewa Alat Camping &amp; Outdoor</h1>
            <p class="catalog-hero__description">
                Petualangan lebih seru dengan perlengkapan terbaik kami!
            </p>
            <a href="#katalog" class="btn btn-success catalog-hero__action">
                Jelajahi Katalog
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

            <div class="catalog-hero__benefits" aria-label="Keunggulan CampRent">
                <div class="catalog-hero__benefit">
                    <span class="catalog-hero__check" aria-hidden="true">✓</span>
                    <span>Peralatan Berkualitas</span>
                </div>
                <div class="catalog-hero__benefit">
                    <span class="catalog-hero__check" aria-hidden="true">✓</span>
                    <span>Proses Sewa Mudah &amp; Cepat</span>
                </div>
                <div class="catalog-hero__benefit">
                    <span class="catalog-hero__check" aria-hidden="true">✓</span>
                    <span>Layanan Profesional</span>
                </div>
            </div>
        </div>
        <div class="catalog-hero__decoration" aria-hidden="true">
            <svg viewBox="0 0 420 300" fill="none">
                <path d="m22 267 126-190 76 112 55-78 119 156H22Z" stroke="currentColor" stroke-width="2"/>
                <path d="m87 267 91-137 89 137M226 267l54-78 59 78M15 279h395" stroke="currentColor" stroke-width="2"/>
                <path d="m136 267 12-21 13 21m117 0 7-13 8 13" stroke="currentColor" stroke-width="2"/>
            </svg>
        </div>
    </section>

    <section class="catalog-filter-panel" aria-labelledby="catalog-filter-title">
        <div class="catalog-filter-panel__heading">
            <div>
                <span class="catalog-section-eyebrow">Temukan perlengkapanmu</span>
                <h2 id="catalog-filter-title">Mulai petualangan dari sini</h2>
            </div>
            <span class="catalog-item-count">{{ $alats->count() }} alat tersedia</span>
        </div>

        <form method="GET" action="{{ route('katalog.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-lg-5">
                <label for="catalog-search" class="form-label">Cari nama alat</label>
                <div class="catalog-input-wrap">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <input id="catalog-search" type="search" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Contoh: tenda, carrier, sleeping bag">
                </div>
            </div>
            <div class="col-12 col-md-7 col-lg-4">
                <label for="catalog-category" class="form-label">Kategori</label>
                <select id="catalog-category" name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach([
                        'Tenda & Shelter',
                        'Carrier / Ransel',
                        'Sleeping Gear',
                        'Alat Masak & Hidrasi',
                        'Penerangan',
                        'Perlengkapan Pendakian',
                        'Paket Camping',
                        'Tenda',
                        'Tas & Carrier',
                        'Alat Masak',
                    ] as $kat)
                        <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-5 col-lg-3">
                <button type="submit" class="btn btn-success catalog-filter-button w-100">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 6h16M7 12h10m-7 6h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    Filter Alat
                </button>
            </div>
        </form>
    </section>

    <section class="catalog-products" id="katalog" aria-labelledby="catalog-products-title">
        <div class="catalog-section-heading">
            <div>
                <span class="catalog-section-eyebrow">Siap menemani perjalananmu</span>
                <h2 id="catalog-products-title">Perlengkapan Pilihan</h2>
            </div>
            <span class="catalog-section-heading__count">{{ $alats->count() }} produk</span>
        </div>

        <div class="row g-4">
            @forelse($alats as $alat)
                @php
                    $gambarUrl = $alat->gambar
                        ? (\Illuminate\Support\Str::startsWith($alat->gambar, ['http://', 'https://'])
                            ? $alat->gambar
                            : asset('storage/' . $alat->gambar))
                        : 'https://placehold.co/600x400?text=Alat+Camping';
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="catalog-product-card">
                        <a href="{{ route('katalog.show', $alat) }}" class="catalog-product-card__image-link"
                           aria-label="Lihat detail {{ $alat->nama_alat }}">
                            <div class="catalog-product-card__image-wrap">
                                <img src="{{ $gambarUrl }}" alt="{{ $alat->nama_alat }}"
                                     class="catalog-product-card__image" loading="lazy" decoding="async">
                                <span class="catalog-product-card__category">{{ $alat->kategori }}</span>
                            </div>
                        </a>
                        <div class="catalog-product-card__body">
                            <h3 class="catalog-product-card__title">{!! $alat->nama_alat !!}</h3>
                            <p class="catalog-product-card__description">
                                {{ \Illuminate\Support\Str::limit($alat->deskripsi, 90) }}
                            </p>
                            <div class="catalog-product-card__details">
                                <div>
                                    <span class="catalog-product-card__price">
                                        Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}
                                    </span>
                                    <span class="catalog-product-card__period">/ hari</span>
                                </div>
                                @if($alat->stok >= 10)
                                    <span class="catalog-stock catalog-stock--many">Stok banyak</span>
                                @elseif($alat->stok > 0)
                                    <span class="catalog-stock">Stok: {{ $alat->stok }} unit</span>
                                @else
                                    <span class="catalog-stock catalog-stock--empty">Stok habis</span>
                                @endif
                            </div>
                            <a href="{{ route('katalog.show', $alat) }}" class="btn btn-outline-success catalog-product-card__button">
                                Detail &amp; Sewa
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="catalog-empty-state">
                        <span class="catalog-empty-state__icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <circle cx="21" cy="21" r="12" stroke="currentColor" stroke-width="2.5"/>
                                <path d="m30 30 10 10M15 21h12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <h3>Belum ada alat yang cocok</h3>
                        <p>Coba ubah kata pencarian atau pilih kategori lain.</p>
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-success">Lihat Semua Alat</a>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
