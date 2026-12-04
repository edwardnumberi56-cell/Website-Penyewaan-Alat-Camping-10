<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table): void {
            $table->string('bank_tujuan', 50)->nullable();
            $table->string('nama_pengirim', 120)->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->decimal('nominal_diajukan', 12, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasPaymentDetails = DB::table('transaksis')
            ->whereNotNull('bank_tujuan')
            ->orWhereNotNull('nama_pengirim')
            ->orWhereNotNull('bukti_pembayaran')
            ->orWhere('nominal_diajukan', '>', 0)
            ->exists();

        if ($hasPaymentDetails) {
            throw new RuntimeException('Payment verification data exists; refusing to remove the payment detail columns.');
        }

        Schema::table('transaksis', function (Blueprint $table): void {
            $table->dropColumn([
                'bank_tujuan',
                'nama_pengirim',
                'bukti_pembayaran',
                'nominal_diajukan',
            ]);
        });
    }
};
