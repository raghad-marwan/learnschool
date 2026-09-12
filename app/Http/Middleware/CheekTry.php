<?php

namespace App\Http\Middleware;

use App\Models\StudentTryQuize;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheekTry
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. التأكد أن المستخدم الحالي هو طالب ولديه حساب مرتبط
        $student = Auth::user()->student ?? null;

        if (!$student) {
            return redirect()->route('login');
        }

        // 2. جلب رقم الاختبار (ID) من الـ Route الحالي
        $quizId = $request->route('id');

        // 3. التحقق إذا كان الطالب قد قدم هذا الاختبار من قبل
        $try = StudentTryQuize::query()
            ->where('student_id', $student->id)
            ->where('quiz_id', $quizId) // تأكدي أن عمود رقم الاختبار في قاعدة البيانات اسمه quiz_id
            ->first();

        // 4. إذا قدمه من قبل، نمنعه ونرجعه للوحة التحكم
        if ($try) {
            return redirect()->route('panel')->with('error', 'لقد قمت بإتمام هذا الاختبار مسبقاً.');
        }

        // 5. إذا لم يقدمه، نسمح له بالدخول بشكل طبيعي
        return $next($request);
    }
}
