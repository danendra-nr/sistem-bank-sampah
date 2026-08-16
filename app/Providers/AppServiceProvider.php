<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            $settings = [
                'village_name' => \App\Models\Setting::getVal('village_name', 'Desa Sukamaju'),
                'village_district' => \App\Models\Setting::getVal('village_district', 'Kecamatan Kemakmuran'),
                'village_slogan' => \App\Models\Setting::getVal('village_slogan', 'Ubah Sampah Jadi Berkah, Mewujudkan Desa Sejahtera'),
                'village_address' => \App\Models\Setting::getVal('village_address', 'Balai RT 02 / RW 01 Desa Sukamaju'),
                'village_email' => \App\Models\Setting::getVal('village_email', 'info@banksampah.desa'),
                'village_phone' => \App\Models\Setting::getVal('village_phone', '08123456789'),
            ];
            \Illuminate\Support\Facades\View::share('village', $settings);
        } else {
            \Illuminate\Support\Facades\View::share('village', [
                'village_name' => 'Desa Sukamaju',
                'village_district' => 'Kecamatan Kemakmuran',
                'village_slogan' => 'Ubah Sampah Jadi Berkah, Mewujudkan Desa Sejahtera',
                'village_address' => 'Balai RT 02 / RW 01 Desa Sukamaju',
                'village_email' => 'info@banksampah.desa',
                'village_phone' => '08123456789',
            ]);
        }
    }
}
