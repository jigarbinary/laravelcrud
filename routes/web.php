<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

# Homepage should show products directly
Route::get('/', [ProductController::class, 'index']);

# Resource routes for products (CRUD)
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);
Route::get('/category', [CategoryController::class, 'category']);


