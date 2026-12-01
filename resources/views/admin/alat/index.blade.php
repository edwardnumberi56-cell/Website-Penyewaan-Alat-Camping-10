@extends('layouts.app')

@section('title', 'Kelola Alat Camping')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Kelola Alat Camping</h3>
    <a href="{{ route('admin.alat.create') }}" class="btn btn-success">+ Tambah Alat</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">#</th>
                    <th width="90">Gambar</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Harga / Hari</th>
                    <th>Stok</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alats as $i => $alat)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @php
                                $gambarUrl = $alat->gambar
                                    ? (\Illuminate\Support\Str::startsWith($alat->gambar, ['http://', 'https://'])
                                        ? $alat->gambar
                                        : asset('storage/' . $alat->gambar))
                                    : 'https://placehold.co/120x80?text=Alat';
                            @endphp
                            <img src="{{ $gambarUrl }}"
                                 alt="{{ $alat->nama_alat }}" class="img-thumbnail" style="width: 75px; height: 55px; object-fit: cover;">
                        </td>
                        <td class="fw-semibold">{{ $alat->nama_alat }}</td>
                        <td><span class="badge bg-success-subtle text-success">{{ $alat->kategori }}</span></td>
                        <td>Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</td>
                        <td>{{ $alat->stok }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.alat.edit', $alat) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('admin.alat.destroy', $alat) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data alat camping.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection