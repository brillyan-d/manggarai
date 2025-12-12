<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featuredRooms = Room::where('status', 'available')->with('type')->take(3)->get();
        return view('home', compact('featuredRooms'));
    }

    public function rooms(Request $request)
    {
        $query = Room::where('status', 'available')->with('type');

        if ($request->has('type') && $request->type != '') {
            $query->where('room_type_id', $request->type);
        }

        if ($request->has('price_min') && $request->price_min != '') {
            $query->where('price_per_night', '>=', $request->price_min);
        }

        if ($request->has('price_max') && $request->price_max != '') {
            $query->where('price_per_night', '<=', $request->price_max);
        }

        $rooms = $query->paginate(9);
        $types = RoomType::all();

        return view('rooms.index', compact('rooms', 'types'));
    }

    public function show(Room $room)
    {
        $room->load('type');
        return view('rooms.show', compact('room'));
    }
}
