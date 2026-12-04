<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Admin CampRent', 'email' => 'admin@gmail.com', 'role' => 'admin'],
            ['name' => 'Petugas CampRent', 'email' => 'petugas@gmail.com', 'role' => 'petugas'],
            ['name' => 'Penyewa CampRent', 'email' => 'penyewa@gmail.com', 'role' => 'penyewa'],
            ['name' => 'Penyewa CampRent 2', 'email' => 'penyewa2@gmail.com', 'role' => 'penyewa'],
        ] as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password123'),
                    'role' => $account['role'],
                ],
            );
        }

        foreach ($this->campingGear() as $gear) {
            Alat::updateOrCreate(
                ['nama_alat' => $gear['nama_alat']],
                $gear,
            );
        }
    }

    /**
     * @return list<array{nama_alat: string, kategori: string, deskripsi: string, harga_per_hari: int, stok: int}>
     */
    private function campingGear(): array
    {
        return [
            ['nama_alat' => 'Tenda Dome 2 Orang', 'kategori' => 'Tenda & Shelter', 'deskripsi' => 'Tenda dome dua orang tahan hujan.', 'harga_per_hari' => 35000, 'stok' => 8],
            ['nama_alat' => 'Tenda Dome 4 Orang', 'kategori' => 'Tenda & Shelter', 'deskripsi' => 'Tenda dome empat orang untuk pendakian.', 'harga_per_hari' => 50000, 'stok' => 8],
            ['nama_alat' => 'Tenda Tunnel 6 Orang', 'kategori' => 'Tenda & Shelter', 'deskripsi' => 'Tenda tunnel keluarga dengan ruang depan.', 'harga_per_hari' => 85000, 'stok' => 4],
            ['nama_alat' => 'Flysheet 3 x 4 Meter', 'kategori' => 'Tenda & Shelter', 'deskripsi' => 'Flysheet serbaguna untuk perlindungan hujan.', 'harga_per_hari' => 15000, 'stok' => 12],
            ['nama_alat' => 'Carrier 40 Liter', 'kategori' => 'Carrier / Ransel', 'deskripsi' => 'Carrier ringkas untuk perjalanan singkat.', 'harga_per_hari' => 25000, 'stok' => 8],
            ['nama_alat' => 'Carrier 60 Liter', 'kategori' => 'Carrier / Ransel', 'deskripsi' => 'Carrier pendakian 60 liter dengan rain cover.', 'harga_per_hari' => 35000, 'stok' => 8],
            ['nama_alat' => 'Carrier 80 Liter', 'kategori' => 'Carrier / Ransel', 'deskripsi' => 'Carrier kapasitas besar untuk ekspedisi.', 'harga_per_hari' => 45000, 'stok' => 5],
            ['nama_alat' => 'Sleeping Bag Hangat', 'kategori' => 'Sleeping Gear', 'deskripsi' => 'Sleeping bag untuk suhu dingin pegunungan.', 'harga_per_hari' => 18000, 'stok' => 15],
            ['nama_alat' => 'Matras Gulung', 'kategori' => 'Sleeping Gear', 'deskripsi' => 'Matras ringan untuk alas tidur.', 'harga_per_hari' => 8000, 'stok' => 20],
            ['nama_alat' => 'Matras Angin', 'kategori' => 'Sleeping Gear', 'deskripsi' => 'Matras angin dengan pompa praktis.', 'harga_per_hari' => 20000, 'stok' => 8],
            ['nama_alat' => 'Kompor Portable', 'kategori' => 'Alat Masak & Hidrasi', 'deskripsi' => 'Kompor gas portable untuk kegiatan luar ruang.', 'harga_per_hari' => 15000, 'stok' => 12],
            ['nama_alat' => 'Nesting Cookware', 'kategori' => 'Alat Masak & Hidrasi', 'deskripsi' => 'Set nesting untuk memasak di alam terbuka.', 'harga_per_hari' => 12000, 'stok' => 10],
            ['nama_alat' => 'Ketel Camping', 'kategori' => 'Alat Masak & Hidrasi', 'deskripsi' => 'Ketel aluminium ringan untuk camping.', 'harga_per_hari' => 7000, 'stok' => 10],
            ['nama_alat' => 'Jerigen Lipat 10 Liter', 'kategori' => 'Alat Masak & Hidrasi', 'deskripsi' => 'Wadah air lipat untuk basecamp.', 'harga_per_hari' => 5000, 'stok' => 15],
            ['nama_alat' => 'Headlamp LED', 'kategori' => 'Penerangan', 'deskripsi' => 'Lampu kepala LED dengan beberapa mode.', 'harga_per_hari' => 10000, 'stok' => 15],
            ['nama_alat' => 'Lampu Tenda Rechargeable', 'kategori' => 'Penerangan', 'deskripsi' => 'Lampu tenda isi ulang dengan gantungan.', 'harga_per_hari' => 12000, 'stok' => 12],
            ['nama_alat' => 'Senter Taktis', 'kategori' => 'Penerangan', 'deskripsi' => 'Senter tahan cuaca untuk perjalanan malam.', 'harga_per_hari' => 10000, 'stok' => 10],
            ['nama_alat' => 'Trekking Pole Sepasang', 'kategori' => 'Perlengkapan Pendakian', 'deskripsi' => 'Tongkat trekking aluminium yang dapat diatur.', 'harga_per_hari' => 15000, 'stok' => 10],
            ['nama_alat' => 'Raincoat Pendaki', 'kategori' => 'Perlengkapan Pendakian', 'deskripsi' => 'Jas hujan ringan untuk kegiatan pendakian.', 'harga_per_hari' => 12000, 'stok' => 12],
            ['nama_alat' => 'Gaiter Pendaki', 'kategori' => 'Perlengkapan Pendakian', 'deskripsi' => 'Pelindung kaki dari lumpur dan kerikil.', 'harga_per_hari' => 9000, 'stok' => 10],
            ['nama_alat' => 'Paket Camping Pasangan', 'kategori' => 'Paket Camping', 'deskripsi' => 'Paket tenda dua orang, matras, sleeping bag, dan lampu.', 'harga_per_hari' => 75000, 'stok' => 4],
            ['nama_alat' => 'Paket Camping Keluarga', 'kategori' => 'Paket Camping', 'deskripsi' => 'Paket tenda keluarga, alat masak, matras, dan penerangan.', 'harga_per_hari' => 140000, 'stok' => 3],
        ];
    }
}
