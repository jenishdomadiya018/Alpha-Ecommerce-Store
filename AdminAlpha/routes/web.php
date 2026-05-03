<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\DeliveryBoyController;


Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

Route::get('/manage-category', [AdminController::class, 'managecategory'])->name('manage-category');

Route::get('/manage-product', [AdminController::class, 'manageproduct'])->name('manage-product');

Route::get('/manage-user', [AdminController::class, 'manageuser'])->name('manage-user');

Route::get('/manage-order', [AdminController::class, 'manageorder'])->name('manage-order');

Route::get('/view-payment', [AdminController::class, 'managepayment'])->name('view-payment');

Route::get('/view-feedback', [AdminController::class, 'managefeedback'])->name('view-feedback');

Route::get('/manage-delivery', [AdminController::class, 'managedelivery'])->name('manage-delivery');

Route::get('/manage-profile', [AdminController::class, 'manageprofile'])->name('manage-profile');

Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
     ->name('edit-category');

// Update form submission
Route::put('/categories/{id}', [CategoryController::class, 'update'])
     ->name('update-category');



Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
     ->name('edit-product');

// Update form submission
Route::put('/products/{id}', [ProductController::class, 'update'])
     ->name('update-product');

// Delete Users     
Route::delete('/users/{id}', [AdminController::class, 'destroy'])->name('users.delete');

//Delete feedback
Route::delete('/admin/review/{id}', [AdminController::class, 'delete'])
     ->name('admin.review.delete');



Route::get('/admin-login', [AdminController::class, 'adminlogin'])->name('admin-login');

Route::get('/forgot-password', [AdminController::class, 'forgotpassword'])->name('forgot-password');

Route::get('/reset-password', [AdminController::class, 'resetpassword'])->name('reset-password');

Route::get('/add-category', [AdminController::class, 'addcategory'])->name('add-category');

Route::get('/add-product', [AdminController::class, 'addproduct'])->name('add-product');

Route::get('/add-delivery-boy', [AdminController::class, 'adddeliveryboy'])->name('add-deliveryboy');

Route::get('/edit-order', [AdminController::class, 'editorderpage'])->name('edit-order');




Route::post('/admin/add-delivery-boy', [DeliveryBoyController::class, 'store'])
     ->name('deliveryboy.store');


Route::delete(
     '/admin/delivery-boy/{id}',
     [AdminController::class, 'destroydeliverboy']
)->name('deliveryboy.destroy');


Route::get('/delivery-boy', [AdminController::class, 'deliveryboy'])->name('delivery-boy');
Route::get('/delivery-boy-login', [DeliveryBoyController::class, 'dlogin']);
Route::get('/delivery-boy-fp', [AdminController::class, 'deliveryboyforgotpassword']);
Route::get('/delivery-fg-otp', [AdminController::class, 'deliveryboyfgverifyotp']);
Route::get('/delivery-reset-pass', [AdminController::class, 'deliveryboyresetpass']);