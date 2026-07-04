@extends('layouts.app')

@section('title','Assignment')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h3 class="card-title">

Data Assignment

</h3>

<a href="{{ route('assignments.create') }}"
class="btn btn-primary float-end">

Tambah Assignment

</a>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>

<th>Mata Kuliah</th>

<th>Dosen</th>

<th>Kelas</th>

<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

@foreach($assignments as $key=>$item)

<tr>

<td>{{ $key+1 }}</td>

<td>{{ $item->course->course_name }}</td>

<td>{{ $item->lecturer->lecturer_name }}</td>

<td>{{ $item->classroom->class_name }}</td>

<td>

<a href="{{ route('assignments.edit',$item->id_assignment) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('assignments.destroy',$item->id_assignment) }}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@endsection
