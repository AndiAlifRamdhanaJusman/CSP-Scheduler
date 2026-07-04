<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('room_code')->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_code' => 'required|unique:rooms,room_code',
            'room_name' => 'required',
            'capacity' => 'required|numeric',
            'room_type' => 'required',
            'building' => 'required',
            'floor' => 'required|numeric',
            'status' => 'required'
        ]);

        Room::create($request->all());

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data ruangan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $room = Room::findOrFail($id);

        return view('rooms.show', compact('room'));
    }

    public function edit(string $id)
    {
        $room = Room::findOrFail($id);

        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'room_code' => 'required|unique:rooms,room_code,' . $id . ',id_room',
            'room_name' => 'required',
            'capacity' => 'required|numeric',
            'room_type' => 'required',
            'building' => 'required',
            'floor' => 'required|numeric',
            'status' => 'required'
        ]);

        $room = Room::findOrFail($id);

        $room->update($request->all());

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $room = Room::findOrFail($id);

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data ruangan berhasil dihapus.');
    }
}
