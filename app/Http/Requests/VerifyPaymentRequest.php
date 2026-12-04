<?php

namespace App\Http\Requests;

use App\Models\Transaksi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $transaksi = $this->route('transaksi');

        return $transaksi instanceof Transaksi
            && ($this->user()?->can('process', $transaksi) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nominal_diterima' => Transaksi::normalizeMoneyInput($this->input('nominal_diterima')),
        ]);
    }

    public function rules(): array
    {
        $bankAccounts = config('services.camprent_payment.bank_accounts', []);
        $transaksi = $this->route('transaksi');
        $allowedBanks = array_merge(Transaksi::PAYMENT_BANKS, array_keys($bankAccounts));

        if ($transaksi instanceof Transaksi && $transaksi->bank_tujuan) {
            $allowedBanks[] = $transaksi->bank_tujuan;
        }

        return [
            'aksi' => ['required', Rule::in(['terima', 'tolak'])],
            'nominal_diterima' => [
                'required_if:aksi,terima',
                'nullable',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
                'decimal:0,2',
                'regex:/^\d+(?:\.\d{1,2})?$/D',
            ],
            'metode_pembayaran' => [
                'required_if:aksi,terima',
                'nullable',
                Rule::in(['transfer_bank', 'qris', 'bayar_di_toko', 'tunai']),
            ],
            'bank_tujuan' => [
                'exclude_if:aksi,tolak',
                'exclude_unless:metode_pembayaran,transfer_bank',
                'required',
                'string',
                'max:50',
                Rule::in(array_unique($allowedBanks)),
            ],
            'catatan_pembayaran' => [
                'required_if:aksi,tolak',
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'bank_tujuan.required' => 'Pilih rekening tujuan CampRent.',
            'bank_tujuan.in' => 'Pilihan rekening tujuan tidak valid.',
            'nominal_diterima.required_if' => 'Masukkan nominal pembayaran yang diterima.',
            'nominal_diterima.numeric' => 'Nominal diterima harus berupa angka.',
            'nominal_diterima.min' => 'Nominal diterima harus lebih dari nol.',
            'nominal_diterima.decimal' => 'Nominal diterima maksimal menggunakan dua angka desimal.',
            'nominal_diterima.regex' => 'Nominal diterima gunakan format angka, contoh 30.000 atau 30.000,50.',
        ];
    }
}
