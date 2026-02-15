<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard.dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::livewire('dashboard/places', 'dashboard::places.list')
    ->middleware(['auth', 'verified'])
    ->name('dashboard.places.list');

require __DIR__.'/settings.php';
