<?php

use App\Http\Controllers\MainController;
use App\Http\Middleware\CheckBusinessHours;
use App\Http\Middleware\CheckNoBusinessHours;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware([CheckNoBusinessHours::class])->group(function () {
    Route::get('/afterHours', [MainController::class, 'afterHours'])->name('after');
});

Route::middleware([CheckBusinessHours::class])->group(function () {
    Route::get('/contact', [MainController::class, 'contact'])->name('contato');
});
