<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/how-it-works', function () {
    return view('how-it-works');
});

Route::get('/faq', function () {
    return view('faq');
});

Route::view('/categories', 'categories')
    ->name('categories');

Route::view('/privacy-policy', 'privacy-policy')
    ->name('privacy-policy');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.account', ['registering' => false])
        ->name('login');

    Route::view('/register', 'auth.account', ['registering' => true])
        ->name('register');

    Route::post('/login', [AccountController::class, 'login'])
        ->middleware('throttle:10,1');

    Route::post('/register', [AccountController::class, 'register'])
        ->middleware('throttle:5,1');
});

Route::post('/logout', [AccountController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');