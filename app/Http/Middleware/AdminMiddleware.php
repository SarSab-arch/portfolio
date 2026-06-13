<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق من تسجيل الدخول أولاً
        if (!Auth::check()) {
            abort(403, 'يجب تسجيل الدخول أولاً');
        }
        
        // ثم التحقق من صلاحيات الأدمن
        if (Auth::user()->is_admin != 1) {
            abort(403, 'غير مصرح لك بالدخول إلى لوحة التحكم');
        }

        return $next($request);
    }
}