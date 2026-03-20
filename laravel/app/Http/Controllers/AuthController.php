<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // 100% mã hóa Bcrypt qua Laravel
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'role' => 'customer', // Mặc định role
        ]);

        Auth::login($user);

        return response()->json([
            'message' => 'Đăng ký thành công',
            'redirect' => '/'
        ]);
    }

    public function login(LoginRequest $request)
    {
        // Check "Đa hình nhận diện" Username / Email
        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginType => $request->login,
            'password' => $request->password,
        ];

        // Auth
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            // Xử lý chuyển hướng UI
            $redirectUrl = in_array($user->role, ['admin', 'staff']) ? '/admin' : '/';

            return response()->json([
                'message' => 'Đăng nhập thành công',
                'redirect' => $redirectUrl
            ]);
        }

        // Bắn lỗi JSON khi sai pass để UI dễ vẽ thông báo Toast error 422
        return response()->json([
            'errors' => [
                'login' => ['Thông tin email/username hoặc mật khẩu không chính xác.']
            ]
        ], 422);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['redirect' => '/']);
    }
}
