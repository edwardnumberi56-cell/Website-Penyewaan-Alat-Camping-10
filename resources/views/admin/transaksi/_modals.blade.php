@foreach($transaksis as $trx)
    @php
        $detailProofUrl = null;
        if ($trx->bukti_pembayaran) {
            $detailProofUrl = route('transaksi.payment-proof', $trx);
        } elseif ($trx->bukti_bayar) {
            $detailProofUrl = \Illuminate\Support\Str::startsWith($trx->bukti_bayar, ['http://', 'https://'])
                ? $trx->bukti_bayar
                : asset('storage/'.ltrim($trx->bukti_bayar, '/'));
        }
    @endphp
    <div class="modal fade" id="paymentDetail{{ $trx->id }}" tabindex="-1" aria-labelledby="paymentDetailLabel{{ $trx->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rental-modal">
                <div class="modal-header">
                    <div>
                        <span class="rental-eyebrow">Rincian transaksi #{{ $trx->id }}</span>
                        <h2 class="modal-title" id="paymentDetailLabel{{ $trx->id }}">Detail Pembayaran</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="rental-detail-grid">
                        <div><span>Penyewa</span><strong>{{ $trx->user->name ?? '-' }}</strong><small>{{ $trx->user->no_hp ?? 'Nomor telepon belum tersedia' }}</small></div>
                        <div><span>Alat Camping</span><strong>{{ $trx->alat->nama_alat ?? '-' }} · {{ $trx->jumlah }} unit</strong></div>
                        <div><span>Periode Sewa</span><strong>{{ \Illuminate\Support\Carbon::parse($trx->tanggal_sewa)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($trx->tanggal_kembali)->format('d M Y') }}</strong></div>
                        <div><span>Metode Pembayaran</span><strong>{{ $paymentMethodLabels[$trx->metode_pembayaran] ?? 'Belum dipilih' }}</strong></div>
                        <div><span>Status Pembayaran</span><strong>{{ $paymentStatusLabels[$trx->status_pembayaran] ?? ucfirst(str_replace('_', ' ', $trx->status_pembayaran)) }}</strong></div>
                        <div><span>Telah Dibayar</span><strong>Rp {{ number_format((float) $trx->jumlah_dibayar, 2, ',', '.') }}</strong></div>
                        <div><span>Sisa Pembayaran</span><strong>Rp {{ number_format((float) $trx->sisa_tagihan, 2, ',', '.') }}</strong></div>
                    </div>
                    <div class="rental-detail-total">
                        <span>Total biaya</span>
                        <strong>Rp {{ number_format((float) $trx->total_biaya, 2, ',', '.') }}</strong>
                    </div>
                    @if($detailProofUrl)
                        <a href="{{ $detailProofUrl }}" target="_blank" rel="noopener" class="btn btn-outline-primary mt-3">Buka Bukti Pembayaran</a>
                    @else
                        <span class="badge text-bg-light mt-3">Belum ada bukti pembayaran</span>
                    @endif
                </div>
                <div class="modal-footer">
                    <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-success">Buka Halaman Transaksi</a>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @if($detailProofUrl)
        <div class="modal fade" id="paymentProof{{ $trx->id }}" tabindex="-1" aria-labelledby="paymentProofLabel{{ $trx->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rental-modal">
                    <div class="modal-header">
                        <h2 class="modal-title" id="paymentProofLabel{{ $trx->id }}">Bukti Pembayaran #{{ $trx->id }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-0">
                        <iframe src="{{ $detailProofUrl }}" title="Bukti pembayaran transaksi {{ $trx->id }}" class="rental-proof-frame" loading="lazy"></iframe>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ $detailProofUrl }}" target="_blank" rel="noopener" class="btn btn-outline-primary">Buka di tab baru</a>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach
