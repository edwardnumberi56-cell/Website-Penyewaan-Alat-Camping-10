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
        Schema::table('transaksis', function (Blueprint $table) {
            $table->enum('metode_pembayaran', ['tunai', 'transfer_bank', 'qris', 'bayar_di_toko', 'e_wallet'])->nullable();
            $table->enum('status_pembayaran', ['belum_bayar', 'menunggu_verifikasi', 'dp', 'lunas'])->default('belum_bayar');
            $table->decimal('jumlah_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_tagihan', 12, 2)->default(0);
            $table->timestamp('tanggal_bayar')->nullable();
            $table->text('catatan_pembayaran')->nullable();
            $table->decimal('biaya_kerusakan', 12, 2)->default(0);
        });

        DB::table('transaksis')
            ->whereIn('status', ['Menunggu Pembayaran', 'Menunggu Verifikasi'])
            ->update([
                'sisa_tagihan' => DB::raw('total_harga + denda + biaya_kerusakan'),
            ]);

        DB::table('transaksis')
            ->whereIn('status', ['Sedang Disewa', 'Selesai'])
            ->update([
                'jumlah_dibayar' => DB::raw('total_harga'),
                'sisa_tagihan' => DB::raw('denda + biaya_kerusakan'),
                'status_pembayaran' => DB::raw(
                    "CASE WHEN total_harga + denda + biaya_kerusakan <= 0 THEN 'belum_bayar' WHEN denda + biaya_kerusakan > 0 THEN 'dp' ELSE 'lunas' END"
                ),
            ]);
    }

    public function down(): void
    {
        $hasPaymentData = DB::table('transaksis')
            ->where('jumlah_dibayar', '>', 0)
            ->orWhere('sisa_tagihan', '>', 0)
            ->orWhere('biaya_kerusakan', '>', 0)
            ->orWhereNotNull('metode_pembayaran')
            ->orWhereNotNull('tanggal_bayar')
            ->orWhereNotNull('catatan_pembayaran')
            ->exists();

        if ($hasPaymentData) {
            throw new RuntimeException('Payment data exists; refusing to remove the payment columns.');
        }

        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'status_pembayaran',
                'jumlah_dibayar',
                'sisa_tagihan',
                'tanggal_bayar',
                'catatan_pembayaran',
                'biaya_kerusakan',
            ]);
        });
    }
};
