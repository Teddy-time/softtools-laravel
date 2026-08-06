<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('pages.index'))->name('home');

Route::view('/features', 'pages.features')->name('pages');
Route::view('/pricing', 'pages.pricing')->name('pages');
Route::view('/reviews', 'pages.reviews')->name('pages');
Route::view('/faq', 'pages.faq')->name('pages');
Route::view('/blog', 'pages.blog')->name('pages');
Route::view('/contact', 'pages.contact')->name('pages');
Route::view('/download', 'pages.download')->name('pages');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('pages');
Route::view('/terms-and-conditions', 'pages.terms-and-conditions')->name('pages');
