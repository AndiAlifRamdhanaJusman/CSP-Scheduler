<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    protected $table = 'lecturers';

    protected $primaryKey = 'id_lecturer';

    public $timestamps = false;

    protected $fillable = [
        'nidn',
        'lecturer_name',
        'email',
        'phone',
        'status'
    ];
}
