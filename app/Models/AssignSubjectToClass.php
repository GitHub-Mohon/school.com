<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignSubjectToClass extends Model
{
    protected $fillable = [
        'class_id',
        'subject_id',
        'status',

    ];

    public function Class(){
        return $this->belongsTo(Classe::class,'class_id');
    }

    public function Subject(){
        return $this->belongsTo(Subject::class,'subject_id');
    }

    
}
