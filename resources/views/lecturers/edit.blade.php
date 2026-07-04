@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h3>Edit Dosen</h3>

    </div>

    <div class="card-body">

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul>

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('lecturers.update',$lecturer->id_lecturer) }}" method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>NIDN</label>

                <input
                    type="text"
                    name="nidn"
                    class="form-control"
                    value="{{ old('nidn',$lecturer->nidn) }}">

            </div>

            <div class="mb-3">

                <label>Nama Dosen</label>

                <input
                    type="text"
                    name="lecturer_name"
                    class="form-control"
                    value="{{ old('lecturer_name',$lecturer->lecturer_name) }}">

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email',$lecturer->email) }}">

            </div>

            <div class="mb-3">

                <label>No HP</label>

                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone',$lecturer->phone) }}">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-control">

                    <option
                        value="Aktif"
                        {{ $lecturer->status=="Aktif"?'selected':'' }}>

                        Aktif

                    </option>

                    <option
                        value="Nonaktif"
                        {{ $lecturer->status=="Nonaktif"?'selected':'' }}>

                        Nonaktif

                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Update

            </button>

            <a
                href="{{ route('lecturers.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection
