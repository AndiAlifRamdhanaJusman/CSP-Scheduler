<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $lecturers = Lecturer::when($keyword, function ($query) use ($keyword) {

            $query->where('nidn', 'LIKE', "%$keyword%")
                  ->orWhere('lecturer_name', 'LIKE', "%$keyword%");
        })
        ->orderBy('lecturer_name')
        ->paginate(10);

        return view('lecturers.index', compact('lecturers'));
    }

    public function create()
    {
        return view('lecturers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn' => 'required|unique:lecturers',
            'lecturer_name' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'status' => 'required'
        ]);

        Lecturer::create($request->all());

        return redirect()->route('lecturers.index')
            ->with('success', 'Data dosen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $lecturer = Lecturer::findOrFail($id);

        return view('lecturers.edit', compact('lecturer'));
    }

    public function update(Request $request, $id)
    {
        $lecturer = Lecturer::findOrFail($id);

        $request->validate([
            'nidn' => 'required',
            'lecturer_name' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'status' => 'required'
        ]);

        $lecturer->update($request->all());

        return redirect()->route('lecturers.index')
            ->with('success', 'Data dosen berhasil diubah');
    }

    public function destroy($id)
    {
        Lecturer::destroy($id);

        return redirect()->route('lecturers.index')
            ->with('success', 'Data dosen berhasil dihapus');
    }
}
