<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function pdf()
    {
        $schedules = Schedule::with([
            'assignment.course',
            'assignment.lecturer',
            'assignment.classroom',
            'room',
            'timeslot'
        ])->get();

        $pdf = Pdf::loadView(
            'reports.schedule_pdf',
            compact('schedules')
        );

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('jadwal_kuliah.pdf');
    }

    public function excel()
    {
        $filename = "jadwal_kuliah.csv";

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$filename}",
        ];

        $callback = function () {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'No',
                'Hari',
                'Jam',
                'Mata Kuliah',
                'Dosen',
                'Kelas',
                'Ruangan'
            ]);

            $no = 1;

            $schedules = Schedule::with([
                'assignment.course',
                'assignment.lecturer',
                'assignment.classroom',
                'room',
                'timeslot'
            ])->get();

            foreach ($schedules as $row) {

                fputcsv($file, [

                    $no++,

                    $row->timeslot->day,

                    $row->timeslot->start_time .
                    ' - ' .
                    $row->timeslot->end_time,

                    $row->assignment->course->course_name,

                    $row->assignment->lecturer->lecturer_name,

                    $row->assignment->classroom->class_name,

                    $row->room->room_name

                ]);

            }

            fclose($file);

        };

        return response()->stream($callback,200,$headers);

    }
}
