<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

/**
 * ============================================
 * ADMIN ROUTES
 * ============================================
 */
Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login.post');

Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::post('/admin/logout', [AuthController::class, 'logoutAdmin'])->name('admin.logout');
    
    // Product management for admin
    Route::get('/admin/products', [ProductController::class, 'adminProductList'])->name('admin.products');
    Route::get('/admin/products/{id}', [ProductController::class, 'adminProductDetail'])->name('admin.product.detail');
    Route::get('/admin/products/{id}/edit', [ProductController::class, 'adminEditProductForm'])->name('admin.product.edit');
    Route::post('/admin/products/{id}', [ProductController::class, 'adminUpdateProduct'])->name('admin.product.update');
    Route::delete('/admin/products/{id}', [ProductController::class, 'adminDeleteProduct'])->name('admin.product.delete');
});

/**
 * ============================================
 * SELLER ROUTES
 * ============================================
 */
Route::get('/seller/login', [AuthController::class, 'showSellerLoginForm'])->name('seller.login');
Route::post('/seller/login', [AuthController::class, 'loginSeller'])->name('seller.login.post');
Route::get('/seller/register', [AuthController::class, 'showSellerRegisterForm'])->name('seller.register');
Route::post('/seller/register', [AuthController::class, 'registerSeller'])->name('seller.register.post');

Route::middleware('seller')->group(function () {
    Route::get('/seller/dashboard', [AuthController::class, 'sellerDashboard'])->name('seller.dashboard');
    Route::post('/seller/logout', [AuthController::class, 'logoutSeller'])->name('seller.logout');
    
    // Product management for seller
    Route::get('/seller/products', [ProductController::class, 'sellerProductList'])->name('seller.products');
    Route::get('/seller/products/create', [ProductController::class, 'sellerCreateProductForm'])->name('seller.product.create');
    Route::post('/seller/products', [ProductController::class, 'sellerStoreProduct'])->name('seller.product.store');
    Route::get('/seller/products/{id}/edit', [ProductController::class, 'sellerEditProductForm'])->name('seller.product.edit');
    Route::post('/seller/products/{id}', [ProductController::class, 'sellerUpdateProduct'])->name('seller.product.update');
});

/**
 * ============================================
 * BUYER ROUTES
 * ============================================
 */
Route::get('/buyer/login', [AuthController::class, 'showBuyerLoginForm'])->name('buyer.login');
Route::post('/buyer/login', [AuthController::class, 'loginBuyer'])->name('buyer.login.post');
Route::get('/buyer/register', [AuthController::class, 'showBuyerRegisterForm'])->name('buyer.register');
Route::post('/buyer/register', [AuthController::class, 'registerBuyer'])->name('buyer.register.post');

Route::middleware('buyer')->group(function () {
    Route::post('/buyer/logout', [AuthController::class, 'logoutBuyer'])->name('buyer.logout');
    
    // Product access for buyer
    Route::get('/buyer/products', [ProductController::class, 'buyerProductList'])->name('buyer.products');
    Route::get('/buyer/products/{id}', [ProductController::class, 'buyerProductDetail'])->name('buyer.product.detail');
    Route::post('/buyer/cart/add/{id}', [ProductController::class, 'addToCart'])->name('buyer.cart.add');
    
    // Cart routes
    Route::get('/buyer/cart', [ProductController::class, 'viewCart'])->name('buyer.cart');
    Route::post('/buyer/cart/update/{id}', [ProductController::class, 'updateCart'])->name('buyer.cart.update');
    Route::delete('/buyer/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('buyer.cart.remove');
    Route::post('/buyer/cart/clear', [ProductController::class, 'clearCart'])->name('buyer.cart.clear');
});

// Public product viewing
Route::get('/products', [ProductController::class, 'buyerProductList'])->name('products');
Route::get('/products/{id}', [ProductController::class, 'buyerProductDetail'])->name('product.detail');
