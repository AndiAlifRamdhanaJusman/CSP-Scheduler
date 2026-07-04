@extends('layouts.app')

@section('title','Tambah Assignment')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header">

Tambah Assignment

</div>

<form action="{{ route('assignments.store') }}"
method="POST">

@csrf

<div class="card-body">

<div class="mb-3">

<label>Mata Kuliah</label>

<select name="course_id"
class="form-control">

@foreach($courses as $course)

<option value="{{ $course->id_course }}">

{{ $course->course_code }} -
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

<option value="{{ $lecturer->id_lecturer }}">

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

<option value="{{ $class->id_class }}">

{{ $class->class_name }}

</option>

@endforeach

</select>

</div>

</div>

<div class="card-footer">

<button class="btn btn-success">

Simpan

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
