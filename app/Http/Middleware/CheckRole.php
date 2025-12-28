<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * معالجة الطلب الوارد
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // التحقق من أن المستخدم مسجل
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // التحقق من أن المستخدم لديه أحد الأدوار المطلوبة
        $user = Auth::user();

        foreach ($roles as $role) {
            if ($user->user_type == $role || $user->hasRole($role)) {
                return $next($request);
            }
        }

        // إذا لم يكن لديه الصلاحية
        abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة');
    }
}
