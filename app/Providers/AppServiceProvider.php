<?php

namespace App\Providers;

use App\Support\Kontak;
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
        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
        }

        // Data kontak dari admin (Pengaturan Kontak) menimpa config('seo.business')
        try {
            Kontak::terapkanKeConfig();
        } catch (\Throwable) {
            // database belum siap (mis. sebelum migrate) → tetap pakai config bawaan
        }
    }
}
