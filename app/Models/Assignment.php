<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $table = 'assignments';

    protected $primaryKey = 'id_assignment';

    public $timestamps = false;

    protected $fillable = [
        'course_id',
        'lecturer_id',
        'class_id'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class,'course_id','id_course');
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class,'lecturer_id','id_lecturer');
    }

    public function classroom()
    {
        return $this->belongsTo(ClassRoom::class,'class_id','id_class');
    }
}
