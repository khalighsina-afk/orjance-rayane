<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;

Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');

Route::get('/admin/products', [CategoryController::class, 'index'])->name('admin.products.index');

Route::get('admin/categories/{category}', [CategoryController::class, 'show'])->name('admin.categories.show');

Route::get('admin/products/{product}',[ProductController::class, 'show'])->name('admin.products.product-show');


