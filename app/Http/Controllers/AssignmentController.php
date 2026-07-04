<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Lecturer;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with([
            'course',
            'lecturer',
            'classroom'
        ])->get();

        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        return view('assignments.create',[
            'courses'=>Course::all(),
            'lecturers'=>Lecturer::all(),
            'classes'=>ClassRoom::all()
        ]);
    }

    public function store(Request $request)
    {
        Assignment::create($request->all());

        return redirect()->route('assignments.index')
            ->with('success','Data berhasil disimpan');
    }

    public function edit($id)
    {
        return view('assignments.edit',[
            'assignment'=>Assignment::findOrFail($id),
            'courses'=>Course::all(),
            'lecturers'=>Lecturer::all(),
            'classes'=>ClassRoom::all()
        ]);
    }

    public function update(Request $request,$id)
    {
        Assignment::findOrFail($id)->update($request->all());

        return redirect()->route('assignments.index');
    }

    public function destroy($id)
    {
        Assignment::destroy($id);

        return back();
    }
}
