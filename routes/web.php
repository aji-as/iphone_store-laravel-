<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes - Products
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products', [ProductController::class, 'list'])->name('products.list');
Route::get('/products/{id}', [ProductController::class, 'detail'])->name('products.detail');

// Public routes - Orders
Route::get('/orders/check', [OrderController::class, 'checkOrder'])->name('orders.check');

// GET → untuk menampilkan form
Route::get('/orders/{productId}', [OrderController::class, 'index'])->name('orders.index');

// POST → untuk memproses pembelian
Route::post('/orders/{productId}', [OrderController::class, 'store'])->name('orders.store');


// Authentication routes
Auth::routes();

// Dashboard routes - protected
Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/data-sales', [DashboardController::class, 'dataSales'])->name('data-sales');
    Route::get('/product-list', [DashboardController::class, 'productList'])->name('product-list');
    
    // Product management routes
    Route::get('/add-product', [DashboardController::class, 'addProduct'])->name('add-product');
    Route::post('/store-product', [DashboardController::class, 'storeProduct'])->name('store-product');
    Route::get('/edit-product/{id}', [DashboardController::class, 'editProduct'])->name('edit-product');
    Route::put('/update-product/{id}', [DashboardController::class, 'updateProduct'])->name('update-product');
    Route::delete('/delete-product/{id}', [DashboardController::class, 'deleteProduct'])->name('delete-product');
    
    // Order management routes
    Route::post('/send-order/{orderId}', [DashboardController::class, 'sendOrder'])->name('send-order');
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
