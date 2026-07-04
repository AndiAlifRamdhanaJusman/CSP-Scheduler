@extends('layouts.app')

@section('content')

<div class="card">

<div class="card-header">

Tambah Kelas

</div>

<div class="card-body">

<form action="{{ route('classes.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Nama Kelas</label>
<input type="text" name="class_name" class="form-control">
</div>

<div class="mb-3">
<label>Semester</label>
<input type="number" name="semester" class="form-control">
</div>

<div class="mb-3">
<label>Tahun Akademik</label>
<input type="text" name="academic_year" class="form-control">
</div>

<div class="mb-3">
<label>Jumlah Mahasiswa</label>
<input type="number" name="student_count" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option>Aktif</option>
<option>Nonaktif</option>
</select>
</div>

<button class="btn btn-success">

Simpan

</button>

</form>

</div>

</div>

@endsection
