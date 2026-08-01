<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HonoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboard;
use App\Http\Controllers\SslCommerzPaymentController;
use App\Http\Controllers\OrderManageController;
use App\Http\Controllers\Inventory;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CouponApplyController;

Route::get('/',[HonoController::class,'index'])->name('website.home.index');

Route::get('/product-page',[PageController::class,'product'])->name('website.product.index');

Route::get('/product-detail/{id}',[DetailController::class,'detail'])->name('website.detail.index');

Route::get('/product-cart',[CartController::class,'cart'])->name('website.cart.index');
Route::post('/add-to-cart/{id}',[CartController::class,'addToCart'])->name('website.cart.add');
Route::post('/update-to-cart/{rowId}',[CartController::class,'updateToCart'])->name('website.cart.update');
Route::get('/remove-to-cart/{rowId}',[CartController::class,'removeToCart'])->name('website.cart.remove');

Route::get('/product-checkout',[CheckoutController::class,'checkout'])->name('website.checkout.index')->middleware('auth');
Route::post('/product-new-order',[CheckoutController::class,'newOrder'])->name('website.checkout.new-order')->middleware('auth');
Route::get('/product-complete-order',[CheckoutController::class,'completeOrder'])->name('website.checkout.complete-order')->middleware('auth');

Route::get('/product-login',[AuthController::class,'login'])->name('website.auth.login');
Route::post('/product-login-check',[AuthController::class,'loginCheck'])->name('website.auth.login.check');
Route::get('/product-register',[AuthController::class,'register'])->name('website.auth.register');
Route::post('/product-new-register',[AuthController::class,'newRegister'])->name('website.auth.new.register');

Route::get('/customer-dashboard',[CustomerDashboard::class,'index'])->name('customer.dashboard')->middleware('customer');
Route::get('/customer-profile',[CustomerDashboard::class,'profile'])->name('customer.profile')->middleware('customer');
Route::get('/customer-logout',[CustomerDashboard::class,'logout'])->name('customer.logout')->middleware('customer');


// SSLCOMMERZ Start
Route::get('/example1', [SslCommerzPaymentController::class, 'exampleEasyCheckout']);
Route::get('/example2', [SslCommerzPaymentController::class, 'exampleHostedCheckout']);

Route::post('/pay', [SslCommerzPaymentController::class, 'index']);
Route::post('/pay-via-ajax', [SslCommerzPaymentController::class, 'payViaAjax']);

Route::post('/success', [SslCommerzPaymentController::class, 'success']);
Route::post('/fail', [SslCommerzPaymentController::class, 'fail']);
Route::post('/cancel', [SslCommerzPaymentController::class, 'cancel']);

Route::post('/ipn', [SslCommerzPaymentController::class, 'ipn']);
//SSLCOMMERZ END





Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified',])->group(function () {
    Route::get('/dashboard',[DashboardController::class,'index'])->name('admin.dashboard.index');
    Route::resource('/category',CategoryController::class);
    Route::resource('/brand',BrandController::class);
    Route::resource('/product',ProductController::class);
    Route::resource('/order',OrderManageController::class);
    Route::get('/order-invoice/{id}',[OrderManageController::class,'invoice'])->name('order.invoice');
    Route::get('/order-invoice-download/{id}',[OrderManageController::class,'downloadInvoice'])->name('order.invoice.download');
    Route::get('/inventory',[Inventory::class,'index'])->name('inventory.index');
    Route::get('/inventory-edit/{id}',[Inventory::class,'edit'])->name('inventory.edit');
    Route::post('/inventory-update/{id}',[Inventory::class,'updateInventory'])->name('inventory.update');
    Route::get('/inventory-delete/{id}',[Inventory::class,'deleteInventory'])->name('inventory.delete');
    Route::resource('/coupons',CouponController::class);

    Route::post('/coupon-apply', [CouponApplyController::class, 'apply'])->name('coupon.apply');
    Route::post('/coupon-remove', [CouponApplyController::class, 'remove'])->name('coupon.remove');
});
