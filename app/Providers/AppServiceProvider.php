<?php

namespace App\Providers;

use App\Models\BrandSetting;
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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || request()->isSecure() || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view): void {
            try {
                $brandSetting = BrandSetting::current();
            } catch (\Throwable $e) {
                $brandSetting = (object) BrandSetting::defaults();
            }
            $view->with('brandSetting', $brandSetting);
        });
    }
}
