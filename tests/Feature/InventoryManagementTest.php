<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_inventory_and_see_database_statistics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Alat::query()->create([
            'nama_alat' => 'Tenda Alpine',
            'kategori' => 'Tenda',
            'harga_per_hari' => 50000,
            'stok' => 3,
        ]);
        Alat::query()->create([
            'nama_alat' => 'Tenda Dome',
            'kategori' => 'Tenda',
            'harga_per_hari' => 45000,
            'stok' => 10,
        ]);
        Alat::query()->create([
            'nama_alat' => 'Kursi Lipat',
            'kategori' => 'Aksesoris',
            'harga_per_hari' => 15000,
            'stok' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.alat.index', [
                'search' => 'Tenda',
                'kategori' => 'Tenda',
                'stok' => 'menipis',
            ]))
            ->assertOk()
            ->assertSee('Tenda Alpine')
            ->assertDontSee('Tenda Dome')
            ->assertDontSee('Kursi Lipat')
            ->assertSee('Total Jenis Alat')
            ->assertSee('Total Seluruh Stok')
            ->assertSee('Kategori Alat')
            ->assertSee('Stok Menipis')
            ->assertSee('13')
            ->assertSee('1 alat ditampilkan');
    }

    public function test_inventory_create_update_and_delete_routes_remain_available(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.alat.create'))
            ->assertOk()
            ->assertSee('name="nama_alat"', false)
            ->assertSee('name="gambar"', false)
            ->assertSee('data-image-input', false);

        $this->post(route('admin.alat.store'), [
            'nama_alat' => 'Tenda Tambahan',
            'kategori' => 'Tenda',
            'harga_per_hari' => 25000,
            'stok' => 2,
            'deskripsi' => 'Tenda untuk uji CRUD',
        ])->assertRedirect(route('admin.alat.index'));

        $alat = Alat::query()->where('nama_alat', 'Tenda Tambahan')->firstOrFail();

        $this->put(route('admin.alat.update', $alat), [
            'nama_alat' => 'Tenda Tambahan Baru',
            'kategori' => 'Tenda',
            'harga_per_hari' => 30000,
            'stok' => 4,
            'deskripsi' => 'Data alat diperbarui',
        ])->assertRedirect(route('admin.alat.index'));

        $this->assertDatabaseHas('alats', [
            'id' => $alat->id,
            'nama_alat' => 'Tenda Tambahan Baru',
            'stok' => 4,
        ]);

        $this->get(route('admin.alat.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#deleteAlatModal"', false)
            ->assertSee(route('admin.alat.destroy', $alat->fresh()));

        $this->delete(route('admin.alat.destroy', $alat))
            ->assertRedirect(route('admin.alat.index'));

        $this->assertDatabaseMissing('alats', ['id' => $alat->id]);
    }
}
