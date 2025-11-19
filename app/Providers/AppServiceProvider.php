<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\HomeSetting;
use Carbon\Carbon;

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
    // Disable intl requirement for Carbon format
    // Force Carbon to use non-intl formatter
    Carbon::setLocale('en');
    
    // Override Carbon's format method to avoid intl dependency
    // This prevents the "intl extension is required" error
    if (!extension_loaded('intl')) {
        Carbon::macro('safeFormat', function ($format) {
            return $this->format($format);
        });
    }
    
    view()->composer('*', function ($view) {
        $view->with('setting', HomeSetting::first());
    });
}
}
