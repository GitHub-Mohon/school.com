<?php

namespace App\Http\Controllers;

use App\Models\AssignTeacherToClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function index(){

        return view('admin.teacher.teacher');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'father_name' => 'required',
            'mother_name' => 'required',
            'phone_number' => 'required',
            'dob' => 'required',
        ]);


        $data = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'phone_number' => $request->phone_number,
            'role' => 'teacher',
            'dob' => $request->dob,
        ]);

    //    dd($data);

        return redirect()->route('teacher.create')->with('success','The Teacher '. $request->name .  ' is Added Successfully');
    }

    public function read(){

        $data['teacher'] = User::where('role','teacher')->latest('id')->get();


        return view('admin.teacher.teacherList',$data);

    }

    public function delete($id){
        $delete = User::findOrFail($id)->delete();

        return redirect()->route('teacher.read')->with('status','The Teacher is Delete Successfully');
    }

    public function edit($id){

        $data['teacher'] = User::find($id);

        return view('admin.teacher.editTeacher',$data);
    }

    public function update(Request $request,  string $id){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'father_name' => 'required',
            'mother_name' => 'required',
            'phone_number' => 'required',
            'dob' => 'required',
        ]);

        $update = User::where(['id'=> $id])->update([
            'name' => $request->name,
            'email' => $request->email,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'phone_number' => $request->phone_number,
            'dob' => $request->dob,
        ]);

        return redirect()->route('student.read')->with('status','The Teacher '. $request->name .  ' is Updated Successfully');
    }

    public function myClass(){

        $teacher_id = Auth::guard('teacher')->user()->id;
        $data['assign_class'] = AssignTeacherToClass::where('teacher_id',$teacher_id)->with(['Class','Subject'])->get();

        // dd($data);
        return view('teacher.myClass',$data);

    }
}
