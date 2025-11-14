<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\customerController;
use App\Http\Controllers\productController;
use App\Http\Controllers\cartController;
use Illuminate\Http\Request;
use App\Http\Controllers\payment_detailsController;
use App\Http\Controllers\checkoutController;
use App\Http\Controllers\orderController;




// Landing page
Route::get('/', [productController::class, 'grid'])->name('products.grid');



// Show all/add customers
Route::get('/customer', [customerController::class, 'index'])->name('customers.index');
// Add a new customer
Route::post('/customer/add', [customerController::class, 'add'])->name('customers.add');
// Update customer info
Route::post('/customer/update', [customerController::class, 'update'])->name('customers.update');


// ADMIN HOME
// Show/edit products
Route::get('/productAdmin', [productController::class, 'index'])->name('products.index');
// Add a new product
Route::post('/product/add', [productController::class, 'add'])->name('products.add');
// Update a product
Route::post('/product/update', [productController::class, 'update'])->name('products.update');


// Shows products
// Grid storefront page
Route::get('/productpage', [productController::class, 'grid'])->name('products.grid');
// Product details page
Route::get('/products/{product_id}', [productController::class, 'details'])->name('products.details');

//Cart
// Adding item to cart
Route::post('/cart/add', [cartController::class, 'add'])->name('cart.add');
// Cart page
Route::get('/cart', [cartController::class, 'show'])->name('cart.show');
// Update a cart item quantity
Route::post('/cart/update-item', [cartController::class, 'updateItem'])->name('cart.updateItem');
// Remove a cart item
Route::post('/cart/remove-item', [cartController::class, 'removeItem'])->name('cart.removeItem');

// Set current customer
Route::post('/set-customer', function (Request $request) {
    $email = $request->input('customer_email');

    if (!$email) {
        return back()->with('error', 'Please enter a customer email.');
    }

    $request->session()->put('customer_email', $email);

    return back()->with('success', 'Customer set for cart: ' . $email);
})->name('session.customer');

// Checkout, make oorder from cart
Route::post('/checkout', [checkoutController::class, 'start'])->name('checkout.start');

// Show payment form for an order
Route::get('/payment/{order_id}', [payment_detailsController::class, 'showForm'])->name('payment.show');

// Submit payment
Route::post('/payment', [payment_detailsController::class, 'create'])->name('payment.create');

// Orders list
Route::get('/orders', [orderController::class, 'index'])->name('orders.index');

// Single order summary
Route::get('/orders/{order_id}', [orderController::class, 'show'])->name('orders.show');

