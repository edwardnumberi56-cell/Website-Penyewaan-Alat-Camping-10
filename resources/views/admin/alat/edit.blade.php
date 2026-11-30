@extends('layouts.app')

@section('title', 'Edit Alat Camping')

@section('content')
<a href="{{ route('admin.alat.index') }}" class="btn btn-link text-decoration-none ps-0 mb-3">&larr; Kembali ke Daftar Alat</a>

<div class="card shadow-sm" style="max-width: 720px;">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-3">Edit Alat Camping</h4>

        <form method="POST" action="{{ route('admin.alat.update', $alat) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        @foreach(['Tenda', 'Tas & Carrier', 'Alat Masak', 'Penerangan', 'Sleeping Gear'] as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $alat->kategori) === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Harga / Hari (Rp)</label>
                    <input type="number" name="harga_per_hari" value="{{ old('harga_per_hari', $alat->harga_per_hari) }}" min="1000" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $alat->stok) }}" min="0" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Ganti Foto Alat (Opsional)</label>
                <input type="file" name="gambar" accept="image/*" class="form-control">
                @if($alat->gambar)
                    <div class="mt-2">
                        <small class="text-muted d-block">Foto saat ini:</small>
                        <img src="{{ asset('storage/' . $alat->gambar) }}" alt="{{ $alat->nama_alat }}" class="img-thumbnail mt-1" style="height: 90px; object-fit: cover;">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-success">Perbarui Alat</button>
        </form>
    </div>
</div>
@endsection