@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Tambah Dosen</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('lecturers.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>NIDN</label>
                <input type="text" name="nidn" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nama Dosen</label>
                <input type="text" name="lecturer_name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status" class="form-control">

                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>

                </select>

            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('lecturers.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection
