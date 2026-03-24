<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminPanel\WalletController;
use App\Http\Controllers\AdminPanel\AdminOrderController;
use App\Http\Controllers\AdminPanel\AdminCouponController;
use App\Http\Controllers\AdminPanel\AdminDesignController;
use App\Http\Controllers\AdminPanel\AdminReviewController;
use App\Http\Controllers\AdminPanel\DesignOptionController;
use App\Http\Controllers\AdminPanel\NotificationController;
use App\Http\Controllers\AdminPanel\AdminDashboardcontroller;
use App\Http\Controllers\AdminPanel\CityController;
use App\Http\Controllers\SuperAdmin\ManageAdminsController;
use App\Http\Controllers\SuperAdmin\RoleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('admin.OverView');
})->middleware(['auth:web', 'verified'])->name('dashboard');

Route::middleware('auth:web')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('admindb/users',[AdminDashboardcontroller::class,'index'])->name('admin_dashboard')->middleware(['auth:web']);
Route::get('admindb/',[AdminDashboardcontroller::class,'main'])->name('admin.overview')->middleware(['auth:web']);


//Design OPtions
Route::middleware(['auth:web','permission:manage_design_option'])->prefix('design/options')->group(function () {
Route::get('/create', [DesignOptionController::class, 'create'])->name('design-options.create');
Route::post('/store', [DesignOptionController::class, 'store'])->name('design-options.store');
Route::get('index', [DesignOptionController::class, 'index'])->name('design-options.index');
});


//Design
//  view_design_admin
Route::middleware(['auth:web','permission:view_design_admin'])->get('/admin/designs', [AdminDesignController::class, 'index'])
    ->name('admin.designs.index');

// Wallet
// add_wallet_balance
Route::middleware('auth:web','permission:add_wallet_balance|withdraw_wallet_balance')->prefix('wallet')->group(function(){
    Route::get('{user}/create',[WalletController::class,'create'])->name('admin.wallet.create')->middleware('permission:add_wallet_balance');
    Route::post('/{user}/post',[WalletController::class,'add'])->name('admin.wallet.store')->middleware('permission:add_wallet_balance');
    Route::get('admin/wallet/{user}/withdraw', [WalletController::class, 'withdrawForm'])
     ->name('admin.wallet.withdraw')->middleware('permission:withdraw_wallet_balance');
    Route::post('admin/wallet/{user}/withdraw', [WalletController::class, 'processWithdraw'])
    ->name('admin.wallet.withdraw.store')->middleware('permission:withdraw_wallet_balance');
});

//  view_orders_admin
Route::prefix('admin')->middleware(['auth:web','permission:view_orders_admin'])->group(function () {
    Route::get('orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::put('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->middleware('permission:change_order_status')
        ->name('admin.orders.update-status');
});


Route::any('test',[TestController::class,'test']);


// Coupon
//  create_coupon
Route::middleware(['auth:web','permission:create_coupon'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('coupons', AdminCouponController::class);
        Route::get('coupons/{coupon}/restore', [AdminCouponController::class, 'restore'])
    ->name('coupons.restore');

Route::delete('coupons/{coupon}/force-delete', [AdminCouponController::class, 'forceDelete'])
    ->name('coupons.forceDelete');

});


// languchs
Route::get('/lang/toggle', function () {
    session([
        'locale' => session('locale') === 'ar' ? 'en' : 'ar'
    ]);

    return redirect()->back();
})->name('lang.toggle');





Route::post('/save-fcm-token', function(Request $request){
    $user = Auth::guard('web')->user();
    if (!$user) {
        return response()->json(['status' => 'error', 'message' => 'User not authenticated'], 401);
    }
    $user->fcm_token = $request->fcm_token;
    $user->save();

    return response()->json(['status' => 'success']);
})->middleware('auth:web');


// Notifications Admin
//  send_notifications
Route::middleware(['auth:web', 'permission:send_notifications'])->prefix('admin/notifications')->group(function(){
    Route::get('/', [NotificationController::class, 'index'])->name('admin.notifications');
    Route::get('/{id}/redirect', [NotificationController::class, 'handleRedirect'])->name('admin.notifications.redirect');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('admin.notifications.read');
});


//  view_reviews
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth:web', 'permission:view_reviews']], function () {
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/{status}', [AdminReviewController::class, 'updateStatus'])
    ->middleware('permission:approve_review')->name('reviews.status');
});


// Super Admin
Route::middleware(['auth:web', 'role:super_admin'])->prefix('super-admin')->name('super_admin.')->group(function () {
    Route::resource('roles', RoleController::class);
    Route::resource('admins', ManageAdminsController::class);
});

Route::get('roles/{role}/show', [RoleController::class, 'show'])->name('super_admin.roles.show');


// City
Route::middleware(['auth:web', 'role:super_admin','permission:manage_system_settings'])->prefix('admin/cities')->group(function () {
    Route::get('/', [CityController::class, 'index'])->name('admin.cities.index');
    Route::post('/store', [CityController::class, 'store'])->name('admin.cities.store');
    Route::delete('/{city}', [CityController::class, 'destroy'])->name('admin.cities.destroy');
});
//  Reports
Route::get('/admin/reports', [AdminDashboardcontroller::class, 'getReports'])
    ->middleware(['auth:web', 'role:super_admin'])
    ->name('admin.reports');

