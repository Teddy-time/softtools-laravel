<?php

use App\Http\Controllers\LiveTestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Smoke / live test routes
|--------------------------------------------------------------------------
|
| Loaded from routes/web.php when enabled. Comment out that require on
| production when you are not actively testing.
|
*/

Route::get('/livetest', [LiveTestController::class, 'show'])->name('livetest');
