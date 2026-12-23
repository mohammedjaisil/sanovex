<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/products', 'products')->name('products');
    Route::get('/products/{slug}', 'segment')->name('segment')->where('slug', '[a-z0-9\-]+');
    Route::get('/quality', 'quality')->name('quality');
    Route::get('/market-presence', 'market')->name('market');
    Route::get('/business-opportunities', 'business')->name('business');
    Route::get('/careers', 'careers')->name('careers');
    Route::get('/privacy-policy', 'privacy')->name('privacy');
    Route::get('/disclaimer', 'disclaimer')->name('disclaimer');
    Route::get('/terms', 'terms')->name('terms');
});

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:enquiries');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Permanent redirects for likely legacy / guessed URLs.
Route::permanentRedirect('/about-us', '/about');
Route::permanentRedirect('/contact-us', '/contact');
Route::permanentRedirect('/quality-assurance', '/quality');
Route::permanentRedirect('/our-products', '/products');
Route::permanentRedirect('/why-sanovex', '/about');
