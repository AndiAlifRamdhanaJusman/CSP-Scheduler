<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Services\CspScheduler;

class SchedulerController extends Controller
{

    public function index()
    {
        $schedules = Schedule::with([
            'assignment.course',
            'assignment.lecturer',
            'assignment.classroom',
            'room',
            'timeslot'
        ])->get();

        return view(
            'scheduler.index',
            compact('schedules')
        );
    }

    public function generate()
    {
        $solver = new CspScheduler();

        $result = $solver->generate();

        Schedule::truncate();

        foreach($result as $row)
        {
            Schedule::create($row);
        }

        return redirect()
                ->route('scheduler.index')
                ->with(
                    'success',
                    'Jadwal berhasil dibuat.'
                );
    }

    public function reset()
    {
        Schedule::truncate();

        return back()
                ->with(
                    'success',
                    'Jadwal berhasil dihapus.'
                );
    }

}
