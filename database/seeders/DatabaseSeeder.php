<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AlatCamping;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin Basecamp',
            'email' => 'admin@camp.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'alamat' => 'Basecamp Utama',
            'role' => 'admin',
        ]);

        // Akun Penyewa Dummy
        User::create([
            'name' => 'Budi Pendaki',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '089876543210',
            'alamat' => 'Jl. Merdeka No. 10',
            'role' => 'user',
        ]);

        // Data Alat Camping
        AlatCamping::insert([
            [
                'nama_alat' => 'Tenda Dome Kapasitas 4 Orang',
                'kategori' => 'Tenda',
                'deskripsi' => 'Double layer, waterproof, frame alloy, cocok untuk pendakian gunung.',
                'harga_per_hari' => 45000,
                'stok' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_alat' => 'Carrier Eiger 60L',
                'kategori' => 'Tas & Carrier',
                'deskripsi' => 'Dilengkapi rain cover dan backsystem nyaman untuk perjalanan multi-hari.',
                'harga_per_hari' => 35000,
                'stok' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_alat' => 'Kompor Portable + Nesting',
                'kategori' => 'Alat Masak',
                'deskripsi' => 'Paket kompor gas mini windproof lengkap dengan panci nesting set.',
                'harga_per_hari' => 20000,
                'stok' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}