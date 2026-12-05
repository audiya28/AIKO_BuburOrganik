<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $compiledViewPath = env('VIEW_COMPILED_PATH');

        if (is_string($compiledViewPath) && $compiledViewPath !== '' && ! is_dir($compiledViewPath)) {
            @mkdir($compiledViewPath, 0777, true);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (! is_writable(storage_path())) {
            $dompdfFontDir = '/tmp/dompdf-fonts';
            if (! is_dir($dompdfFontDir)) {
                @mkdir($dompdfFontDir, 0777, true);
            }
            config([
                'dompdf.options.font_dir' => $dompdfFontDir,
                'dompdf.options.font_cache' => $dompdfFontDir,
            ]);
        }

        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        $this->ensureDatabaseBootstrapped();

        // Membagikan data profil perusahaan ke seluruh tampilan publik
        View::composer(['layouts.app', 'partials.header', 'partials.footer', 'page.*'], function ($view) {
            $companyProfile = Schema::hasTable('company_profiles')
                ? CompanyProfile::first()
                : null;

            $view->with('companyProfile', $companyProfile);
        });
    }

    /**
     * Menjalankan migrasi dan seeder awal sekali saja jika AUTO_MIGRATE aktif dan tabel belum ada.
     */
    protected function ensureDatabaseBootstrapped(): void
    {
        if (
            $this->app->runningInConsole()
            || $this->app->runningUnitTests()
            || ! filter_var(env('AUTO_MIGRATE', false), FILTER_VALIDATE_BOOLEAN)
        ) {
            return;
        }

        $markerFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . '.aiko_db_ready';
        if (file_exists($markerFile)) {
            return;
        }

        try {
            if (! Schema::hasTable('users')) {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--force' => true]);
            }

            @file_put_contents($markerFile, 'ok');
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
