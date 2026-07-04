@extends('layouts.app')

@section('title','Edit Assignment')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header">

Edit Assignment

</div>

<form action="{{ route('assignments.update',$assignment->id_assignment) }}"
method="POST">

@csrf
@method('PUT')

<div class="card-body">

<div class="mb-3">

<label>Mata Kuliah</label>

<select name="course_id"
class="form-control">

@foreach($courses as $course)

<option value="{{ $course->id_course }}"
{{ $assignment->course_id==$course->id_course?'selected':'' }}>

{{ $course->course_name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Dosen</label>

<select name="lecturer_id"
class="form-control">

@foreach($lecturers as $lecturer)

<option value="{{ $lecturer->id_lecturer }}"
{{ $assignment->lecturer_id==$lecturer->id_lecturer?'selected':'' }}>

{{ $lecturer->lecturer_name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Kelas</label>

<select name="class_id"
class="form-control">

@foreach($classes as $class)

<option value="{{ $class->id_class }}"
{{ $assignment->class_id==$class->id_class?'selected':'' }}>

{{ $class->class_name }}

</option>

@endforeach

</select>

</div>

</div>

<div class="card-footer">

<button class="btn btn-warning">

Update

</button>

<a href="{{ route('assignments.index') }}"
class="btn btn-secondary">

Kembali

</a>

</div>

</form>

</div>

</div>

@endsection
