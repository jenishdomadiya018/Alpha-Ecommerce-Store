<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\ForgotPasswordController;
use App\Http\Controllers\Api\UserForgotPasswordController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\DeliveryOrderController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\OrderConfirmationController;
use App\Http\Controllers\Api\UserProfileController;
use App\Http\Controllers\Api\DeliBoyController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\DeliveryBoyForgotPasswordController;

Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);

    Route::get('/admin/categories', [AdminController::class, 'categories']);

    Route::get('/admin/products', [AdminController::class, 'products']);

    Route::get('/admin/users', [AdminController::class, 'users']);

    Route::get('/admin/orders', [AdminController::class, 'orders']);

    Route::get('/admin/payments', [AdminController::class, 'payments']);

    Route::get('/admin/feedbacks', [AdminController::class, 'feedbacks']);

    Route::get('/admin/delivery-boys', [AdminController::class, 'deliveryBoys']);

});


//admin side categories
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/', [CategoryController::class, 'store']);
    Route::get('/{id}', [CategoryController::class, 'show']);
    // Route::put('/{id}', [CategoryController::class, 'update']);
    Route::delete('/{id}', [CategoryController::class, 'destroy']);
});

//user side product api
Route::prefix('products')->group(function () {
    //search api
    Route::get('/search', [ProductController::class, 'search']);
    Route::get('/admin/search', [ProductController::class, 'adminsearch']);

    Route::get('/', [ProductController::class, 'index']);
    // Route::get('/random-products', [ProductController::class, 'randomProducts']);
    Route::get('/best-selling-products', [ProductController::class, 'bestSellingProducts']);
    Route::post('/', [ProductController::class, 'store']);

    // Route::get('/category/{category_id}', [ProductController::class, 'byCategory']);

    Route::get('/{id}', [ProductController::class, 'show']);
    // Route::put('/{id}', [ProductController::class, 'update']);
    Route::delete('/{id}', [ProductController::class, 'destroy']);
});


//admin login
//Route::post('/admin/login', [AdminAuthController::class, 'login']);

//Route::middleware('auth:sanctum')->post('/admin/logout', [AdminAuthController::class, 'logout']);



//Admin forgot password api

//Route::post('/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp']);
//Route::post('/forgot-password/resend-otp', [ForgotPasswordController::class, 'resendOtp']);
//Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword']);


Route::post('/admin/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp']);
Route::post('/admin/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword']);




//contact us api
Route::post('/contact-us', [ContactController::class, 'store']);


//user register/login/logout api
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


//wishlist add/display/remove
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/wishlist/add', [WishlistController::class, 'add']);
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::delete('/wishlist/remove/{product_id}', [WishlistController::class, 'remove']);
});


//cart Apis  add/display/update/remove/remove all
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::get('/cart', [CartController::class, 'viewCart']);
    Route::post('/cart/update', [CartController::class, 'updateCart']);
    Route::post('/cart/remove', [CartController::class, 'removeFromCart']);
    Route::post('/cart/clear', [CartController::class, 'clearCart']);
});




/////order plase and order details api 
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/order/place', [OrderController::class, 'placeOrder']);
    Route::get('/orders', [OrderController::class, 'allOrders']);
    Route::get('/orders/{id}', [OrderController::class, 'orderById']);
});
Route::get('/orderdetails/{id}', [ProductController::class, 'orderByIdorderdetails']);


Route::post('users/forgot-password/send-otp', [UserForgotPasswordController::class, 'sendOtp']);
Route::post('users/forgot-password/verify-otp', [UserForgotPasswordController::class, 'verifyOtp']);
Route::post('users/forgot-password/reset-password', [UserForgotPasswordController::class, 'resetPassword']);


Route::middleware('auth:sanctum')->post('/change-password', [AuthController::class, 'changePassword']);


Route::middleware('auth:sanctum')->post('/user/profile-update', [UserProfileController::class, 'update']);

Route::middleware('auth:sanctum')->get('/user/profile', [UserProfileController::class, 'show']);


//reviews
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/orders/{order_id}/products', [ReviewController::class, 'productsFromOrder']);
    Route::post('/reviews', [ReviewController::class, 'submitReview']);
    Route::get('/reviews/product', [ReviewController::class, 'productReviews']);
});

Route::get('/reviews/recent', [ReviewController::class, 'recentReviews']);

//payment getway
Route::post('/payment/process', [PaymentController::class, 'processPayment'])
    ->middleware('auth:sanctum');


//Order Confirmation Api
Route::middleware('auth:sanctum')->get('/order-confirmation', [OrderConfirmationController::class, 'orderConfirmation']);

//order history
Route::get(
    '/order-history',
    [OrderController::class, 'orderHistory']
);



//get deliveryboy details
Route::post('/delivery-boy/login', [DeliBoyController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/delivery-boy/profile', [DeliBoyController::class, 'profile']);
    Route::post('/delivery-boy/logout', [DeliBoyController::class, 'logout']);
    Route::post('/delivery-boy/change-password', [DeliBoyController::class, 'changePassword']);
    Route::put('/delivery-boy/edit-profile', [DeliBoyController::class, 'editProfile']);
});

//accept  order api
Route::post('/delivery/order/accept', [DeliveryOrderController::class, 'acceptOrder'])
    ->middleware('auth:sanctum');

//out of delivery api
Route::post(
    '/delivery/order/out-for-delivery',
    [DeliveryOrderController::class, 'outForDelivery']
)->middleware('auth:sanctum');

//send delivery otp
Route::post(
    '/delivery/order/send-otp',
    [DeliveryOrderController::class, 'sendDeliveryOtp']
)->middleware('auth:sanctum');


//verify otp api
Route::post(
    '/delivery/order/verify-otp',
    [DeliveryOrderController::class, 'verifyOtpAndDeliver']
)->middleware('auth:sanctum');

Route::get('/delivery-boy', [AdminController::class, 'deliveryboy'])->middleware('auth:sanctum');

//dash board starts api
Route::middleware('auth:sanctum')->get(
    '/delivery-boy/dashboard-stats',
    [DeliBoyController::class, 'dashboardStats']
);


//change admin email api
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/admin/change-email', [AdminAuthController::class, 'changeEmail']);
});

//change password api
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/admin/change-password', [AdminAuthController::class, 'changePassword']);
});

//pandingdelivery api
Route::get('/pending-deliveries', [DeliBoyController::class, 'pendingDeliveries']);


//delivery boy forgot password
Route::post('deliveryboy/forgot-password', [DeliveryBoyForgotPasswordController::class, 'sendOtp']);
Route::post('deliveryboy/verify-otp', [DeliveryBoyForgotPasswordController::class, 'verifyOtp']);
Route::post('deliveryboy/reset-password', [DeliveryBoyForgotPasswordController::class, 'resetPassword']);


// run  php artisan schedule:work