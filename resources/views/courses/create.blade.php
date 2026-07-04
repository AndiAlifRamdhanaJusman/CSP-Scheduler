@extends('layouts.app')

@section('content')

<div class="card">

<div class="card-header">

<h3>Tambah Mata Kuliah</h3>

</div>

<div class="card-body">

<form action="{{ route('courses.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Kode MK</label>
<input name="course_code" class="form-control">
</div>

<div class="mb-3">
<label>Nama MK</label>
<input name="course_name" class="form-control">
</div>

<div class="mb-3">
<label>Semester</label>
<input name="semester" type="number" class="form-control">
</div>

<div class="mb-3">
<label>SKS</label>
<input name="credits" type="number" class="form-control">
</div>

<div class="mb-3">
<label>Jenis</label>

<select name="course_type" class="form-control">

<option>Teori</option>

<option>Praktikum</option>

</select>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option>Aktif</option>

<option>Nonaktif</option>

</select>

</div>

<button class="btn btn-primary">

Simpan

</button>

<a href="{{ route('courses.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@endsection
