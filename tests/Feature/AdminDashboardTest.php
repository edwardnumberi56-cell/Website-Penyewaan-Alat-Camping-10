<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_database_statistics_and_recent_transaction_statuses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $penyewa = User::factory()->create(['role' => 'penyewa']);
        $alat = Alat::query()->create([
            'nama_alat' => 'Tenda Dome',
            'kategori' => 'Tenda',
            'harga_per_hari' => 25000,
            'stok' => 4,
        ]);

        Transaksi::query()->create([
            'user_id' => $penyewa->id,
            'alat_camping_id' => $alat->id,
            'tanggal_sewa' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
            'jumlah' => 1,
            'total_harga' => 50000,
            'denda' => 2000,
            'status' => 'Sedang Disewa',
        ]);

        Transaksi::query()->create([
            'user_id' => $penyewa->id,
            'alat_camping_id' => $alat->id,
            'tanggal_sewa' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(2)->toDateString(),
            'jumlah' => 1,
            'total_harga' => 25000,
            'status' => 'Menunggu Verifikasi',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rp 52.000')
            ->assertSeeText('1 Jenis Alat')
            ->assertSee('4 unit total dalam inventaris')
            ->assertSee('Menunggu Verifikasi')
            ->assertSee('Sedang Disewa')
            ->assertSee('dashboard-status--verification', false)
            ->assertSee(route('admin.alat.create'))
            ->assertSee(route('admin.transaksi.index'))
            ->assertSee(route('admin.laporan.index'))
            ->assertSee(route('admin.users.index'));
    }

    public function test_petugas_dashboard_uses_petugas_action_routes_and_hides_role_management(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($petugas)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee(route('petugas.alat.create'))
            ->assertSee(route('petugas.transaksi.index'))
            ->assertSee(route('petugas.laporan.index'))
            ->assertDontSee('Kelola Role');
    }
}
