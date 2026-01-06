<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Country;
use App\Models\District;
use Illuminate\Support\Str;
use App\Services\ImageService;
use App\Models\PropertyFavorite;

class FavoriteController extends Controller
{

public function toggleFavorite(Request $request){
    $propertyId = $request->property_id;
   // echo $propertyId;die;
    if (auth()->check() || auth('customer')->check()) {
        $user = auth()->user() ?? auth('customer')->user();
        $userId = $user->id;

        $favorite = PropertyFavorite::where('user_id', $userId)
            ->where('property_id', $propertyId)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['status' => 'removed']);
        } else {
            PropertyFavorite::create([
                'user_id' => $userId,
                'property_id' => $propertyId,
                'guest_token' => null,
            ]);
            return response()->json(['status' => 'added']);
        }
    } 
    else {
        $guestToken = Str::uuid()->toString(); 
        $favorites = session()->get('favorites', []);

        if (in_array($propertyId, $favorites)) {
            $favorites = array_diff($favorites, [$propertyId]);
            session()->put('favorites', $favorites);

       
            PropertyFavorite::where('guest_token', $guestToken)
                ->where('property_id', $propertyId)
                ->delete();

            return response()->json(['status' => 'removed', 'guest_token' => $guestToken]);
        } else {

            $favorites[] = $propertyId;
            session()->put('favorites', $favorites);

           
            PropertyFavorite::create([
                'user_id' => null,
                'property_id' => $propertyId,
                'guest_token' => $guestToken,
            ]);

            return response()->json(['status' => 'added', 'guest_token' => $guestToken]);
        }
    }
}

}
