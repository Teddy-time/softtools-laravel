<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExtensionUninstallController;
use App\Http\Controllers\PaddleWebhookController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\PolarCheckoutController;
use App\Http\Controllers\PolarWebhookController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PricingController::class, 'home'])->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

Route::view('/features', 'pages.features')->name('features');
// Which platforms exist is per site (config/platforms.php can be overridden), so the controller checks.
Route::get('/{platform}-folders', [PlatformController::class, 'show'])
    ->where('platform', '[a-z0-9]+')
    ->name('platform');
Route::get('/pricing', [PricingController::class, 'show'])->name('pricing');
Route::get('/checkout/success', [PricingController::class, 'success'])->name('checkout.success');

if (in_array('paddle', config('payments.providers', []), true)) {
    Route::post('paddle/webhook', PaddleWebhookController::class)->name('cashier.webhook');
}

if (in_array('polar', config('payments.providers', []), true)) {
    Route::get('polar/checkout/{plan}', [PolarCheckoutController::class, 'start'])
        ->whereIn('plan', ['monthly', 'yearly', 'lifetime', 'test'])
        ->middleware('throttle:30,1')
        ->name('polar.checkout');
    Route::post('polar/webhook', PolarWebhookController::class)->name('polar.webhook');
}

Route::view('/reviews', 'pages.reviews')->name('reviews');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::view('/download', 'pages.download')->name('download');
// Extension setUninstallURL may use /uninstall or /extension/uninstall — support both.
Route::get('/extension/uninstall', [ExtensionUninstallController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('extension.uninstall');
Route::get('/uninstall', [ExtensionUninstallController::class, 'show'])
    ->middleware('throttle:60,1');
Route::post('/extension/uninstall/feedback', [ExtensionUninstallController::class, 'feedback'])
    ->middleware('throttle:20,1')
    ->name('extension.uninstall.feedback');
Route::post('/uninstall/feedback', [ExtensionUninstallController::class, 'feedback'])
    ->middleware('throttle:20,1');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy-policy');
Route::view('/terms-and-conditions', 'pages.terms-and-conditions')->name('terms-and-conditions');
Route::view('/refund-policy', 'pages.refund-policy')->name('refund-policy');

Route::view('/affiliate-program', 'pages.affiliate-program')
    ->middleware('feature:affiliates')
    ->name('affiliate-program');

// Live/smoke-test routes — uncomment when testing (local or production)
// require __DIR__.'/test.php';
