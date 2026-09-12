<?php

namespace App\Http\Controllers\Section;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SectionController extends Controller
{

    function index()
    {
    $section =Section::query()->where('status' , 'inactive')->get() ;
    //dd($section) ;
        return view('dashboard.sections.index');
    }


    function getdata(Request $request)
    {
        $grades = Section::query();
        return DataTables::of($grades)
            ->addIndexColumn()
            ->addColumn('name', function ($qur) {

                return 'الشعبة ' . '  '  . $qur->name;
            })
            ->addColumn('action', function ($qur) {
                $section = section::query()->where('status', 'active')->orderBy('id', 'desc')->first();
                $sectiondisable = section::query()->where('status', 'inactive')->first();

                if ($section->id == $qur->id) {

                    return  '<div data-status="inactive" data-id="' . $qur->id . '" class="form-check form-switch active-section-sw">
                    <input class="form-check-input" type="checkbox" role="switch" id="switchCheckChecked" checked />
                        </div>';
                }
                if(@$sectiondisable->id ==$qur->id){
          return  '<div data-status="active" data-id="' . $qur->id . '" class="form-check form-switch active-section-sw">
                    <input class="form-check-input" type="checkbox" role="switch" id="switchCheckChecked"  />
                        </div>';


                }

                return '-';
            })
            ->addColumn('status', function ($qur) {
                if ($qur->status == 'active') {
                    return 'مغعل  ';
                }
                return  'غير مفعل ';
            })
            ->make(true);
    }

    function add(Request $request)
    {
        //dd($request->all()) ;

        $newcount = (int)$request->count_section;
        $carentCount = Section::count();
        //dd( $carentCount) ;
        //    dd($newcount - $carentCount);
        if ($newcount > $carentCount) {
            for ($i = $carentCount + 1; $i <= $newcount; $i++) {

                Section::create([
                    'name' => $i,
                    'status' => 'active',
                ]);
            }

            $sectionInactive = Section::query()->where('status', 'inactive')->get();

            foreach ($sectionInactive  as $s) {

                $s->update([

                    'status' => 'active',
                ]);
            }
        } elseif ($newcount < $carentCount) {
            $limit =    $carentCount - $newcount;
            $lastSection = Section::query()->orderBy('id', 'desc')->limit($limit)->get();
            //dd( $lastSection) ;


            foreach ($lastSection as $l) {
                $l->update([
                    'status' => 'inactive',

                ]);
            }
        } elseif ($newcount = $carentCount) {
            for ($i = $carentCount + 1; $i <= $newcount; $i++) {

                Section::create([
                    'name' => $i,
                    'status' => 'active',
                ]);
            }

            $sectionInactive = Section::query()->where('status', 'inactive')->get();

            foreach ($sectionInactive  as $s) {

                $s->update([

                    'status' => 'active',
                ]);
            }
        }
         return response()->json([
            'success' => 'تمت العملية بنجاح',
        ]);
    }

    function changestatus(Request $request)
    {

        $section = Section::query()->findOrFail($request->id);
        if($request->status =='active'){

        $section->update([
            'status' => 'active',
        ]);
        }
        $section->update([
            'status' => 'inactive',
        ]);

         return response()->json([
            'success' => 'تمت العملية بنجاح',
        ]);
    }
}
