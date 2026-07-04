<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'schedules';

    protected $primaryKey = 'id_schedule';

    public $timestamps = false;

    protected $fillable = [
        'assignment_id',
        'room_id',
        'timeslot_id'
    ];

    public function assignment()
    {
        return $this->belongsTo(
            Assignment::class,
            'assignment_id',
            'id_assignment'
        );
    }

    public function room()
    {
        return $this->belongsTo(
            Room::class,
            'room_id',
            'id_room'
        );
    }

    public function timeslot()
    {
        return $this->belongsTo(
            TimeSlot::class,
            'timeslot_id',
            'id_timeslot'
        );
    }
}
