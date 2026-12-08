<?php

use App\Http\Controllers\GateController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('giris', [GateController::class, 'form'])->name('gate.form');
Route::post('giris', [GateController::class, 'login'])->middleware('throttle:20,1')->name('gate.login');
Route::post('cikis', [GateController::class, 'logout'])->name('gate.logout');

Route::get('robots.txt', [SeoController::class, 'robots']);

Route::middleware('staging.gate')->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('urunler', [SiteController::class, 'products'])->name('products');
    Route::get('ara', [SiteController::class, 'search'])->middleware('throttle:60,1')->name('search');
    Route::get('iletisim', [SiteController::class, 'contact'])->name('contact');
    Route::get('hakkimizda', [SiteController::class, 'about'])->name('about');
    Route::get('markalar', [SiteController::class, 'brands'])->name('brands');
    Route::get('teklif-al', [SiteController::class, 'quote'])->name('quote');
    Route::post('teklif/gonder', [QuoteController::class, 'store'])->middleware('throttle:5,10')->name('quote.store');
    Route::get('teklif/urunler.json', function () {
        return response()->json(\App\Support\Catalog::quoteTree())->header('Cache-Control', 'private, max-age=3600');
    })->name('quote.data');
    Route::get('sitemap.xml', [SeoController::class, 'sitemap']);
    Route::get('llms.txt', [SeoController::class, 'llms']);
    Route::get('{slug}', [SiteController::class, 'resolve'])->where('slug', '[a-z0-9\-]+')->name('resolve');
});
