<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Property as Listing;
use App\Models\Booking\Booking;
use App\Models\Customer;
use App\Models\CustomerIdProof;
use App\Models\CustomerEmergencyContact;
use App\Models\District;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\PropertyFavorite;
use App\Models\UserPrivacySetting;
use App\Models\UserSetting;

class GuestController extends Controller
{


    public function bookings(){     
         $customerId = auth('customer')->id();


                $bookings = Booking::with([
                    'property.propertyGallery',
                    'reviews' => function ($q) use ($customerId) {
                        $q->where('user_id', $customerId);
                    },
                ])
                ->where('guest_id', $customerId)
                ->whereNotIn('status', ['CANCELED_BY_GUEST', 'CANCELED_BY_HOST'])
                ->orderBy('checkin_date', 'desc')
                ->get();
                //echo "<pre/>"; print_r($bookings->toArray()); die;
               $boooking_count = $bookings->count();                  
             $cancelledBookings = Booking::with('property.propertyGallery')
                                ->where('guest_id', $customerId)
                                ->whereIn('status', ['CANCELED_BY_GUEST','CANCELED_BY_HOST'])
                                ->orderBy('checkin_date', 'desc')
                                ->get();             
             $cancel_boooking_count = $cancelledBookings->count();

		return view('landing-pages.bookings', compact('bookings', 'cancelledBookings', 'boooking_count', 'cancel_boooking_count'));
	}

	public function wishlist(){     
       
         $customerId = auth('customer')->id();
         $savedPropertyIds = PropertyFavorite::where('user_id', $customerId)
                        ->pluck('property_id');
         $count = $savedPropertyIds->count();
         $properties = Listing::with('propertyGallery')
                        ->whereIn('id', $savedPropertyIds)
                        ->get();

		return view('landing-pages.wishlist', compact('properties', 'count'));
	}

   

    public function guestAccount(){

        $customerId = auth('customer')->id();
        $customerInformation = Customer::with('emergencyContact')->find($customerId);
      
        $districts = District::get();
       
        return view('apps.account', compact('customerInformation', 'districts'));
    }
  
    public function saveGuestInfo(Request $request){
       //  echo "<pre/>"; print_r($request->all()); die;
         $customer = Auth::guard('customer')->user();
    if (!$customer) {
        return response()->json([
            'status' => 'error',
            'message' => 'Customer not found'
        ], 404);
    }
    
    DB::transaction(function () use ($request, $customer) {

        $customer->update([
            'full_name'          => $request->legal_name,
            'first_name'         => $request->preferred_first_name,
            'email'              => $request->email,
            'phone_country_code' => $request->phone_country_code,
            'phone_number'       => $request->phone_number,
            'country'            => $request->country,
            'district'           => $request->district,
            'city'               => $request->city,
            'zipcode'            => $request->zipcode,
            'address'            => $request->address_line,
        ]);


      CustomerEmergencyContact::updateOrCreate(
            ['customer_id' => $customer->id],
            [
                'name'               => $request->emergancy_cont_name,
                'relationship'       => $request->emergancy_cont_relationship,
                'email'              => $request->emergancy_cont_email,
                'phone'              => $request->emergency_phone_number,
                'preferred_language' => $request->emergancy_preferred_language,
                'emergancy_country_code' => $request->emergancy_country_code
            ]
        );
    });
    $customer->load('emergencyContact'); 
    return response()->json([
        'status' => 'success',
        'message' => 'Customer & Emergency Contact updated successfully',
        'emergency_country_code' => $customer->emergencyContact->emergancy_country_code
       
    ]);
    }

    public function updateProfileImage(Request $request){

        $customer = Auth::guard('customer')->user();
       // echo '<pre>';print_r($request->all());die;
    
    if ($request->hasFile('profile_image')) {

        $image = $request->file('profile_image');
        $name = time().'.'.$image->getClientOriginalExtension();
        $image->storeAs('customer', $name, 'public');
        $customer->profile_image = $name;
        $customer->save();
    }


    return redirect()->back()->with('success', 'Profile image updated.');

}

public function guestSecurity(){
     $customerId = auth('customer')->id();
     $customerInformation = Customer::find($customerId);
     return view('apps.guest-security', compact('customerInformation'));
}

public function updatePassword(Request $request)
{
    $customer = Auth::guard('customer')->user();

    if (!$customer) {
        return back()->withErrors(['error' => 'Customer not authenticated']);
    }

    $request->validate([
        'password' => 'required|min:8|confirmed',
    ]);


    if (Hash::check($request->password, $customer->password)) {
           return redirect()->back()
                         ->withInput() 
                         ->withErrors(['password' => 'This is your existing password. Please choose a new one.']);
    }

    $customer->update([
        'password' => Hash::make($request->password),
    ]);

    return back()->with('success', 'Password updated successfully');
}


public function guestUploads(){
     $customerId = auth('customer')->id();
     $customerInformation = Customer::find($customerId);
     
     return view('apps.uploads', compact('customerInformation'));
}

public function uploadIdProof(Request $request)
{
    $request->validate([
        'id_type' => 'required',
        'id_images.front' => 'required|image|mimes:jpg,jpeg,png',
        'id_images.back'  => 'required|image|mimes:jpg,jpeg,png',
    ]);

    $frontImageName = null;
    $backImageName  = null;

    if ($request->hasFile('id_images.front')) {
        $frontImage = $request->file('id_images.front');
        $frontImageName = time().'_front.'.$frontImage->getClientOriginalExtension();
        $frontImage->storeAs('id_proofs', $frontImageName, 'public');
    }

    if ($request->hasFile('id_images.back')) {
        $backImage = $request->file('id_images.back');
        $backImageName = time().'_back.'.$backImage->getClientOriginalExtension();
        $backImage->storeAs('id_proofs', $backImageName, 'public');
    }

    CustomerIdProof::create([
        'customer_id' => Auth::guard('customer')->id(),
        'id_type'     => $request->id_type,
        'front_image' => $frontImageName,
        'back_image'  => $backImageName,
        'status'      => 'PENDING',
    ]);

    return back()->with('success', 'ID Proof uploaded successfully');
}

public function guestPrivacy(){
     $customerId = auth('customer')->id();
     
     $customerInformation = Customer::find($customerId);
     $privacy = UserPrivacySetting::where('customer_id', $customerId)->first();
     return view('apps.guest-privacy', compact('customerInformation', 'privacy'));
}

public function saveGuestPrivacy(Request $request)
{
  // dd($request->all());
    if (!Auth::guard('customer')->check()) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
   $customerId = auth('customer')->id();

    UserPrivacySetting::updateOrCreate(
        ['customer_id' => $customerId],
        [
            'read_receipts' => $request->boolean('read_receipts'),
            'include_listings_in_search' => $request->boolean('include_listings_in_search'),
            'show_home_city_country' => $request->boolean('show_home_city_country'),
            'show_trip_type' => $request->boolean('show_trip_type'),
            'show_length_of_stay' => $request->boolean('show_length_of_stay'),
            'show_booked_services' => $request->boolean('show_booked_services'),
        ]
    );

   return redirect()->back()->with('success', 'Privacy updated.');
}



public function guestLanguage(){
     $customerId = auth('customer')->id();
     
     $customerInformation = Customer::find($customerId);
     $language = UserSetting::where('customer_id', $customerId)->first();       
     return view('apps.guest-language', compact('customerInformation', 'language'));
}


public function guestLanguageSave(Request $request)
{
         $customerId = auth('customer')->id();
    
    UserSetting::updateOrCreate(
        ['customer_id' => $customerId],
        [
            'preferred_language' => $request->preferred_language,
            'preferred_currency' => $request->preferred_currency,
            'time_zone' => $request->time_zone,
        ]
    );

    return back()->with('success', 'Settings saved');
    
  
}


}