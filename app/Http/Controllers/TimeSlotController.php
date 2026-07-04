<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    public function index()
    {
        $timeslots = TimeSlot::all();

        return view('timeslots.index', compact('timeslots'));
    }

    public function create()
    {
        return view('timeslots.create');
    }

    public function store(Request $request)
    {
        TimeSlot::create($request->all());

        return redirect()->route('timeslots.index')
            ->with('success','Data berhasil disimpan');
    }

    public function edit($id)
    {
        $timeslot = TimeSlot::findOrFail($id);

        return view('timeslots.edit', compact('timeslot'));
    }

    public function update(Request $request,$id)
    {
        TimeSlot::findOrFail($id)->update($request->all());

        return redirect()->route('timeslots.index')
            ->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        TimeSlot::destroy($id);

        return redirect()->route('timeslots.index')
            ->with('success','Data berhasil dihapus');
    }
}
