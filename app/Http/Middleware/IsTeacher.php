<?php

namespace App\Http\Middleware;

use App\Models\Teacher;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsTeacher
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response

    {

        $user = Auth::user();


        if (!auth()->check() || !auth()->user()->teacher) {
            abort(403, 'غير مسموح الدخول  ');
        }

        return $next($request);
    }

}
