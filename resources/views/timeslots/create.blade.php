@extends('layouts.app')

@section('title','Tambah Time Slot')

@section('content')

<div class="card">

<div class="card-header">

Tambah Time Slot

</div>

<div class="card-body">

<form action="{{ route('timeslots.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Hari</label>

<select name="day" class="form-control">

<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
<option>Sabtu</option>

</select>

</div>

<div class="mb-3">

<label>Jam Mulai</label>

<input type="time"
name="start_time"
class="form-control">

</div>

<div class="mb-3">

<label>Jam Selesai</label>

<input type="time"
name="end_time"
class="form-control">

</div>

<div class="mb-3">

<label>SKS</label>

<input type="number"
name="credits"
class="form-control">

</div>

<div class="mb-3">

<label>Status</label>

<select name="status"
class="form-control">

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
