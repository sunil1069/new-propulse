<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
 

    public function store(Request $request){

   
       // echo '<pre>';print_r($request->all());die;

        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5'
        ]);
        $hotel = Hotel::create($request->all());
          return response()->json([
            'message' => 'Hotel created successfully',
            'hotel' => $hotel
        ], 201);

    }
    public function index(){
     $hotels = Hotel::all();
        return response()->json([
            'hotels' => $hotels
        ], 200);
    }

     public function show($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                'message' => 'Hotel not found'
            ], 404);
        }

        return response()->json([
            'hotel' => $hotel
        ], 200);
    }

     public function update(Request $request, $id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                'message' => 'Hotel not found'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5'
        ]);

        $hotel->update($request->all());

        return response()->json([
            'message' => 'Hotel updated successfully',
            'hotel' => $hotel
        ], 200);
    }

      public function destroy($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                'message' => 'Hotel not found'
            ], 404);
        }

        $hotel->delete();

        return response()->json([
            'message' => 'Hotel deleted successfully'
        ], 200);
    }


}
