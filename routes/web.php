<?php

use Illuminate\Support\Facades\Route;

Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');

Route::view('/admin/products', 'admin.products.index')->name('admin.products.index');
