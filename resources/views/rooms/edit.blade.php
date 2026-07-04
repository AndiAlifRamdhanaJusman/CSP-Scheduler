@extends('layouts.app')

@section('title','Edit Ruangan')

@section('content')

<div class="content-header">

<div class="container-fluid">

<h1>Edit Ruangan</h1>

</div>

</div>

<div class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form action="{{ route('rooms.update',$room->id_room) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Kode Ruangan</label>

<input
type="text"
name="room_code"
value="{{ $room->room_code }}"
class="form-control">

</div>

<div class="mb-3">

<label>Nama Ruangan</label>

<input
type="text"
name="room_name"
value="{{ $room->room_name }}"
class="form-control">

</div>

<div class="mb-3">

<label>Kapasitas</label>

<input
type="number"
name="capacity"
value="{{ $room->capacity }}"
class="form-control">

</div>

<div class="mb-3">

<label>Tipe</label>

<select name="room_type" class="form-control">

<option
value="Teori"
{{ $room->room_type=='Teori'?'selected':'' }}>

Teori

</option>

<option
value="Lab"
{{ $room->room_type=='Lab'?'selected':'' }}>

Lab

</option>

</select>

</div>

<div class="mb-3">

<label>Gedung</label>

<input
type="text"
name="building"
value="{{ $room->building }}"
class="form-control">

</div>

<div class="mb-3">

<label>Lantai</label>

<input
type="number"
name="floor"
value="{{ $room->floor }}"
class="form-control">

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option
value="Aktif"
{{ $room->status=='Aktif'?'selected':'' }}>

Aktif

</option>

<option
value="Nonaktif"
{{ $room->status=='Nonaktif'?'selected':'' }}>

Nonaktif

</option>

</select>

</div>

<button class="btn btn-primary">

Update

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
