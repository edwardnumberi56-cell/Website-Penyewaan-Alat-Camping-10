@extends('layouts.app')

@section('title', 'Edit Alat Camping')

@section('content')
@php
    $routePrefix = auth()->user()->role === 'petugas' ? 'petugas.alat.' : 'admin.alat.';
    $gambarUrl = $alat->gambar
        ? (\Illuminate\Support\Str::startsWith($alat->gambar, ['http://', 'https://'])
            ? $alat->gambar
            : asset('storage/'.ltrim($alat->gambar, '/')))
        : null;
@endphp
<section class="inventory-page inventory-form-page">
    <header class="inventory-header inventory-header--form">
        <div>
            <span class="inventory-eyebrow">Inventaris CampRent</span>
            <h1>Edit Alat Camping</h1>
            <p>Perbarui informasi, harga, kategori, dan jumlah stok perlengkapan.</p>
        </div>
        <a href="{{ route($routePrefix.'index') }}" class="btn btn-light inventory-back-action">Batal</a>
    </header>

    <div class="inventory-form-card">
        <form method="POST" action="{{ route($routePrefix.'update', $alat) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="inventory-form-grid">
                <div class="inventory-form-field inventory-form-field--wide">
                    <label for="nama_alat">Nama Alat</label>
                    <input id="nama_alat" type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" class="form-control" required>
                    @error('nama_alat') <span class="inventory-field-error">{{ $message }}</span> @enderror
                </div>
                <div class="inventory-form-field">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select" required>
                        @foreach(['Tenda', 'Tas & Carrier', 'Alat Masak', 'Penerangan', 'Sleeping Gear'] as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $alat->kategori) === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <span class="inventory-field-error">{{ $message }}</span> @enderror
                </div>
                <div class="inventory-form-field">
                    <label for="harga_per_hari">Harga Sewa per Hari</label>
                    <div class="inventory-money-input">
                        <span>Rp</span>
                        <input id="harga_per_hari" type="number" name="harga_per_hari" value="{{ old('harga_per_hari', $alat->harga_per_hari) }}" min="1000" class="form-control" required>
                    </div>
                    @error('harga_per_hari') <span class="inventory-field-error">{{ $message }}</span> @enderror
                </div>
                <div class="inventory-form-field">
                    <label for="stok">Jumlah Stok</label>
                    <input id="stok" type="number" name="stok" value="{{ old('stok', $alat->stok) }}" min="0" class="form-control" required>
                    @error('stok') <span class="inventory-field-error">{{ $message }}</span> @enderror
                </div>
                <div class="inventory-form-field inventory-form-field--wide">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
                    @error('deskripsi') <span class="inventory-field-error">{{ $message }}</span> @enderror
                </div>
                <div class="inventory-form-field inventory-form-field--wide">
                    <label for="gambar">Ganti Foto Alat <span>(opsional)</span></label>
                    <input id="gambar" type="file" name="gambar" accept="image/*" class="form-control" data-image-input>
                    <span class="inventory-field-hint">Format gambar, maksimal 4 MB.</span>
                    @error('gambar') <span class="inventory-field-error">{{ $message }}</span> @enderror
                    <div class="inventory-image-preview" data-image-preview-wrap @if(!$gambarUrl) hidden @endif>
                        <img src="{{ $gambarUrl ?? '' }}" alt="Pratinjau {{ $alat->nama_alat }}" data-image-preview>
                        <span>Gambar saat ini / pratinjau baru</span>
                    </div>
                </div>
            </div>
            <div class="inventory-form-actions">
                <a href="{{ route($routePrefix.'index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.querySelector('[data-image-input]')?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        if (!file) {
            return;
        }

        document.querySelector('[data-image-preview]').src = URL.createObjectURL(file);
        document.querySelector('[data-image-preview-wrap]').hidden = false;
    });
</script>
@endpush