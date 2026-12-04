<?php

namespace App\Http\Requests;

use App\Models\Transaksi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PayTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $transaksi = $this->route('transaksi');

        return $transaksi instanceof Transaksi
            && ($this->user()?->can('pay', $transaksi) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nominal_bayar' => Transaksi::normalizeMoneyInput($this->input('nominal_bayar')),
        ]);
    }

    public function rules(): array
    {
        $bankAccounts = config('services.camprent_payment.bank_accounts', []);
        $allowedBanks = array_unique(array_merge(Transaksi::PAYMENT_BANKS, array_keys($bankAccounts)));

        return [
            'metode_pembayaran' => ['required', Rule::in(['transfer_bank', 'qris', 'bayar_di_toko'])],
            'bank_tujuan' => [
                'exclude_unless:metode_pembayaran,transfer_bank',
                'required',
                'string',
                'max:50',
                Rule::in($allowedBanks),
            ],
            'nama_pengirim' => [
                'required_if:metode_pembayaran,transfer_bank,qris',
                'nullable',
                'string',
                'max:120',
            ],
            'nominal_bayar' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
                'decimal:0,2',
                'regex:/^\d+(?:\.\d{1,2})?$/D',
            ],
            'bukti_pembayaran' => [
                'exclude_unless:metode_pembayaran,transfer_bank,qris',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'catatan_pembayaran' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'bank_tujuan.required' => 'Pilih rekening tujuan CampRent.',
            'bank_tujuan.in' => 'Pilihan rekening tujuan tidak valid.',
            'nominal_bayar.required' => 'Masukkan nominal pembayaran.',
            'nominal_bayar.numeric' => 'Nominal pembayaran harus berupa angka.',
            'nominal_bayar.min' => 'Nominal pembayaran harus lebih dari nol.',
            'nominal_bayar.decimal' => 'Nominal pembayaran maksimal menggunakan dua angka desimal.',
            'nominal_bayar.regex' => 'Nominal pembayaran gunakan format angka, contoh 30.000 atau 30.000,50.',
        ];
    }
}
