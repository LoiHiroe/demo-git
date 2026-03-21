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

// Authentication Pages
Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('zayshop.login'); })->name('login');
    Route::get('/register', function () { return view('zayshop.register'); })->name('register');
});

// 2. Auth Routes (Xử lý AJAX API Đăng Nhập/Đăng Ký - Không reload)
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Giỏ hàng & Coupon (Xử lý Odometer & Shake JSON)
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/remove', [CartController::class, 'remove']);
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon']);

// 4. Protected User Routes (Profile, Cart, Orders)
Route::middleware('auth')->group(function () {
    // Profile Management
    Route::get('/profile', function () {
        return view('zayshop.profile');
    })->name('profile');
    Route::patch('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Cart Page
    Route::get('/cart', function () {
        $cartItems = session()->get('cart', []);
        $subtotal = 0;
        $discount = 0;
        
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $appliedCoupon = session()->get('applied_coupon');
        if ($appliedCoupon) {
            if ($appliedCoupon['type'] === 'fixed') {
                $discount = $appliedCoupon['value'];
            } else {
                $discount = ($subtotal * $appliedCoupon['value']) / 100;
            }
        }
        
        $total = $subtotal - $discount;
        
        return view('zayshop.cart', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total
        ]);
    })->name('cart');

    // Orders (Order History)
    Route::get('/orders', function () {
        $orders = auth()->user()->orders()->with('items.product', 'coupon')->latest()->get();
        return view('zayshop.orders', ['orders' => $orders]);
    })->name('orders');
    
    Route::get('/orders/{id}', function ($id) {
        $order = auth()->user()->orders()->with('items.product', 'coupon')->findOrFail($id);
        return view('zayshop.order-detail', ['order' => $order]);
    })->name('order.detail');
    
    Route::post('/orders/{id}/cancel', function ($id) {
        $order = auth()->user()->orders()->findOrFail($id);
        if ($order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
            return response()->json(['success' => true, 'message' => 'Order cancelled']);
        }
        return response()->json(['success' => false, 'message' => 'Cannot cancel this order']);
    })->name('order.cancel');
});

// 5. Admin & Staff DayNight Routes (Firewall Bảo Vệ bằng RoleMiddleware)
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
