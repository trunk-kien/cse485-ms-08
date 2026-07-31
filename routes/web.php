<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Các Route chính
Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/about', [DashboardController::class, 'about'])->name('admin.about');

// Nút "Thêm mới" -> trang create placeholder
Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');

Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');

// Flash demo route -> redirect dashboard with success message
Route::get('/admin/flash-demo', function () {
    return redirect()->route('admin.dashboard')
                     ->with('success', 'Layout OK — san sang Migration');
})->name('admin.flash-demo');