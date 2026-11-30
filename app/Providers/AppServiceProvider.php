<?php

namespace App\Providers;

use App\Models\Service;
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
                    ->limit(4)
                    ->get(['slug', 'short_name', 'name']),
            );
        });
    }
}
