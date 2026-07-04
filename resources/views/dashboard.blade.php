@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="content-header">

<div class="container-fluid">

<h1 class="m-0">

Dashboard

</h1>

</div>

</div>

<div class="content">

<div class="container-fluid">

<div class="row">

<div class="col-lg-4">

<div class="small-box bg-info">

<div class="inner">

<h3>{{ $course }}</h3>

<p>Mata Kuliah</p>

</div>

<div class="icon">

<i class="fas fa-book"></i>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="small-box bg-success">

<div class="inner">

<h3>{{ $lecturer }}</h3>

<p>Dosen</p>

</div>

<div class="icon">

<i class="fas fa-user-tie"></i>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="small-box bg-warning">

<div class="inner">

<h3>{{ $room }}</h3>

<p>Ruangan</p>

</div>

<div class="icon">

<i class="fas fa-door-open"></i>

</div>

</div>

</div>

</div>

<div class="row">

<div class="col-lg-4">

<div class="small-box bg-primary">

<div class="inner">

<h3>{{ $class }}</h3>

<p>Kelas</p>

</div>

<div class="icon">

<i class="fas fa-users"></i>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="small-box bg-secondary">

<div class="inner">

<h3>{{ $timeslot }}</h3>

<p>Time Slot</p>

</div>

<div class="icon">

<i class="fas fa-clock"></i>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="small-box bg-danger">

<div class="inner">

<h3>{{ $schedule }}</h3>

<p>Jadwal</p>

</div>

<div class="icon">

<i class="fas fa-calendar"></i>

</div>

</div>

</div>

</div>

<div class="card">

<div class="card-header">

<h3 class="card-title">

Jadwal Terbaru

</h3>

</div>

<div class="card-body table-responsive">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Hari</th>

<th>Jam</th>

<th>Mata Kuliah</th>

<th>Dosen</th>

<th>Kelas</th>

<th>Ruangan</th>

</tr>

</thead>

<tbody>

@foreach($latest as $item)

<tr>

<td>{{ $item->timeslot->day }}</td>

<td>{{ $item->timeslot->start_time }} - {{ $item->timeslot->end_time }}</td>

<td>{{ $item->assignment->course->course_name }}</td>

<td>{{ $item->assignment->lecturer->lecturer_name }}</td>

<td>{{ $item->assignment->classroom->class_name }}</td>

<td>{{ $item->room->room_name }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

</div>

@endsection
