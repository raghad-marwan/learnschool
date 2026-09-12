<?php

namespace App\Http\Controllers\Sit\Student;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\StudentAnswer;
use App\Models\StudentTryQuize;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{


    function index()
    {
        $user = Auth::user();

        $subject =  $user->student->grade->subjects;
        // dd($subject) ;
        return view('students.index', compact('user', 'subject'));
    }


    function subject($id)
    {

        $subject = Subject::query()->findOrFail($id);
        return view('students.subject', compact('subject'));
    }

































    function quiz($id)
    {

        $quiz = Quiz::query()->findOrFail($id);
        return view('students.quiz', compact('quiz'));
    }





    /* function postquiz(Request $request)
    {

        // dd($request->all());

        foreach ($request->answer  as $answer) {
            $q = Question::find($answer['question_id']);
            if ($q->type == 'msq') {
                $check = false;
                if ($answer['select_option'] == $q->correctAnswer()) {
                    $check = true;
                }

                StudentAnswer::create([
                    'student_id' => Auth::user->student->id,
                    'question_id' => $answer['question_id'],
                    'option_id' => $answer['select_option'],
                    'check' => $check,
                ]);
                return redirect()->route('panel');
            } else {
                $check = false;
                if ($answer['select_option'] == $q->correctAnswer->correct_valu) {
                    $check = true;
                    StudentAnswer::create([
                        'student_id' => Auth::user->student->id,
                        'question_id' => $answer['question_id'],
                        'correct_value' => $answer['select_option'],
                        'check' => $check,
                    ]);
                    return redirect()->route('panel');
                }
            }
        }
    }
*/






























function postquiz(Request $request)
    {
        $total = 0;

        foreach ($request->answers as $answer) {
            $q = Question::find($answer['question_id']);

            if ($q->type == 'msq') {
                $chech = false;
                if ($answer['selected_option'] == $q->correctAnswer->option_id) {
                    $chech = true;
                    $total += $q->grade;
                }

                StudentAnswer::create([
                    'student_id' => Auth::user()->student->id,
                    'question_id' => $answer['question_id'],
                    'option_id' => $answer['selected_option'],
                    'check' => $chech
                ]);
            } else {
                $chech = false;

                if ($answer['selected_option'] == $q->correctAnswer->correct_value) {
                    $chech = true;
                    $total += $q->grade;
                }

                StudentAnswer::create([
                    'student_id' => Auth::user()->student->id,
                    'question_id' => $answer['question_id'],
                    'correct_value' => $answer['selected_option'],
                    'check' => $chech
                ]);
            }
        }

        // حفظ محاولة الطالب للاختبار باستخدام quiz_id الموجود في الـ Request
        StudentTryQuize::create([
            'student_id' => Auth::user()->student->id,
            'quiz_id' => $request->quiz_id, // تم جلبها مباشرة من الـ Request
            'grade' => $total,
        ]);

        return redirect()->route('panel');
    }
}
