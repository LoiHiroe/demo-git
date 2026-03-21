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
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'role' => 'customer', // Mặc định role
        ]);

        Auth::login($user);

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'redirect' => '/profile'
        ]);
    }

    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // Check "Đa hình nhận diện" Username / Email
        $loginInput = $request->email;
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);
        $loginType = $isEmail ? 'email' : 'username';

        $credentials = [
            $loginType => $loginInput,
            'password' => $request->password,
        ];

        // Auth
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            // Xử lý chuyển hướng UI
            $redirectUrl = in_array($user->role, ['admin', 'staff']) ? '/admin' : '/profile';

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => $redirectUrl
            ]);
        }

        // Bắn lỗi JSON khi sai pass để UI dễ vẽ thông báo Toast error 422
        return response()->json([
            'success' => false,
            'errors' => [
                'email' => ['Invalid email/username or password.']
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

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->email = $validated['email'];

        if ($validated['password'] ?? null) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}