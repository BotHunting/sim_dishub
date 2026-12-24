<?php

namespace App\Providers;

use App\Models\PengaturanInstansi;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Helper global (safe_return_url dkk.) — juga terdaftar di
        // composer.json "autoload.files"; require_once di sini menjamin
        // helper tersedia tanpa menunggu regenerate autoload.
        require_once app_path('Support/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Variabel $instansi (identitas white-label) tersedia di semua view.
        try {
            $instansi = PengaturanInstansi::current();
        } catch (\Throwable) {
            $instansi = PengaturanInstansi::make(PengaturanInstansi::DEFAULTS);
        }
        View::share('instansi', $instansi);
    }
}
