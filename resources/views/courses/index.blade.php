@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header d-flex justify-content-between">

<h4>Master Mata Kuliah</h4>

<a href="{{ route('courses.create') }}"
class="btn btn-primary">

Tambah Mata Kuliah

</a>

</div>

<div class="card-body">

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<form>

<div class="row mb-3">

<div class="col-md-4">

<input type="text"
name="keyword"
class="form-control"
placeholder="Cari Mata Kuliah...">

</div>

<div class="col-md-2">

<button class="btn btn-success">

Cari

</button>

</div>

</div>

</form>

<table class="table table-bordered datatable">

<thead>

<tr>

<th>Kode</th>
<th>Nama</th>
<th>Semester</th>
<th>SKS</th>
<th>Jenis</th>
<th>Status</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

@foreach($courses as $course)

<tr>

<td>{{ $course->course_code }}</td>

<td>{{ $course->course_name }}</td>

<td>{{ $course->semester }}</td>

<td>{{ $course->credits }}</td>

<td>{{ $course->course_type }}</td>

<td>

@if($course->status=="Aktif")

<span class="badge bg-success">

Aktif

</span>

@else

<span class="badge bg-danger">

Nonaktif

</span>

@endif

</td>

<td>

<a href="{{ route('courses.edit',$course->id_course) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('courses.destroy',$course->id_course) }}"
method="POST"
class="d-inline">

@csrf

@method('DELETE')

<button
onclick="return confirmDelete(event)"
class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

{{ $courses->links() }}

</div>

</div>

@endsection
