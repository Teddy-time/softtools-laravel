<?php

use App\Http\Controllers\Api\ExtensionLifecycleController;
use App\Http\Controllers\Api\LicenseController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/license')->middleware('throttle:30,1')->group(function () {
    Route::post('activate', [LicenseController::class, 'activate']);
    Route::post('status', [LicenseController::class, 'status']);
    Route::post('deactivate', [LicenseController::class, 'deactivate']);
    Route::get('checkout', [LicenseController::class, 'checkoutLookup']);
});

Route::prefix('v1/extension')->middleware('throttle:30,1')->group(function () {
    Route::post('lifecycle', [ExtensionLifecycleController::class, 'store']);
});
