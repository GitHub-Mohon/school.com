<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index(){
        return view('admin/academicYear');
    }

    public function store(Request $request){
        // dd($request->all());
        $request->validate([
            'name' => 'required'
        ]);

        $data = AcademicYear::create($request->all());

        return redirect()->route('academic-year.create')->with('success','Academic Year Added Successfully');
    }

    public function read(){
        $data['academic_year'] = AcademicYear::get();

        return view('admin/academicYearList',$data);

        // dd($data);
    }


    public function edit($id){
        $data['academic_year'] = AcademicYear::find($id);

        // dd($data);

        return view('admin/editAcademicYearList',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'name' => 'required',
        ]);

        $update = AcademicYear::where(['id'=> $id])->update([
            'name' => $req->name,
        ]);

        return redirect()->route('academic-year.read')->with('status','Academic Year Edited Successfully');
    }

    public function delete($id){
        $delete = AcademicYear::find($id)->delete();

        return redirect()->route('academic-year.read')->with('status','Academic Year Delete Successfully');
    }
}
