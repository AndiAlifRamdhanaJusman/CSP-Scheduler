@extends('layouts.app')

@section('title','Edit Time Slot')

@section('content')

<div class="container-fluid">

    <div class="card card-warning">

        <div class="card-header">
            <h3 class="card-title">
                Edit Time Slot
            </h3>
        </div>

        <form action="{{ route('timeslots.update', $timeslot->id_timeslot) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group mb-3">

                    <label>Hari</label>

                    <select name="day" class="form-control" required>

                        <option value="Senin"
                            {{ $timeslot->day=='Senin' ? 'selected' : '' }}>
                            Senin
                        </option>

                        <option value="Selasa"
                            {{ $timeslot->day=='Selasa' ? 'selected' : '' }}>
                            Selasa
                        </option>

                        <option value="Rabu"
                            {{ $timeslot->day=='Rabu' ? 'selected' : '' }}>
                            Rabu
                        </option>

                        <option value="Kamis"
                            {{ $timeslot->day=='Kamis' ? 'selected' : '' }}>
                            Kamis
                        </option>

                        <option value="Jumat"
                            {{ $timeslot->day=='Jumat' ? 'selected' : '' }}>
                            Jumat
                        </option>

                        <option value="Sabtu"
                            {{ $timeslot->day=='Sabtu' ? 'selected' : '' }}>
                            Sabtu
                        </option>

                    </select>

                </div>

                <div class="form-group mb-3">

                    <label>Jam Mulai</label>

                    <input
                        type="time"
                        name="start_time"
                        class="form-control"
                        value="{{ $timeslot->start_time }}"
                        required>

                </div>

                <div class="form-group mb-3">

                    <label>Jam Selesai</label>

                    <input
                        type="time"
                        name="end_time"
                        class="form-control"
                        value="{{ $timeslot->end_time }}"
                        required>

                </div>

                <div class="form-group mb-3">

                    <label>Jumlah SKS</label>

                    <input
                        type="number"
                        name="credits"
                        class="form-control"
                        value="{{ $timeslot->credits }}"
                        required>

                </div>

                <div class="form-group mb-3">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="Aktif"
                            {{ $timeslot->status=='Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Nonaktif"
                            {{ $timeslot->status=='Nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                </div>

            </div>

            <div class="card-footer">

                <button type="submit" class="btn btn-warning">

                    <i class="fas fa-save"></i>
                    Update

                </button>

                <a href="{{ route('timeslots.index') }}"
                   class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
