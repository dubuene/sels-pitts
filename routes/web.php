<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'exhibit')->name('home');

Route::middleware('auth')->group(function () {
    Route::post('ratings', [\App\Http\Controllers\RatingController::class, 'store'])->name('ratings.store');
    Route::delete('ratings', [\App\Http\Controllers\RatingController::class, 'reset'])->name('ratings.reset');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('dashboard')->group(function () {
    Route::livewire('/', 'pages::admin.overview')->name('dashboard');
    Route::livewire('articles', 'pages::admin.articles.index')->name('admin.articles');
    Route::livewire('articles/create', 'pages::admin.articles.form')->name('admin.articles.create');
    Route::livewire('articles/{article}/edit', 'pages::admin.articles.form')->name('admin.articles.edit');
    Route::livewire('gallery', 'pages::admin.gallery')->name('admin.gallery');
});

require __DIR__.'/settings.php';
