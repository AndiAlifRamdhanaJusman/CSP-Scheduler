<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $courses = Course::when($keyword, function ($query) use ($keyword) {
            $query->where('course_code', 'LIKE', "%$keyword%")
                  ->orWhere('course_name', 'LIKE', "%$keyword%");
        })
        ->orderBy('semester')
        ->paginate(10);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_code' => 'required|unique:courses',
            'course_name' => 'required',
            'semester' => 'required',
            'credits' => 'required',
            'course_type' => 'required',
            'status' => 'required'
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
                ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'course_code' => 'required',
            'course_name' => 'required',
            'semester' => 'required',
            'credits' => 'required',
            'course_type' => 'required',
            'status' => 'required'
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')
                ->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        Course::destroy($id);

        return redirect()->route('courses.index')
                ->with('success', 'Data berhasil dihapus');
    }
}
