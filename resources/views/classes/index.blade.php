@extends('layouts.app')

@section('content')

<div class="card">

<div class="card-header">

<h4>Data Kelas</h4>

<a href="{{ route('classes.create') }}"
class="btn btn-primary float-end">

Tambah

</a>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Kelas</th>

<th>Semester</th>

<th>Tahun Akademik</th>

<th>Mahasiswa</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach($classes as $key=>$row)

<tr>

<td>{{ $key+1 }}</td>

<td>{{ $row->class_name }}</td>

<td>{{ $row->semester }}</td>

<td>{{ $row->academic_year }}</td>

<td>{{ $row->student_count }}</td>

<td>{{ $row->status }}</td>

<td>

<a href="{{ route('classes.edit',$row->id_class) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('classes.destroy',$row->id_class) }}"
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

@endsection
