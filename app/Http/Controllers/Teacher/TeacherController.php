<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;
use Psy\Readline\Interactive\HistorySearch;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    function index()
    {
        return view('dashboard.teachers.index');
    }


    function add(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'         => ['required', 'unique:teachers,phone'],
            'qual'          => ['required', 'in:d,b,m,dr'],
            'spel'          => ['required', 'string', 'max:255'],
            'gender'        => ['required', 'in:m,fm'],
            'date_of_birth' => ['required', 'date', 'before:hier_date'],
            'hier_date'     => ['required', 'date', 'after:date_of_birth'],
        ], [
            // رسائل الاسم
            'name.required'          => '،الاسم مطلوب.',
            'name.string'            => '،الاسم يجب أن يكون نصاً.',
            'name.max'               => '،الاسم لا يجب أن يتجاوز 255 حرفاً.',

            // رسائل البريد الإلكتروني
            'email.required'         => '،البريد الإلكتروني مطلوب.',
            'email.email'            => '،يرجى إدخال بريد إلكتروني صحيح.',
            'email.max'              => '،البريد الإلكتروني طويل جداً.',
            'email.unique'           => '،هذا البريد الإلكتروني مستخدم مسبقاً.',

            // رسائل الهاتف
            'phone.required'         => '،رقم الهاتف مطلوب.',
            'phone.regex'            => '،صيغة رقم الهاتف غير صحيحة.',
            'phone.unique'           => '،رقم الهاتف مستخدم مسبقاً.',

            // رسائل المؤهل العلمي
            'qual.required'          => '،المؤهل العلمي مطلوب.',
            'qual.in'                => '،القيمة المحددة للمؤهل غير صالحة.',

            // رسائل التخصص
            'spel.required'          => '،التخصص مطلوب.',
            'spel.string'            => '،التخصص يجب أن يكون نصاً.',
            'spel.max'               => '،التخصص لا يجب أن يتجاوز 255 حرفاً.',

            // رسائل الجنس
            'gender.required'        => '،الجنس مطلوب.',
            'gender.in'              => '،قيمة الجنس غير صالحة.',

            // رسائل تاريخ الميلاد
            'date_of_birth.required' => '،تاريخ الميلاد مطلوب.',
            'date_of_birth.date'     => '،تاريخ الميلاد يجب أن يكون بصيغة تاريخ صحيحة.',
            'date_of_birth.before'   => '،تاريخ الميلاد يجب أن يكون قبل تاريخ التعيين.',

            // رسائل تاريخ التعيين
            'hier_date.required'     => '،تاريخ التعيين مطلوب.',
            'hier_date.date'         => '،تاريخ التعيين يجب أن يكون بصيغة تاريخ صحيحة.',
            'hier_date.after'        => '،تاريخ التعيين يجب أن يكون بعد تاريخ الميلاد.',
        ]);

        // باقي كود الحفظ...


        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->phone),
        ]);

        Teacher::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'phone' => $request->phone,
            'hier_date' => $request->hier_date,       // تم تصحيحها من hire_date إلى hier_date
            'date_of_birth' => $request->date_of_birth,
            'qual' => $request->qual,
            'spel' => $request->spel,                 // تم تصحيحها من spec إلى spel
            'gender' => $request->gender,
        ]);


        return response()->json(['success' => 'تم إضافة المعلم بنجاح']);
    }



    function getdata(Request $request)
    {
        $grades = Teacher::select('teachers.*' ,'users.email')->join('users' , 'users.id' , '=' , 'teachers.user_id');
        return DataTables::of($grades)
            ->filter(function ($qur) use ($request) {
                if ($request->get('name')) {

                    $qur->where('name', 'like' , '%' . $request->get('name') . '%');
                }

                 if ($request->get('phone')) {

                    $qur->where('phone', 'like' , '%' . $request->get('phone') . '%');
                }
                  if ($request->get('email')) {

                    $qur->where('users.email', 'like' , '%' . $request->get('email') . '%');
                }
            })
            ->addIndexColumn()
            ->addColumn(
                'email',
                function ($qur) {
                    return $qur->user->email;
                }
            )
            ->addColumn('gender', function ($qur) {

                if ($qur->gender == 'm') {
                    return  '  <span class="badge bg-info text-dark">ذكر</span>';
                }
                return  '  <span class="badge  text-dark" style="background-color:#FF69B4">أنثى</span>';
            })
            ->addColumn('qual', function ($qur) {
                return  $qur->getQualByCode($qur->qual);
            })
            ->addColumn('status', function ($qur) {
                if ($qur->status == 'active') {
                    return '<span class="badge bg-success text-dark">مغعل</span>  ';
                }
                return  '<span class="badge bg-secondary">معطل</span>';
            })

            ->addColumn('action', function ($qur) {
                $data_attr = " ";
                $data_attr .= 'data-id="' . $qur->id   . '" ';
                $data_attr .= 'data-name="' . $qur->name   . '" ';
                $data_attr .= 'data-email="' . $qur->user->email   . '" ';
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
                if ($qur->status == 'active') {
                    $action .= '  <a data-id=" ' . $qur->id . '"     data-url ="' . route('dash.teacher.delete') . '" href="javascript:;" class="text-danger delete-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>  ';
                } else {
                    $action .= '  <a data-id=" ' . $qur->id . '"     data-url ="' . route('dash.teacher.active') . '" href="javascript:;" class="text-success active-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="fadeIn animated bx bx-check-square"></i></a>  ';
                }

                $action .= ' </div>';

                return $action;
            })
            ->rawColumns(['status', 'action', 'gender'])

            ->make(true);
    }






    function update(Request $request)

    {
        $teacher = Teacher::query()->findOrFail($request->id);
        $user = User::query()->findOrFail($teacher->user_id);

        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'         => ['required', Rule::unique('teachers', 'phone')->ignore($request->id)],
            'qual'          => ['required', 'in:d,b,m,dr'],
            'status'        => ['required', 'in:active,inactive'],
            'spel'          => ['required', 'string', 'max:255'],
            'gender'        => ['required', 'in:m,fm'],
            'date_of_birth' => ['required', 'date', 'before:hire_date'],
            'hier_date'     => ['required', 'date', 'after:date_of_birth'],
        ], [
            // رسائل الاسم
            'name.required'          => '،الاسم مطلوب.',
            'name.string'            => '،الاسم يجب أن يكون نصاً.',
            'name.max'               => '،الاسم لا يجب أن يتجاوز 255 حرفاً.',

            // رسائل البريد الإلكتروني
            'email.required'         => '،البريد الإلكتروني مطلوب.',
            'email.email'            => '،يرجى إدخال بريد إلكتروني صحيح.',
            'email.max'              => '،البريد الإلكتروني طويل جداً.',
            'email.unique'           => '،هذا البريد الإلكتروني مستخدم مسبقاً.',

            // رسائل الهاتف
            'phone.required'         => '،رقم الهاتف مطلوب.',
            'phone.unique'           => '،رقم الهاتف مستخدم مسبقاً.',

            // رسائل المؤهل العلمي
            'qual.required'          => '،المؤهل العلمي مطلوب.',
            'qual.in'                => '،القيمة المحددة للمؤهل غير صالحة.',

            // رسائل الحالة
            'status.required'        => '،الحالة مطلوبة.',
            'status.in'              => '،قيمة الحالة غير صالحة.',

            // رسائل التخصص
            'spel.required'          => '،التخصص مطلوب.',
            'spel.string'            => '،التخصص يجب أن يكون نصاً.',
            'spel.max'               => '،التخصص لا يجب أن يتجاوز 255 حرفاً.',

            // رسائل الجنس
            'gender.required'        => '،الجنس مطلوب.',
            'gender.in'              => '،قيمة الجنس غير صالحة.',

            // رسائل تاريخ الميلاد
            'date_of_birth.required' => '،تاريخ الميلاد مطلوب.',
            'date_of_birth.date'     => '،تاريخ الميلاد يجب أن يكون بصيغة تاريخ صحيحة.',
            'date_of_birth.before'   => '،تاريخ الميلاد يجب أن يكون قبل تاريخ التعيين.',

            // رسائل تاريخ التعيين
            'hier_date.required'     => '،تاريخ التعيين مطلوب.',
            'hier_date.date'         => '،تاريخ التعيين يجب أن يكون بصيغة تاريخ صحيحة.',
            'hier_date.after'        => '،تاريخ التعيين يجب أن يكون بعد تاريخ الميلاد.',
        ]);




        $user->update([
            'email' => $request->email,

        ]);

        $teacher->update([

            'name' => $request->name,
            'phone' => $request->phone,
            'hier_date' => $request->hier_date,
            'date_of_birth' => $request->date_of_birth,
            'qual' => $request->qual,
            'spel' => $request->spel,
            'gender' => $request->gender,
            'status' => $request->status,
        ]);


        return response()->json(['success' => 'تم إضافة المعلم بنجاح']);
    }



    function delete(Request $request)
    {
        // return 'sdsfghj' ;
        // dd($request->id);
        $teacher = Teacher::query()->findOrFail($request->id);
        if ($teacher) {
            $teacher->update([
                'status' => 'inactive',
            ]);
        }
        return response()->json(['success' => 'تم  العملية بنجاح']);
    }


    function active(Request $request)
    {
        // return 'sdsfghj' ;
        // dd($request->id);
        $teacher = Teacher::query()->findOrFail($request->id);
        if ($teacher) {
            $teacher->update([
                'status' => 'active',
            ]);
        }
        return response()->json(['success' => 'تم  العملية بنجاح']);
    }
}
