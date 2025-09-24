<?php

namespace App\Http\Controllers;

use App\Models\fee_head;
use Illuminate\Http\Request;

class FeeHeadController extends Controller
{
    public function index(){
        return view('admin/FeeHead/feeHead');
    }

    public function store(Request $request){
        // dd($request->all());
        $request->validate([
            'name' => 'required'
        ]);

        $data = fee_head::create($request->all());

        return redirect()->route('fee-head.create')->with('success','Fee Head Added Successfully');
    }

    public function read(){
        $data['fee_head'] = fee_head::get();

        return view('admin/FeeHead/feeHeadList',$data);

        // dd($data);
    }

    public function delete($id){
        $delete = fee_head::findOrFail($id)->delete();

        return redirect()->route('fee-head.read')->with('status','Fee Head Delete Successfully');
    }

    public function edit($id){
        $data['fee_head'] = fee_head::find($id);

        // dd($data);

        return view('admin/FeeHead/editHeadList',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'name' => 'required',
        ]);

        $update = fee_head::where(['id'=> $id])->update([
            'name' => $req->name,
        ]);

        return redirect()->route('fee-head.read')->with('status','Fee Head Edited Successfully');
    }
}
