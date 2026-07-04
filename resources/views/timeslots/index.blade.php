@extends('layouts.app')

@section('title','Time Slot')

@section('content')

<div class="card">

<div class="card-header">

<h3 class="card-title">Master Time Slot</h3>

<a href="{{ route('timeslots.create') }}"
class="btn btn-primary float-end">

Tambah Slot

</a>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>
<th>Hari</th>
<th>Jam Mulai</th>
<th>Jam Selesai</th>
<th>SKS</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach($timeslots as $key=>$slot)

<tr>

<td>{{ $key+1 }}</td>

<td>{{ $slot->day }}</td>

<td>{{ $slot->start_time }}</td>

<td>{{ $slot->end_time }}</td>

<td>{{ $slot->credits }}</td>

<td>{{ $slot->status }}</td>

<td>

<a href="{{ route('timeslots.edit',$slot->id_timeslot) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('timeslots.destroy',$slot->id_timeslot) }}"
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
