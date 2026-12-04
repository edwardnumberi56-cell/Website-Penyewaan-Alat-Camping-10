@extends('layouts.app')

@section('title', $alat->nama_alat)

@section('content')
<a href="{{ route('katalog.index') }}" class="btn btn-link text-decoration-none ps-0 mb-3">&larr; Kembali ke Katalog</a>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            @php
                $gambarUrl = $alat->gambar
                    ? (\Illuminate\Support\Str::startsWith($alat->gambar, ['http://', 'https://'])
                        ? $alat->gambar
                        : asset('storage/' . $alat->gambar))
                    : 'https://placehold.co/600x400?text=Alat+Camping';
            @endphp
            <img src="{{ $gambarUrl }}"
                 class="card-img-top" alt="{{ $alat->nama_alat }}" style="max-height: 380px; object-fit: cover;">
            <div class="card-body">
                <span class="badge bg-success-subtle text-success mb-2">{{ $alat->kategori }}</span>
                <h3 class="fw-bold">{{ $alat->nama_alat }}</h3>
                <p class="text-muted">{{ $alat->deskripsi }}</p>
                <h4 class="text-success fw-bold">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }} <span class="fs-6 text-muted fw-normal">/ hari</span></h4>
                <p class="mb-0 small">Stok tersedia: <strong>{{ $alat->stok }}</strong> unit</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Form Penyewaan</h5>

                @auth
                    @if($alat->stok > 0)
                        <form method="POST" action="{{ route('transaksi.store', $alat) }}" id="formSewa"
                              data-harga-per-hari="{{ $alat->harga_per_hari }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Tanggal Sewa</label>
                                <input type="date" name="tanggal_sewa" id="tanggal_sewa"
                                       min="{{ date('Y-m-d') }}" value="{{ old('tanggal_sewa', date('Y-m-d')) }}"
                                       class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+2 days'))) }}"
                                       class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Unit (Maks. {{ $alat->stok }})</label>
                                <input type="number" name="jumlah" id="jumlah" min="1" max="{{ $alat->stok }}"
                                       value="{{ old('jumlah', 1) }}" class="form-control" required>
                            </div>

                            <div class="p-3 bg-light rounded border mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Durasi Sewa:</span>
                                    <strong id="durasiLabel">0 hari</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Estimasi Total Biaya:</span>
                                    <span class="fs-5 fw-bold text-success" id="totalHargaLabel">Rp 0</span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Ajukan Penyewaan</button>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">Stok alat sedang kosong saat ini.</div>
                    @endif
                @else
                    <div class="alert alert-secondary mb-3">Silakan login terlebih dahulu untuk menyewa alat.</div>
                    <a href="{{ route('login') }}" class="btn btn-success w-100">Login Sekarang</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formSewa = document.getElementById('formSewa');
    const hargaPerHari = Number(formSewa ? formSewa.dataset.hargaPerHari : 0);
    const tglSewaInput = document.getElementById('tanggal_sewa');
    const tglKembaliInput = document.getElementById('tanggal_kembali');
    const jumlahInput = document.getElementById('jumlah');
    const durasiLabel = document.getElementById('durasiLabel');
    const totalHargaLabel = document.getElementById('totalHargaLabel');

    function hitungBiaya() {
        if (!tglSewaInput || !tglKembaliInput || !jumlahInput) return;

        const d1 = new Date(tglSewaInput.value);
        const d2 = new Date(tglKembaliInput.value);
        const jumlah = parseInt(jumlahInput.value) || 0;

        const diffTime = d2 - d1;
        const hari = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (hari > 0 && jumlah > 0) {
            const total = hari * hargaPerHari * jumlah;
            durasiLabel.textContent = hari + ' hari';
            totalHargaLabel.textContent = 'Rp ' + total.toLocaleString('id-ID');
        } else {
            durasiLabel.textContent = '0 hari';
            totalHargaLabel.textContent = 'Rp 0';
        }
    }

    if (tglSewaInput && tglKembaliInput && jumlahInput) {
        tglSewaInput.addEventListener('change', hitungBiaya);
        tglKembaliInput.addEventListener('change', hitungBiaya);
        jumlahInput.addEventListener('input', hitungBiaya);
        hitungBiaya();
    }
});
</script>
@endpush