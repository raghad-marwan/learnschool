<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Testing\Fluent\Concerns\Has;
use Spatie\SimpleExcel\SimpleExcelReader;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Spatie\SimpleExcel\SimpleExcelWriter;

class StudentController extends Controller
{
    function index()
    {
        $teachers = Teacher::all();
        $grades = Grade::all();
        $section = Section::all();
        return view('dashboard.student.index', compact('teachers', 'section', 'grades'));
    }

    function getdata(Request $request)
    {
        $grades = Student::query();

        return DataTables::of($grades)
            ->addIndexColumn()


            ->addColumn('grade', function ($qur) {
                return $qur->grade->name;
            })
            ->addColumn('email', function ($qur) {
                return $qur->user->email;
            })


            ->addColumn('section', function ($qur) {
                return $qur->section->name;
            })
            ->addColumn('gender', function ($qur) {

                if ($qur->gender == 'm') {
                    return  '  <span class="badge bg-info text-dark">ذكر</span>';
                }
                return  '  <span class="badge  text-dark" style="background-color:#FF69B4">أنثى</span>';
            })

            ->addColumn('action', function ($qur) {
                $action = '';
                $action .= '<div class="d-flex align-items-center gap-3 fs-6">';
                $action .= '<a data-bs-toggle="modal" data-bs-target="#update-modal" class="text-warning update_btn" title="Edit"><i class="bi bi-pencil-fill"></i></a>';
                $action .= '<a data-id="' . $qur->id . '" data-url="' . route('dash.teacher.delete') . '" class="text-danger delete-btn" title="Delete"><i class="bi bi-trash-fill"></i></a>';
                $action .= '</div>';
                return $action;
            })
            ->rawColumns(['action', 'book', 'gender'])
            ->make(true);
    }



    function add(Request $request)
    {
        // dd($request->all());


        $request->validate([
            'first_name'   => ['required', 'string', 'max:255'],
            'last_name'   => ['required', 'string', 'max:255'],
            'perent_name'   => ['required', 'string', 'max:255'],
            'gender'  => ['required', 'in:m,fm'],
            'perent_phone'  => ['required'],
            'date_of_birth'   => ['required', 'date'],
            'section'  => ['required',  'exists:sections,id'],
            'grade'         => ['required', 'exists:grades,id'],   // تم تغييرها من grade_id إلى grade            'email'  => ['required',  'exists:grades,id'],
            'email' => ['required', 'email', 'unique:users,email']

        ]);



        $grade = Grade::query()->where('id', $request->grade)->first();
        $section = Section::query()->where('name', $request->section)->first();



        $user =  User::create([
            'email' => $request->email,

            'password' => Hash::make('1234'),

        ]);
        Student::create([
            'section_id' => $section->id,
            'grade_id' => $grade->id,
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'perent_name' => $request->perent_name,
            'gender' => $request->gender,
            'perent_phone' => $request->perent_phone,
            'date_of_birth' => $request->date_of_birth,


        ]);

        return response()->json([
            'success' => 'تمت العملية بنجاح'
        ]);
    }


    function import(Request $request)
    {
        $name = 'LearnSchool_' . time() . '_' . rand() . '.' . $request->file('excel')->getClientOriginalExtension();
        $request->file('excel')->move(public_path('uploads\files\excel'), $name);

        $path = public_path('uploads\files\excel') . DIRECTORY_SEPARATOR . $name;

        SimpleExcelReader::create($path)->getRows()->each(function (array $row) {
            $val = Validator::make(
                $row,
                [
                    'email' => 'required|email'
                ]
            );

            if ($val->fails()) {
                Log::warning('أنت قمت بتجاوز هذا السطر بسبب الأخطاء ', $row);
                return;
            }

            $user = User::query()->where('email', $row['email'])->first();
            if (! $user) {
                $password = Str::random(10);
                $user = User::create([
                    'email'    => $row['email'],
                    'password' => Hash::make($password),
                ]);
            }

            $grade = Grade::query()->where('tag', $row['grade'])->first();
            $section = Section::query()->where('name', $row['section'])->first();

            if (! $grade || ! $section) {
                return;
            }

            Student::query()->updateOrCreate(['user_id' => $user->id], [
                'first_name'    => $row['first_name'],
                'last_name'     => $row['last_name'],
                'perent_name'   => $row['parent_name'],
                'perent_phone'  => $row['parent_phone'],
                'gender'        => $row['gender'],
                'grade_id'      => $grade->id,
                'section_id'    => $section->id,
                'date_of_birth' => $row['date_of_birth'],
            ]);
        });

        return redirect()->route('dash.student.index')->with('success', 'تم استيراد الطلاب بنجاح');
    }











    public function export()
    {
        $dir = public_path('export');

        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $students = Student::query()->with(['grade', 'section', 'user'])->get();

        // استخدام / بدلاً من \ لضمان توافق المسار
        $path = public_path('export/students_export_' . time() . '.xlsx');

        SimpleExcelWriter::create($path)->addHeader([
            'First Name',
            'Last Name',
            'Parent Name',
            'Parent phone',
            'Gender',
            'Date of birth',
            'Grade',
            'Section',
            'Email',
        ])->addRows($students->map(function ($student) {
            return [
                $student->first_name,
                $student->last_name,
                $student->perent_name,
                $student->perent_phone,
                $student->gender,
                $student->date_of_birth,
                $student->grade->name,
                $student->section->name,
                $student->user->email,
            ];
        }));

        return response()->download($path)->deleteFileAfterSend(true);
    }
}
