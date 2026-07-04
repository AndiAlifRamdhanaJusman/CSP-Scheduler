<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::all();

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        ClassRoom::create($request->all());

        return redirect()->route('classes.index')
                ->with('success','Data berhasil disimpan');
    }

    public function edit($id)
    {
        $class = ClassRoom::findOrFail($id);

        return view('classes.edit', compact('class'));
    }

    public function update(Request $request,$id)
    {
        ClassRoom::findOrFail($id)
            ->update($request->all());

        return redirect()->route('classes.index')
                ->with('success','Data berhasil diubah');
    }

    public function destroy($id)
    {
        ClassRoom::destroy($id);

        return redirect()->route('classes.index')
                ->with('success','Data berhasil dihapus');
    }
}
