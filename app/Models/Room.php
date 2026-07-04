<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'rooms';

    protected $primaryKey = 'id_room';

    public $timestamps = false;

    protected $fillable = [
        'room_code',
        'room_name',
        'capacity',
        'room_type',
        'building',
        'floor',
        'status'
    ];
}
