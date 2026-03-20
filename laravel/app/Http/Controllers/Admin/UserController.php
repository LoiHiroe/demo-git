<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => ['required', Rule::in(['admin', 'staff', 'customer'])]
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Auto hash
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Tạo User thành công');
    }

    public function edit(User $user) { return view('admin.users.edit', compact('user')); }
    
    public function update(Request $request, User $user) { 
        // Admin đổi Role
        $user->update(['role' => $request->role]);
        return redirect()->route('admin.users.index'); 
    }
    
    public function destroy(User $user) { 
        $user->delete(); 
        return redirect()->route('admin.users.index'); 
    }
}
