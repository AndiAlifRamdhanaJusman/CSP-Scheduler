@extends('layouts.app')

@section('title','Data Ruangan')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h1>Data Ruangan</h1>
    </div>
</div>

<div class="content">

<div class="container-fluid">

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">

<div class="card-header">

<a href="{{ route('rooms.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> Tambah Ruangan
</a>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Kode</th>
<th>Nama Ruangan</th>
<th>Kapasitas</th>
<th>Tipe</th>
<th>Gedung</th>
<th>Lantai</th>
<th>Status</th>
<th width="170">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($rooms as $room)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $room->room_code }}</td>

<td>{{ $room->room_name }}</td>

<td>{{ $room->capacity }}</td>

<td>{{ $room->room_type }}</td>

<td>{{ $room->building }}</td>

<td>{{ $room->floor }}</td>

<td>

@if($room->status=='Aktif')

<span class="badge bg-success">Aktif</span>

@else

<span class="badge bg-danger">Nonaktif</span>

@endif

</td>

<td>

<a href="{{ route('rooms.edit',$room->id_room) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('rooms.destroy',$room->id_room) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus data?')"
class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="9" class="text-center">

Belum ada data.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

</div>

@endsection
