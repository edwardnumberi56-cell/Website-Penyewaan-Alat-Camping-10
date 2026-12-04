<?php

namespace Tests\Feature\Api;

use App\Models\Alat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlatApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_catalog_resources(): void
    {
        for ($index = 1; $index <= 13; $index++) {
            $this->createAlat("Alat {$index}");
        }

        $this->getJson('/api/v1/alats')
            ->assertOk()
            ->assertJsonCount(12, 'data')
            ->assertJsonPath('meta.per_page', 12)
            ->assertJsonPath('meta.total', 13)
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'nama_alat',
                    'kategori',
                    'deskripsi',
                    'harga_per_hari',
                    'stok',
                    'gambar',
                ]],
            ]);
    }

    public function test_show_returns_the_requested_catalog_item(): void
    {
        $alat = $this->createAlat('Tenda Dome 2 Orang');

        $this->getJson("/api/v1/alats/{$alat->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $alat->id)
            ->assertJsonPath('data.nama_alat', 'Tenda Dome 2 Orang')
            ->assertJsonPath('data.harga_per_hari', 35000);
    }

    public function test_show_returns_404_for_a_missing_catalog_item(): void
    {
        $this->getJson('/api/v1/alats/999')
            ->assertNotFound();
    }

    private function createAlat(string $namaAlat): Alat
    {
        return Alat::query()->create([
            'nama_alat' => $namaAlat,
            'kategori' => 'Tenda',
            'deskripsi' => 'Tenda untuk kegiatan camping.',
            'harga_per_hari' => 35000,
            'stok' => 4,
        ]);
    }
}
