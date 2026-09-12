<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsStudent
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        

        // مثال: إذا كان الإيميل هو أدمن النظام، أو لديه علاقة طالب


         if (!auth()->check() || !auth()->user()->student) {
                abort(403, '  أنت محظور الصلاحية');
            }
        return $next($request);
    }
}
