<?php

namespace App\Http\Requests;

use App\Models\Transaksi;
use Illuminate\Foundation\Http\FormRequest;

class SelectPaymentMethodRequest extends FormRequest
{
    public function authorize(): bool
    {
        $transaksi = $this->route('transaksi');

        return $transaksi instanceof Transaksi
            && ($this->user()?->can('pay', $transaksi) ?? false);
    }

    public function rules(): array
    {
        return [
            'metode_pembayaran' => ['required', 'in:transfer_bank,qris,bayar_di_toko,tunai'],
        ];
    }
}
