@extends('layouts.app')

@section('title', 'Katalog Alat Camping')

@section('content')
<div class="p-4 bg-white rounded shadow-sm mb-4">
    <h2 class="fw-bold text-success mb-1">Sewa Alat Camping & Outdoor</h2>
    <p class="text-muted mb-3">Pilih perlengkapan pendakian dan camping sesuai kebutuhan perjalananmu.</p>

    <form method="GET" action="{{ route('katalog.index') }}" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama alat (misal: Tenda, Carrier)...">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach(['Tenda', 'Tas & Carrier', 'Alat Masak', 'Penerangan', 'Sleeping Gear'] as $kat)
                    <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-grid">
            <button type="submit" class="btn btn-success">Filter Alat</button>
        </div>
    </form>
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
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $gambarUrl }}"
                     class="card-img-top" alt="{{ $alat->nama_alat }}" style="height: 200px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-success-subtle text-success mb-2 align-self-start">{{ $alat->kategori }}</span>
                    <h5 class="card-title fw-bold">{{ $alat->nama_alat }}</h5>
                    <p class="card-text text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($alat->deskripsi, 90) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <div class="fw-bold text-success">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}<span class="text-muted fw-normal small">/hari</span></div>
                            <small class="text-muted">Stok: {{ $alat->stok }}</small>
                        </div>
                        <a href="{{ route('katalog.show', $alat) }}" class="btn btn-outline-success btn-sm">Detail & Sewa</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">Belum ada alat camping yang sesuai dengan pencarian.</div>
        </div>
    @endforelse
</div>
@endsection