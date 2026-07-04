@extends('layouts.app')

@section('title','Scheduler')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h3>Generate Jadwal CSP</h3>

<form action="{{ route('scheduler.generate') }}"
method="POST"
class="d-inline">

@csrf

<button class="btn btn-success">

Generate Jadwal

</button>

</form>

<form action="{{ route('scheduler.reset') }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger">

Reset

</button>

</form>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Mata Kuliah</th>

<th>Dosen</th>

<th>Kelas</th>

<th>Ruangan</th>

<th>Hari</th>

<th>Jam</th>

</tr>

</thead>

<tbody>

@foreach($schedules as $i=>$item)

<tr>

<td>{{ $i+1 }}</td>

<td>{{ $item->assignment->course->course_name }}</td>

<td>{{ $item->assignment->lecturer->lecturer_name }}</td>

<td>{{ $item->assignment->classroom->class_name }}</td>

<td>{{ $item->room->room_name }}</td>

<td>{{ $item->timeslot->day }}</td>

<td>

{{ $item->timeslot->start_time }}

-

{{ $item->timeslot->end_time }}

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@endsection
