<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanBulananTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_monthly_report_and_download_pdf_and_word(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $penyewa = User::factory()->create(['role' => 'user']);
        $alat = Alat::create([
            'nama_alat' => 'Tenda',
            'kategori' => 'Tenda',
            'harga_per_hari' => 50000,
            'stok' => 3,
        ]);

        Transaksi::create([
            'user_id' => $penyewa->id,
            'alat_camping_id' => $alat->id,
            'tanggal_sewa' => '2026-11-15',
            'tanggal_kembali' => '2026-11-17',
            'jumlah' => 1,
            'total_harga' => 100000,
            'denda' => 5000,
            'status' => 'Selesai',
        ]);

        Transaksi::create([
            'user_id' => $penyewa->id,
            'alat_camping_id' => $alat->id,
            'tanggal_sewa' => '2026-10-15',
            'tanggal_kembali' => '2026-10-16',
            'jumlah' => 1,
            'total_harga' => 50000,
            'status' => 'Selesai',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.index', ['bulan' => '2026-11']))
            ->assertOk()
            ->assertSee('2026-11-15')
            ->assertDontSee('2026-10-15')
            ->assertSee('105.000');

        $pdf = $this->get(route('admin.laporan.pdf', ['bulan' => '2026-11']));
        $pdf->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=laporan-sewa-2026-11.pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());

        $this->get(route('admin.laporan.word', ['bulan' => '2026-11']))
            ->assertOk()
            ->assertHeader('content-type', 'application/msword; charset=UTF-8')
            ->assertHeader('content-disposition', 'attachment; filename="laporan-sewa-2026-11.doc"')
            ->assertSee('Laporan Penyewaan Alat Camping')
            ->assertSee('2026-11-15')
            ->assertDontSee('2026-10-15');
    }

    public function test_petugas_can_view_monthly_report_and_regular_users_cannot(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $penyewa = User::factory()->create(['role' => 'user']);

        $this->actingAs($petugas)
            ->get(route('petugas.laporan.index', ['bulan' => '2026-11']))
            ->assertOk();

        $this->actingAs($penyewa)
            ->get(route('admin.laporan.index', ['bulan' => '2026-11']))
            ->assertForbidden();

        $this->actingAs($penyewa)
            ->get(route('petugas.laporan.index', ['bulan' => '2026-11']))
            ->assertForbidden();
    }
}
