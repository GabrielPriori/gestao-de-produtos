<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');   
    Route::get('/products/sku/{sku}', [ProductController::class, 'showBySku'])->name('products.showBySku');
    Route::get('/products/parent/{id_parent}', [ProductController::class, 'showByParentId'])->name('products.showByParentId');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
});
