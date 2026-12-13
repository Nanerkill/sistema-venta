<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;

Route::get('/', fn () => redirect()->route('sales.index'));

Route::resource('categories', CategoryController::class)->except('show');
Route::resource('clients', ClientController::class)->except('show');
Route::resource('products', ProductController::class)->except('show');
Route::resource('users', UserController::class)->except('show');
Route::resource('sales', SaleController::class)->except(['edit', 'update']);