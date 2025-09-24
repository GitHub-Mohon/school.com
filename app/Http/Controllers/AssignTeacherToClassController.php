<?php

namespace App\Http\Controllers;

use App\Models\AssignSubjectToClass;
use App\Models\AssignTeacherToClass;
use App\Models\Classe;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class AssignTeacherToClassController extends Controller
{
    public function index()
    {

        $data['classes'] = Classe::all();
        $data['teacher'] = User::where('role','teacher')->latest()->get();
        $data['subjects'] = Subject::all();

        // dd($data);
        return view('admin.assignTeacher.form',$data);
    }

    public function subjectFind(Request $request){
        $class_id = $request->class_id;

        $subjects = AssignSubjectToClass::with('Subject')->where('class_id',$class_id)->get();

        return response()->json([
            'status' => true,
            'subjects' => $subjects,
        ],201);
        // dd($subjects);
    }


    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
            'teacher_id' => 'required',
        ]);


        $class_id = $request->class_id;
        $subject_id = $request->subject_id;
        $teacher_id = $request->teacher_id;


            AssignTeacherToClass::updateOrCreate([
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                //it is check first cls id or subject id added
            ],
            [
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                'teacher_id' => $teacher_id,
                //You can Add anthers column value
            ]
        );


        return redirect()->route('assign-teacher.create')->with('success','Assign Teacher With Class and Subject Added Successfully');
    }

    public function read(Request $request){

        $query = AssignTeacherToClass::with(['Class','Subject','Teacher'])->latest();

        if($request->filled('class_id')){
            $query->where('class_id',$request->get('class_id'));
        }

        $data['assign_teacher'] = $query->get();
        $data['class'] = Classe::all();

        return view('admin.assignTeacher.table',$data);
    }

    public function delete($id){
        $delete = AssignTeacherToClass::findOrFail($id)->delete();

        return redirect()->route('assign-teacher.read')->with('status','The Assign Teacher With Class Delete Successfully');
    }

    public function edit($id){
        $data['assign_teacher'] = AssignTeacherToClass::find($id);

        $data['classes'] = Classe::all();
        $data['subjects'] = Subject::all();
        $data['teachers'] = User::where('role','teacher')->get();

        return view('admin.assignTeacher.editForm',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
            'teacher_id' => 'required',
        ]);

        $update = AssignTeacherToClass::where(['id'=> $id])->update([
            'class_id' => $req->class_id,
            'subject_id' => $req->subject_id,
            'teacher_id' => $req->teacher_id,
        ]);

        return redirect()->route('assign-teacher.read')->with('status','The Assign Teacher with Subject & Class Edited Successfully');

    }

    



}
