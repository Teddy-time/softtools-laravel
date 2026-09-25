<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PaddleWebhookController;
use App\Http\Controllers\PricingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PricingController::class, 'home'])->name('home');

Route::view('/features', 'pages.features')->name('features');
Route::get('/pricing', [PricingController::class, 'show'])->name('pricing');
Route::get('/checkout/success', [PricingController::class, 'success'])->name('checkout.success');

if (in_array('paddle', config('payments.providers', []), true)) {
    Route::post('paddle/webhook', PaddleWebhookController::class)->name('cashier.webhook');
}

Route::view('/reviews', 'pages.reviews')->name('reviews');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::view('/download', 'pages.download')->name('download');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy-policy');
Route::view('/terms-and-conditions', 'pages.terms-and-conditions')->name('terms-and-conditions');
Route::view('/refund-policy', 'pages.refund-policy')->name('refund-policy');

// Live/smoke-test routes — uncomment when testing (local or production)
// require __DIR__.'/test.php';
