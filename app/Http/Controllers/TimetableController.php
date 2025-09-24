<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Day;
use App\Models\Subject;
use App\Models\Timetable;
use Illuminate\Http\Request;

use function Pest\Laravel\get;

class TimetableController extends Controller
{
    public function index(){

        $data['days'] = Day::all();
        $data['classes'] = Classe::all();
        $data['subjects'] = Subject::all();

        return view('admin.timetable.create',$data);
    }

    public function store(Request $request){
        // dd($request);

        $class_id = $request->class_id;
        $subject_id = $request->subject_id;
        $timetable = $request->timetable;

        foreach($timetable as $time){
            $day_id = $time['day_id'];
            $start_time = $time['start_time'];
            $end_time = $time['end_time'];
            $room_no = $time['room_no'];

            if($start_time != null){
            Timetable::updateOrCreate([
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                'day_id' => $day_id,
            ],[
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                'day_id' => $day_id,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'room_no' => $room_no,
            ]);
        }else{
            echo ' Start Time Setup it ';
        }
        }

        return redirect()->route('timetable.create')->with('success','Timetable Create Successfully');
    }


    public function read(Request $request){


        $query = Timetable::with(['class','subject','day'])->latest();

        if($request->filled('class_id')){
            $query->where('class_id',$request->get('class_id'));
        }

         $data['timetables'] = $query->get();
         $data['class'] = Classe::all();
        // dd($data);
        return view('admin.timetable.table',$data);
    }

    public function delete($id){
        $delete = Timetable::findOrFail($id)->delete();

        return redirect()->route('timetable.read')->with('status','The Timetable is Delete Successfully');
    }
}
