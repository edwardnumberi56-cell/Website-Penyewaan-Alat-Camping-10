@extends('layouts.app')

@section('title', 'Tambah Alat Camping')

@section('content')
<a href="{{ route('admin.alat.index') }}" class="btn btn-link text-decoration-none ps-0 mb-3">&larr; Kembali ke Daftar Alat</a>

<div class="card shadow-sm" style="max-width: 720px;">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-3">Tambah Alat Camping Baru</h4>

        <form method="POST" action="{{ route('admin.alat.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(['Tenda', 'Tas & Carrier', 'Alat Masak', 'Penerangan', 'Sleeping Gear'] as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Harga / Hari (Rp)</label>
                    <input type="number" name="harga_per_hari" value="{{ old('harga_per_hari') }}" min="1000" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Foto Alat (JPG, PNG, WEBP - maks. 2MB)</label>
                <input type="file" name="gambar" accept="image/*" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Simpan Alat</button>
        </form>
    </div>
</div>
@endsection