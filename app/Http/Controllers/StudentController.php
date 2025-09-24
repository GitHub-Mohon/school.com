<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\AssignSubjectToClass;
use App\Models\AssignTeacherToClass;
use App\Models\Classe;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StudentController extends Controller
{
    public function index(){

        $data['class'] = Classe::all();
        $data['academic_year'] = AcademicYear::all();

        return view('admin.student.student',$data);
    }


    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'classe_id' => 'required',
            'academic_year_id' => 'required',
            'admission_date' => 'required',
            'father_name' => 'required',
            'mother_name' => 'required',
            'phone_number' => 'required',
            'dob' => 'required',
        ]);


        $data = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'classe_id' => $request->classe_id,
            'academic_year_id' => $request->academic_year_id,
            'admission_date' => $request->admission_date,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'phone_number' => $request->phone_number,
            'dob' => $request->dob,
        ]);

        return redirect()->route('student.create')->with('success','Student Added Successfully');
    }

    public function read(Request $request){
        // $data['student'] = User::get();

        $query = User::query()->with(['studentClass','studentAcademicYear'])->where('role','student')->latest('id');

        if($request->filled('academic_year_id')){
            $query->where('academic_year_id', $request->get('academic_year_id'));
        }
        if($request->filled('classe_id')){
            $query->where('classe_id', $request->get('classe_id'));
        }
        $students = $query->get();
        $data['student'] = $students;
        $data['academic_year']= AcademicYear::all();
        $data['classes'] = Classe::all();
        // return view('admin/FeeHead/feeHeadList',$data);

        return view('admin.student.studentList',$data);
        // dd($query);
    }

    public function delete($id){
        $delete = User::findOrFail($id)->delete();

        return redirect()->route('student.read')->with('status','Student Delete Successfully');
    }

    public function edit($id){
        $data['academic_year']= AcademicYear::all();
        $data['class'] = Classe::all();
        $data['student'] = User::find($id);

        return view('admin.student.editStudent',$data);
    }

    public function update(Request $request,  string $id){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'classe_id' => 'required',
            'academic_year_id' => 'required',
            'admission_date' => 'required',
            'father_name' => 'required',
            'mother_name' => 'required',
            'phone_number' => 'required',
            'dob' => 'required',
        ]);

        $update = User::where(['id'=> $id])->update([
            'name' => $request->name,
            'email' => $request->email,
            'classe_id' => $request->classe_id,
            'academic_year_id' => $request->academic_year_id,
            'admission_date' => $request->admission_date,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'phone_number' => $request->phone_number,
            'dob' => $request->dob,
        ]);

        return redirect()->route('student.read')->with('status','Student Edited Successfully');
    }

    public function mySubject(){

        $class_id = Auth::user()->classe_id;
        $data['assign_subject'] = AssignTeacherToClass::where('class_id',$class_id)->with(['Teacher','Subject','Class'])->get();

        // dd($data);
        return view('student.mySubject',$data);

    }

    public function timetable(){
        $class_id = Auth::user()->classe_id;
        $timetable = Timetable::with('day','subject')->where('class_id',$class_id)->get();

        $group = [];
            foreach($timetable as $data){
                $group[$data->day->name][] = [
                    'subject' => $data->Subject->name,
                    'start_time' => $data->start_time,
                    'end_time' => $data->end_time,
                    'room_no' => $data->room_no,
                ];
            }

        $data['timetable'] = $group;

        return view('student.timetable',$data);


        // dd($data);
    }


}
