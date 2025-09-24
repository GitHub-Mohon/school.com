<?php

namespace App\Http\Controllers;

use App\Models\AssignSubjectToClass;
use App\Models\Classe;
use App\Models\Subject;
use Illuminate\Http\Request;

class AssignSubjectToClassController extends Controller
{
    public function index()
    {

        $data['classes'] = Classe::all();
        $data['subjects'] = Subject::all();

        return view('admin.assignSubject.form',$data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);


        $class_id = $request->class_id;
        $subject_ids = $request->subject_id;

        // $data = Subject::create($request->all());

        foreach ($subject_ids as $subject_id) {
            AssignSubjectToClass::updateOrCreate([
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                //it is check first cls id or subject id added
            ],
            [
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                //You can Add anthers column value
            ]
        );
        }

        return redirect()->route('assign-subject.create')->with('success','Assign Class With Subject Added Successfully');
    }

    public function read(Request $request)
    {
        $query = AssignSubjectToClass::with(['Class','Subject']);


        if($request->filled('class_id')){
            $query->where('class_id',$request->get('class_id'));
        }

        $data['assign_subject'] = $query->get();
        $data['class'] = Classe::all();

        // dd($data);
        return view('admin.assignSubject.table',$data);
    }

    public function delete($id){
        $delete = AssignSubjectToClass::findOrFail($id)->delete();

        return redirect()->route('assign-subject.read')->with('status','The Assign Subject to Class Delete Successfully');
    }

    public function edit($id){
        $data['assign_subject'] = AssignSubjectToClass::find($id);

        $data['classes'] = Classe::all();
        $data['subjects'] = Subject::all();

        return view('admin.assignSubject.editForm',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);

        $update = AssignSubjectToClass::where(['id'=> $id])->update([
            'class_id' => $req->class_id,
            'subject_id' => $req->subject_id,
        ]);

        return redirect()->route('assign-subject.read')->with('status','The Assign Subject to Class Edited Successfully');
    }
}
