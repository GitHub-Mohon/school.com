<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{

    public function index()
    {
        return view('admin.announcement.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required',
            'type' => 'required',
        ]);

        $data = Announcement::create($request->all());

        return redirect()->route('announcement.create')->with('success','Announcement Added Successfully');
    }


    public function read()
    {
        $data['announcement'] = Announcement::latest()->get();

        return view('admin.announcement.list',$data);
    }

    public function delete($id){
        $delete = Announcement::findOrFail($id)->delete();

        return redirect()->route('announcement.read')->with('status','Announcement Broadcast Details Delete Successfully');
    }

    public function edit($id){
        $data['announcement'] = Announcement::find($id);

        // dd($data);

        return view('admin.announcement.editList',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'message' => 'required',
            'type' => 'required',
        ]);

        $update = Announcement::where(['id'=> $id])->update([
            'message' => $req->message,
            'type' => $req->type,
        ]);

        return redirect()->route('announcement.read')->with('status','Announcement Broadcast Details Edited Successfully');
    }
}
