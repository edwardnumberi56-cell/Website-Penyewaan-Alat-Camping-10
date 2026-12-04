<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TransaksiPembayaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_initializes_a_due_balance_and_ignores_customer_payment_fields(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $alat = Alat::create([
            'nama_alat' => 'Tenda',
            'kategori' => 'Tenda',
            'harga_per_hari' => 10000,
            'stok' => 2,
        ]);
        $tanggalSewa = now()->addDay()->toDateString();
        $tanggalKembali = now()->addDays(3)->toDateString();

        $this->actingAs($penyewa)
            ->post(route('transaksi.store', $alat), [
                'tanggal_sewa' => $tanggalSewa,
                'tanggal_kembali' => $tanggalKembali,
                'jumlah' => 1,
                'status_pembayaran' => 'lunas',
                'jumlah_dibayar' => 20000,
                'sisa_tagihan' => 0,
            ])
            ->assertRedirect(route('transaksi.riwayat'));

        $transaksi = Transaksi::query()->firstOrFail();

        $this->assertSame('belum_bayar', $transaksi->status_pembayaran);
        $this->assertSame('0.00', $transaksi->jumlah_dibayar);
        $this->assertSame('20000.00', $transaksi->sisa_tagihan);
        $this->assertSame(1, $alat->fresh()->stok);
    }

    public function test_admin_can_record_a_partial_payment_then_settle_the_balance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTransaksi([
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.transaksi.payment', $transaksi), [
                'metode_pembayaran' => 'qris',
                'nominal_bayar' => '400.50',
                'catatan_pembayaran' => 'DP pertama',
                'status_pembayaran' => 'lunas',
                'jumlah_dibayar' => 99999,
                'sisa_tagihan' => 0,
            ])
            ->assertRedirect();

        $transaksi->refresh();
        $this->assertSame('400.50', $transaksi->jumlah_dibayar);
        $this->assertSame('599.50', $transaksi->sisa_tagihan);
        $this->assertSame('dp', $transaksi->status_pembayaran);
        $this->assertSame('qris', $transaksi->metode_pembayaran);
        $this->assertNotNull($transaksi->tanggal_bayar);
        $this->assertStringContainsString('DP pertama', $transaksi->catatan_pembayaran);

        $this->post(route('admin.transaksi.payment', $transaksi), [
            'metode_pembayaran' => 'transfer_bank',
            'nominal_bayar' => '599.50',
        ])->assertRedirect();

        $transaksi->refresh();
        $this->assertSame('1000.00', $transaksi->jumlah_dibayar);
        $this->assertSame('0.00', $transaksi->sisa_tagihan);
        $this->assertSame('lunas', $transaksi->status_pembayaran);
    }

    public function test_customer_submission_is_pending_until_staff_verifies_it(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);
        config([
            'services.camprent_payment.bank_accounts' => [
                'BCA' => ['account_name' => 'CampRent', 'account_number' => '1234567890'],
            ],
            'services.supabase_storage.url' => 'https://storage.example.test',
            'services.supabase_storage.key' => 'test-key',
            'services.supabase_storage.bucket' => 'bukti-bayar',
        ]);
        Http::fake([
            'https://storage.example.test/storage/v1/object/*' => Http::response([], 200),
        ]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.pay', $transaksi), [
                'metode_pembayaran' => 'transfer_bank',
                'bank_tujuan' => 'BCA',
                'nama_pengirim' => 'Penyewa CampRent',
                'nominal_bayar' => '400.50',
                'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertRedirect(route('transaksi.show', $transaksi));

        $transaksi->refresh();
        $this->assertSame('menunggu_verifikasi', $transaksi->status_pembayaran);
        $this->assertSame('0.00', $transaksi->jumlah_dibayar);
        $this->assertSame('1000.00', $transaksi->sisa_tagihan);
        $this->assertSame('400.50', $transaksi->nominal_diajukan);
        $this->assertSame('BCA', $transaksi->bank_tujuan);
        $this->assertSame('Penyewa CampRent', $transaksi->nama_pengirim);
        $this->assertStringStartsWith('transaksi/'.$transaksi->id.'/', $transaksi->bukti_pembayaran);
        $this->assertSame('Menunggu Verifikasi', $transaksi->status);
        Http::assertSent(fn ($request): bool => str_contains($request->url(), '/storage/v1/object/bukti-bayar/'));
    }

    public function test_customer_can_submit_a_formatted_amount_to_any_supported_bank_without_account_configuration(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 50000,
            'sisa_tagihan' => '50000.00',
        ]);
        config(['services.camprent_payment.bank_accounts' => []]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.pay', $transaksi), [
                'metode_pembayaran' => 'transfer_bank',
                'bank_tujuan' => 'CIMB Niaga',
                'nama_pengirim' => 'Penyewa CampRent',
                'nominal_bayar' => '30.000',
            ])
            ->assertRedirect(route('transaksi.show', $transaksi));

        $transaksi->refresh();
        $this->assertSame('menunggu_verifikasi', $transaksi->status_pembayaran);
        $this->assertSame('30000.00', $transaksi->nominal_diajukan);
        $this->assertSame('CIMB Niaga', $transaksi->bank_tujuan);
        $this->assertSame('0.00', $transaksi->jumlah_dibayar);
    }

    public function test_payment_page_lists_all_supported_banks_without_unconfigured_placeholders(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);
        config(['services.camprent_payment.bank_accounts' => []]);

        $response = $this->actingAs($penyewa)
            ->get(route('transaksi.show', $transaksi));

        $response->assertOk()
            ->assertSee('value="BRI"', false)
            ->assertSee('value="BCA"', false)
            ->assertSee('value="Mandiri"', false)
            ->assertSee('value="BNI"', false)
            ->assertSee('value="BSI"', false)
            ->assertSee('value="CIMB Niaga"', false)
            ->assertSee('value="Permata"', false)
            ->assertSee('value="Bank Lainnya"', false)
            ->assertSee('Bayar Langsung di Toko')
            ->assertDontSee('belum dikonfigurasi')
            ->assertDontSee('belum tersedia');
    }

    public function test_customer_payment_submission_rejects_non_image_proofs(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);
        config([
            'services.camprent_payment.bank_accounts' => [
                'BCA' => ['account_name' => 'CampRent', 'account_number' => '1234567890'],
            ],
        ]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.pay', $transaksi), [
                'metode_pembayaran' => 'transfer_bank',
                'bank_tujuan' => 'BCA',
                'nama_pengirim' => 'Penyewa CampRent',
                'nominal_bayar' => '100',
                'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 20, 'application/pdf'),
            ])
            ->assertSessionHasErrors('bukti_pembayaran');

        $this->assertSame('belum_bayar', $transaksi->fresh()->status_pembayaran);
        $this->assertSame('0.00', $transaksi->fresh()->nominal_diajukan);
    }

    public function test_customer_can_record_a_shop_payment_plan_without_crediting_it_as_paid(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.pay', $transaksi), [
                'metode_pembayaran' => 'bayar_di_toko',
                'nominal_bayar' => '500',
                'catatan_pembayaran' => 'Bayar saat pengambilan',
            ])
            ->assertRedirect(route('transaksi.show', $transaksi));

        $transaksi->refresh();
        $this->assertSame('bayar_di_toko', $transaksi->metode_pembayaran);
        $this->assertSame('belum_bayar', $transaksi->status_pembayaran);
        $this->assertSame('0.00', $transaksi->jumlah_dibayar);
        $this->assertSame('500.00', $transaksi->nominal_diajukan);
        $this->assertSame('1000.00', $transaksi->sisa_tagihan);
    }

    public function test_penyewa_role_can_submit_their_own_payment(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.pay', $transaksi), [
                'metode_pembayaran' => 'bayar_di_toko',
                'nominal_bayar' => '500',
            ])
            ->assertRedirect(route('transaksi.show', $transaksi));

        $this->assertSame('500.00', $transaksi->fresh()->nominal_diajukan);
    }

    public function test_legacy_user_role_can_submit_payment_only_for_their_own_transaction(): void
    {
        $legacyRenter = User::factory()->create(['role' => 'user']);
        $transaksiMilikLegacyRenter = $this->createTransaksi([
            'user_id' => $legacyRenter->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);
        $transaksiMilikOrangLain = $this->createTransaksi([
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($legacyRenter)
            ->post(route('transaksi.payment-method', $transaksiMilikLegacyRenter), [
                'metode_pembayaran' => 'qris',
            ])
            ->assertRedirect(route('transaksi.show', $transaksiMilikLegacyRenter));

        $this->post(route('transaksi.pay', $transaksiMilikLegacyRenter), [
            'metode_pembayaran' => 'bayar_di_toko',
            'nominal_bayar' => '500',
        ])->assertRedirect(route('transaksi.show', $transaksiMilikLegacyRenter));

        $this->post(route('transaksi.pay', $transaksiMilikOrangLain), [
            'metode_pembayaran' => 'bayar_di_toko',
            'nominal_bayar' => '500',
        ])->assertForbidden();

        $this->assertSame('500.00', $transaksiMilikLegacyRenter->fresh()->nominal_diajukan);
        $this->assertSame('0.00', $transaksiMilikOrangLain->fresh()->nominal_diajukan);
    }

    public function test_staff_can_approve_a_partial_customer_payment(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $transaksi = $this->createTransaksi([
            'total_harga' => 1000000,
            'sisa_tagihan' => '1000000.00',
            'metode_pembayaran' => 'transfer_bank',
            'bank_tujuan' => 'CIMB Niaga',
            'status_pembayaran' => 'menunggu_verifikasi',
            'nominal_diajukan' => '600.00',
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.transaksi.verify-payment', $transaksi), [
                'aksi' => 'terima',
                'nominal_diterima' => '550.000',
                'metode_pembayaran' => 'transfer_bank',
                'bank_tujuan' => 'CIMB Niaga',
            ])
            ->assertRedirect();

        $transaksi->refresh();
        $this->assertSame('550000.00', $transaksi->jumlah_dibayar);
        $this->assertSame('450000.00', $transaksi->sisa_tagihan);
        $this->assertSame('dp', $transaksi->status_pembayaran);
        $this->assertSame('CIMB Niaga', $transaksi->bank_tujuan);
        $this->assertSame('0.00', $transaksi->nominal_diajukan);
        $this->assertNotNull($transaksi->tanggal_bayar);
    }

    public function test_staff_can_reject_a_pending_payment_without_erasing_a_verified_down_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTransaksi([
            'total_harga' => 1000,
            'jumlah_dibayar' => '250.00',
            'sisa_tagihan' => '750.00',
            'status_pembayaran' => 'menunggu_verifikasi',
            'nominal_diajukan' => '300.00',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.transaksi.verify-payment', $transaksi), [
                'aksi' => 'tolak',
                'catatan_pembayaran' => 'Bukti tidak terbaca',
            ])
            ->assertRedirect();

        $transaksi->refresh();
        $this->assertSame('250.00', $transaksi->jumlah_dibayar);
        $this->assertSame('750.00', $transaksi->sisa_tagihan);
        $this->assertSame('dp', $transaksi->status_pembayaran);
        $this->assertSame('0.00', $transaksi->nominal_diajukan);
        $this->assertStringContainsString('Bukti tidak terbaca', $transaksi->catatan_pembayaran);
    }

    public function test_petugas_can_record_a_payment(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $transaksi = $this->createTransaksi([
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.transaksi.payment', $transaksi), [
                'metode_pembayaran' => 'tunai',
                'nominal_bayar' => '1000',
            ])
            ->assertRedirect();

        $transaksi->refresh();
        $this->assertSame('1000.00', $transaksi->jumlah_dibayar);
        $this->assertSame('lunas', $transaksi->status_pembayaran);
    }

    public function test_payment_policy_allows_only_admin_and_petugas(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi();

        $this->assertTrue(Gate::forUser($admin)->allows('process', $transaksi));
        $this->assertTrue(Gate::forUser($petugas)->allows('process', $transaksi));
        $this->assertFalse(Gate::forUser($penyewa)->allows('process', $transaksi));
    }

    public function test_payment_cannot_exceed_the_balance_or_be_recorded_by_a_customer(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.transaksi.payment', $transaksi), [
                'metode_pembayaran' => 'tunai',
                'nominal_bayar' => '1000.01',
            ])
            ->assertSessionHasErrors([
                'nominal_bayar' => 'Nominal pembayaran melebihi sisa tagihan.',
            ]);

        $this->assertSame('0.00', $transaksi->fresh()->jumlah_dibayar);
        $this->assertSame('1000.00', $transaksi->fresh()->sisa_tagihan);

        $this->post(route('admin.transaksi.payment', $transaksi), [
            'metode_pembayaran' => 'paypal',
            'nominal_bayar' => '-1.001',
        ])->assertSessionHasErrors(['metode_pembayaran', 'nominal_bayar']);

        $this->assertSame('0.00', $transaksi->fresh()->jumlah_dibayar);

        $this->actingAs($penyewa)
            ->post(route('admin.transaksi.payment', $transaksi), [
                'metode_pembayaran' => 'tunai',
                'nominal_bayar' => '100.00',
                'status_pembayaran' => 'lunas',
            ])
            ->assertForbidden();

        $this->assertSame('belum_bayar', $transaksi->fresh()->status_pembayaran);
    }

    public function test_customer_cannot_submit_payment_for_another_customers_transaction(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.pay', $transaksi), [
                'metode_pembayaran' => 'bayar_di_toko',
                'nominal_bayar' => '100',
            ])
            ->assertForbidden();

        $this->assertSame('0.00', $transaksi->fresh()->jumlah_dibayar);
        $this->assertSame('0.00', $transaksi->fresh()->nominal_diajukan);
    }

    public function test_customer_and_staff_cannot_submit_or_accept_more_than_the_balance(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.pay', $transaksi), [
                'metode_pembayaran' => 'bayar_di_toko',
                'nominal_bayar' => '1000.01',
            ])
            ->assertSessionHasErrors('nominal_bayar');

        $this->assertSame('0.00', $transaksi->fresh()->nominal_diajukan);

        $this->actingAs($admin)
            ->post(route('admin.transaksi.verify-payment', $transaksi), [
                'aksi' => 'terima',
                'nominal_diterima' => '1000.01',
                'metode_pembayaran' => 'bayar_di_toko',
            ])
            ->assertSessionHasErrors([
                'nominal_diterima' => 'Nominal yang diterima melebihi sisa tagihan.',
            ]);

        $this->assertSame('0.00', $transaksi->fresh()->jumlah_dibayar);
    }

    public function test_customer_cannot_open_another_customers_private_payment_proof(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi(['bukti_pembayaran' => 'transaksi/1/bukti.jpg']);

        $this->actingAs($penyewa)
            ->get(route('transaksi.payment-proof', $transaksi))
            ->assertNotFound();
    }

    public function test_customer_can_only_see_their_own_payment_details(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksiMilikPenyewa = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
            'catatan_pembayaran' => 'Catatan petugas',
        ]);
        $transaksiMilikOrangLain = $this->createTransaksi([
            'total_harga' => 2000,
            'sisa_tagihan' => '2000.00',
        ]);

        $this->actingAs($penyewa)
            ->get(route('transaksi.show', $transaksiMilikPenyewa))
            ->assertOk()
            ->assertSee('Ringkasan Pembayaran')
            ->assertSee('Sisa Tagihan')
            ->assertDontSee('Catatan petugas')
            ->assertDontSee('Catat Pembayaran');

        $this->get(route('transaksi.show', $transaksiMilikOrangLain))
            ->assertNotFound();

        $this->post(route('transaksi.payment-method', $transaksiMilikOrangLain), [
            'metode_pembayaran' => 'qris',
        ])->assertForbidden();
    }

    public function test_customer_can_select_one_of_three_payment_methods_without_changing_payment_status(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $transaksi = $this->createTransaksi([
            'user_id' => $penyewa->id,
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($penyewa)
            ->post(route('transaksi.payment-method', $transaksi), [
                'metode_pembayaran' => 'e_wallet',
            ])
            ->assertSessionHasErrors('metode_pembayaran');

        foreach (['transfer_bank', 'qris', 'tunai'] as $metode) {
            $this->post(route('transaksi.payment-method', $transaksi), [
                'metode_pembayaran' => $metode,
                'status_pembayaran' => 'lunas',
                'jumlah_dibayar' => 1000,
                'sisa_tagihan' => 0,
            ])->assertRedirect(route('transaksi.show', $transaksi));

            $transaksi->refresh();
            $this->assertSame($metode, $transaksi->metode_pembayaran);
            $this->assertSame('belum_bayar', $transaksi->status_pembayaran);
            $this->assertSame('0.00', $transaksi->jumlah_dibayar);
            $this->assertSame('1000.00', $transaksi->sisa_tagihan);
        }

        config([
            'services.camprent_payment.bank_name' => 'Bank Contoh',
            'services.camprent_payment.bank_account_name' => 'CampRent',
            'services.camprent_payment.bank_account_number' => '1234567890',
            'services.camprent_payment.bank_accounts' => [
                'Bank Contoh' => ['account_name' => 'CampRent', 'account_number' => '1234567890'],
            ],
        ]);
        $transaksi->update(['metode_pembayaran' => 'transfer_bank']);

        $this->get(route('transaksi.show', $transaksi))
            ->assertOk()
            ->assertSee('Metode Pembayaran')
            ->assertSee('Bank Contoh')
            ->assertSee('1234567890')
            ->assertSee('Transfer manual dapat dilakukan dari bank mana pun')
            ->assertSee('Bukti Transfer / QRIS');
    }

    public function test_customer_payment_history_renders_without_a_blade_parse_error(): void
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);

        $this->actingAs($penyewa)
            ->get(route('transaksi.riwayat'))
            ->assertOk()
            ->assertSee('Riwayat Penyewaan Saya')
            ->assertSee('Sisa Tagihan Saya');
    }

    public function test_staff_transaction_list_renders_payment_status_and_totals(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createTransaksi([
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.transaksi.index'))
            ->assertOk()
            ->assertSee('Status Bayar')
            ->assertSee('Belum Bayar')
            ->assertSee('Total Piutang')
            ->assertSee('1.000,00')
            ->assertSee('class="rental-table-scroll"', false)
            ->assertSee('Denda min. Rp1.000')
            ->assertSee('min="1000"', false);
    }

    public function test_staff_payment_notes_are_escaped_in_the_payment_detail(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTransaksi([
            'total_harga' => 1000,
            'sisa_tagihan' => '1000.00',
            'catatan_pembayaran' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($admin)
            ->get(route('transaksi.show', $transaksi))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_return_charges_recalculate_an_already_paid_balance(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $transaksi = $this->createTransaksi([
            'status' => 'Sedang Disewa',
            'total_harga' => 1000,
            'jumlah_dibayar' => '1000.00',
            'sisa_tagihan' => '0.00',
            'status_pembayaran' => 'lunas',
        ]);
        $stokSebelumPengembalian = $transaksi->alat->stok;

        $this->actingAs($petugas)
            ->patch(route('petugas.transaksi.status', $transaksi), [
                'status' => 'Selesai',
                'denda' => 1000,
                'biaya_kerusakan' => '200.50',
            ])
            ->assertRedirect();

        $transaksi->refresh();
        $this->assertSame('1200.50', $transaksi->sisa_tagihan);
        $this->assertSame('dp', $transaksi->status_pembayaran);
        $this->assertSame($stokSebelumPengembalian + $transaksi->jumlah, $transaksi->alat->fresh()->stok);
    }

    public function test_late_fee_must_be_at_least_one_thousand_rupiah_when_provided(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $transaksi = $this->createTransaksi(['status' => 'Sedang Disewa']);

        $this->actingAs($petugas)
            ->patch(route('petugas.transaksi.status', $transaksi), [
                'status' => 'Sedang Disewa',
                'denda' => 999,
            ])
            ->assertSessionHasErrors([
                'denda' => 'Denda minimum adalah Rp 1.000,00.',
            ]);

        $this->assertSame(0, $transaksi->fresh()->denda);
    }

    public function test_pending_payment_must_be_resolved_before_transaction_cancellation(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $transaksi = $this->createTransaksi([
            'status' => 'Menunggu Verifikasi',
            'status_pembayaran' => 'menunggu_verifikasi',
            'nominal_diajukan' => '100.00',
        ]);
        $stokSebelumPembatalan = $transaksi->alat->stok;

        $this->actingAs($petugas)
            ->patch(route('petugas.transaksi.status', $transaksi), [
                'status' => 'Dibatalkan',
            ])
            ->assertSessionHasErrors([
                'status' => 'Tolak atau verifikasi pengajuan pembayaran sebelum membatalkan transaksi.',
            ]);

        $this->assertSame('Menunggu Verifikasi', $transaksi->fresh()->status);
        $this->assertSame($stokSebelumPembatalan, $transaksi->alat->fresh()->stok);
    }

    private function createTransaksi(array $attributes = []): Transaksi
    {
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $alat = Alat::create([
            'nama_alat' => 'Tenda',
            'kategori' => 'Tenda',
            'harga_per_hari' => 1000,
            'stok' => 2,
        ]);

        return Transaksi::create(array_merge([
            'user_id' => $penyewa->id,
            'alat_camping_id' => $alat->id,
            'tanggal_sewa' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
            'jumlah' => 1,
            'total_harga' => 1000,
            'status' => 'Menunggu Pembayaran',
            'denda' => 0,
            'biaya_kerusakan' => '0.00',
            'jumlah_dibayar' => '0.00',
            'sisa_tagihan' => '1000.00',
            'status_pembayaran' => 'belum_bayar',
        ], $attributes));
    }
}
