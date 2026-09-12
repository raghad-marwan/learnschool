<?php

namespace App\Http\Controllers\Dashboard_teacher\Lectures;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class LecturesController extends Controller
{
    function index()
    {

        return view('dashboard.dashboard_teacher.lectures.index');
    }


    function getdata(Request $request)
    {
        $user = Auth::user();
        $teacherId = optional($user->teacher)->id;
        $grades = Lecture::query()->where('teacher_id', $teacherId);
        //  $user = Auth::user();
        //$grades = Lecture::query()->where('teacher_id', $user->id);
        return DataTables::of($grades)

            ->addIndexColumn()
            ->addColumn('link', function ($qur) {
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




   public function add(Request $request)
    {
        $user = Auth::user();
        
        $teacherId = is_object($user->teacher) ? $user->teacher->id : $user->teacher;

        $request->validate([
            'title'  => ['required', 'string', 'max:255'],
            'decs'   => ['required', 'string', 'min:20'],
            'link'   => ['required', 'url'],
        ]);

        $subject = Subject::query()->where('teacher_id', $teacherId)->first();

        Lecture::create([
            'title'      => $request->title,
            'decs'       => $request->decs,
            'teacher_id' => $teacherId, 
            'subject_id' => $subject ? $subject->id : null, 
            'link'       => $request->link,
        ]);

        return response()->json(['success' => 'تم إضافة المحاضرة بنجاح']); // تعديل رسالة النجاح لتناسب المحاضرة
    }
}
