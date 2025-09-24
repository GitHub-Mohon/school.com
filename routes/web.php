<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignSubjectToClassController;
use App\Http\Controllers\AssignTeacherToClassController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\FeeHeadController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherAuthController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('admin/login');
// });
// Route::get('aca', function () {
//     return view('admin/academicYear');
// });



Route::group(['prefix'=>'student'],function(){
    //Guest

    Route::group(['middleware' => "guest"],function(){
        Route::get('/login',[UserController::class,'index'])->name('student.login');
        Route::post('/authenticate',[UserController::class,'authenticate'])->name('student.authenticate');
    });

    //Auth

    Route::group(['middleware' => "auth"],function(){
        Route::get('/dashboard',[UserController::class,'dashboard'])->name('student.dashboard');
        Route::get('/logout',[UserController::class,'logout'])->name('student.logout');
        Route::get('/change-password',[UserController::class,'changePassword'])->name('student.changePassword');
        Route::post('/update-password',[UserController::class,'updatePassword'])->name('student.updatePassword');
        Route::get('/my-subject',[StudentController::class,'mySubject'])->name('student.mySubject');
        Route::get('/timetable',[StudentController::class,'timetable'])->name('student.timetable');
    });
});



//Teacher Dashboard

Route::group(['prefix'=>'teacher'],function(){


    //Guest

    Route::group(['middleware'=>'teacher.guest'],function(){

        Route::get('/login',[TeacherAuthController::class,'index'])->name('teacher.login');
        Route::post('/authenticate',[TeacherAuthController::class,'authenticate'])->name('teacher.authenticate');
    });


    //Auth

    Route::group(['middleware'=>'teacher.auth'],function(){

        Route::get('/dashboard',[TeacherAuthController::class,'dashboard'])->name('teacher.dashboard');
        Route::get('/logout',[TeacherAuthController::class,'logout'])->name('teacher.logout');
        Route::get('/my-class',[TeacherController::class,'myClass'])->name('teacher.myClass');
        Route::get('/change-password',[TeacherAuthController::class,'changePassword'])->name('teacher.changePassword');
        Route::post('/update-password',[TeacherAuthController::class,'updatePassword'])->name('teacher.updatePassword');

    });

});



Route::group(['prefix'=>'admin'],function(){

    Route::group(['middleware'=>'admin.guest'],function(){
    Route::get('',[AdminController::class,'index'])->name('admin.login');
    Route::post('/auth',[AdminController::class,'auth'])->name('admin.auth');
    Route::get('/register',[AdminController::class,'register'])->name('admin.register');

    });

    Route::group(['middleware'=>'admin.auth'],function(){

        Route::get('logout',[AdminController::class,'logout'])->name('admin.logout');
        Route::get('/dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');
        Route::get('/form',[AdminController::class,'form'])->name('admin.form');
        Route::get('table',[AdminController::class,'table'])->name('admin.table');

        //AcademicYear Route
        Route::get('academic-year/create',[AcademicYearController::class,'index'])->name('academic-year.create');
        Route::post('academic-year/store',[AcademicYearController::class,'store'])->name('academic-year.store');
        Route::get('academic-year/read',[AcademicYearController::class,'read'])->name('academic-year.read');
        Route::get('academic-year/delete/{id}',[AcademicYearController::class,'delete'])->name('academic-year.delete');
        Route::get('academic-year/edit/{id}',[AcademicYearController::class,'edit'])->name('academic-year.edit');
        Route::post('academic-year/update/{id}',[AcademicYearController::class,'update'])->name('academic-year.update');


        //Time Table Management


        Route::get('timetable/create',[TimetableController::class,'index'])->name('timetable.create');
        Route::post('timetable/store',[TimetableController::class,'store'])->name('timetable.store');
        Route::get('timetable/read',[TimetableController::class,'read'])->name('timetable.read');
        Route::get('timetable/delete/{id}',[TimetableController::class,'delete'])->name('timetable.delete');
        Route::get('timetable/edit/{id}',[TimetableController::class,'edit'])->name('timetable.edit');
        Route::post('timetable/update/{id}',[TimetableController::class,'update'])->name('timetable.update');

        //Announcement Management ]

        Route::get('announcement/create',[AnnouncementController::class,'index'])->name('announcement.create');
        Route::post('announcement/store',[AnnouncementController::class,'store'])->name('announcement.store');
        Route::get('announcement/read',[AnnouncementController::class,'read'])->name('announcement.read');
        Route::get('announcement/delete/{id}',[AnnouncementController::class,'delete'])->name('announcement.delete');
        Route::get('announcement/edit/{id}',[AnnouncementController::class,'edit'])->name('announcement.edit');
        Route::post('announcement/update/{id}',[AnnouncementController::class,'update'])->name('announcement.update');



        //Subject Route

        Route::get('subject/create',[SubjectController::class,'index'])->name('subject.create');
        Route::post('subject/store',[SubjectController::class,'store'])->name('subject.store');
        Route::get('subject/read',[SubjectController::class,'read'])->name('subject.read');
        Route::get('subject/delete/{id}',[SubjectController::class,'delete'])->name('subject.delete');
        Route::get('subject/edit/{id}',[SubjectController::class,'edit'])->name('subject.edit');
        Route::post('subject/update/{id}',[SubjectController::class,'update'])->name('subject.update');

        //Class Route

        Route::get('class/create',[ClasseController::class,'index'])->name('class.create');
        Route::post('class/store',[ClasseController::class,'store'])->name('class.store');
        Route::get('class/read',[ClasseController::class,'read'])->name('class.read');
        Route::get('class/delete/{id}',[ClasseController::class,'delete'])->name('class.delete');
        Route::get('class/edit/{id}',[ClasseController::class,'edit'])->name('class.edit');
        Route::post('class/update/{id}',[ClasseController::class,'update'])->name('class.update');

        //Assign Subject with Class Route

        Route::get('assign-subject/create',[AssignSubjectToClassController::class,'index'])->name('assign-subject.create');
        Route::post('assign-subject/store',[AssignSubjectToClassController::class,'store'])->name('assign-subject.store');
        Route::get('assign-subject/read',[AssignSubjectToClassController::class,'read'])->name('assign-subject.read');
        Route::get('assign-subject/delete/{id}',[AssignSubjectToClassController::class,'delete'])->name('assign-subject.delete');
        Route::get('assign-subject/edit/{id}',[AssignSubjectToClassController::class,'edit'])->name('assign-subject.edit');
        Route::post('assign-subject/update/{id}',[AssignSubjectToClassController::class,'update'])->name('assign-subject.update');

        //Fee Heads Route

        Route::get('fee-head/create',[FeeHeadController::class,'index'])->name('fee-head.create');
        Route::post('fee-head/store',[FeeHeadController::class,'store'])->name('fee-head.store');
        Route::get('fee-head/read',[FeeHeadController::class,'read'])->name('fee-head.read');
        Route::get('fee-head/delete/{id}',[FeeHeadController::class,'delete'])->name('fee-head.delete');
        Route::get('fee-head/edit/{id}',[FeeHeadController::class,'edit'])->name('fee-head.edit');
        Route::post('fee-head/update/{id}',[FeeHeadController::class,'update'])->name('fee-head.update');

        //Fee Head Structure

        Route::get('fee-structure/create',[FeeStructureController::class,'index'])->name('fee-structure.create');
        Route::post('fee-structure/store',[FeeStructureController::class,'store'])->name('fee-structure.store');
        Route::get('fee-structure/read',[FeeStructureController::class,'read'])->name('fee-structure.read');
        Route::get('fee-structure/delete/{id}',[FeeStructureController::class,'delete'])->name('fee-structure.delete');
        Route::get('fee-structure/edit/{id}',[FeeStructureController::class,'edit'])->name('fee-structure.edit');
        Route::post('fee-structure/update/{id}',[FeeStructureController::class,'update'])->name('fee-structure.update');

        //Student Route

        Route::get('student/create',[StudentController::class,'index'])->name('student.create');
        Route::post('student/store',[StudentController::class,'store'])->name('student.store');
        Route::get('student/read',[StudentController::class,'read'])->name('student.read');
        Route::get('student/delete/{id}',[StudentController::class,'delete'])->name('student.delete');
        Route::get('student/edit/{id}',[StudentController::class,'edit'])->name('student.edit');
        Route::post('student/update/{id}',[StudentController::class,'update'])->name('student.update');



        //Assign To Teacher To Class


        Route::get('assign-teacher/create',[AssignTeacherToClassController::class,'index'])->name('assign-teacher.create');
        Route::get('assign-teacher/subjectFind',[AssignTeacherToClassController::class,'subjectFind'])->name('subjectFind');
        Route::post('assign-teacher/store',[AssignTeacherToClassController::class,'store'])->name('assign-teacher.store');
        Route::get('assign-teacher/read',[AssignTeacherToClassController::class,'read'])->name('assign-teacher.read');
        Route::get('assign-teacher/delete/{id}',[AssignTeacherToClassController::class,'delete'])->name('assign-teacher.delete');
        Route::get('assign-teacher/edit/{id}',[AssignTeacherToClassController::class,'edit'])->name('assign-teacher.edit');
        Route::post('assign-teacher/update/{id}',[AssignTeacherToClassController::class,'update'])->name('assign-teacher.update');


        //Teacher Route

        Route::get('teacher/create',[TeacherController::class,'index'])->name('teacher.create');
        Route::post('teacher/store',[TeacherController::class,'store'])->name('teacher.store');
        Route::get('teacher/read',[TeacherController::class,'read'])->name('teacher.read');
        Route::get('teacher/delete/{id}',[TeacherController::class,'delete'])->name('teacher.delete');
        Route::get('teacher/edit/{id}',[TeacherController::class,'edit'])->name('teacher.edit');
        Route::post('teacher/update/{id}',[TeacherController::class,'update'])->name('teacher.update');




    });

});




