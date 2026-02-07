<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VendorController;
use App\http\Controllers\ProductController;
use App\http\Controllers\CustomerController;
use App\http\Controllers\HomeController;
use App\http\Controllers\PaymentController;
use App\http\Controllers\DeliveryBoyController;
use App\Http\Controllers\InvoiceController;


Route::get('/',[HomeController::class,'index'])->name('home');
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
     Route::Get('/vendor/login', [VendorController::class, 'login'])->name('vendor.login');
     Route::get('/vendor/register', [VendorController::class, 'showregisterForm'])->name('vendor.register');
    Route::post('/vendor/send-otp', [VendorController::class, 'sendOtp'])->name('vendor.send.otp');
    Route::post('/vendor/verify-otp', [VendorController::class, 'verifyOtp'])->name('vendor.verify.otp');

Route::middleware('vendor')->group(function () {
    Route::GET('/vendor/dashboard', [VendorController::class, 'dashboard'])->name('vendor.dashboard');
     Route::GET('/vendor/saleproduct', [VendorController::class, 'saleproduct'])->name('vendor.saleproduct');
    Route::get('/vendor/profile', [VendorController::class, 'profile'])->name('vendor.profile');
     Route::get('/vendor/logout', [VendorController::class, 'logout'])->name('vendor.logout');
     Route::GET('/vendor/AddProduct', [ProductController::class, 'ShowProduct'])->name('show.product');
     Route::post('/Vendor/AddProduct',[ProductController::class,'AddProduct'])->name('add.product');
     Route::get('/product/List',[ProductController::class,'productList'])->name('product.list');
     Route::get('/product/{id}/edit',[ProductController::class,'editProduct'])->name('product.edit');
     Route::delete('/vendor/product/{id}', [ProductController::class, 'DeleteProduct'])->name('product.delete');
     Route::put('/product/{id}/update', [ProductController::class, 'update'])->name('product.update');
    Route::get('/vendor/account', [VendorController::class, 'account'])->name(name: 'vendor.Account');
    Route::get('/vendor/sale',[VendorController::class,'sale'])->name('vendor.sale');
     Route::post('/vendor/property/update', [VendorController::class, 'updateProfile'])->name('vendor.profile.update');
    Route::post( '/vendor/order/{order}/pack',  [VendorController::class, 'markAsPacked'])->name('vendor.order.pack');
    Route::get( '/vendor/ShopList',  [VendorController::class, 'ShopList'])->name('vendor.Shops');
});
   
Route::get('/customer/Login',[CustomerController::class,'customerLogin'])->name('customer.login');
   Route::get('/customer/register',[CustomerController::class,'customerregister'])->name('customer.register');
   Route::post('/customer/send-otp', [CustomerController::class, 'sendOtp'])->name('customer.send.otp');
   Route::post('/customer/verify-otp', [CustomerController::class, 'verifyOtp'])->name('customer.verify.otp');

//custome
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


   ///admin
   Route::get('/delivery-boys', [DeliveryBoyController::class, 'index'])->name('deliveryboys.index');
    Route::get('/delivery-boys/create', [DeliveryBoyController::class, 'create'])->name('deliveryboys.create');
    Route::post('/delivery-boys/store', [DeliveryBoyController::class, 'store'])->name('deliveryboys.store');
    Route::get('/delivery-boys/edit/{id}', [DeliveryBoyController::class, 'edit'])->name('deliveryboys.edit');
    Route::get('/delivery-boys/update/{id}', [DeliveryBoyController::class, 'update'])->name('deliveryboys.update');
  
// delivery_boy
    Route::Get('/delivery_boy/login', [DeliveryBoyController::class, 'login'])->name('delivery_boy.login');
     Route::get('/delivery_boy/register', [DeliveryBoyController::class, 'showregisterForm'])->name('delivery_boy.register');
    Route::post('/delivery_boy/send-otp', [DeliveryBoyController::class, 'sendOtp'])->name('delivery_boy.send.otp');
    Route::post('/delivery_boy/verify-otp', [DeliveryBoyController::class, 'verifyOtp'])->name('delivery_boy.verify.otp');
     Route::GET('/delivery_boy/dashboard', [DeliveryBoyController::class, 'dashboard'])->name('delivery_boys.dashboard');
     Route::get('/delivery_boy/logout', [DeliveryBoyController::class, 'logout'])->name('delivery_boy.logout');
     Route::get('/delivery_boy/logout', [DeliveryBoyController::class, 'logout'])->name(name: 'delivery.order.status');
     Route::post('/delivery/order/{order}/picked', [DeliveryBoyController::class, 'updateStatus'])->name('delivery.order.picked');    
    Route::post('/delivery/order/{order}/delivered', [DeliveryBoyController::class, 'markDelivered'])->name('delivery.order.delivered');
   Route::get('/delivery_boy/profile', [DeliveryBoyController::class, 'profile'])->name('delivery_boy.profile');

//admin
Route::get('/invoice/print/{id}', [InvoiceController::class, 'print'])->name('invoice.print');
Route::get('/invoice/pdf/{id}', [InvoiceController::class, 'download'])->name('invoice.pdf');
