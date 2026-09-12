<?php

namespace App\Http\Controllers\Stage;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Stage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class StageController extends Controller
{
    function index()
    {
        return view('dashboard.gardes.index');
    }

   function getdata(Request $request)
    {
        $grades = Grade::query();
        return DataTables::of($grades)
            ->addIndexColumn()
            ->addColumn('action', function () {
                return  '<div class="d-flex align-items-center gap-3 fs-6">
                                <a href="javascript:;" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="View detail" aria-label="Views"><i class="bi bi-eye-fill"></i></a>
                                <a href="javascript:;" class="text-warning" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Edit info" aria-label="Edit"><i class="bi bi-pencil-fill"></i></a>
                                <a href="javascript:;" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>
                              </div>';
            })
            ->addColumn('stage', function ($qur) {
                return $qur->stage->name;
            })
            ->make(true);
    }

    function create()
    {
        $stages = Stage::all();
        return view('dashboard.gardes.create', compact('stages'));
    }

    function add(Request $request)
    {

        //  dd( $request->all());

        $request->validate([
            'name' => 'required |unique:grades,name',
            'tag' => 'required ',
            'stage' => 'required',
            'status' => 'required',

        ], [

            'name.required' => ' حقل الاسم مطلوب ',
            'tag.required' => ' حقل المرحلة مطلوب ',
            'name.unique' => '  حقل الاسم يجب أنيكون فريد',
            'stage.required' => ' حقل المرحلة مطلوب',
            'status.required' => ' حقل الحالة مطلوب',

        ]);
        $stage_id = Stage::getIdByTage($request->stage);
        $status = Grade::getStutasByCode($request->status);
        Grade::updated([
            'name' =>  $request->name,
             'tag' =>  $request->tag,
            'stage_id' =>   $stage_id,
            'status' => $status,
        ]);

        return 'تمت الإضافة';
    }

    /*  public function add(Request $request)
{
    // 1. التحقق من البيانات القادمة من الـ Ajax فعلياً
    $request->validate([
        'stage'  => 'required',  // الحرف (p, m, h)
        'grade'  => 'required',  // رقم الصف (1, 2, 3...)
        'status' => 'required',  // الحالة (0 أو 1)
    ], [
        'stage.required'  => 'حقل المرحلة مطلوب',
        'grade.required'  => 'حقل الصف مطلوب',
        'status.required' => 'حقل الحالة مطلوب',
    ]);

    // 2. تحويل حرف المرحلة القادم من الـ Ajax إلى الـ ID المقابل له في قاعدة البيانات
    // تأكد من الحروف الإملائية للدالة داخل الـ Model الخاص بك (هل هي getIdByTage أم getIdByTag؟)
    $stageId = Stage::getIdByTage($request->stage);

    // 3. عملية الحفظ في قاعدة البيانات
    // بما أنك لا ترسل حقل اسم صريح، سنعتمد على رقم الصف كاسم (مثلاً: "الصف 1") أو يمكنك تعديله بناءً على رغبتك
    Grade::create([
        'name'     => 'الصف ' . $request->grade,
        'stage_id' => $stageId,
        // تأكد من إضافة حقل الـ status هنا إذا كان موجوداً في جدول الـ grades في قاعدة البيانات
        // 'status' => $request->status,
    ]);

    // 4. إرجاع استجابة JSON صريحة يفهمها الـ Ajax بنجاح
    return response()->json([
        'success' => true,
        'message' => 'تمت الإضافة بنجاح'
    ]);
}*/
}
