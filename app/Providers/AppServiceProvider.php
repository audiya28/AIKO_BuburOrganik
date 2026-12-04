<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        Paginator::useBootstrapFive();

        // Membagikan data profil perusahaan ke seluruh tampilan publik
        View::composer(['layouts.app', 'partials.header', 'partials.footer', 'page.*'], function ($view) {
            $companyProfile = Schema::hasTable('company_profiles')
                ? CompanyProfile::first()
                : null;

            $view->with('companyProfile', $companyProfile);
        });
    }
}
