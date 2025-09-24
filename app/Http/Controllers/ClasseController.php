<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index(){
        return view('admin/AllClass/class');
    }

    public function store(Request $request){
        // dd($request->all());
        $request->validate([
            'name' => 'required'
        ]);

        $data = Classe::create($request->all());

        return redirect()->route('class.create')->with('success','Class Added Successfully');
    }

    public function read(){
        $data['class'] = Classe::get();

        return view('admin/AllClass/classList',$data);

        // dd($data);
    }


    public function delete($id){
        $delete = Classe::findOrFail($id)->delete();

        return redirect()->route('class.read')->with('status','Class Delete Successfully');
    }


    public function edit($id){
        $data['class'] = Classe::find($id);

        // dd($data);

        return view('admin/AllClass/editClassList',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'name' => 'required',
        ]);

        $update = Classe::where(['id'=> $id])->update([
            'name' => $req->name,
        ]);

        return redirect()->route('class.read')->with('status','Class Edited Successfully');
    }

}
