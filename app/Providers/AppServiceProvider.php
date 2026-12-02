<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('business_settings', function () {
            try {
                return \Illuminate\Support\Facades\Cache::remember('app_business_settings', 86400, function () {
                    return \Modules\Setting\Model\BusinessSetting::all();
                });
            } catch (\Throwable $e) {}
            return collect();
        });

        $this->app->singleton('general_setting', function () {
            try {
                return \Illuminate\Support\Facades\Cache::remember('app_general_setting', 86400, function () {
                    return \Modules\Setting\Model\GeneralSetting::first();
                });
            } catch (\Throwable $e) {}
            return null;
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
    }
}
