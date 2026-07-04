@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')

<div class="container-fluid">

    <div class="card card-warning">

        <div class="card-header">
            <h3 class="card-title">
                Edit Data Kelas
            </h3>
        </div>

        <form action="{{ route('classes.update', $class->id_class) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group mb-3">
                    <label>Nama Kelas</label>
                    <input
                        type="text"
                        name="class_name"
                        class="form-control"
                        value="{{ $class->class_name }}"
                        required>
                </div>

                <div class="form-group mb-3">
                    <label>Semester</label>
                    <input
                        type="number"
                        name="semester"
                        class="form-control"
                        value="{{ $class->semester }}"
                        required>
                </div>

                <div class="form-group mb-3">
                    <label>Tahun Akademik</label>
                    <input
                        type="text"
                        name="academic_year"
                        class="form-control"
                        value="{{ $class->academic_year }}"
                        placeholder="Contoh : 2025/2026"
                        required>
                </div>

                <div class="form-group mb-3">
                    <label>Jumlah Mahasiswa</label>
                    <input
                        type="number"
                        name="student_count"
                        class="form-control"
                        value="{{ $class->student_count }}"
                        required>
                </div>

                <div class="form-group mb-3">
                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="Aktif"
                            {{ $class->status=='Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Nonaktif"
                            {{ $class->status=='Nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                </div>

            </div>

            <div class="card-footer">

                <button class="btn btn-warning">
                    <i class="fas fa-save"></i>
                    Update
                </button>

                <a href="{{ route('classes.index') }}"
                   class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
