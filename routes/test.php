<?php

use App\Http\Controllers\LiveTestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Smoke / live test routes
|--------------------------------------------------------------------------
|
| Loaded from routes/web.php when that require is uncommented.
| Works on local and production. Keep it commented when not testing.
|
*/

Route::get('/livetest', [LiveTestController::class, 'show'])->name('livetest');
