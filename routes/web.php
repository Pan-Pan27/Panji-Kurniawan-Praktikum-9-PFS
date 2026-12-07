<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Routing Category
Route::resource('categories', CategoryController::class);

// Routing Product
Route::resource('products', ProductController::class);
