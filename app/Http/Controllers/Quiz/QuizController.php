<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Models\CorrectAnswer;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class QuizController extends Controller
{

    function index()
    {
        return view('dashboard.dashboard_teacher.quizzes.view');
    }
    function create()
    {
        return view('dashboard.dashboard_teacher.quizzes.index');
    }


    function add(Request $request)
    {

        $teacher = auth()->user()->teacher; // يجلب سجل المعلم المرتبط بالمستخدم الحالي (رقم 2)
        $subject = Subject::where('teacher_id', $teacher->id)->first(); // سيجد المادة رقم 6 لأن الـ teacher_id هو 2
        // dd($request->all());
        // $subject = Subject::query()->where('teacher_id', auth()->user()->id)->first();

        $quiz = Quiz::create([
            'title' => $request->title,
            'time' => $request->duration,
            'start' => $request->start_time,
            'end' => $request->end_time,
            'subject_id' => $subject->id,
        ]);

        foreach ($request->questions as $question) {
            $q =   $quiz->questions()->create([
                'text' => $question['text'],
                'type' => $question['type'],
                'grade' => $question['grade'],
            ]);
            if ($question['type'] === 'msq') {
                foreach ($question['options'] as $optionTex) {
                    $q->options()->create([
                        'text' => $optionTex,
                    ]);
                    $correctOptionIndex = $question['correct_option'] - 1;
                    $correctOption = $q->options()->skip($correctOptionIndex)->first();
                    if ($correctOption) {
                        $q->correctAnswer()->create([
                            'option_id' => $correctOption->id,
                            'correct_value' => null,


                        ]);
                    }
                }
            } elseif ($question['type'] === 'tf') {
                $q->correctAnswer()->create([
                    'option_id' => null,
                    'correct_value' => $question['correct_tf'],


                ]);
            }
        }


        return redirect()->back();
    }

    function getdata(Request $request)
    {
        $grades = Quiz::query();
        return DataTables::of($grades)

            ->addIndexColumn()
            ->addColumn('time', function ($qur) {
                return   $qur->time . ' ' . 'دقيقة';
            })
            ->addColumn('start', function ($qur) {
                return   Carbon::parse($qur->start)->format('d-m-Y h:i A');
            })
            ->addColumn('end', function ($qur) {
                return   Carbon::parse($qur->start)->format('d-m-Y h:i A');
            })
            ->addColumn('score', function ($qur) {

                return $qur->questions->sum('grade') ;
            })
            ->addColumn('count_q', function ($qur) {
                $q =  Question::query()->where('quiz_id', $qur->id)->count();
                return $q;
            })


            ->addColumn('action', function ($qur) {
                $data_attr = " ";
                /* $data_attr .= 'data-id="' . $qur->id   . '" ';
                $data_attr .= 'data-name="' . $qur->name   . '" ';
                $data_attr .= 'data-email="' . $qur->user->email   . '" ';
                $data_attr .= 'data-phone="' . $qur->phone   . '" ';
                $data_attr .= 'data-hier_date="' . $qur->hier_date   . '" ';
                $data_attr .= 'data-date_of_birth="' . $qur->date_of_birth   . '" ';
                $data_attr .= 'data-qual="' . $qur->qual   . '" ';
                $data_attr .= 'data-spel="' . $qur->spel   . '" ';
                $data_attr .= 'data-gender="' . $qur->gender   . '" ';
                $data_attr .= 'data-status="' . $qur->status   . '" ';*/
                $action = ' ';
                $action .= '<div class="d-flex align-items-center gap-3 fs-6">';
                $action .= ' <a   href=" ' . route('dash.teacher.quiz.edit', $qur->id)   .  ' " class="text-warning "   data-bs-original-title="Edit info" aria-label="Edit">
                                <i class="bi bi-pencil-fill"  ></i></a>';

                $action .= '  <a data-id=" ' . $qur->id . '"     data-url ="' . route('dash.teacher.delete') . '" href="javascript:;" class="text-danger delete-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>  ';


                $action .= ' </div>';

                return $action;
            })
            ->rawColumns(['status', 'action', 'gender'])

            ->make(true);
    }



    function edit($id)
    {
        $quiz = Quiz::with('questions.options', 'questions.correctAnswer')->findOrFail($id);

        return view('dashboard.dashboard_teacher.quizzes.edit', compact('quiz'));
    }


    function update(Request $request, $id)
    {
        //  dd($request->all());
        $quiz = Quiz::query()->findOrFail($id);
        $quiz->update([
            'title' => $request->title,
            'time' => $request->duration,
            'start' => $request->start_time,
            'end' => $request->end_time,

        ]);
        $questionData = $request->questions;

        foreach ($questionData as $q) {
            if (isset($q['id'])) {
                $question = Question::find($q['id']);
                if (!$question) continue;


                $question->update([
                    'text' => $q['text'],
                    'type' => $q['type'],
                    'grade' => $q['grade'],
                ]);
                if ($q['type'] === 'msq') {
                    $question->option()->delete();

                    if (isset($q['options']) && is_array($q['options'])) {
                        foreach ($q['options'] as $option) {
                            $question->options()->create([
                                'text' => $option,
                            ]);
                        }
                    }

                    $correctOptionIndex  = $q['correct_option'];
                    $option = $question->options()->skip($correctOptionIndex - 1)->first();

                    if ($option) {
                        $question->correctAnswer()->updateOrCreate(
                            [
                                'question_id' => $request->id
                            ],
                            [
                                'option_id' => $option->id,
                                'correct_value' => null
                            ]
                        );
                    }
                } elseif ($q['type'] === 'tf') {
                    $question->options()->delete();
                    $question->correctAnswer()->updateOrCreate(
                        [
                            'question_id' => $request->id
                        ],
                        [
                            'option_id' => null,
                            'correct_value' => $q['correct_tf']
                        ]
                    );
                }
            } else {
                $question = $quiz->questions()->create([
                    'text' => $q['text'],
                    'type' => $q['type'],
                    'grade' => $q['grade'],
                ]);
                if ($q['type'] === 'msq') {
                    if (isset($q['options']) && is_array($q['options'])) {
                        foreach ($q['options'] as $option) {
                            $question->options()->create([
                                'text' => $option,
                            ]);
                        }
                    }
                    $correctOptionIndex = $q['correct_option'];
                    $option = $question->options()->skip($correctOptionIndex - 1)->first();
                    if ($option) {
                        $question->correctAnswer()->create([
                            'option_id' => $option->id,

                        ]);
                    }
                } elseif ($q['type'] === 'tf') {


                    $question->correctAnswer()->Create(

                        [

                            'correct_value' => $q['correct_tf']
                        ]
                    );
                }
            }
        }

        return redirect()->route('dash.teacher.index');
    }
}
