<?php

namespace App\Http\Middleware;

use App\Models\Teacher;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response

    {



      if (!auth()->check() || auth()->user()->teacher ) {
            abort(403, '  أنت محظور الصلاحية');
        }

        return $next($request);
    }

}

























/*
   // إذا لم يكن مسجلاً للدخول، أو لم يكن طالباً وليس أدمن (حسب طريقة تعريف الأدمن لديكِ)
        // أو يمكنك السماح للأدمن مباشرة إذا كان لديه صلاحية عامة:

        if (!auth()->check()) {
            abort(403, 'أنت محظور الصلاحية');
        }

        // إذا كان المستخدم هو الأدمن الذي أنشأناه (مثلاً عبر فحص الإيميل أو الصلاحية)
        // أو إذا كان لديه علاقة student
        $user = auth()->user();

        // مثال: إذا كان الإيميل هو أدمن النظام، أو لديه علاقة طالب
        if ($user->email === 'admin@admin.com' || $user->student) {
            return $next($request);
        }

        abort(403, 'أنت محظور الصلاحية');
    }
    --}}*/
