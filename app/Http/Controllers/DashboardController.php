<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\ClassRoom;
use App\Models\TimeSlot;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard',[
            'course'=>Course::count(),
            'lecturer'=>Lecturer::count(),
            'room'=>Room::count(),
            'class'=>ClassRoom::count(),
            'timeslot'=>TimeSlot::count(),
            'schedule'=>Schedule::count(),
            'latest'=>Schedule::with([
                'assignment.course',
                'assignment.lecturer',
                'assignment.classroom',
                'room',
                'timeslot'
            ])->latest('id_schedule')
              ->take(5)
              ->get()
        ]);
    }
}
