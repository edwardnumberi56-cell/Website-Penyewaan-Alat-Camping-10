<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    public const PAYMENT_BANKS = [
        'BRI',
        'BCA',
        'Mandiri',
        'BNI',
        'BSI',
        'CIMB Niaga',
        'Permata',
        'Bank Lainnya',
    ];

    protected $fillable = [
        'user_id', 'alat_camping_id', 'tanggal_sewa', 'tanggal_kembali',
        'jumlah', 'total_harga', 'bukti_bayar', 'status', 'denda',
        'metode_pembayaran', 'status_pembayaran', 'jumlah_dibayar',
        'sisa_tagihan', 'tanggal_bayar', 'catatan_pembayaran', 'biaya_kerusakan',
        'bank_tujuan', 'nama_pengirim', 'bukti_pembayaran', 'nominal_diajukan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_dibayar' => 'decimal:2',
            'sisa_tagihan' => 'decimal:2',
            'nominal_diajukan' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
            'biaya_kerusakan' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class, 'alat_camping_id');
    }

    public function getTotalBiayaAttribute(): string
    {
        return self::centsToAmount($this->totalBiayaInCents());
    }

    public function totalBiayaInCents(): int
    {
        return self::amountToCents($this->total_harga)
            + self::amountToCents($this->denda)
            + self::amountToCents($this->biaya_kerusakan ?? 0);
    }

    public function jumlahDibayarInCents(): int
    {
        return self::amountToCents($this->jumlah_dibayar ?? 0);
    }

    public function sisaTagihanInCents(): int
    {
        return self::amountToCents($this->sisa_tagihan ?? 0);
    }

    public function refreshPaymentStatus(): void
    {
        $totalBiaya = $this->totalBiayaInCents();
        $jumlahDibayar = $this->jumlahDibayarInCents();
        $sisaTagihan = max(0, $totalBiaya - $jumlahDibayar);

        $this->sisa_tagihan = self::centsToAmount($sisaTagihan);
        if ($this->status_pembayaran === 'menunggu_verifikasi'
            && self::amountToCents($this->nominal_diajukan ?? 0) > 0) {
            return;
        }

        $this->status_pembayaran = match (true) {
            $totalBiaya > 0 && $sisaTagihan === 0 => 'lunas',
            $jumlahDibayar > 0 && $sisaTagihan > 0 => 'dp',
            default => 'belum_bayar',
        };
    }

    public static function amountToCents(int|string $amount): int
    {
        $amount = (string) $amount;

        if (! preg_match('/^\d+(?:\.\d{1,2})?$/D', $amount)) {
            throw new \InvalidArgumentException('Jumlah uang harus berupa angka dengan maksimal dua angka desimal.');
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    public static function centsToAmount(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function normalizeMoneyInput(mixed $amount): mixed
    {
        if (! is_string($amount) && ! is_int($amount) && ! is_float($amount)) {
            return $amount;
        }

        $amount = (string) $amount;
        $amount = preg_replace('/\s+/u', '', trim($amount)) ?? $amount;
        $hasComma = str_contains($amount, ',');
        $hasDot = str_contains($amount, '.');

        if ($hasComma && $hasDot) {
            if (strrpos($amount, ',') > strrpos($amount, '.')) {
                return str_replace(',', '.', str_replace('.', '', $amount));
            }

            return str_replace(',', '', $amount);
        }

        if ($hasComma) {
            return preg_match('/,\d{1,2}$/D', $amount)
                ? str_replace(',', '.', $amount)
                : str_replace(',', '', $amount);
        }

        if ($hasDot && preg_match('/^\d{1,3}(?:\.\d{3})+$/D', $amount)) {
            return str_replace('.', '', $amount);
        }

        return $amount;
    }
}
