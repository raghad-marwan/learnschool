<?php

namespace App\Http\Controllers\Lecture;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LectureController extends Controller
{
    public function index()
    {
        $subject = Subject::all();
        $teacher = Teacher::all();

        return view('dashboard.lectures.index', compact('subject', 'teacher'));
    }






    function getdata(Request $request)
    {
        $grades = Lecture::query();
        return DataTables::of($grades)
           
            ->addIndexColumn()
            ->addColumn('subject', function ($qur) {
                return $qur->subject->title;
            })
            ->addColumn('teacher', function ($qur) {
                return $qur->teacher->name;
            })->addColumn('link', function ($qur) {
                return
                    '<a class="btn btn-info btn-sm"   href=" ' . $qur->link  . '"  target="_blank" > رابط المحاضرة</a> ';
            })



            ->addColumn('action', function ($qur) {
                $data_attr = " ";
                $data_attr .= 'data-id="' . $qur->id   . '" ';
                $data_attr .= 'data-name="' . $qur->name   . '" ';
                $data_attr .= 'data-phone="' . $qur->phone   . '" ';
                $data_attr .= 'data-hier_date="' . $qur->hier_date   . '" ';
                $data_attr .= 'data-date_of_birth="' . $qur->date_of_birth   . '" ';
                $data_attr .= 'data-qual="' . $qur->qual   . '" ';
                $data_attr .= 'data-spel="' . $qur->spel   . '" ';
                $data_attr .= 'data-gender="' . $qur->gender   . '" ';
                $data_attr .= 'data-status="' . $qur->status   . '" ';
                $action = ' ';
                $action .= '<div class="d-flex align-items-center gap-3 fs-6">';
                $action .= ' <a ' . $data_attr . '  data-bs-toggle="modal" data-bs-target="#updateModal"  href="javascript:;" class="text-warning update_btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Edit info" aria-label="Edit">
                                <i class="bi bi-pencil-fill"  ></i></a>';

                    $action .= '  <a data-id=" ' . $qur->id . '"     data-url ="' . route('dash.teacher.delete') . '" href="javascript:;" class="text-danger delete-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>  ';


                $action .= ' </div>';

                return $action;
            })
            ->rawColumns(['action', 'link'])

            ->make(true);
    }









    function add(Request $request)
    {
        $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'decs'         => ['required', 'string', 'min:20'],
            'link'         => ['required', 'url'],
            'subject_id'          => ['required', 'exists:subjects,id'],
            'teacher_id'          => ['required', 'exists:teachers,id'],

        ],);





        Lecture::create([
            'title' => $request->title,
            'decs' => $request->decs,
            'teacher_id' => $request->teacher_id,
            'subject_id' => $request->subject_id,
            'link' => $request->link,
        ]);


        return response()->json(['success' => 'تم إضافة المعلم بنجاح']);
    }
}
