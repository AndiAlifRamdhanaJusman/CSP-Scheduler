<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = "courses";

    protected $primaryKey = "id_course";

    public $timestamps = false;

    protected $fillable = [
        'course_code',
        'course_name',
        'semester',
        'credits',
        'course_type',
        'status'
    ];
}
