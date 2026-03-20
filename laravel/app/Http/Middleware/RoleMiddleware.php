<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Unauthorized access.'], 401);
            }
            return redirect('/login');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles)) {
            if ($request->ajax() || $request->wantsJson()) {
                // Trả về lỗi JSON HTTP 403 nếu khách hàng gọi qua AJAX
                return response()->json(['message' => 'Bạn không có quyền truy cập vào nội dung này.'], 403);
            }
            return abort(403, 'Bạn không có quyền truy cập vào nội dung này.');
        }

        return $next($request);
    }
}
