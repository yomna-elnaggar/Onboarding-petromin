<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/product', [FrontendController::class, 'product'])->name('product');
Route::get('/verticals', [FrontendController::class, 'verticals'])->name('verticals');
