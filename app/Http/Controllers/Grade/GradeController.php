<?php

namespace App\Http\Controllers\Grade;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Stage;
use App\Models\Grade_Section;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class GradeController extends Controller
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
            ->addColumn('action', function ($qur) {

                if ($qur->status == 'active') {
                    return  '<a href="javascript:;"
               class="text-success btn-add-section"
               data-grade-id="' . $qur->id . '"
               data-grade="' . $qur->tag . '"
               data-bs-toggle="modal"
               data-bs-target="#sectionModal">
               <i class="fadeIn animated bx bx-message-square-add"></i>
            </a>';
                }

                return '-';
            })
            ->addColumn('stage', function ($qur) {
                return $qur->stage->name;
            })->addColumn('status', function ($qur) {
                if ($qur->status == 'active') {
                    return 'مغعل  ';
                }
                return  'غير مفعل ';
            })
            ->make(true);
    }

    function create()
    {
        $stages = Stage::all();
        return view('dashboard.gardes.create', compact('stages'));
    }

    function add(Request  $request)
    {
        // dd();
        $request->validate(
            [

                'name' => 'required',
                'tag' => 'required',
                'stage' => 'required',
                'status' => 'required',
            ],
            [

                'name.required' => 'حقل الاسم مطلوب',
                'name.unique' => 'حقل الاسم فريد',
                'tag.required' => 'حقل المرحلة مطلوب',
                'status.unique' => 'حقل الحالة فريد',
                'stage.required' => 'حقل المرحلة  مطلوب',
            ]
        );


        $stage_id = Stage::getIdByTag($request->stage);
        $status = Grade::getStatusByCode($request->status);

        $grade = Grade::query()->where('tag', $request->tag);
        $grade->update([
            'name' => $request->name,
            'tag' => $request->tag,
            'stage_id' => $stage_id,
            'status' =>  $status,
        ]);

        return response()->json([
            'success' => 'تمت العملية بنجاح',
        ]);
    }



    function getactive()
    {

        $active = Grade::query()->where('status', 'active')->pluck('tag');
        // dd($active) ;

        return response()->json([
            'tags' =>  $active,
        ]);
    }




    function addsection(Request $request)
    {

        // dd($request->all()) ;
        $section = Section::query()->where('name', $request->section)->first();
        $grade = Grade::query()->where('tag', $request->gradetag)->first();
        if ($request->status == '1') {
            $status = 'active';
        } else {
            $status = 'inactive';
        }

        Grade_Section::query()->updateOrCreate(
            [
                'grade_id' => $grade->id,
                'section_id' => $section->id,

            ],
            [
                'status' => $status,

            ]


        );
        return response()->json([
            'success' => 'تمت العملية بنجاح',
        ]);
    }





    function getactivesection(Request  $request)
    {

        //dd($request->all());
        $active = Grade_Section::query()->where('status', 'active')->where('grade_id', $request->gradeid)->get()->pluck('section.name');
        //dd($active) ;

        return response()->json([
            'names' =>  $active,
        ]);
    }



    function getactivestage()
    {
        $stage = Stage::query()->where('status', 'active')->pluck('tag');



        return response()->json([
            'tags' =>  $stage,
        ]);
    }


    function changemaster(Request $request)
    {

        $stage = Stage::query()->where('tag', $request->tag)->first();
        $gradesActive = Grade::query()->where('stage_id', $stage->id)->get();


        if ($request->status == 1) {

            $stage->update([
                'status' => 'active',
            ]);
        } else {

            $stage->update([
                'status' => 'inactive',
            ]);


            foreach ($gradesActive as $g) {
                $g->update([
                    'status' => 'inactive',
                ]);
            }
        }
        return response()->json([
            'success' => 'تمت العملية بنجاح',
        ]);
    }
}
