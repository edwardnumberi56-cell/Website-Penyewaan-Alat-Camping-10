@extends('layouts.app')

@section('title', 'Kelola Alat Camping')

@section('content')
@php
    $routePrefix = auth()->user()->role === 'petugas' ? 'petugas.alat.' : 'admin.alat.';
@endphp
<section class="inventory-page">
    <header class="inventory-header">
        <div>
            <span class="inventory-eyebrow">Inventaris CampRent</span>
            <h1>Kelola Alat Camping</h1>
            <p>Kelola inventaris, harga, kategori, dan stok perlengkapan camping.</p>
        </div>
        <a href="{{ route($routePrefix.'create') }}" class="btn btn-success inventory-primary-action">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Tambah Alat
        </a>
    </header>

    <div class="inventory-stats">
        <article class="inventory-stat inventory-stat--forest">
            <span class="inventory-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m4.5 7.5 7.5 4 7.5-4M12 12v8.5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
            </span>
            <div class="inventory-stat__label">Total Jenis Alat</div>
            <div class="inventory-stat__value">{{ number_format($totalAlat, 0, ',', '.') }}</div>
            <div class="inventory-stat__caption">Jenis perlengkapan terdaftar</div>
        </article>
        <article class="inventory-stat inventory-stat--emerald">
            <span class="inventory-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 19V9m7 10V5m7 14v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M3 19.5h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </span>
            <div class="inventory-stat__label">Total Seluruh Stok</div>
            <div class="inventory-stat__value">{{ number_format($totalStok, 0, ',', '.') }} <small>unit</small></div>
            <div class="inventory-stat__caption">Jumlah unit di seluruh inventaris</div>
        </article>
        <article class="inventory-stat inventory-stat--lime">
            <span class="inventory-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M4 6.5h16M6.5 6.5v13h11v-13M9 10h6m-6 3.5h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 4.5h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </span>
            <div class="inventory-stat__label">Kategori Alat</div>
            <div class="inventory-stat__value">{{ number_format($totalKategori, 0, ',', '.') }}</div>
            <div class="inventory-stat__caption">Kategori unik dari data inventaris</div>
        </article>
        <article class="inventory-stat inventory-stat--warning">
            <span class="inventory-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 2.8 19h18.4L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4.5m0 2.5v.1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </span>
            <div class="inventory-stat__label">Stok Menipis</div>
            <div class="inventory-stat__value">{{ number_format($stokMenipis, 0, ',', '.') }}</div>
            <div class="inventory-stat__caption">Stok 1-{{ \App\Models\Alat::LOW_STOCK_THRESHOLD }} unit</div>
        </article>
    </div>

    <section class="inventory-panel">
        <form method="GET" action="{{ route($routePrefix.'index') }}" class="inventory-toolbar">
            <div class="inventory-toolbar__search">
                <label for="inventory-search">Cari nama alat</label>
                <div class="inventory-input-wrap">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <input id="inventory-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Contoh: tenda, carrier">
                </div>
            </div>
            <div>
                <label for="inventory-category">Kategori</label>
                <select id="inventory-category" name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['kategori'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="inventory-stock">Ketersediaan stok</label>
                <select id="inventory-stock" name="stok" class="form-select">
                    <option value="">Semua stok</option>
                    <option value="tersedia" @selected(($filters['stok'] ?? '') === 'tersedia')>Tersedia</option>
                    <option value="menipis" @selected(($filters['stok'] ?? '') === 'menipis')>Menipis (1-{{ \App\Models\Alat::LOW_STOCK_THRESHOLD }})</option>
                    <option value="habis" @selected(($filters['stok'] ?? '') === 'habis')>Habis</option>
                </select>
            </div>
            <div class="inventory-toolbar__actions">
                <button type="submit" class="btn btn-success">Terapkan</button>
                <a href="{{ route($routePrefix.'index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="inventory-table-heading">
            <div>
                <h2>Daftar Inventaris</h2>
                <p>{{ number_format($alats->count(), 0, ',', '.') }} alat ditampilkan</p>
            </div>
        </div>
        <div class="inventory-table-scroll">
            <table class="table inventory-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Nama Alat</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Harga / Hari</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alats as $alat)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td>
                                @php
                                    $gambarUrl = $alat->gambar
                                        ? (\Illuminate\Support\Str::startsWith($alat->gambar, ['http://', 'https://'])
                                            ? $alat->gambar
                                            : asset('storage/'.ltrim($alat->gambar, '/')))
                                        : 'https://placehold.co/120x80?text=Alat';
                                @endphp
                                <img src="{{ $gambarUrl }}" alt="{{ $alat->nama_alat }}" class="inventory-product-image">
                            </td>
                            <td class="inventory-product-name">{{ $alat->nama_alat }}</td>
                            <td><span class="inventory-category">{{ $alat->kategori ?: 'Tanpa kategori' }}</span></td>
                            <td class="inventory-price">Rp {{ number_format((float) $alat->harga_per_hari, 0, ',', '.') }}<small> / hari</small></td>
                            <td>
                                @if($alat->stok === 0)
                                    <span class="inventory-stock inventory-stock--empty"><span></span>Habis</span>
                                @elseif($alat->stok <= \App\Models\Alat::LOW_STOCK_THRESHOLD)
                                    <span class="inventory-stock inventory-stock--low"><span></span>{{ $alat->stok }} unit</span>
                                @else
                                    <span class="inventory-stock inventory-stock--available"><span></span>{{ $alat->stok }} unit</span>
                                @endif
                            </td>
                            <td>
                                <div class="inventory-row-actions">
                                    <a href="{{ route($routePrefix.'edit', $alat) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal" data-bs-target="#deleteAlatModal"
                                            data-delete-url="{{ route($routePrefix.'destroy', $alat) }}"
                                            data-alat-name="{{ $alat->nama_alat }}">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="inventory-empty">Tidak ada alat yang cocok dengan filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>

<div class="modal fade" id="deleteAlatModal" tabindex="-1" aria-labelledby="deleteAlatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content inventory-confirm-modal">
            <div class="modal-body text-center p-4 p-md-5">
                <span class="inventory-confirm-modal__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 2.8 19h18.4L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4.5m0 2.5v.1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <h2 id="deleteAlatModalLabel">Hapus alat ini?</h2>
                <p>Anda akan menghapus <strong data-delete-name>alat ini</strong> dari inventaris. Tindakan ini tidak dapat dibatalkan.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteAlatForm" method="POST" action="#">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('deleteAlatModal')?.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        if (!(trigger instanceof HTMLElement)) {
            return;
        }

        document.getElementById('deleteAlatForm').action = trigger.getAttribute('data-delete-url');
        document.querySelector('[data-delete-name]').textContent = trigger.getAttribute('data-alat-name');
    });
</script>
@endpush
