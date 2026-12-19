<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');

Route::get('/admin/products', [CategoryController::class, 'index'])->name('admin.products.index');

Route::get('admin/products/{category}', [CategoryController::class, 'show'])->name('admin.products.show');
