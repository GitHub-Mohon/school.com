<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Classe;
use App\Models\fee_head;
use App\Models\Fee_Structure;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    public function index(){
        $data['class'] = Classe::all();
        $data['academic_year'] = AcademicYear::all();
        $data['fee_head'] = fee_head::all();
        return view('admin.FeeStructure.fee-structure',$data);
    }

    public function store(Request $request){
        // dd($request->all());
        $request->validate([
            'classe_id' => 'required',
            'academic_year_id' => 'required',
            'fee_head_id' => 'required',
        ]);
        //  dd($request->all());
        $data = Fee_Structure::create($request->all());

        return redirect()->route('fee-structure.create')->with('success','Fee Structure Added Successfully');
    }


    public function read(Request $request){
        // $data['fee_Structure'] = Fee_Structure::with(['FeeHead','AcademicYear','Class'])->latest()->get();

        $feeStructure = Fee_Structure::query()->with(['FeeHead','AcademicYear','Class'])->latest();

        if($request->filled('classe_id')){
            $feeStructure->where('classe_id',$request->get('classe_id'));
        }

        if($request->filled('academic_year_id')){
            $feeStructure->where('academic_year_id',$request->get('academic_year_id'));
        }
        
        $data['fee_Structure'] = $feeStructure->get();

        $data['class'] = Classe::all();
        $data['academic_year'] = AcademicYear::all();
        $data['fee_head'] = fee_head::all();

        return view('admin.FeeStructure.feeStructureList',$data);
        // dd($data);
    }

    public function delete($id){
        $delete = Fee_Structure::findOrFail($id)->delete();

        return redirect()->route('fee-structure.read')->with('status','Fee Structure Delete Successfully');
    }

    public function edit($id){
        $data['fee'] = Fee_Structure::find($id);
        $data['class'] = Classe::all();
        $data['academic_year'] = AcademicYear::all();
        $data['fee_head'] = fee_head::all();

        // dd($data);

        return view('admin.FeeStructure.editFeeStructureList',$data);
    }

    public function update(Request $req,  string $id){
        $req->validate([
            'classe_id' => 'required',
            'academic_year_id' => 'required',
            'fee_head_id' => 'required',
        ]);
// dd($req);
        // $update = Fee_Structure::where(['id'=> $id])->update([
        //     $req->all()
        // ]);
        // $update = Fee_Structure::where(['id'=> $id])->update($req->all());
        $update = Fee_Structure::where(['id'=> $id])->update(
            $req->only(['academic_year_id', 'classe_id', 'fee_head_id', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december', 'january', 'february', 'march']) 
        );

        return redirect()->route('fee-structure.read')->with('status','Fee Structure Edited Successfully');
    }
}
