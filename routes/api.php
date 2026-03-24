<?php

use App\Http\Controllers\Address\Addresscontroller;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\users\AuthController;
use App\Http\Controllers\CityListController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\GetBalanceWalletController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WebhookController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth
Route::prefix('auth')->group (function() {
Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);
Route::get('profile',[AuthController::class,'profile'])->middleware('permission:show_profile','auth:api');
Route::put('update/{user}',[AuthController::class,'update'])->middleware('permission:update_profile','auth:api');
Route::post('logout',[AuthController::class,'logout'])->middleware('permission:logout','auth:api');
});

// Address
Route::prefix('address')->middleware(['auth:api'])->group(function(){
    Route::post('create',[Addresscontroller::class,'create'])->middleware('permission:create_address');
    Route::put('update/{address}',[Addresscontroller::class,'update'])->middleware('permission:update_address');
    Route::delete('delete/{address}',[Addresscontroller::class,'delete'])->middleware('permission:delete_address');
    Route::get('show/{address}',[Addresscontroller::class,'show'])->middleware('permission:view_address');
    Route::get('showall',[Addresscontroller::class,'showall'])->middleware('permission:view_address');
});

// City
Route::get('cities',[CityListController::class,'index'])->middleware(['auth:api','role:user']);

// Design
Route::middleware('auth:api')->prefix('design')->group(function(){
    Route::post('create/' ,[DesignController::class,'create'])->middleware('permission:create_design');
    Route::post('update/{design}', [DesignController::class, 'update'])->middleware('permission:update_design');
    Route::delete('delete/{design}/', [DesignController::class, 'delete'])->middleware('permission:delete_design');
    Route::get('getAll/', [DesignController::class, 'getAll'])->middleware('permission:view_my_designs');
    Route::get('browse', [DesignController::class, 'browseOthers'])->middleware('permission:browse_others_designs'); //search=Summer&min_price=20&max_price=100&size[]=1&option[]=3&creator=5
});
Route::get('guest', [DesignController::class, 'guestBrowse']);

// Orders & Payment
Route::prefix('orders')->middleware('auth:api')->group(function() {
        Route::post('/', [OrderController::class, 'store'])->middleware('permission:create_order');
        Route::get('/all/my/orders', [OrderController::class, 'index']);
        Route::post('{orderId}/pay-wallet', [TransactionController::class, 'payWithWallet'])->middleware('permission:pay_order');
        Route::post('{order}/pay-stripe', [TransactionController::class, 'payWithStripe'])->middleware('permission:pay_order');
});
Route::post('/stripe/webhook', [WebhookController::class, 'handle'])->withoutMiddleware([
 VerifyCsrfToken::class,
]);

// Coupon
Route::post('coupon/apply',[CouponController::class,'apply'])->middleware('auth:api','permission:apply_coupon');


// Reviews
Route::post('{order}/review', [ReviewController::class, 'store'])
    ->middleware('auth:api','permission:create_review');
Route::get('reviews', [ReviewController::class, 'get'])
    ->middleware('auth:api','permission:view_reviews');
Route::get('reviews/all', [ReviewController::class, 'getApprovedReviews'])
    ->middleware('auth:api','permission:view_reviews');


// Invoices
Route::middleware(['auth:api'])->group(function () {
    Route::get('/my-invoices', [InvoiceController::class, 'myInvoices'])
        ->middleware('permission:view_invoices');

    Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'download'])
        ->middleware('permission:get_pdf_invoice');
});



Route::middleware('auth:api','permission:view_notifications')->prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::get('order-created', [NotificationController::class, 'orderCreated']);
    Route::get('order-status-changed', [NotificationController::class, 'orderStatusChanged']);
});


// Route::middleware('auth:api')->get('/notifications', [NotificationController::class, 'index']);

// Route::middleware('auth:api')->get('/notifications/orderCreate', function() {
//     return auth()->user()->notifications()->latest()->get();
// });

// Route::middleware('auth:api')->get('/notifications/all', function() {
//     return auth()->user()->notifications()->latest()->get();
// });


// Route::middleware('auth:api')->get('/notifications/order-created', function (Request $request) {
//     $user = $request->user();
//     $notifications = $user->notifications()
//         ->where('data->event', 'order created')
//         ->latest()
//         ->get();

//     return response()->json($notifications);
// });


// Route::middleware('auth:api')->get('/notifications/order-status-changed', function (Request $request) {
//     $user = $request->user();
//     $notifications = $user->notifications()
//         ->where('data->event', 'order status changed')
//         ->latest()
//         ->get();

//     return response()->json($notifications);
// });


//wallet
Route::middleware('auth:api')->prefix('wallet')->group(function () {
    Route::get('balance', [GetBalanceWalletController::class, 'getBalance'])->middleware('permission:view_wallet');
    Route::get('transactions', [GetBalanceWalletController::class, 'getTransactions'])->middleware('permission:view_wallet_transactions');;
});
