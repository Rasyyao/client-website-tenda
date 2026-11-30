<?php

use App\Http\Controllers\ClickEventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/layanan', [PageController::class, 'services'])->name('services');
Route::get('/layanan/{slug}', [PageController::class, 'product'])->name('services.show');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::post('/t/klik', ClickEventController::class)
    ->middleware('throttle:60,1')
    ->name('analytics.click');
