<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignTeacherToClass extends Model
{
    protected $fillable = [
        'class_id' , 'subject_id' , 'teacher_id',
    ];

    public function Class(){
        return $this->belongsTo(Classe::class,'class_id');
    }

    public function Subject(){
        return $this->belongsTo(Subject::class,'subject_id');
    }

    public function Teacher(){
        return $this->belongsTo(User::class,'teacher_id');
    }
}
