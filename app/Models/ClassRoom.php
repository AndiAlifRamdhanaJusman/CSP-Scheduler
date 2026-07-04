<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $table = 'classes';

    protected $primaryKey = 'id_class';

    public $timestamps = false;

    protected $fillable = [
        'class_name',
        'semester',
        'academic_year',
        'student_count',
        'status'
    ];
}
