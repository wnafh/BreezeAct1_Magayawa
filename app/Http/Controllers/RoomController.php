<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    public function roomsView()
    {
        $rooms = Room::where('status', 'available')->get();
        return view('roomsView', compact('rooms'));
    }
}