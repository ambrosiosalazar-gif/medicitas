<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index() {
        $rooms = Room::all();
        return view('rooms.index', compact('rooms'));
    }

    public function create() {
        return view('rooms.create');
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required', 'location' => 'required']);
        Room::create($request->all());
        return redirect()->route('rooms.index');
    }

    public function destroy($id) {
        $room = Room::findOrFail($id);
        $room->delete();
        return redirect()->route('rooms.index');
    }
}