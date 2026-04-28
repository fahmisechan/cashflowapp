<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth',
    \App\Http\Middleware\EnsureOnboardingCompleted::class
])->group(function () {
    Route::get('/dashboard', App\Livewire\Pages\Dashboard\Dashboard::class)->name('dashboard');
    Route::get('/pengeluaran-bulanan', App\Livewire\Pages\Monthly\Monthly::class)->name('monthly');
    Route::get('/pengeluaran-harian', App\Livewire\Pages\Daily\Daily::class)->name('daily');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/onboarding', App\Livewire\Onboarding\Onboarding::class)->name('onboarding');
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/login',App\Livewire\Auth\Login::class)->name('login');
    Route::get('/register',App\Livewire\Auth\Register::class)->name('register');
});
