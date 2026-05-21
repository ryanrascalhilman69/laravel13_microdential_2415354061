<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\ReportController;

// PRODUCT
Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/search', [ProductController::class, 'search']);

Route::get('/products/filter-stock', [ProductController::class, 'filterStock']);

Route::get('/products/max-price', [ProductController::class, 'maxPrice']);

Route::get('/products/min-stock', [ProductController::class, 'minStock']);

Route::get('/products/category/{category}', [ProductController::class, 'category']);

Route::get('/products/{id}', [ProductController::class, 'show']);


// CUSTOMER
Route::get('/customers/search', [CustomerController::class, 'search']);

Route::get('/customers/city/{city}', [CustomerController::class, 'city']);


// TRANSACTION
Route::get('/transactions/summary', [TransactionController::class, 'summary']);

Route::get('/transactions/customer/{name}', [TransactionController::class, 'customer']);


// REPORT
Route::get('/report/{year}/{month}', [ReportController::class, 'index']);