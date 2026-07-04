@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Edit Mata Kuliah</h3>
    </div>

    <div class="card-body">

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('courses.update', $course->id_course) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Mata Kuliah</label>
                <input type="text"
                    name="course_code"
                    class="form-control"
                    value="{{ old('course_code', $course->course_code) }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Nama Mata Kuliah</label>
                <input type="text"
                    name="course_name"
                    class="form-control"
                    value="{{ old('course_name', $course->course_name) }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Semester</label>
                <input type="number"
                    name="semester"
                    class="form-control"
                    value="{{ old('semester', $course->semester) }}"
                    required>
            </div>

            <div class="mb-3">
                <label>SKS</label>
                <input type="number"
                    name="credits"
                    class="form-control"
                    value="{{ old('credits', $course->credits) }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Jenis Mata Kuliah</label>
                <select name="course_type" class="form-control">

                    <option value="Teori"
                        {{ $course->course_type == 'Teori' ? 'selected' : '' }}>
                        Teori
                    </option>

                    <option value="Praktikum"
                        {{ $course->course_type == 'Praktikum' ? 'selected' : '' }}>
                        Praktikum
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label>Status</label>

                <select name="status" class="form-control">

                    <option value="Aktif"
                        {{ $course->status == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Nonaktif"
                        {{ $course->status == 'Nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>
            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection
