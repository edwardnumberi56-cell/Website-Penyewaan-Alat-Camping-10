<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_filter_transactions_by_renter_gear_status_payment_and_overlapping_period(): void
    {
        $staff = User::factory()->create(['role' => 'petugas']);
        $renter = User::factory()->create([
            'name' => 'Rina Anwar',
            'role' => 'penyewa',
        ]);
        $otherRenter = User::factory()->create([
            'name' => 'Dina Putri',
            'role' => 'penyewa',
        ]);
        $tent = $this->createAlat('Tenda Dome');
        $carrier = $this->createAlat('Carrier 60L');

        $matchingTransaction = $this->createTransaksi($renter, $tent, [
            'tanggal_sewa' => '2026-01-10',
            'tanggal_kembali' => '2026-01-18',
            'status' => 'Sedang Disewa',
            'status_pembayaran' => 'lunas',
        ]);
        $this->createTransaksi($renter, $tent, [
            'tanggal_sewa' => '2026-01-01',
            'tanggal_kembali' => '2026-01-05',
            'status' => 'Sedang Disewa',
            'status_pembayaran' => 'lunas',
        ]);
        $this->createTransaksi($otherRenter, $carrier, [
            'tanggal_sewa' => '2026-01-16',
            'tanggal_kembali' => '2026-01-19',
            'status' => 'Selesai',
            'status_pembayaran' => 'lunas',
        ]);

        $this->actingAs($staff)
            ->get(route('petugas.transaksi.index', [
                'penyewa' => 'Rina',
                'alat' => 'Tenda',
                'status' => 'Sedang Disewa',
                'status_pembayaran' => 'lunas',
                'dari' => '2026-01-15',
                'sampai' => '2026-01-20',
            ]))
            ->assertOk()
            ->assertSee('Rina Anwar')
            ->assertSee('Tenda Dome')
            ->assertSee('10 Jan 2026')
            ->assertDontSee('Dina Putri')
            ->assertDontSee('Carrier 60L')
            ->assertDontSee('01 Jan 2026')
            ->assertSee('Detail Pembayaran')
            ->assertSee('paymentDetail'.$matchingTransaction->id, false);
    }

    private function createAlat(string $name): Alat
    {
        return Alat::query()->create([
            'nama_alat' => $name,
            'kategori' => 'Tenda',
            'harga_per_hari' => 25000,
            'stok' => 3,
        ]);
    }

    private function createTransaksi(User $renter, Alat $alat, array $attributes = []): Transaksi
    {
        return Transaksi::query()->create(array_merge([
            'user_id' => $renter->id,
            'alat_camping_id' => $alat->id,
            'tanggal_sewa' => '2026-01-15',
            'tanggal_kembali' => '2026-01-17',
            'jumlah' => 1,
            'total_harga' => 50000,
            'denda' => 0,
            'biaya_kerusakan' => '0.00',
            'jumlah_dibayar' => '50000.00',
            'sisa_tagihan' => '0.00',
            'status_pembayaran' => 'lunas',
            'status' => 'Sedang Disewa',
        ], $attributes));
    }
}
