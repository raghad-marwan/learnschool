<?php

use App\Http\Controllers\Grade\GradeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Section\SectionController;
use App\Http\Controllers\Stage\StageController;
use App\Http\Controllers\Subject\SubjectController;
use App\Http\Controllers\Teacher\TeacherController;
use GuzzleHttp\Middleware;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Dashboard_teacher\Lectures\LecturesController;
use App\Http\Controllers\Lecture\LectureController;
use App\Http\Controllers\Quiz\QuizController;
use App\Http\Controllers\Sit\Student\StudentController as StudentStudentController;
use App\Http\Controllers\Student\StudentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::get('/', function () {
    return view('welcome');
})->middleware('admin');











Route::middleware(['student' ,'auth'])->group(function(){
Route::get('/', [StudentStudentController::class, 'index'])->name('panel');
Route::get('subject/{id}' ,[StudentStudentController::class, 'subject'])->name('subject');
   Route::get('/quiz/{id}', [StudentStudentController::class, 'quiz'])->middleware('try')->name('quiz');
    Route::post('/quiz', [StudentStudentController::class, 'postquiz'])->name('postquiz');

});











Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');



Route::prefix('learnschool/')->group(function () {
    Route::prefix('dashboard/')->middleware('auth')->name('dash.')->group(function () {
        Route::middleware('admin')->group(function () {


            Route::prefix('grades/')->name('grade.')->controller(GradeController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/add', 'add')->name('add');
                Route::get('/getdata', 'getdata')->name('getdata');
                Route::get('/getactive', 'getactive')->name('getactive');
                Route::post('/addsection', 'addsection')->name('addsection');
                Route::get('/getactivesection', 'getactivesection')->name('getactive.section');
                Route::get('/getactivestage', 'getactivestage')->name('getactive.stage');
                Route::post('/changemaster', 'changemaster')->name('changemaster');
            });



            Route::prefix('teachers/')->name('teacher.')->controller(TeacherController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/add', 'add')->name('add');
                Route::post('/update', 'update')->name('update');
                Route::post('/delete', 'delete')->name('delete');
                Route::post('/active', 'active')->name('active');
                Route::get('/getdata', 'getdata')->name('getdata');
            });


            Route::prefix('lectures/')->name('lecture.')->controller(LectureController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/add', 'add')->name('add');
                Route::post('/update', 'update')->name('update');
                Route::post('/delete', 'delete')->name('delete');
                Route::post('/active', 'active')->name('active');
                Route::get('/getdata', 'getdata')->name('getdata');
            });




            Route::prefix('subjects/')->controller(SubjectController::class)->name('subject.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/getdata', 'getdata')->name('getdata');
                Route::get('/getdata/lectures', 'getdatalectures')->name('getdata.lectures');

                Route::get('/lectures/{id}', 'lectures')->name('lectures');
                Route::get('/download/{filename}', 'download')->name('download');
                Route::post('/add', 'add')->name('add');
            });


            Route::prefix('students/')->controller(StudentController::class)->name('student.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/getdata', 'getdata')->name('getdata');
                Route::get('/getdata/lectures', 'getdatalectures')->name('getdata.lectures');
                Route::get('/export', 'export')->name('export');

                Route::get('/lectures/{id}', 'lectures')->name('lectures');
                Route::get('/download/{filename}', 'download')->name('download');
                Route::post('/add', 'add')->name('add');
                Route::post('/import', 'import')->name('import');
            });

            Route::prefix('sections/')->name('section.')->controller(SectionController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/add', 'add')->name('add');
                Route::get('/getdata', 'getdata')->name('getdata');

                Route::post('/changestatus', 'changestatus')->name('changestatus');
            });
        });






        Route::prefix('teachers/')->middleware('teacher')->name('teacher.')->group(function () {
            Route::prefix('lectures/')->name('lecture.')->controller(LecturesController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/getdata', 'getdata')->name('getdata');
                Route::post('/add', 'add')->name('add');
            });


               Route::prefix('quizzes/')->name('quiz.')->controller(QuizController::class)->group(function () {
                Route::get('/create', 'create')->name('create');
                 Route::get('/', 'index')->name('index');
                  Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/getdata', 'getdata')->name('getdata');
                Route::post('/add', 'add')->name('add');
                 Route::post('/update/{id}', 'update')->name('update');
            });
        });
    });
});




Route::get('/home' , function(){

 return view('home') ;
}) ;
