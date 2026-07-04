<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $table = 'timeslots';

    protected $primaryKey = 'id_timeslot';

    public $timestamps = false;

    protected $fillable = [
        'day',
        'start_time',
        'end_time',
        'credits',
        'status'
    ];
}
