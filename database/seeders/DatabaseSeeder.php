<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Pengelola Bank Sampah',
            'email' => 'admin@banksampah.desa',
            'nik' => 'admin',
            'role' => 'admin',
            'password' => bcrypt('admin123'),
        ]);

        // Default Village Settings
        $settings = [
            'village_name' => 'Desa Sukamaju',
            'village_district' => 'Kecamatan Kemakmuran',
            'village_slogan' => 'Ubah Sampah Jadi Berkah, Mewujudkan Desa Sejahtera',
            'village_address' => 'Balai RT 02 / RW 01 Desa Sukamaju',
            'village_email' => 'info@banksampah.desa',
            'village_phone' => '08123456789',
        ];

        foreach ($settings as $key => $val) {
            \App\Models\Setting::create([
                'key' => $key,
                'value' => $val
            ]);
        }

        // Sample Waste Categories
        $categories = [
            ['name' => 'Plastik (PET/Gelas)', 'price_per_kg' => 3000],
            ['name' => 'Kertas & Kardus', 'price_per_kg' => 2000],
            ['name' => 'Logam & Besi', 'price_per_kg' => 6000],
            ['name' => 'Kaca & Botol', 'price_per_kg' => 1500],
            ['name' => 'Minyak Jelantah', 'price_per_kg' => 5000],
        ];

        foreach ($categories as $cat) {
            \App\Models\WasteCategory::create($cat);
        }

        // Sample Warga 1: Budi Santoso
        // Password: budi12051994
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'nik' => '1234567890123456',
            'role' => 'warga',
            'birth_date' => '1994-05-12',
            'address' => 'RT 02 / RW 01, Desa Sukamaju',
            'phone' => '08123456789',
            'balance' => 15000,
            'password' => bcrypt('budi12051994'),
        ]);

        // Sample Warga 2: Siti Aminah
        // Password: siti12121995
        User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'nik' => '3201011212950002',
            'role' => 'warga',
            'birth_date' => '1995-12-12',
            'address' => 'RT 04 / RW 02, Desa Sukamaju',
            'phone' => '087766554433',
            'balance' => 25000,
            'password' => bcrypt('siti12121995'),
        ]);
    }
}
