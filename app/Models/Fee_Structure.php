<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee_Structure extends Model
{
    protected $guarded = [

    ];

    public function FeeHead(){
        return $this->belongsTo(fee_head::class,'fee_head_id');
    }

    public function AcademicYear(){
        return $this->belongsTo(AcademicYear::class,'academic_year_id');
    }

    public function Class(){
        return $this->belongsTo(Classe::class,'classe_id');
    }
}
