<?php

namespace App\Http\Requests;

use App\Models\Transaksi;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nominal_bayar' => Transaksi::normalizeMoneyInput($this->input('nominal_bayar')),
        ]);
    }

    public function authorize(): bool
    {
        $transaksi = $this->route('transaksi');

        return $transaksi instanceof Transaksi
            && ($this->user()?->can('process', $transaksi) ?? false);
    }

    public function rules(): array
    {
        return [
            'metode_pembayaran' => ['required', 'in:tunai,transfer_bank,qris,bayar_di_toko'],
            'nominal_bayar' => ['required', 'numeric', 'min:0.01', 'decimal:0,2', 'regex:/^\d+(?:\.\d{1,2})?$/D'],
            'catatan_pembayaran' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
