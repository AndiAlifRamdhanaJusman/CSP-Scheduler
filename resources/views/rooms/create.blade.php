@extends('layouts.app')

@section('title','Tambah Ruangan')

@section('content')

<div class="content-header">
<div class="container-fluid">

<h1>Tambah Ruangan</h1>

</div>
</div>

<div class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form action="{{ route('rooms.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Kode Ruangan</label>
<input type="text" name="room_code" class="form-control" required>
</div>

<div class="mb-3">
<label>Nama Ruangan</label>
<input type="text" name="room_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Kapasitas</label>
<input type="number" name="capacity" class="form-control" required>
</div>

<div class="mb-3">
<label>Tipe Ruangan</label>

<select name="room_type" class="form-control">

<option>Teori</option>

<option>Lab</option>

</select>

</div>

<div class="mb-3">
<label>Gedung</label>
<input type="text" name="building" class="form-control">
</div>

<div class="mb-3">
<label>Lantai</label>
<input type="number" name="floor" class="form-control">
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

<a href="{{ route('rooms.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

@endsection
