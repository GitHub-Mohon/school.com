<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = [
                'class_id',
                'subject_id',
                'day_id',
                'start_time',
                'end_time',
                'room_no',
    ];

    public function Class(){
        return $this->belongsTo(Classe::class,'class_id');
    }

    public function Subject(){
        return $this->belongsTo(Subject::class,'subject_id');
    }

    public function Day(){
        return $this->belongsTo(Day::class,'day_id');
    }
}
