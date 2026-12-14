<?php

use App\Http\Controllers\Auth\ResetPasswordByMobileController;
use Illuminate\Support\Facades\Route;

//---------- Store Routes --------//
Route::livewire('/', 'pages::store.index')->name('store.index');
Route::livewire('/single_product/{product}', 'pages::store.single-product')->name('store.single.product');
Route::livewire('/cart', 'pages::store.cart')->name('store.cart');
Route::livewire('/order', 'pages::store.order')->name('store.order');
Route::livewire('/payment_callback', 'pages::store.payment_callback')->name('payment.callback');
Route::livewire('/products', 'pages::store.products')->name('store.products');

//---------- Auth Routes --------//
Route::get('/forgot_password', [ResetPasswordByMobileController::class, 'forgotPassword'])
    ->name('auth.forgot_password');
Route::post('/send_sms', [ResetPasswordByMobileController::class, 'sendSMS'])
    ->name('auth.send_sms');
Route::get('/reset_password/{mobile}', [ResetPasswordByMobileController::class, 'resetPassword'])
    ->name('auth.reset_password');
Route::post('/update_password', [ResetPasswordByMobileController::class, 'updatePassword'])
    ->name('auth.update_password');


//---------- Dashboard Routes --------//
Route::middleware('auth')->group(function (){
    Route::livewire('/user_dashboard', 'pages::store.dashboard')->name('user.dashboard');
    Route::livewire('/user_dashboard_orders', 'pages::store.dashboard_orders')->name('user.dashboard_orders');
    Route::livewire('/user_dashboard_order_details/{order}', 'pages::store.dashboard_order_details')->name('user.dashboard_order_details');
    Route::livewire('/user_prifile', 'pages::store.profile')->name('user.profile');
    Route::livewire('/user_seller_request', 'pages::store.seller_request')->name('user.seller.request');
});

//---------- Seller Routes --------//
Route::middleware('seller')->group(function (){
    Route::livewire('/seller_panel', 'seller::panel.index')->name('seller.panel');
    Route::livewire('/seller_products', 'seller::products.index')->name('seller.products');
    Route::livewire('/edit_seller_product/{product}', 'seller::products.edit')->name('seller.product.edit');
    Route::livewire('/seller_create_product/{product}', 'seller::products.create')->name('seller.product.create');
    Route::livewire('/seller_create_new_product', 'seller::products.create-product')->name('seller.product.create-product');
    Route::livewire('/seller_product_list', 'seller::products.products-list')->name('seller.product.products-list');
    Route::livewire('/seller_gallery/{product}', 'seller::products.gallery')->name('seller.products.gallery');
    Route::livewire('/seller_orders', 'seller::orders.list')->name('seller.orders.list');
});
