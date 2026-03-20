<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\RoleMiddleware;

// 1. Frontend Zay Shop Routes (Cửa hàng)
Route::get('/', function () { return view('zayshop.index'); });
Route::get('/about', function () { return view('zayshop.about'); });
Route::get('/shop', function () { return view('zayshop.shop'); });
Route::get('/shop-single', function () { return view('zayshop.shop-single'); });
Route::get('/contact', function () { return view('zayshop.contact'); });

// 2. Auth Routes (Xử lý AJAX API Đăng Nhập/Đăng Ký - Không reload)
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Giỏ hàng & Coupon (Xử lý Odometer & Shake JSON)
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/remove', [CartController::class, 'remove']);
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon']);

// 4. Admin & Staff DayNight Routes (Firewall Bảo Vệ bằng RoleMiddleware)
Route::middleware(['auth', RoleMiddleware::class . ':admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard'); 
    })->name('dashboard');

    // Các trang menu mẫu của DayNight Admin (UI Check)
    Route::get('/projects', function () { return view('admin.projects'); })->name('projects');
    Route::get('/inbox', function () { return view('admin.inbox'); })->name('inbox');
    Route::get('/analytics', function () { return view('admin.analytics'); })->name('analytics');
    Route::get('/settings', function () { return view('admin.settings'); })->name('settings');

    // Mọi người trong khu vực Quản trị đều xem được SP
    Route::resource('products', ProductController::class);

    // Quyền TỐI CAO: Chỉ Admin mới được thao tác bảng Users
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
