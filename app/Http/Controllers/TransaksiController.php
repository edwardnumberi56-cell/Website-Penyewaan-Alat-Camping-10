<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayTransaksiRequest;
use App\Http\Requests\SelectPaymentMethodRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Http\Requests\VerifyPaymentRequest;
use App\Models\Alat;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function store(Request $request, Alat $alat): RedirectResponse
    {
        $request->validate([
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'jumlah' => 'required|integer|min:1|max:'.$alat->stok,
        ]);

        $tglSewa = Carbon::parse($request->tanggal_sewa);
        $tglKembali = Carbon::parse($request->tanggal_kembali);
        $durasiHari = $tglSewa->diffInDays($tglKembali);
        $totalHarga = $durasiHari * $alat->harga_per_hari * $request->jumlah;

        DB::transaction(function () use ($request, $alat, $totalHarga) {
            Transaksi::create([
                'user_id' => Auth::id(),
                'alat_camping_id' => $alat->id,
                'tanggal_sewa' => $request->tanggal_sewa,
                'tanggal_kembali' => $request->tanggal_kembali,
                'jumlah' => $request->jumlah,
                'total_harga' => $totalHarga,
                'status' => 'Menunggu Pembayaran',
                'status_pembayaran' => 'belum_bayar',
                'jumlah_dibayar' => 0,
                'sisa_tagihan' => $totalHarga,
            ]);

            $alat->decrement('stok', $request->jumlah);
        });

        return redirect()->route('transaksi.riwayat')->with(
            'success',
            'Booking berhasil! Buka detail penyewaan untuk memilih metode dan mengirim pembayaran.'
        );
    }

    public function riwayat(): View
    {
        $transaksis = Transaksi::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalUangMasuk = Transaksi::centsToAmount(
            (int) $transaksis->sum(fn (Transaksi $transaksi): int => $transaksi->jumlahDibayarInCents())
        );
        $totalPiutang = Transaksi::centsToAmount(
            (int) $transaksis->sum(fn (Transaksi $transaksi): int => $transaksi->sisaTagihanInCents())
        );

        return view('transaksi.riwayat', compact('transaksis', 'totalUangMasuk', 'totalPiutang'));
    }

    public function show(Transaksi $transaksi): View
    {
        $user = Auth::user();
        $isStaff = in_array($user->role, ['admin', 'petugas'], true);

        abort_unless($isStaff || $transaksi->user_id === $user->id, 404);

        $transaksi->load(['user', 'alat']);

        $bankAccounts = config('services.camprent_payment.bank_accounts', []);
        $bankOptions = array_values(array_unique(array_merge(
            Transaksi::PAYMENT_BANKS,
            array_keys($bankAccounts),
        )));
        $bankTujuanDefault = count($bankAccounts) === 1 ? array_key_first($bankAccounts) : null;

        return view('transaksi.show', compact('transaksi', 'bankAccounts', 'bankOptions', 'bankTujuanDefault'));
    }

    public function selectPaymentMethod(SelectPaymentMethodRequest $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $transaksi) {
            $transaksi = Transaksi::query()
                ->whereKey($transaksi->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status === 'Dibatalkan'
                || $transaksi->status_pembayaran === 'menunggu_verifikasi'
                || $transaksi->totalBiayaInCents() <= $transaksi->jumlahDibayarInCents()) {
                throw ValidationException::withMessages([
                    'metode_pembayaran' => 'Metode pembayaran tidak dapat diubah untuk transaksi ini.',
                ]);
            }

            $transaksi->metode_pembayaran = $validated['metode_pembayaran'];
            $transaksi->save();
        });

        return redirect()
            ->route('transaksi.show', $transaksi)
            ->with('success', 'Metode pembayaran tersimpan. Kirim detail pembayaran agar petugas dapat memverifikasinya.');
    }

    public function pay(PayTransaksiRequest $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validated();
        $jumlahDiajukan = Transaksi::amountToCents($validated['nominal_bayar']);

        if ($transaksi->status === 'Dibatalkan'
            || $transaksi->status_pembayaran === 'menunggu_verifikasi'
            || $transaksi->totalBiayaInCents() <= $transaksi->jumlahDibayarInCents()) {
            throw ValidationException::withMessages([
                'nominal_bayar' => 'Pembayaran tidak dapat diajukan untuk transaksi ini.',
            ]);
        }

        if ($jumlahDiajukan > $transaksi->sisaTagihanInCents()) {
            throw ValidationException::withMessages([
                'nominal_bayar' => 'Nominal pembayaran melebihi sisa tagihan.',
            ]);
        }

        $proofPath = $request->file('bukti_pembayaran')
            ? $this->uploadPaymentProof($request->file('bukti_pembayaran'), $transaksi)
            : null;

        DB::transaction(function () use ($validated, $jumlahDiajukan, $proofPath, $transaksi) {
            $transaksi = Transaksi::query()
                ->whereKey($transaksi->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status === 'Dibatalkan'
                || $transaksi->status_pembayaran === 'menunggu_verifikasi'
                || $transaksi->totalBiayaInCents() <= $transaksi->jumlahDibayarInCents()) {
                throw ValidationException::withMessages([
                    'nominal_bayar' => 'Pembayaran tidak dapat diajukan untuk transaksi ini.',
                ]);
            }

            if ($jumlahDiajukan > $transaksi->sisaTagihanInCents()) {
                throw ValidationException::withMessages([
                    'nominal_bayar' => 'Nominal pembayaran melebihi sisa tagihan.',
                ]);
            }

            $tanggalPengajuan = now();
            $transaksi->metode_pembayaran = $validated['metode_pembayaran'];
            $transaksi->bank_tujuan = $validated['metode_pembayaran'] === 'transfer_bank'
                ? $validated['bank_tujuan']
                : null;
            $transaksi->nama_pengirim = $validated['nama_pengirim'] ?? null;
            $transaksi->nominal_diajukan = Transaksi::centsToAmount($jumlahDiajukan);
            if (in_array($validated['metode_pembayaran'], ['transfer_bank', 'qris'], true)) {
                $transaksi->bukti_pembayaran = $proofPath;
            }

            $barisPengajuan = '['.$tanggalPengajuan->format('Y-m-d H:i:s').'] Pengajuan Rp '
                .number_format($jumlahDiajukan / 100, 2, ',', '.').' via '
                .str_replace('_', ' ', $validated['metode_pembayaran']);
            if (! empty($validated['catatan_pembayaran'])) {
                $barisPengajuan .= ' - '.$validated['catatan_pembayaran'];
            }
            $transaksi->catatan_pembayaran = $this->appendPaymentNote(
                $transaksi->catatan_pembayaran,
                $barisPengajuan
            );

            if (in_array($validated['metode_pembayaran'], ['transfer_bank', 'qris'], true)) {
                $transaksi->status_pembayaran = 'menunggu_verifikasi';
                $transaksi->status = 'Menunggu Verifikasi';
            } else {
                $transaksi->refreshPaymentStatus();
            }

            $transaksi->save();
        });

        return redirect()
            ->route('transaksi.show', $transaksi)
            ->with('success', $validated['metode_pembayaran'] === 'bayar_di_toko'
                ? 'Rencana pembayaran di toko tersimpan. Petugas akan mencatat uang yang diterima di kasir.'
                : 'Pengajuan pembayaran tersimpan dan menunggu verifikasi petugas.');
    }

    public function paymentProof(Transaksi $transaksi): RedirectResponse
    {
        $user = Auth::user();
        abort_unless(
            in_array($user->role, ['admin', 'petugas'], true) || $transaksi->user_id === $user->id,
            404
        );
        abort_unless($transaksi->bukti_pembayaran, 404);

        $supabaseUrl = rtrim((string) config('services.supabase_storage.url'), '/');
        $supabaseKey = (string) config('services.supabase_storage.key');
        $bucket = (string) config('services.supabase_storage.bucket');

        abort_if($supabaseUrl === '' || $supabaseKey === '' || $bucket === '', 503, 'Penyimpanan bukti pembayaran belum dikonfigurasi.');

        $response = Http::timeout(10)->withHeaders([
            'Authorization' => 'Bearer '.$supabaseKey,
            'apikey' => $supabaseKey,
        ])->post(
            "{$supabaseUrl}/storage/v1/object/sign/{$bucket}/{$transaksi->bukti_pembayaran}",
            ['expiresIn' => 60]
        );

        abort_unless($response->successful(), 502, 'Tautan bukti pembayaran tidak dapat dibuat.');

        $signedPath = $response->json('signedURL');
        abort_unless(is_string($signedPath) && $signedPath !== '', 502, 'Storage tidak mengembalikan tautan bukti pembayaran.');

        $signedUrl = str_starts_with($signedPath, 'http')
            ? $signedPath
            : $supabaseUrl.'/storage/v1/'.ltrim($signedPath, '/');

        return redirect()->away($signedUrl);
    }

    public function verifyPayment(VerifyPaymentRequest $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $transaksi) {
            $transaksi = Transaksi::query()
                ->whereKey($transaksi->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status === 'Dibatalkan') {
                throw ValidationException::withMessages([
                    'aksi' => 'Pembayaran tidak dapat diproses untuk transaksi yang dibatalkan.',
                ]);
            }

            if ($validated['aksi'] === 'tolak') {
                if ($transaksi->status_pembayaran !== 'menunggu_verifikasi'
                    || Transaksi::amountToCents($transaksi->nominal_diajukan ?? 0) <= 0) {
                    throw ValidationException::withMessages([
                        'aksi' => 'Tidak ada pengajuan pembayaran yang menunggu verifikasi.',
                    ]);
                }

                $transaksi->nominal_diajukan = '0.00';
                if ($transaksi->status === 'Menunggu Verifikasi') {
                    $transaksi->status = 'Menunggu Pembayaran';
                }
                $transaksi->refreshPaymentStatus();
                $transaksi->catatan_pembayaran = $this->appendPaymentNote(
                    $transaksi->catatan_pembayaran,
                    '['.now()->format('Y-m-d H:i:s').'] Pengajuan ditolak: '.$validated['catatan_pembayaran']
                );
                $transaksi->save();

                return;
            }

            $transaksi->refreshPaymentStatus();
            $nominalDiterima = Transaksi::amountToCents($validated['nominal_diterima']);

            if ($nominalDiterima > $transaksi->sisaTagihanInCents()) {
                throw ValidationException::withMessages([
                    'nominal_diterima' => 'Nominal yang diterima melebihi sisa tagihan.',
                ]);
            }

            if ($transaksi->sisaTagihanInCents() === 0) {
                throw ValidationException::withMessages([
                    'nominal_diterima' => 'Transaksi ini sudah lunas.',
                ]);
            }

            $transaksi->jumlah_dibayar = Transaksi::centsToAmount(
                $transaksi->jumlahDibayarInCents() + $nominalDiterima
            );
            $transaksi->metode_pembayaran = $validated['metode_pembayaran'];
            $transaksi->bank_tujuan = $validated['metode_pembayaran'] === 'transfer_bank'
                ? $validated['bank_tujuan']
                : null;
            $transaksi->nominal_diajukan = '0.00';
            $transaksi->tanggal_bayar = now();
            $transaksi->refreshPaymentStatus();

            $barisPembayaran = '['.now()->format('Y-m-d H:i:s').'] Diverifikasi Rp '
                .number_format($nominalDiterima / 100, 2, ',', '.').' via '
                .str_replace('_', ' ', $validated['metode_pembayaran']);
            if (! empty($validated['catatan_pembayaran'])) {
                $barisPembayaran .= ' - '.$validated['catatan_pembayaran'];
            }
            $transaksi->catatan_pembayaran = $this->appendPaymentNote(
                $transaksi->catatan_pembayaran,
                $barisPembayaran
            );
            $transaksi->save();
        });

        return back()->with('success', 'Pembayaran berhasil diverifikasi atau dicatat.');
    }

    public function adminIndex(Request $request): View
    {
        $statusOptions = Transaksi::query()
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');
        $paymentStatusOptions = Transaksi::query()
            ->whereNotNull('status_pembayaran')
            ->distinct()
            ->orderBy('status_pembayaran')
            ->pluck('status_pembayaran');
        $filters = $request->validate([
            'penyewa' => ['nullable', 'string', 'max:120'],
            'alat' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in($statusOptions->all())],
            'status_pembayaran' => ['nullable', Rule::in($paymentStatusOptions->all())],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);
        $query = Transaksi::with(['user', 'alat'])->latest();

        if (! empty($filters['penyewa'])) {
            $query->whereHas('user', fn ($userQuery) => $userQuery
                ->where('name', 'like', '%'.$filters['penyewa'].'%'));
        }

        if (! empty($filters['alat'])) {
            $query->whereHas('alat', fn ($alatQuery) => $alatQuery
                ->where('nama_alat', 'like', '%'.$filters['alat'].'%'));
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['status_pembayaran'])) {
            $query->where('status_pembayaran', $filters['status_pembayaran']);
        }

        if (! empty($filters['sampai'])) {
            $query->whereDate('tanggal_sewa', '<=', $filters['sampai']);
        }

        if (! empty($filters['dari'])) {
            $query->whereDate('tanggal_kembali', '>=', $filters['dari']);
        }

        $transaksis = $query->paginate(15)->withQueryString();
        $ringkasanPembayaran = Transaksi::query()
            ->selectRaw(
                'COALESCE(SUM(jumlah_dibayar), 0) as total_uang_masuk, COALESCE(SUM(sisa_tagihan), 0) as total_piutang'
            )
            ->first();

        return view('admin.transaksi.index', [
            'transaksis' => $transaksis,
            'totalUangMasuk' => $ringkasanPembayaran->total_uang_masuk,
            'totalPiutang' => $ringkasanPembayaran->total_piutang,
            'statusOptions' => $statusOptions,
            'paymentStatusOptions' => $paymentStatusOptions,
            'filters' => $filters,
        ]);
    }

    public function updateStatus(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:Sedang Disewa,Selesai,Dibatalkan',
            'denda' => 'nullable|integer|min:1000',
            'biaya_kerusakan' => ['nullable', 'numeric', 'min:0', 'decimal:0,2', 'regex:/^\d+(?:\.\d{1,2})?$/D'],
        ], [
            'denda.min' => 'Denda minimum adalah Rp 1.000,00.',
        ]);

        DB::transaction(function () use ($validated, $transaksi) {
            $transaksi = Transaksi::query()
                ->whereKey($transaksi->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $statusLama = $transaksi->status;
            $statusBaru = $validated['status'];

            if ($statusBaru === 'Dibatalkan' && $transaksi->status_pembayaran === 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'status' => 'Tolak atau verifikasi pengajuan pembayaran sebelum membatalkan transaksi.',
                ]);
            }

            if ($statusBaru === 'Dibatalkan') {
                $transaksi->nominal_diajukan = '0.00';
            }

            if (in_array($statusBaru, ['Selesai', 'Dibatalkan'], true)
                && ! in_array($statusLama, ['Selesai', 'Dibatalkan'], true)) {
                $transaksi->alat->increment('stok', $transaksi->jumlah);
            }

            $transaksi->status = $statusBaru;
            $transaksi->denda = $validated['denda'] ?? $transaksi->denda;
            $transaksi->biaya_kerusakan = $validated['biaya_kerusakan'] ?? $transaksi->biaya_kerusakan;
            $transaksi->refreshPaymentStatus();
            $transaksi->save();
        });

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function updatePayment(UpdatePaymentRequest $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $transaksi) {
            $transaksi = Transaksi::query()
                ->whereKey($transaksi->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status === 'Dibatalkan') {
                throw ValidationException::withMessages([
                    'nominal_bayar' => 'Pembayaran tidak dapat dicatat untuk transaksi yang dibatalkan.',
                ]);
            }

            $transaksi->refreshPaymentStatus();
            $nominalBayar = Transaksi::amountToCents($validated['nominal_bayar']);

            if ($nominalBayar > $transaksi->sisaTagihanInCents()) {
                throw ValidationException::withMessages([
                    'nominal_bayar' => 'Nominal pembayaran melebihi sisa tagihan.',
                ]);
            }

            if ($transaksi->sisaTagihanInCents() === 0) {
                throw ValidationException::withMessages([
                    'nominal_bayar' => 'Transaksi ini sudah lunas.',
                ]);
            }

            $transaksi->jumlah_dibayar = Transaksi::centsToAmount(
                $transaksi->jumlahDibayarInCents() + $nominalBayar
            );
            $transaksi->nominal_diajukan = '0.00';
            $transaksi->metode_pembayaran = $validated['metode_pembayaran'];
            $tanggalBayar = now();
            $transaksi->tanggal_bayar = $tanggalBayar;

            $catatan = trim($validated['catatan_pembayaran'] ?? '');
            $barisPembayaran = '['.$tanggalBayar->format('Y-m-d H:i:s').'] '
                .'Rp '.number_format($nominalBayar / 100, 2, ',', '.').' via '
                .str_replace('_', ' ', $validated['metode_pembayaran']);

            if ($catatan !== '') {
                $barisPembayaran .= ' - '.$catatan;
            }

            $transaksi->catatan_pembayaran = trim(
                ($transaksi->catatan_pembayaran ? $transaksi->catatan_pembayaran.PHP_EOL : '').$barisPembayaran
            );
            $transaksi->refreshPaymentStatus();
            $transaksi->save();
        });

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function nota(Transaksi $transaksi): View
    {
        abort_if($transaksi->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);
        $transaksi->load(['user', 'alat']);

        return view('transaksi.nota', compact('transaksi'));
    }

    private function uploadPaymentProof(UploadedFile $file, Transaksi $transaksi): string
    {
        $supabaseUrl = rtrim((string) config('services.supabase_storage.url'), '/');
        $supabaseKey = (string) config('services.supabase_storage.key');
        $bucket = (string) config('services.supabase_storage.bucket');

        if ($supabaseUrl === '' || $supabaseKey === '' || $bucket === '') {
            throw ValidationException::withMessages([
                'bukti_pembayaran' => 'Konfigurasi Supabase Storage belum lengkap.',
            ]);
        }

        $path = 'transaksi/'.$transaksi->id.'/'.Str::uuid().'.'.$file->extension();
        $mimeType = $file->getMimeType();
        $response = Http::timeout(15)->withHeaders([
            'Authorization' => 'Bearer '.$supabaseKey,
            'apikey' => $supabaseKey,
            'Content-Type' => $mimeType,
        ])->withBody(file_get_contents($file->getRealPath()), $mimeType)
            ->put("{$supabaseUrl}/storage/v1/object/{$bucket}/{$path}");

        if ($response->failed()) {
            throw ValidationException::withMessages([
                'bukti_pembayaran' => 'Gagal mengunggah bukti pembayaran ke storage.',
            ]);
        }

        return $path;
    }

    private function appendPaymentNote(?string $currentNote, string $newNote): string
    {
        return trim(($currentNote ? $currentNote.PHP_EOL : '').$newNote);
    }
}
