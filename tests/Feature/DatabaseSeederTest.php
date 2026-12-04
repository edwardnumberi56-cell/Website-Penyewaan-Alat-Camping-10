<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_demo_accounts_and_twenty_two_catalog_items(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(22, Alat::query()->count());
        $this->assertDatabaseHas('users', ['email' => 'admin@gmail.com', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'petugas@gmail.com', 'role' => 'petugas']);
        $this->assertDatabaseHas('users', ['email' => 'penyewa@gmail.com', 'role' => 'penyewa']);
        $this->assertDatabaseHas('users', ['email' => 'penyewa2@gmail.com', 'role' => 'penyewa']);
        $this->assertTrue(Hash::check('password123', User::query()->where('email', 'admin@gmail.com')->value('password')));
    }
}
