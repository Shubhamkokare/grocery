<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\http\Controllers\Api\ProductController;
use App\http\Controllers\Api\CustomerController;
use App\http\Controllers\Api\PaymentController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::middleware('customer')->group(function () {   
   Route::get('/products/{id}/products', [ProductController::class, 'showProducts'])->name('category.product');
   Route::get('/shop/{shop_id}/category/{category_id}',  [ProductController::class, 'shopCategoryProducts'])->name('ShopCategoryProduct');
   Route::post('/addtocart',  action: [ProductController::class, 'addToCart'])->name('addtocart');
   Route::post('/cart/clear-and-add', [ProductController::class, 'clearCartAndAdd'])->name('cart.clearAndAdd');
   Route::get('/cart', [ProductController::class, 'showCart'])->name(name: 'show.cart');
   Route::post('/cart/update-qty', [ProductController::class, 'updateCartQty'])->name('updateCartQty');
   Route::post('/add/Address', [CustomerController::class, 'addAddress'])->name('address.store');
   Route::post('/create-razorpay-order', [PaymentController::class, 'createOrder']) ->name('razorpay.order');
   Route::get('/customer/logout',[CustomerController::class,'customerlogout'])->name('customer.logout');
   Route::get('/customer/Profile',[CustomerController::class,'editProfile'])->name('customer.profile');
   Route::post('/customer/profile', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
   Route::get('/My/Orders',[CustomerController::class,'customerorders'])->name('customer.orders');
   Route::get('/My/{id}/orderDeteles',[CustomerController::class,'orderDeteles'])->name('customer.orderDeteles');
   Route::get('/My/editAddress',[CustomerController::class,'editAddress'])->name('customer.editAddress');
   Route::post('/save-order', [PaymentController::class, 'saveOrder'])->name('order.save');
   Route::get('/order-details/{id}',[ProductController::class,'orderDetails'])->name('order.details');
   Route::get('/order-Cancel/{id}',[ProductController::class,'orderCancel'])->name('order.Cancel');
});
Route::get('/customer/Login',[CustomerController::class,'customerLogin'])->name('customer.login');
   Route::get('/customer/register',[CustomerController::class,'customerregister'])->name('customer.register');
   Route::post('/customer/send-otp', [CustomerController::class, 'sendOtp'])->name('customer.send.otp');
   Route::post('/customer/verify-otp', [CustomerController::class, 'verifyOtp'])->name('customer.verify.otp');
