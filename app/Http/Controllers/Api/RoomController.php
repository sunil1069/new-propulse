<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{

    public function store(Request $request)
    {
       //echo '<pre>';print_r($request->all());die;
        $request->validate([
            'hotel_id'     => 'required|exists:hotels,id',
            'type'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'is_available' => 'boolean',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 
        ]);
        
        $data = $request->only(['hotel_id', 'type', 'price', 'is_available']);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('rooms', 'public'); 
              //dd($path->getClientOriginalName());
            $data['photo'] = $path;
        }

        $room = Room::create($data);

        return response()->json([
            'message' => 'Room created successfully',
            'data'    => $room
        ], 201);
    }


    public function index()
    {
        $rooms = Room::with('hotel')->get();
        return response()->json($rooms);
    }


    public function show($id)
    {
        $room = Room::with('hotel')->findOrFail($id);
        return response()->json($room);
    }


    public function update(Request $request, $id)
    {
        //echo '<pre>';print_r($request->all());die
        $room = Room::findOrFail($id);

        $request->validate([
            'type'  => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        $room->update($request->all());

        return response()->json([
            'message' => 'Room updated successfully',
            'data'    => $room
        ]);
    }


    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return response()->json([
            'message' => 'Room deleted successfully'
        ]);
    }
}
