<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyGallery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\PropertyListingsType;
use App\Models\PropertyAmenity;
use App\Models\PropertyType;
use App\Models\Amenity;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\AdditionalFeature;
use App\Models\PropertyAdditionalFeature;


use Illuminate\Support\Facades\DB;

class PropertyWizardController extends Controller
{
    /** ---------- CREATE (Add) ---------- */

    public function createStep1(Request $request)
    {

        $property = null;

        if ($request->has('property_id')) {
            $property =Property::find($request->property_id);
        }

        $property_types = PropertyType::get();
        $amenities = Amenity::get();
        $additional_features = AdditionalFeature::get();
        return view('listings.step1',compact('property_types','amenities','additional_features', 'property'));
    }
   public function storeStep1(Request $request){
   //echo '<pre>';print_r($request->all());die;
     // $data = $request->all();
    // dd($request->all());
  
    $property = new Property();
    $property->property_type_id = $request->place_category;
    $property->property_listing_type_id = $request->place_type;
    $property->user_id = auth()->id();
    $property->save();
    PropertyGallery::whereNull('property_id')
        ->update(['property_id' => $property->id]);

    
    return response()->json([
        'success' => true,
        'message' => 'Step 1 saved successfully!',
        'property_id' => $property->id,
        'redirect' => route('listings.create.step2', ['property_id' => $property->id])
    ]);

}

public function uploadTempImage(Request $request )
{

    //echo '<pre>';print_r($request->all());die;
    $validator = Validator::make($request->all(), [
        'image' => 'required|image|mimes:jpeg,png|max:10240', 
       // 'type' => 'required|string|in:cover,gallery,living,dining,bedroom,kitchen,lobby,balcony,pool,others',
    //    'type' => 'required|string|in:cover,gallery,living,dining,bedroom,kitchen,lobby,balcony,pool,others,exterior,utility,washing,washrooms, bathroom,amenities,entrance,carpark',
    'type' => 'required|string|in:cover,gallery,living,dining,bedroom,kitchen,lobby,balcony,pool,others,exterior,utility,washing,washrooms,bathroom,amenities,entrance,carpark',
    ], 
    [
        'image.max' => 'Image size must not exceed 10MB.',
        'image.mimes' => 'Only JPEG and PNG file types are allowed.',
        'image.image' => 'File must be an image.',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $image = $request->file('image');

    $dimensions = getimagesize($image);
    $width = $dimensions[0];
    $height = $dimensions[1];

    if ($width < 1024 || $height < 683) {
        return response()->json([
            'errors' => [
                'image' => ['Image must be at least 1024x683 pixels.']
            ]
        ], 422);
    }


    $count = DB::table('property_galleries')
        ->whereNull('property_id')
        ->count();

    if ($count >= 30) {
        return response()->json([
            'errors' => [
                'image' => ['You can upload a maximum of 30 images only.']
            ]
        ], 422);
    }

    $propertyId = $request->property_id;
    $folder = '/properties';
    $imageName = time() . '_' . $image->getClientOriginalName();
    $path = $image->storeAs($folder, $imageName, 'public');

    $type = $request->input('type', 'gallery');
    $featured = ($type === 'cover') ? 1 : 0;

  $id = DB::table('property_galleries')->insertGetId([
    'property_id'    => $propertyId,
    'images'         => $path,
    'featured_image' => $featured,
    'type'           => $type,
    'created_at'     => now(),
    'updated_at'     => now(),
]);


    return response()->json([
        'success' => true,
        'message' => 'Image uploaded successfully.',
        'url' => asset('storage/' . $path),
        'id'      => $id,
    ]);
}

 public function deleteTempImage(Request $request)
    {
        $id = $request->input('id');

        $image = DB::table('property_galleries')->where('id', $id)->first();

        if (!$image) {
            return response()->json(['error' => 'Image not found.'], 404);
        }

        if (Storage::disk('public')->exists($image->images)) {
            Storage::disk('public')->delete($image->images);
        }

        DB::table('property_galleries')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully.'
        ]);
    }

    
 public function deleteTabsImage(Request $request)
    {
        echo '<pre>';print_r($request->all());die;
        $id = $request->input('id');

        $image = DB::table('property_galleries')->where('id', $id)->first();

        if (!$image) {
            return response()->json(['error' => 'Image not found.'], 404);
        }

        if (Storage::disk('public')->exists($image->images)) {
            Storage::disk('public')->delete($image->images);
        }

        DB::table('property_galleries')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully.'
        ]);
    }





    public function createStep2(Request $request)
    {
        $property = Property::find($request->property_id);
        return view('listings.step2', compact('property'));
    }
    public function storeStep2(Request $request)
    {

        $property = $this->draft($request);
      
        $data = $request->validate([
            'address1' => ['nullable','string','max:100'],
            'address2' => ['nullable','string','max:100'],
            'landmark' => ['nullable','string','max:100'],
            'pincode'  => ['nullable','string','max:100'],
            'city'     => ['nullable','string','max:100'],
            'district' => ['nullable','string','max:100'],
            'state'    => ['nullable','string','max:100'],
            'country'  => ['nullable','string','max:100'],
        ]);

        $property->update($data);
        
     return response()->json([
        'success' => true,
        'message' => 'Step 2 saved successfully!',
        'property_id' => $property->id,
        'redirect' => route('listings.create.step3', ['property_id' => $property->id])
    ]);


       
    }

public function createStep3(Request $request)
{
    $property = Property::with(['propertyAmenity', 'additionalFeatures'])
        ->find($request->property_id);

    $amenities = Amenity::all();
    $favourites = AdditionalFeature::all();
   
    $selectedAmenities = $property 
        ? $property->propertyAmenity->pluck('amenity_id')->toArray() : [];


    $selectedFavourites = $property 
        ? $property->additionalFeatures->pluck('id')->toArray() : [];

  
    $selectedSafety = $property && $property->safety_features 
    ? json_decode($property->safety_features, true) : [];

    return view('listings.step3', compact(
        'property',
        'amenities',
        'favourites',
        'selectedAmenities',
        'selectedFavourites',
        'selectedSafety'
    ));
}



public function storeStep3(Request $request)
{
    $validator = Validator::make($request->all(), [
        'bedrooms'  => ['required', 'integer', 'min:0'],
        'bathrooms' => ['required', 'numeric', 'min:0'],
        'beds'      => ['required', 'integer', 'min:0'],
        'guests'    => ['required', 'numeric', 'min:0'],
        'maximum_guest' => ['required', 'integer', 'min:0']
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $validator->validated();
    $data['safety_features'] = json_encode($request->safety ?? []);

    $property = Property::findOrFail($request->property_id);
    $property->update($data);
    $propertyId = $property->id;

    \DB::table('property_amenities')->where('property_id', $propertyId)->delete();
    if ($request->has('amenities')) {
        foreach ($request->amenities as $amenityId) {
            \DB::table('property_amenities')->insert([
                'property_id'  => $propertyId,
                'amenity_id' => $amenityId, 
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }

    \DB::table('property_additional_features')->where('property_id', $propertyId)->delete();
    if ($request->has('favourite')) {
        foreach ($request->favourite as $featureId) {
            \DB::table('property_additional_features')->insert([
                'property_id' => $propertyId,
                'features_id'  => $featureId,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    return response()->json([
        'status' => 'success',
        'property_id' => $propertyId,
        'amenities_saved' => $request->amenities ?? [],
        'favourite_saved' => $request->favourite ?? [],
    ]);
}




    public function createStep4(Request $request)
    {
        $property = Property::find($request->property_id);
        return view('listings.step4', compact('property'));
    }



    public function storeStep4(Request $request)
    {
      //  echo '<pre>';print_r($request->all());die;
        $property = Property::findOrFail($request->property_id);

        $property->update([
        'weekdayprice' => $request->weekdayprice,
        'weekendprice' => $request->weekendprice,
        'cancel_policy' => $request->cancellation_policy,
        ]);


         $property_id = $property->id;

        return response()->json([
            'success' => true,
            'message' => 'Step 4 saved successfully!',
            'property_id' => $property->id,
            'redirect' => route('listings.create.step5', ['property_id' => $property->id])
        ]);
       
    }

    public function createStep5(Request $request)
    {
         $property = Property::find($request->property_id);
         $selectedHighlights = $property && $property->property_highlights ? json_decode($property->property_highlights, true) : [];

        return view('listings.step5', compact('property', 'selectedHighlights'));
    }

    public function storeStep5(Request $request)
    {
     $data = $request->validate([
        'short_title'    => 'required|string|max:255',
        'description'    => 'required|string',
        'highlights'     => 'nullable|array',
        'guestType'    => 'required|string',
        'booking_setting'=> 'required|string',
    ]);


    $property = Property::findOrFail($request->property_id);
    $propertyData = [
        'title'              => $data['short_title'],
        'description'        => $data['description'],
        'property_highlights'=> isset($data['highlights']) ? json_encode($data['highlights']) : json_encode([]),
        'welcome_type'       => $data['guestType'],
        'approval_type'       => $data['booking_setting'],
       
    ];

    
    $property->update($propertyData);

      return response()->json([
            'success' => true,
            'message' => 'Step 5 saved successfully!',
            'property_id' => $property->id,
            'redirect' => route('listings.create.step6', ['property_id' => $property->id])
        ]);

    }

    public function createStep6(Request $request)
    {
        
        $property = Property::find($request->property_id);
        return view('listings.step6', compact('property'));
    }

    public function storeStep6(Request $request)
    {
      //  echo '<pre>';print_r($request->all());die;
        $property = $this->draft($request);
        $data = $request->validate([
            'safety_details' => ['nullable','array'], 
            
        ]);

        $features = $request->input('accessibility_features', []);

   
        $property->self_check_in  = in_array('self_check_in', $features) ? 1 : 0;
        $property->allow_pets    = in_array('allow_pets', $features) ? 1 : 0;
        $property->swimming_pool = in_array('swimming_pool', $features) ? 1 : 0;

        if (isset($data['safety_details'])) {
            $data['safety_details'] = json_encode(array_values($data['safety_details']));
            $property->safety_details = $data['safety_details'];
        }
        $property->publish = 1;
        $property->publish_date = Carbon::today();
        $property->date_listed  = Carbon::today();
        $property->min_night = 1;
        $property->max_night = 365;
        $property->save();

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'redirect_url' => route('properties.index')
            ]);
        }

      
       // return redirect()->route('listings.index')
        return redirect()->route('properties.index');
               
    }

    /** ---------- EDIT ---------- */

     public function editStep1(Property $property)  {
      
             
        $property_types = \App\Models\PropertyType::get();
        
        $amenities = \App\Models\Amenity::get();
      
        $additional_features = \App\Models\AdditionalFeature::get();
        $property_listing_types = PropertyListingsType::get();

         $cover_photo = DB::table('property_galleries')
        ->where('property_id', $property->id)
        ->where('type', 'cover')
        ->first();
        
        $gallery_photos = DB::table('property_galleries')
            ->where('property_id', $property->id)
            ->where('type', 'gallery')
            ->get();
         $tab_types = ['living','dining','lobby','kitchen','bedRoom','exterior','utility','washrooms','washing','bathroom','amenities','entrance','carpark'];

        $tab_images = [];

            foreach($tab_types as $type){
                $tab_images[$type] = DB::table('property_galleries')
                    ->where('property_id', $property->id)
                    ->where('type', $type)
                    ->get();
            }   
        
        return view('listings.edit-step1',compact('property','property_types','amenities','additional_features','property_listing_types', 'cover_photo','gallery_photos', 'tab_images'));
    }

    public function updateStep1(Request $r, Property $property) { 

        return $this->applyStep1($r, $property);
    
    }


     public function editStep2(Property $property)  {

        
         return view('listings.edit-step2',compact('property'));
        
     }

    public function updateStep2(Request $request, Property $property) { 

            return $this->applyStep2($request, $property);

    }

    public function editStep3(Property $property)  {

     $amenities = \App\Models\Amenity::get();
     $favourites = \App\Models\AdditionalFeature::get();
    //echo '<pre>';print_r($favourites);die;   
    $selectedAmenities = \App\Models\PropertyAmenity::where('property_id', $property->id)
        ->pluck('amenity_id')
        ->toArray();
    $selectedFavourites = \App\Models\PropertyAdditionalFeature::where('property_id', $property->id)
        ->pluck('features_id')
        ->toArray();
  
    return view('listings.edit-step3', compact(
        'property', 'amenities', 'favourites', 'selectedAmenities', 'selectedFavourites'
    ));
        
     }


public function updateStep3(Request $request, Property $property)
{
 

    $property->guests = $request->guests;
    $property->bedrooms = $request->bedrooms;
    $property->beds = $request->beds;
    $property->bathrooms= $request->bathrooms;
    $property->safety_features = !empty($request->safety) ? json_encode($request->safety) : json_encode([]);
    $property->save();

    PropertyAmenity::where('property_id', $property->id)->delete();
    if (!empty($request->amenities)) {
        $amenitiesData = [];
        foreach ($request->amenities as $amenity_id) {
            $amenitiesData[] = [
                'property_id' => $property->id,
                'amenity_id' => $amenity_id,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        PropertyAmenity::insert($amenitiesData);
    }

    PropertyAdditionalFeature::where('property_id', $property->id)->delete();
    if (!empty($request->favourite)) {
        $featuresData = [];
        foreach ($request->favourite as $feature_id) {
            $featuresData[] = [
                'property_id' => $property->id,
                'features_id' => $feature_id,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        PropertyAdditionalFeature::insert($featuresData);
    }
    
    return redirect()->route('listings.edit.step4', ['property' => $property->id]);
    
}


    public function editStep4(Property $property)  {

     
     return view('listings.edit-step4', compact('property'));
        
    }

    public function updateStep4(Request $request, Property $property){

        $property->weekdayprice =$request->weekdayprice;
        $property->weekendprice = $request->weekendprice;
        $property->cancel_policy = $request->cancellation_policy;
        $property->save();
        return redirect()->route('listings.edit.step5', ['property' => $property->id]);
      
    }
  
      public function editStep5(Property $property)  {

        $property->property_highlights = json_decode($property->property_highlights, true);
       
        return view('listings.edit-step5', compact('property'));
        
     }

    public function updateStep5(Request $request, Property $property){
     
         $property->title =$request->short_title;
         $property->description = $request->description;
         $property->property_highlights= isset($request->highlights) ? json_encode($request->highlights) : json_encode([]);
         $property->approval_type =$request->approval_type;
         $property->welcome_type =$request->welcome_type;
         $property->save();
        return redirect()->route('listings.edit.step6', ['property' => $property->id]);
      
    }

    public function editStep6(Property $property)  {

          return view('listings.edit-step6', compact('property'));
        
     }

    public function updateStep6(Request $request, Property $property){
        $property->safety_details =json_encode(array_values($request->safety_details));
        $property->publish = 1;
        $property->publish_date = Carbon::today();
        $property->date_listed  = Carbon::today();
        $property->save();

     return redirect()->route('properties.index');
        
      
    }



    /** ---------- Helpers ---------- */

    // start (or fetch) a draft record for the logged-in user
  protected function draft(Request $request): Property
{
   
    // if ($request->filled('property_id')) {
    //     return Property::findOrFail($request->input('property_id'));
    // }
    return Property::findOrFail($request->input('property_id'));
   
    // return Property::firstOrCreate(
    //     ['user_id' => $request->user()->id, 'publish' => 0],
    //     [
    //         'title' => $request->input('title', 'Untitled Property'),
    //         'beds' => 0,
    //         'bedrooms' => 0,
    //         'bathrooms' => 0,
    //         'guests' => 0,
    //     ]
    // );
}

 
    protected function applyStep1(Request $request, Property $property)
{
  
    $property->property_type_id = $request->place_category;
    $property->property_listing_type_id = $request->place_type;
    $property->save();

    $folder = '/properties';

    if ($request->hasFile('cover_photo')) {
        $coverName = time().'_'.$request->file('cover_photo')->getClientOriginalName();
        $coverPath = $request->file('cover_photo')->storeAs($folder, $coverName, 'public');

        
        DB::table('property_galleries')->updateOrInsert(
            ['property_id' => $property->id, 'type' => 'cover'],
            [
                'images' => $coverPath,
                'featured_image' => 1,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            $photoName = time().'_'.$photo->getClientOriginalName();
            $photo->storeAs($folder, $photoName, 'public');

            DB::table('property_galleries')->insert([
                'property_id' => $property->id,
                'images' => $photoName,
                'featured_image' => 0,
                'type' => 'gallery',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    return redirect()->route('listings.edit.step2', ['property' => $property->id]);
}

public function deleteGalleryImage($id)
{
      
    $gallery = DB::table('property_galleries')->where('id', $id)->first();

    if ($gallery) {
        $filePath = storage_path('app/public/properties/' . basename($gallery->images));
        if (file_exists($filePath)) {
            unlink($filePath);
        }

      DB::table('property_galleries')->where('id', $id)->delete();
    }

    return response()->json(['success' => true]);
}


    protected function applyStep2(Request $request, Property $property) { 
          $data = $request->validate([
            'address1' => ['nullable','string','max:100'],
            'address2' => ['nullable','string','max:100'],
            'landmark' => ['nullable','string','max:100'],
            'pincode' => ['nullable','string','max:100'],
            'city' => ['nullable','string','max:100'],
            'district' => ['nullable','string','max:100'], 
            'state' => ['nullable','string','max:100'],
            'country' => ['nullable','string','max:100'],
        ]);

        $property->update($data); 
     return redirect()->route('listings.edit.step3', ['property' => $property->id]);
    }
    protected function applyStep3(Request $r, Property $p) { 
        $data = $r->validate(['bedrooms'=>['required','integer','min:0'],'bathrooms'=>['required','integer','min:0'],'beds'=>['required','integer','min:0'],'guests'=>['required','numeric','min:0']]);
        $p->fill($data)->save(); 
        return back()->with('ok','Updated step 3');
    }
    protected function applyStep4(Request $r, Property $p) { 
        $data = $r->validate(['weekday_price'=>['required','numeric','min:0'],'weekendprice'=>['required','numeric','min:0']]);
        $p->fill($data)->save(); 
        return back()->with('ok','Updated step 4');
    }
    protected function applyStep5(Request $r, Property $p) { 
        $data = $r->validate([
            'title'=>['nullable','string','max:255'],'description'=>['nullable','string','max:255'],
            'property_highlights'=>['nullable','array','max:2'],'welcome_type'=>['nullable','string','max:200'],
            'approval_type'=>['nullable','string','max:200'],
        ]);
        if (isset($data['property_highlights'])) { $data['property_highlights'] = json_encode(array_values($data['property_highlights'])); }
        $p->fill($data)->save(); 
        return back()->with('ok','Updated step 5');
    }
    protected function applyStep6(Request $r, Property $p) { 
        $data = $r->validate(['safety_features'=>['nullable','array'],'publish'=>['nullable','boolean']]);
        if (isset($data['safety_features'])) { $data['safety_features'] = json_encode(array_values($data['safety_features'])); }
        if ($r->boolean('publish')) {
            $p->publish = 1; $p->publish_date = Carbon::today(); $p->date_listed = Carbon::today();
            if (empty($p->slug)) { $p->slug = str()->slug(($p->title ?: 'listing').'-'.str()->random(6)); }
        }
        $p->fill($data)->save(); 
        return back()->with('ok', $p->publish ? 'Published' : 'Updated step 6');
    }

public function updatePriceSettings(Request $request, $id)
{
    $validated = $request->validate([
        'weekendprice' => 'required|numeric|min:0',
        'weekdayprice' => 'required|numeric|min:0',
        'min_night'    => 'required|integer|min:1',
        'max_night'    => 'required|integer|min:1',
        
    ]);
    $optionalFields = [
        'cleaning_fee'    => $request->input('cleaning_fee'),
        'pet_fee'         => $request->input('pet_fee'),
        'extra_guest_fee' => $request->input('extra_guest_fee'),

    ];
    $validated = array_merge($validated, array_filter($optionalFields, fn($v) => $v !== null));

    $property = Property::findOrFail($id);
    $property->update($validated);

    return response()->json(['success' => true, 'message' => 'Settings updated successfully']);
}

}
