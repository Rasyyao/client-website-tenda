<?php

namespace App\Providers;

use App\Models\Service;
use App\Services\ResponsiveImages;
use App\Services\SiteContent;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SiteContent::class);
        $this->app->singleton(ResponsiveImages::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function (ViewContract $view): void {
            $view->with('site', $this->app->make(SiteContent::class));
        });

        View::composer('components.site.footer', static function (ViewContract $view): void {
            $view->with(
                'footerServices',
                Service::query()
                    ->active()
                    ->orderBy('sort_order')
                    ->get(['slug', 'short_name', 'name']),
            );
        });
    }
}
