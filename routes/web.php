<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('dashboard');
});
Route::get('/add_customer', [CustomerController::class, 'add_customer'])->name('add_customer');
Route::post('/add_customer', [CustomerController::class, 'postaddCustomer'])->name('postaddCustomer');
Route::get('/view_customer', [CustomerController::class, 'viewCustomer'])->name('view_customer');
Route::get('/update_customer/{id}', [CustomerController::class, 'updateCustomer'])->name('updateCustomer');
Route::post('/update_customer/{id}', [CustomerController::class, 'postUpdateCustomer'])->name('postUpdateCustomer');
Route::get('/deleteCustomer/{id}', [CustomerController::class, 'deleteCustomer'])->name('deleteCustomer');


Route::get('/add_product', [ProductController::class, 'addProduct'])->name('addProduct');
Route::post('/add_product', [ProductController::class, 'postAddProduct'])->name('postAddProduct');
Route::get('/view_product', [ProductController::class, 'viewProduct'])->name('viewProduct');
Route::get('/delete_product/{id}', [ProductController::class, 'deleteProduct'])->name('deleteProduct');
Route::get('/update_product/{id}', [ProductController::class, 'updateProduct'])->name('updateProduct');
Route::post('/update_product/{id}', [ProductController::class, 'postUpdateProduct'])->name('postUpdateProduct');
