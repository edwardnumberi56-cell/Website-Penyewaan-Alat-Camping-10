@extends('layouts.app')

@section('title', 'Detail Penyewaan')

@section('content')
@php
    $isStaff = in_array(auth()->user()->role, ['admin', 'petugas'], true);
    $routePrefix = auth()->user()->role === 'petugas' ? 'petugas' : 'admin';
    $statusBayarClass = [
        'belum_bayar' => 'danger',
        'menunggu_verifikasi' => 'info',
        'dp' => 'warning',
        'lunas' => 'success',
    ][$transaksi->status_pembayaran] ?? 'secondary';
    $metodeLabels = [
        'transfer_bank' => 'Transfer Bank',
        'qris' => 'QRIS',
        'bayar_di_toko' => 'Bayar di Toko',
        'tunai' => 'Tunai',
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Detail Penyewaan #{{ $transaksi->id }}</h3>
        <p class="text-muted mb-0">{{ $transaksi->alat->nama_alat ?? '-' }} · {{ $transaksi->tanggal_sewa }} s/d {{ $transaksi->tanggal_kembali }}</p>
    </div>
    @if($isStaff)
        <a href="{{ route($routePrefix . '.transaksi.index') }}" class="btn btn-outline-secondary">Kembali ke transaksi</a>
    @else
        <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-secondary">Kembali ke riwayat</a>
    @endif
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Ringkasan Pembayaran</div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Metode</div>
                        <div class="fw-semibold">{{ $metodeLabels[$transaksi->metode_pembayaran] ?? 'Belum dipilih' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Bank Tujuan</div>
                        <div class="fw-semibold">{{ $transaksi->bank_tujuan ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Nama Pengirim</div>
                        <div class="fw-semibold">{{ $transaksi->nama_pengirim ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Status Bayar</div>
                        <span class="badge bg-{{ $statusBayarClass }}">{{ str_replace('_', ' ', $transaksi->status_pembayaran) }}</span>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Sudah Dibayar</div>
                        <div class="fw-semibold">Rp {{ number_format((float) $transaksi->jumlah_dibayar, 2, ',', '.') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Sisa Tagihan</div>
                        <div class="fw-bold text-danger">Rp {{ number_format((float) $transaksi->sisa_tagihan, 2, ',', '.') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Tanggal Pembayaran Terakhir</div>
                        <div>{{ $transaksi->tanggal_bayar?->format('d M Y H:i') ?? 'Belum ada pembayaran terverifikasi' }}</div>
                    </div>
                    @if($transaksi->nominal_diajukan > 0)
                        <div class="col-sm-6">
                            <div class="text-muted small">Nominal Diajukan / Rencana Bayar</div>
                            <div class="fw-semibold">Rp {{ number_format((float) $transaksi->nominal_diajukan, 2, ',', '.') }}</div>
                        </div>
                    @endif
                    @if($transaksi->bukti_pembayaran)
                        <div class="col-12">
                            <div class="text-muted small mb-1">Bukti Pembayaran</div>
                            <a href="{{ route('transaksi.payment-proof', $transaksi) }}" target="_blank" rel="noopener">
                                <img src="{{ route('transaksi.payment-proof', $transaksi) }}" alt="Bukti pembayaran transaksi {{ $transaksi->id }}" class="img-fluid rounded border" style="max-height: 220px">
                            </a>
                            <div><a href="{{ route('transaksi.payment-proof', $transaksi) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary mt-2">Buka bukti pembayaran</a></div>
                        </div>
                    @elseif($transaksi->bukti_bayar)
                        @php
                            $legacyProofUrl = \Illuminate\Support\Str::startsWith($transaksi->bukti_bayar, ['http://', 'https://'])
                                ? $transaksi->bukti_bayar
                                : asset('storage/' . ltrim($transaksi->bukti_bayar, '/'));
                        @endphp
                        <div class="col-12">
                            <div class="text-muted small mb-1">Bukti Pembayaran Lama</div>
                            <a href="{{ $legacyProofUrl }}" target="_blank" rel="noopener">Buka bukti pembayaran</a>
                        </div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr>
                                <th>Subtotal Sewa</th>
                                <td class="text-end">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Denda Keterlambatan</th>
                                <td class="text-end">Rp {{ number_format($transaksi->denda, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Biaya Kerusakan</th>
                                <td class="text-end">Rp {{ number_format((float) $transaksi->biaya_kerusakan, 2, ',', '.') }}</td>
                            </tr>
                            <tr class="border-top fw-bold">
                                <th>Total Biaya</th>
                                <td class="text-end">Rp {{ number_format((float) $transaksi->total_biaya, 2, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                @if($isStaff && $transaksi->catatan_pembayaran)
                    <div class="mt-3">
                        <div class="text-muted small mb-1">Riwayat Catatan Pembayaran</div>
                        <pre class="small bg-light border rounded p-2 mb-0" style="white-space: pre-wrap">{{ $transaksi->catatan_pembayaran }}</pre>
                    </div>
                @endif
            </div>
        </div>

        @if($isStaff && $transaksi->status !== 'Dibatalkan' && $transaksi->sisaTagihanInCents() > 0)
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">Verifikasi &amp; Catat Pembayaran</div>
                <div class="card-body">
                    <form method="POST" action="{{ route($routePrefix . '.transaksi.verify-payment', $transaksi) }}" data-verification-form>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="aksi" class="form-label">Tindakan</label>
                                <select id="aksi" name="aksi" class="form-select" data-payment-action required>
                                    <option value="terima" @selected(old('aksi', 'terima') === 'terima')>Setujui / catat pembayaran</option>
                                    <option value="tolak" @selected(old('aksi') === 'tolak')>Tolak pengajuan bukti</option>
                                </select>
                            </div>
                            <div class="col-md-6" data-received-field>
                                <label for="nominal_diterima" class="form-label">Nominal Diterima (Rp)</label>
                                <input id="nominal_diterima" type="number" name="nominal_diterima" class="form-control @error('nominal_diterima') is-invalid @enderror"
                                       min="0.01" max="{{ number_format((float) $transaksi->sisa_tagihan, 2, '.', '') }}"
                                       step="0.01" value="{{ old('nominal_diterima', $transaksi->nominal_diajukan ?: '') }}">
                                @error('nominal_diterima')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6" data-received-field>
                                <label for="metode_verifikasi" class="form-label">Metode Pembayaran</label>
                                <select id="metode_verifikasi" name="metode_pembayaran" class="form-select">
                                    <option value="">Pilih metode</option>
                                    @foreach(['transfer_bank' => 'Transfer Bank', 'qris' => 'QRIS', 'bayar_di_toko' => 'Bayar di Toko', 'tunai' => 'Tunai'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('metode_pembayaran', $transaksi->metode_pembayaran) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6" data-bank-field>
                                <label for="bank_tujuan_staff" class="form-label">Rekening Tujuan CampRent</label>
                                <select id="bank_tujuan_staff" name="bank_tujuan" class="form-select @error('bank_tujuan') is-invalid @enderror">
                                    <option value="">Pilih bank</option>
                                    @if($transaksi->bank_tujuan && !array_key_exists($transaksi->bank_tujuan, $bankAccounts))
                                        <option value="{{ $transaksi->bank_tujuan }}" @selected(old('bank_tujuan', $transaksi->bank_tujuan) === $transaksi->bank_tujuan)>{{ $transaksi->bank_tujuan }}</option>
                                    @endif
                                    @foreach($bankOptions as $bank)
                                        <option value="{{ $bank }}" @selected(old('bank_tujuan', $transaksi->bank_tujuan) === $bank)>{{ $bank }}</option>
                                    @endforeach
                                </select>
                                @error('bank_tujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="catatan_staff" class="form-label">Catatan / Alasan</label>
                                <textarea id="catatan_staff" name="catatan_pembayaran" class="form-control" rows="2" maxlength="1000">{{ old('catatan_pembayaran') }}</textarea>
                            </div>
                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-success">Simpan Verifikasi</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Instruksi Pembayaran</div>
            <div class="card-body">
                @if(!$isStaff)
                    @if($transaksi->status !== 'Dibatalkan' && $transaksi->sisaTagihanInCents() > 0 && $transaksi->status_pembayaran !== 'menunggu_verifikasi')
                        <form method="POST" action="{{ route('transaksi.pay', $transaksi) }}" enctype="multipart/form-data" class="mb-3" data-customer-payment-form>
                            @csrf
                            <div class="mb-3">
                                <label for="metode_pembayaran_penyewa" class="form-label">Metode Pembayaran</label>
                                <select id="metode_pembayaran_penyewa" name="metode_pembayaran" class="form-select" data-customer-method required>
                                    <option value="">Pilih metode</option>
                                    <option value="transfer_bank" @selected(old('metode_pembayaran') === 'transfer_bank')>Transfer Semua Bank</option>
                                    <option value="qris" @selected(old('metode_pembayaran') === 'qris')>QRIS</option>
                                    <option value="bayar_di_toko" @selected(old('metode_pembayaran') === 'bayar_di_toko')>Bayar Langsung di Toko</option>
                                </select>
                            </div>
                            <div class="mb-3" data-customer-bank-field>
                                <label for="bank_tujuan" class="form-label">Rekening Tujuan CampRent</label>
                                <select id="bank_tujuan" name="bank_tujuan" class="form-select @error('bank_tujuan') is-invalid @enderror" data-customer-bank>
                                    <option value="">Pilih bank tujuan toko</option>
                                    @foreach($bankOptions as $bank)
                                        @php($account = $bankAccounts[$bank] ?? [])
                                        <option value="{{ $bank }}"
                                                data-account-name="{{ $account['account_name'] ?? '' }}"
                                                data-account-number="{{ $account['account_number'] ?? '' }}"
                                                @selected(old('bank_tujuan', $bankTujuanDefault) === $bank)>{{ $bank }}</option>
                                    @endforeach
                                </select>
                                @error('bank_tujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="alert alert-info py-2 mt-2 mb-0 small" data-bank-info @if(count($bankAccounts) === 0) hidden @endif>
                                    <span data-account-details>Pilih bank untuk melihat informasi rekening tujuan CampRent.</span>
                                </div>
                            </div>
                            <div class="mb-3" data-sender-field>
                                <label for="nama_pengirim" class="form-label">Nama Pengirim</label>
                                <input id="nama_pengirim" type="text" name="nama_pengirim" maxlength="120" class="form-control" value="{{ old('nama_pengirim') }}">
                            </div>
                            <div class="mb-3">
                                <label for="nominal_bayar" class="form-label">Nominal Dibayar / Rencana Bayar (Rp)</label>
                                <input id="nominal_bayar" type="number" name="nominal_bayar" class="form-control @error('nominal_bayar') is-invalid @enderror"
                                       min="0.01" max="{{ number_format((float) $transaksi->sisa_tagihan, 2, '.', '') }}"
                                       step="0.01" value="{{ old('nominal_bayar') }}" required>
                                @error('nominal_bayar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="d-flex gap-2 mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-success" data-customer-fill="full">Bayar Lunas</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-customer-fill="half">DP 50%</button>
                                </div>
                            </div>
                            <div class="mb-3" data-proof-field>
                                <label for="bukti_pembayaran" class="form-label">Bukti Transfer / QRIS (opsional)</label>
                                <input id="bukti_pembayaran" type="file" name="bukti_pembayaran" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/*">
                                <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB.</div>
                            </div>
                            <div class="mb-3">
                                <label for="catatan_pembayaran_penyewa" class="form-label">Catatan</label>
                                <textarea id="catatan_pembayaran_penyewa" name="catatan_pembayaran" class="form-control" rows="2" maxlength="1000">{{ old('catatan_pembayaran') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Kirim Pembayaran / Rencana Bayar</button>
                        </form>
                    @elseif($transaksi->status_pembayaran === 'menunggu_verifikasi')
                        <div class="alert alert-info mb-3">Pembayaran Anda sedang menunggu verifikasi petugas. Anda belum dapat mengirim pengajuan baru.</div>
                    @endif
                @endif

                @if(count($bankAccounts) > 0)
                    <div class="mb-3">
                        <strong>Transfer Bank</strong>
                        <p class="small text-muted mb-1">Transfer manual dapat dilakukan dari bank mana pun ke rekening CampRent berikut. Semua pembayaran menunggu verifikasi admin atau petugas.</p>
                        @foreach($bankAccounts as $bank => $account)
                            <div class="small mt-1">
                                {{ $bank }} · Rekening {{ $account['account_number'] ?? '' }}
                                @if(!empty($account['account_name']))
                                    · a.n. {{ $account['account_name'] }}
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
                @if(config('services.camprent_payment.qris_image_path'))
                    <div class="mb-3">
                        <strong>QRIS</strong>
                        <div class="mt-2">
                            <img src="{{ asset(config('services.camprent_payment.qris_image_path')) }}" alt="QRIS resmi CampRent" class="img-fluid rounded border" style="max-width: 240px">
                        </div>
                    </div>
                @endif
                <div>
                    <strong>Bayar Langsung di Toko</strong>
                    <p class="small text-muted mb-0">Bayar ke kasir saat pengambilan atau pengembalian alat. Petugas akan mencatat uang yang benar-benar diterima.</p>
                </div>
                @if(!$isStaff && (count($bankAccounts) > 0 || config('services.camprent_payment.qris_image_path')))
                    <div class="alert alert-info small mt-3 mb-0">
                        Transfer Bank dan QRIS berstatus menunggu verifikasi. Status serta jumlah pembayaran hanya berubah setelah petugas atau admin memverifikasi pembayaran.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-customer-payment-form]').forEach((form) => {
        const method = form.querySelector('[data-customer-method]');
        const bankField = form.querySelector('[data-customer-bank-field]');
        const senderField = form.querySelector('[data-sender-field]');
        const proofField = form.querySelector('[data-proof-field]');
        const bankSelect = form.querySelector('[data-customer-bank]');
        const accountDetails = form.querySelector('[data-account-details]');
        const senderInput = form.querySelector('[name="nama_pengirim"]');

        const updatePaymentFields = () => {
            const isTransfer = method.value === 'transfer_bank';
            const isTransferOrQris = isTransfer || method.value === 'qris';
            bankField.hidden = !isTransfer;
            senderField.hidden = !isTransferOrQris;
            proofField.hidden = !isTransferOrQris;
            bankSelect.required = isTransfer;
            senderInput.required = isTransferOrQris;
            if (method.value && !isTransfer) {
                bankSelect.value = '';
            }
        };

        method.addEventListener('change', updatePaymentFields);
        bankSelect.addEventListener('change', () => {
            const option = bankSelect.selectedOptions[0];
            if (accountDetails && option) {
                const number = option.dataset.accountNumber;
                const accountName = option.dataset.accountName;
                if (!bankSelect.value) {
                    accountDetails.textContent = 'Pilih bank untuk melihat informasi rekening tujuan CampRent.';
                } else if (number) {
                    accountDetails.textContent = `${bankSelect.value} · Rekening ${number}`;
                    if (accountName) {
                        accountDetails.textContent += ` · a.n. ${accountName}`;
                    }
                } else {
                    accountDetails.textContent = '';
                }
                form.querySelector('[data-bank-info]').hidden = bankSelect.value !== '' && !number;
            }
        });
        updatePaymentFields();
        bankSelect.dispatchEvent(new Event('change'));
    });

    document.querySelectorAll('[data-verification-form]').forEach((form) => {
        const action = form.querySelector('[data-payment-action]');
        const receivedFields = form.querySelectorAll('[data-received-field]');
        const bankField = form.querySelector('[data-bank-field]');
        const method = form.querySelector('[name="metode_pembayaran"]');
        const amount = form.querySelector('[name="nominal_diterima"]');
        const bankSelect = form.querySelector('[name="bank_tujuan"]');
        const note = form.querySelector('[name="catatan_pembayaran"]');

        const updateVerificationFields = () => {
            const isAccept = action.value === 'terima';
            receivedFields.forEach((field) => {
                field.hidden = !isAccept;
            });
            amount.required = isAccept;
            method.required = isAccept;
            bankField.hidden = !isAccept || method.value !== 'transfer_bank';
            bankSelect.required = isAccept && method.value === 'transfer_bank';
            note.required = !isAccept;
        };

        action.addEventListener('change', updateVerificationFields);
        method.addEventListener('change', updateVerificationFields);
        updateVerificationFields();
    });

    document.querySelectorAll('[data-customer-fill]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = button.closest('form');
            const balance = Number(form.querySelector('[name="nominal_bayar"]').max);
            const amount = button.dataset.customerFill === 'half' ? Math.ceil(balance * 50) / 100 : balance;
            form.querySelector('[name="nominal_bayar"]').value = amount.toFixed(2);
        });
    });
</script>
@endpush
