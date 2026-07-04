@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <h3>Master Data Dosen</h3>

        <a href="{{ route('lecturers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Dosen
        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <form method="GET">

            <div class="row mb-3">

                <div class="col-md-4">

                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari Nama / NIDN">

                </div>

                <div class="col-md-2">

                    <button class="btn btn-success">

                        Cari

                    </button>

                </div>

            </div>

        </form>

       <table class="table table-bordered datatable">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($lecturers as $index=>$lecturer)

                <tr>

                    <td>{{ $lecturers->firstItem()+$index }}</td>

                    <td>{{ $lecturer->nidn }}</td>

                    <td>{{ $lecturer->lecturer_name }}</td>

                    <td>{{ $lecturer->email }}</td>

                    <td>{{ $lecturer->phone }}</td>

                    <td>

                        @if($lecturer->status=="Aktif")

                            <span class="badge bg-success">

                                Aktif

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Nonaktif

                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('lecturers.edit',$lecturer->id_lecturer) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form
                            action="{{ route('lecturers.destroy',$lecturer->id_lecturer) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                onclick="return confirmDelete(event)"
                                class="btn btn-danger btn-sm">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">

                        Tidak ada data.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        {{ $lecturers->links() }}

    </div>

</div>

@endsection
