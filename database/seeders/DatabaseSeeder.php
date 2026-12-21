<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriMobil;
use App\Models\Sopir;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['City Car', 'MPV', 'Sedan', 'SUV', 'Premium'] as $namaKategori) {
            KategoriMobil::firstOrCreate(
                ['slug' => Str::slug($namaKategori)],
                ['nama_kategori' => $namaKategori]
            );
        }

        foreach ([
            ['nama_sopir' => 'Hendro Wijaya', 'phone' => '081234560101', 'no_sim' => 'SIM-A-DEMO-001', 'alamat' => 'Malang', 'tarif_per_hari' => 150000, 'status' => 'Tersedia'],
            ['nama_sopir' => 'Rizky Pratama', 'phone' => '081234560102', 'no_sim' => 'SIM-A-DEMO-002', 'alamat' => 'Kota Batu', 'tarif_per_hari' => 150000, 'status' => 'Tersedia'],
            ['nama_sopir' => 'Slamet Riyadi', 'phone' => '081234560103', 'no_sim' => 'SIM-A-DEMO-003', 'alamat' => 'Kabupaten Malang', 'tarif_per_hari' => 175000, 'status' => 'Tersedia'],
        ] as $driver) {
            Sopir::firstOrCreate(['phone' => $driver['phone']], $driver);
        }

        User::updateOrCreate(
            ['email' => 'admin@rentdrive.com'],
            [
                'name' => 'Administrator',
                'password' => 'Admin12345',
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
