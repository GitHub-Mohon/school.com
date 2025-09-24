<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        return view('admin.subject.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
        ]);

        $data = Subject::create($request->all());

        return redirect()->route('subject.create')->with('success','Subject Added Successfully');
    }

    public function read()
    {
        $data['subject'] = Subject::latest()->get();

        return view('admin.subject.list',$data);
    }

    public function delete($id){
        $delete = Subject::findOrFail($id)->delete();

        return redirect()->route('subject.read')->with('status','The Subject Delete Successfully');
    }

    public function edit($id){
        $data['subject'] = Subject::find($id);


        return view('admin.subject.editList',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'name' => 'required',
            'type' => 'required',
        ]);

        $update = Subject::where(['id'=> $id])->update([
            'name' => $req->name,
            'type' => $req->type,
        ]);

        return redirect()->route('subject.read')->with('status','The Subject Edited Successfully');
    }
}


