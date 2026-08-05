<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', function () {
    return view('pages.index-1');
});

Route::get('/{page}', function (string $page) {
    return view("pages.{$page}");
})->where('page', '[A-Za-z0-9\-]+')->name('any');
