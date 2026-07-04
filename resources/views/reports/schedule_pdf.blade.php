<!DOCTYPE html>

<html>

<head>

<meta charset="utf-8">

<style>

body{

font-family: DejaVu Sans;

font-size:12px;

}

table{

width:100%;

border-collapse:collapse;

}

th,td{

border:1px solid #000;

padding:6px;

text-align:center;

}

th{

background:#dddddd;

}

h2{

text-align:center;

margin-bottom:20px;

}

</style>

</head>

<body>

<h2>

LAPORAN JADWAL PERKULIAHAN

</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>Hari</th>

<th>Jam</th>

<th>Mata Kuliah</th>

<th>Dosen</th>

<th>Kelas</th>

<th>Ruangan</th>

</tr>

</thead>

<tbody>

@foreach($schedules as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->timeslot->day }}</td>

<td>

{{ $item->timeslot->start_time }}

-

{{ $item->timeslot->end_time }}

</td>

<td>

{{ $item->assignment->course->course_name }}

</td>

<td>

{{ $item->assignment->lecturer->lecturer_name }}

</td>

<td>

{{ $item->assignment->classroom->class_name }}

</td>

<td>

{{ $item->room->room_name }}

</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>
