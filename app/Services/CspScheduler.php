<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Room;
use App\Models\TimeSlot;
use App\Models\Schedule;

class CspScheduler
{
    private $assignments;
    private $rooms;
    private $timeslots;

    public function generate()
    {
        $this->assignments = Assignment::with([
    'course',
    'lecturer',
    'classroom'
])->get()->sortByDesc(function ($item) {

    $score = 0;

    // Praktikum diprioritaskan
    if ($item->course->course_type == 'Praktikum') {
        $score += 100;
    }

    // SKS lebih besar lebih diprioritaskan
    $score += $item->course->credits * 10;

    // Kelas dengan mahasiswa lebih banyak diprioritaskan
    $score += $item->classroom->student_count;

    return $score;

})->values();

        $this->rooms = Room::where('status','Aktif')->get();

        $this->timeslots = TimeSlot::where('status','Aktif')->get();

        Schedule::truncate();

        $result = [];

        $this->backtracking(0,$result);

        return $result;
    }

    private $nodeVisited = 0;
private $backtrackCount = 0;

public function getStatistics()
{
    return [
        'node' => $this->nodeVisited,
        'backtrack' => $this->backtrackCount
    ];
}

    private function backtracking($index,&$result)
    {
    $this->nodeVisited++;
        if($index >= count($this->assignments))
        {
            return true;
        }

        $assignment = $this->assignments[$index];

        foreach($this->timeslots as $timeslot)
        {

            foreach($this->rooms as $room)
            {

                if($this->isSafe($assignment,$timeslot,$room,$result))
                {

                    $result[] = [

                        'assignment_id'=>$assignment->id_assignment,
                        'room_id'=>$room->id_room,
                        'timeslot_id'=>$timeslot->id_timeslot

                    ];

                    if($this->backtracking($index+1,$result))
                    {
                        return true;
                    }

                    array_pop($result);
                    $this->backtrackCount++;

                }

            }

        }

        return false;

    }

    private function isSafe($assignment,$timeslot,$room,$result)
    {

        foreach($result as $schedule)
        {

            if($schedule['timeslot_id'] != $timeslot->id_timeslot)
            {
                continue;
            }

            $old = Assignment::find($schedule['assignment_id']);

            // Bentrok dosen

            if($old->lecturer_id == $assignment->lecturer_id)
            {
                return false;
            }

            // Bentrok kelas

            if($old->class_id == $assignment->class_id)
            {
                return false;
            }

            // Bentrok ruangan

            if($schedule['room_id'] == $room->id_room)
            {
                return false;
            }

        }

        // Kapasitas ruangan

        if($room->capacity < $assignment->classroom->student_count)
        {
            return false;
        }

        // Praktikum wajib Lab

        if(
            $assignment->course->course_type=="Praktikum"
            &&
            $room->room_type!="Lab"
        )
        {
            return false;
        }

        return true;

    }

}
