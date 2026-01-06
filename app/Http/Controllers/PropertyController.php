<?php

namespace App\Http\Controllers;
use App\Models\Property;
use App\Models\Country;
use App\Models\AdditionalFeature;
use App\Models\AvailabilityStatus;
use App\Models\CommercialType;
use App\Models\District;
use App\Models\PropertyGallery;
use App\Models\OwnershipType;
use App\Models\PropertyAmenity;
use App\Models\PropertyListingType;
use App\Models\PropertyType;
use App\Models\PropertyUtility;
use App\Models\Amenity;
use App\Models\Utility;
use App\Models\Zoning;
use App\Models\PropertyBrochure;
use App\Models\PropertyFloorPlan;
use App\Models\PropertyLocationService;
use App\Models\PropertyAdditionalFeature;
use App\Models\PropertyFaq;
use App\Models\Service;
use App\Models\SubPropertyType;
use App\Models\UserService;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageService;
use Carbon\Carbon;
use App\Models\Booking\Booking;
use Illuminate\Support\Facades\DB;

class PropertyController extends Controller
{
	public function __construct()
    {
		$this->middleware('mongo.permission:property.list')->only('index');
		$this->middleware('mongo.permission:property.add')->only(['create', 'store']);
		$this->middleware('mongo.permission:property.edit')->only(['edit', 'update']);
		$this->middleware('mongo.permission:property.delete')->only('destroy');
		$this->middleware('mongo.permission:property.publish')->only('propertyReview');
		
    }
	public function index(Request $request)
	{
	
		$path = request()->path();
		$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$user_id = $authUser->id;
		$type = $authUser->type ?? 'customer';
		
		$activeListings = 0;
		if(auth('customer')->user()){
			$customer =	auth('customer')->user();
			$activeListings = Property::where('user_id', $customer->id)
									   ->where('publish', 1)
									  ->count();
		}
		// if(auth('customer')->user()){
		// 	$customer =	auth('customer')->user();
		// 	$activeListings = Property::where('user_id', $customer->id)
		// 							  ->where('review_status', 'approved')
		// 							  ->count();
		// }
		// Sorting parameters
		$sortBy = $request->get('sort_by', 'created_at');
		$sortOrder = $request->get('sort_order', 'desc');

		// Base query
		$propertiesQuery = Property::with(['propertyType','propertyGallery','user','customer'])
			->orderBy($sortBy, $sortOrder);
		
		// Filter by user type
		if ($type !== 'admin') {
			$propertiesQuery->where('user_id', $user_id);
		}

		// Filter based on path (projects/properties)
		$filter = $request->get('filter');
		
		
		if ($filter === 'sold') {
			$propertiesQuery->whereHas('availabilityStatus', function ($q) {
				$q->where('name', 'Sold');
			});
		} elseif ($filter === 'rent') {
			$propertiesQuery->whereHas('availabilityStatus', function ($q) {
				$q->where('name', 'Rent');
			});
		}elseif ($filter === 'agent') {
			 
			$propertiesQuery->where('user_type', 'agent');
		}
		elseif ($filter === 'customer') {
			$propertiesQuery->where('user_type', 'customer');
		}
		
		$properties = $propertiesQuery->paginate(5)->withQueryString();
		
		// Add image URL for each property
		$imageService = new ImageService;
		foreach ($properties as $property) {
			$firstGallery = $property->propertyGallery->first();
			$property->image_url = $firstGallery
				? $imageService->getImageUrl($firstGallery->images)
				: asset('images/properties/p-1.jpg');
		}

		// Property and Project Counts
		// $propertyCount = Property::when($type !== 'admin', fn($q) => $q->where('user_id', $user_id))
		// 	->where('main_type', 'properties')->count();
		$propertyCount = Property::when($type !== 'admin', fn($q) => $q->where('user_id', $user_id))
    	->count();

		$projectCount = Property::when($type !== 'admin', fn($q) => $q->where('user_id', $user_id))
		->count();
		$propertyCount = Property::when($type !== 'admin', fn($q) => $q->where('user_id', $user_id))
   		 ->count();

		// Availability status counts
		// $propertySoldCount = Property::whereHas('availabilityStatus', fn($q) => $q->where('name', 'Sold'))->count();
		// $propertyRentCount = Property::whereHas('availabilityStatus', fn($q) => $q->where('name', 'Rent'))->count();

		// Active User Services
		$userServices = UserService::query()
			->where('user_id', $user_id)->where('status','active')
			->whereHas('service', function ($q) {
				$q->where('name', 'Featured Listing (7 days)');
			})
			->with('service')   
			->count();
		$urgentTag = UserService::query()
			->where('user_id', $user_id)->where('status','active')
			->whereHas('service', function ($q) {
				$q->where('name', 'Urgent Tag');
			})
			->with('service')   
			->count();


		$now = Carbon::now();
		$lastMonth = $now->copy()->subMonth();

		$percentageChange = fn($current, $last) => $last > 0 ? round((($current - $last) / $last) * 100, 2) : 0;

		$currentPropertyCount = Property::whereMonth('created_at', $now->month)
		->whereYear('created_at', $now->year)
		->when($type !== 'admin', fn($query) => $query->where('user_id', $user_id))
		->count();

		$lastPropertyCount = Property::whereMonth('created_at', $lastMonth->month)
		->whereYear('created_at', $lastMonth->year)
		->when($type !== 'admin', fn($query) => $query->where('user_id', $user_id))
		->count();

		$propertyPercentageChange = $percentageChange($currentPropertyCount, $lastPropertyCount);

		// Project stats
		$currentProjectCount = Property::whereMonth('created_at', $now->month)
		->whereYear('created_at', $now->year)
		->when($type !== 'admin', fn($query) => $query->where('user_id', $user_id))
		->count();


		$lastProjectCount = Property::whereMonth('created_at', $lastMonth->month)
		->whereYear('created_at', $lastMonth->year)
		->when($type !== 'admin', fn($query) => $query->where('user_id', $user_id))
		->count();


		$projectsPercentageChange = $percentageChange($currentProjectCount, $lastProjectCount);

		$soldPropertyPercentageChange = 0;
		$rentPropertyPercentageChange = 0;
		$propertySoldCount = 0;
		$propertyRentCount = 0;

		
		return view('property.list', compact(
			'properties', 'projectCount', 'propertyCount', 'sortBy', 'sortOrder', 'userServices', 'urgentTag',
			'propertySoldCount', 'propertyRentCount',
			'propertyPercentageChange', 'projectsPercentageChange',
			'soldPropertyPercentageChange', 'rentPropertyPercentageChange','activeListings'
		));
	}

	public function create()
    {
		 // Only customers can reach this; adjust guard name if different
		$customer = auth('customer')->user();          // will be null for guests
		if (!empty($customer)) {
			

			/* -----------------------------------------------------------
			 | 1.  Pull limits (defaults: 5 total, 1 active)
			 * --------------------------------------------------------- */
			$limits = Setting::whereIn('key', [
				'customer_property_limit',
				'customer_active_property_limit'
			])->pluck('value', 'key');

			$maxTotal  = (int) ($limits['customer_property_limit'] ?? 5);
			$maxActive = (int) ($limits['customer_active_property_limit'] ?? 1);

			/* -----------------------------------------------------------
			 | 2.  Current counts for this customer
			 * --------------------------------------------------------- */
			$totalListings  = Property::where('user_id', $customer->id)->count();

			$activeListings = Property::where('user_id', $customer->id)
									 ->where('publish', 1)
									  ->count();

			/* -----------------------------------------------------------
			 | 3.  Guard clauses
			 * --------------------------------------------------------- */
			if ($totalListings >= $maxTotal) {
				return back()->with('error',"You’ve reached your limit of {$maxTotal} total listings.");
			}

			if ($activeListings >= $maxActive) {
				//return back()->with('error',"You already have {$maxActive} active listing(s).");
			}
		}
		$agent = auth()->user();  // will be null for guests

		if (!empty($agent) && ($agent->type !== 'admin')) {

			/* -----------------------------------------------------------
			 | 1.  Pull limits (defaults: 5 total, 1 active)
			 * --------------------------------------------------------- */
			$limits = Setting::whereIn('key', [
				'agent_property_limit',
				
			])->pluck('value', 'key');

			$maxTotal  = (int) ($limits['agent_property_limit'] ?? 5);

			/* -----------------------------------------------------------
			 | 2.  Current counts for this agent
			 * --------------------------------------------------------- */
			$totalListings = Property::where('user_id', $agent->id)->count();

			$activeListings = Property::where('user_id', $agent->id)
									  ->where('publish', 1)
									  ->count();

			/* -----------------------------------------------------------
			 | 3.  Guard clauses
			 * --------------------------------------------------------- */
			if ($totalListings >= $maxTotal) {
				return back()->with('error', "You’ve reached your limit of {$maxTotal} total listings.");
			}

			
		}
		$countries = Country::where('name','!=','India')->get();
		$additionalFeatures = AdditionalFeature::get();
		$availabilityStatus = AvailabilityStatus::get();
		
		$districts = District::where('name','!=','Mohali')->get();
		
		$propertyTypes = PropertyType::get();
		
		$amenities = Amenity::get();
		$utilities = Utility::get();
		//$projects = Property::where('main_type','projects')->get();
		$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$user_id = $authUser->id;
		
		$user_type = $authUser->type ?? 'customer';
			$videoTourUpload = UserService::query()
			->where('user_id', $user_id)->where('status','active')
			->whereHas('service', function ($q) {
				$q->where('name', 'Video Tour Upload');
			})
			->with('service')   
			->count();
        return view('property.propertyDetails',compact('countries','additionalFeatures','availabilityStatus',
		'districts','propertyTypes',
		'amenities','utilities','videoTourUpload','user_type'));
    }
	public function create2(Request $request)
    {
		$property_id = $request->property_id;
        return view('property.add2',compact('property_id'));
    }
	public function store(StorePropertyRequest $request)
	{	
		echo '<pre>';print_r($request->all());die;
		$validated = $request->validated();
		
		// $propertyType = PropertyType::find($validated['property_type']);
		// $commercialFields = [];
	
		// if ($propertyType->name === 'Commercial') {
		// 	$commercialFields = $request->only([
		// 		'commercial_type_id', 'total_floor_area', 'ceiling_height',
		// 		'partitioning', 'current_use', 'ideal_for', 'power_backup',
		// 		'internet_providers', 'air_conditioning', 'service_charge',
		// 		'monthly_rent', 'deposit_required', 'commercial_lease_term',
		// 		'escalation_clause', 'vat_tax_details', 'fire_safety_compliance'
		// 	]);
		// }
		$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$type = $authUser->type ?? 'customer';
		$slug = Property::generateUniqueSlug($validated['title'], $validated['district'], $validated['country']);
		$data = array_merge([
			'title' => $validated['title'],
			'user_id' => $authUser->id,
			'property_code' => \Str::random(20),
			'district_id' => $validated['district'],
			'country_id' => $validated['country'],
			
			'lease_term' => $request->lease_term,
			'volume_no' => $request->volume_no,
			
			'bedrooms' => (int)$request->bedrooms,
			'location' => $validated['location'],
			//'unit_size' => $request->unit_size,
			'bathrooms' => (int)$request->bathrooms,
			'floor_unit_no' => $validated['floor_unit_no'],
			//'zoning_id' => $validated['zoning'],
			'property_listing_type' => $validated['property_listing_type'],
			'price' => (float)$request->price,
			'availability_status_id' => $request->availability_status,
			'date_listed' => $request->date_listed,
			'expiry_date' => $request->expiry_date,
			'parking_spaces' => $request->parking_spaces,
			'accessibility' => $request->accessibility ? json_encode($request->accessibility) : null,
			//'photos_available' => $request->photos_available,
			//'floor_plan_available' => $request->floor_plan_available,
			'google_map_pin' => $request->google_map_pin,
			'virtual_tour_link' => $request->virtual_tour_link,
			'monthly_price'=> (float)$request->monthly_price,
			'zip_code'=>$request->zip_code,
			'description'=>$request->description,
			'project_id'=>$request->project_id,
			//'year_built'=>$request->year_built,
			'home_type'=>$request->home_type,
			'buyer_agent_fee'=>$request->buyer_agent_fee,
			'sub_property_type_id'=>$request->sub_property_type,
			'slug'=>$slug,
			'main_type'=>$request->main_type === 'projects' ? 'projects' : 'properties',
			'review_status'=>'pending',
			'is_verified'=>false,
			'user_type'=>$type,
			'bed'=>$request->bed,
			'city'=>$request->city,
			'weekday' => $request->weekday,
			'weekendprice' => $request->weekendprice,
		]);
 
          
           
		$property = Property::create($data);

		if($request->has('amenities') && count($request->amenities)>0){
			foreach ($request->amenities as $amenity) {
				PropertyAmenity::create([
					'property_id' => $property->id,
					'amenity_id' => $amenity
				]);
			}
		}
		if($request->has('utilities') && count($request->utilities)>0){
			foreach ($request->utilities as $utility) {
				PropertyUtility::create([
					'property_id' => $property->id,
					'utility_id' => $utility
				]);
			}
		}
		if($request->has('additional_features') && count($request->additional_features)>0){
			foreach ($request->additional_features as $feature) {
				PropertyAdditionalFeature::create([
					'property_id' => $property->id,
					'features_id' => $feature
				]);
			}
		}

		if ($request->hasFile('images')) {
			$imageService = new ImageService;
			foreach ($request->file('images') as $key => $img) {
				
				$imagePath = $imageService->uploadImage($img, 'properties');
				PropertyGallery::create([
					'property_id' => $property->id,
					'images' => $imagePath,
					'featured_image'=> $key == 0 ? $imagePath : null,
				]);
			}
		}
		if ($request->hasFile('upload_floor_plan')) {
			$imageService = new ImageService;
			$pdf = $request->file('upload_floor_plan');
			$pdfPath = $imageService->uploadImage($pdf, 'upload_floor_plan');
			Property::where('id',$property->id)->update(['upload_floor_plan'=>$pdfPath]);
		}
		if ($request->hasFile('ownership_proof')) {
			$imageService = new ImageService;
			$proof = $request->file('ownership_proof');
			$Path = $imageService->uploadImage($proof, 'ownership_proof');
			Property::where('id',$property->id)->update(['ownership_proof'=>$Path]);
		}
		return response()->json(['status' =>'success', 'message' =>'Property store successfully','property_id'=>$property->id]);
	}
	public function store2(StoreProjectRequest $request)
	{
		
		$property = Property::where('id',$request->property_id)->first();
		$property->project_size = @$request->project_size;
		$property->launch_date = @$request->launch_date;
		$property->price_range = @$request->price_range;
		$property->possession_status = $request->possession_status;
		$property->configurations = $request->configurations;
        $property->save();  
		$imageService = new ImageService;
		if($request->has('floor_plan') && count($request->floor_plan)>0){
			foreach ($request->floor_plan as $plan) {
				if(!empty($plan['name']) || (!empty($plan['price']))){
				 if (isset($plan['file']) && is_file($plan['file'])) {
				$file_name = $imageService->uploadImage($plan['file'], 'properties');
				PropertyFloorPlan::create([
					'property_id' => $property->id,
					'name' => $plan['name'],
					'price' => $plan['price'],
					'file' => $file_name,
				]);
				}}
			}
		}
		if($request->has('location') && count($request->location)>0){
			foreach ($request->location as $locat) {
				if(!empty($locat['name']) || (!empty($locat['type']))||(!empty($locat['distance']))){
				PropertyLocationService::create([
					'property_id' => $property->id,
					'name' => $locat['name'],
					'type' => $locat['type'],
					'distance' => $locat['distance'],
				]);
				}
			}
		}
		if($request->has('faq') && count($request->faq)>0){
			foreach ($request->faq as $faq) {
				if(!empty($faq['question']) || (!empty($faq['answer']))){
				PropertyFaq::create([
					'property_id' => $property->id,
					'question' => $locat['question'],
					'answer' => $locat['answer'],
					
				]);
				}
			}
		}
		
		if ($request->hasFile('broucher_images')) {
			$imageService = new ImageService;
			foreach ($request->file('broucher_images') as $key => $img) {
				
				$imagePath = $imageService->uploadImage($img, 'properties');
				PropertyBrochure::create([
					'property_id' => $property->id,
					'image' => $imagePath,
					
				]);
			}
		}
		if ($request->hasFile('broucher_pdf')) {
			$imageService = new ImageService;
			$pdf = $request->file('broucher_pdf');
			$pdfPath = $imageService->uploadImage($pdf, 'broucher_pdf');
			Property::where('id',$property->id)->update(['broucher_pdf'=>$pdfPath]);
		}

		return response()->json(['status' =>'success', 'message' =>'Property store successfully','property_id'=>$property->id]);
	}
	public function edit($id)
    {	
			
		$property = Property::where('id',$id)->first();
		//echo '<pre>';print_r($property);die;
		$countries = Country::where('name','!=','India')->get();
		$additionalFeatures = AdditionalFeature::get();
		$availabilityStatus = AvailabilityStatus::get();
	//	$commercialTypes = CommercialType::get();
		$districts = District::where('name','!=','Mohali')->get();
		//$ownershipTypes = OwnershipType::get();
		//$propertyListingTypes = PropertyListingType::get();
		$propertyTypes = PropertyType::get();
		//$subPropertyTypes = SubPropertyType::get();
		//$zonings = Zoning::get();
		$amenities = Amenity::get();
		$utilities = Utility::get();
		
		$propertyAmenity = PropertyAmenity::where('property_id',$property->id)->pluck('amenity_id')->toArray();
		$propertyUtility = PropertyUtility::where('property_id',$property->id)->pluck('utility_id')->toArray();
		$propertyAdditionalFeature = propertyAdditionalFeature::where('property_id',$property->id)->pluck('features_id')->toArray();
		$propertyGallery = PropertyGallery::where('property_id',$property->id)->get();
		$imageService = new ImageService;
		
		foreach ($propertyGallery as $gallery) {
			
			$gallery->image_url = $gallery->images ? $imageService->getImageUrl($gallery->images) : asset('images/properties/p-1.jpg');
		}
		//$projects = Property::where('main_type','projects')->get();
		$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$user_id = $authUser->id;
		$user_type = $authUser->type ?? 'customer';
		$videoTourUpload = UserService::query()
			->where('user_id', $user_id)->where('status','active')
			->whereHas('service', function ($q) {
				$q->where('name', 'Video Tour Upload');
			})
			->with('service')   
			->count();
        return view('property.propertyDetails',compact('countries','additionalFeatures','availabilityStatus',
		'districts','propertyTypes',
		'amenities','property','propertyAmenity','propertyUtility','propertyAdditionalFeature','propertyGallery',
		'videoTourUpload','user_type'));
    }
	public function edit2(Request $request)
    {	$imageService = new ImageService;
		$property = Property::where('id',$request->property_id)->with('floorPlans','locationServices','brochures')->first();
		//echo"<pre>";print_r($property->toarray());die;
		if(count($property->brochures)>0){
			foreach ($property->brochures as $brochure) {
				$brochure->image_url = $brochure->image ? $imageService->getImageUrl($brochure->image) : '';
			}
		}
		if(count($property->floorPlans)>0){
			foreach ($property->floorPlans as $plan) {
				$plan->file_url = $plan->file ? $imageService->getImageUrl($plan->file) : '';
			}
		}
		//echo"<pre>";print_r($property->toarray());die;
        return view('property.edit2',compact('property'));
    }
	
	
		
	
    public function show($id)
    {
		
		$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$user_id = $authUser->id;
		$type = $authUser->type ?? 'customer';
		
		$propertiesQuery = Property::where('id',$id)->with('propertyType', 'propertyGallery','propertyAmenity.amenity')->latest();
		
		if ($type !== 'admin') {
			$propertiesQuery->where('user_id', $user_id);
		}

		$property = $propertiesQuery->first();
		//echo"<pre>";print_r($property->toarray());die;
		$imageService = new ImageService;
		$firstGallery = $property->propertyGallery->first(); 
		if ($firstGallery) {
			$property->image_url = $imageService->getImageUrl($firstGallery->images);
		} else {
			$property->image_url = 'images/properties/p-1.jpg';
		}//echo $property->propertyAmenity->amenity->name;
		//echo"<pre>";print_r($property->toarray());die;
        return view('property.details',compact('property'));
    }

  
    public function update(StorePropertyRequest $request, $id)
	{
		//echo '<pre>';print_r($request->all());die;
		$validated = $request->validated();

		$property = Property::findOrFail($id);

		// $propertyType = PropertyType::find($validated['property_type']);
		// $commercialFields = [];

		// if ($propertyType->name === 'Commercial') {
		// 	$commercialFields = $request->only([
		// 		'commercial_type_id', 'total_floor_area', 'ceiling_height',
		// 		'partitioning', 'current_use', 'ideal_for', 'power_backup',
		// 		'internet_providers', 'air_conditioning', 'service_charge',
		// 		'monthly_rent', 'deposit_required', 'commercial_lease_term',
		// 		'escalation_clause', 'vat_tax_details', 'fire_safety_compliance'
		// 	]);
		// }
		$slug = $property->slug; // default to existing slug

		if ($property->title !== $validated['title'] || $property->district_id !== $validated['district'] || $property->country_id !== $validated['country']) 
		{
			// Generate a new slug if any of the key fields changed
			$slug = Property::generateUniqueSlug($validated['title'], $validated['district'], $validated['country'],$id);
		}
		
		$data = array_merge([
			'title' => $validated['title'],
			'district_id' => $validated['district'],
			'country_id' => $validated['country'],
			//'plot_no' => $validated['plot_no'],
			//'block_no' => $validated['block_no'],
			//'ownership_type_id' => $validated['ownership_type'],
			'lease_term' => $request->lease_term,
			//'volume_no' => $request->volume_no,
			//'foil_number' => $request->foil_number,
			//'title_number' => $request->title_number,
			//'area' => $request->area,
			//'property_type_id' => $validated['property_type'],
			'bedrooms' => (int)$request->bedrooms,
			'location' => $validated['location'],
			//'unit_size' => $request->unit_size,
			'bathrooms' => (int)$request->bathrooms,
			'floor_unit_no' => $validated['floor_unit_no'],
			//'zoning_id' => $validated['zoning'],
			'property_listing_type' => $validated['property_listing_type'],
			'price' => (float)$request->price,
			'availability_status_id' => $request->availability_status,
			'date_listed' => $request->date_listed,
			'expiry_date' => $request->expiry_date,
			'parking_spaces' => $request->parking_spaces,
			'accessibility' => json_encode($request->accessibility),
			//'photos_available' => $request->photos_available,
			//'floor_plan_available' => $request->floor_plan_available,
			'google_map_pin' => $request->google_map_pin,
			//'virtual_tour_link' => $request->virtual_tour_link,
			'monthly_price'=>(float)$request->monthly_price,
			'zip_code'=>$request->zip_code,
			'description'=>$request->description,
			'project_size'=>@$request->project_size,
			'launch_date'=>@$request->launch_date,
			'project_id'=>$request->project_id,
			//'year_built'=>$request->year_built,
			'home_type'=>$request->home_type,
			'buyer_agent_fee'=>$request->buyer_agent_fee,
			'sub_property_type_id'=>$request->sub_property_type,
			'slug'=>$slug,
			'bed'=>$request->bed,
			'city'=>$request->city,
			'weekday'=>$request->weekday,
			'weekendprice'=>$request->weekendprice,
			
			
		]);

        
		$property->update($data);
		$amenities = $request->input('amenities', []);

		// Remove all if none selected (e.g. on edit)
		if (empty($amenities)) {
			PropertyAmenity::where('property_id', $property->id)->delete();
		} else {
			// Delete removed amenities
			PropertyAmenity::where('property_id', $property->id)
				->whereNotIn('amenity_id', $amenities)
				->delete();

			// Add new or keep existing amenities
			foreach ($amenities as $amenityId) {
				PropertyAmenity::firstOrCreate([
					'property_id' => $property->id,
					'amenity_id' => $amenityId,
				]);
			}
		}

		$utilities = $request->input('utilities', []);
		if (empty($utilities)) {
			PropertyUtility::where('property_id', $property->id)->delete();
		} else {
			PropertyUtility::where('property_id',$property->id)->whereNotIn('utility_id',$request->utilities)->delete();
			foreach ($utilities as $utility) {
				PropertyUtility::firstOrCreate([
					'property_id' => $property->id,
					'utility_id' => $utility
				]);
			}
		}
		
		$additional_features = $request->input('additional_features', []);
		if (empty($additional_features)) {
			PropertyAdditionalFeature::where('property_id', $property->id)->delete();
		} else {
			PropertyAdditionalFeature::where('property_id',$property->id)->whereNotIn('features_id',$request->additional_features)->delete();
			foreach ($additional_features as $feature) {
				PropertyAdditionalFeature::firstOrCreate([
					'property_id' => $property->id,
					'features_id' => $feature
				]);
			}
		}
		
		
		if ($request->hasFile('images')) {
			$imageService = new ImageService;
			foreach ($request->file('images') as $key=>$img) {
				$imagePath = $imageService->uploadImage($img, 'properties');
				
				 PropertyGallery::create([
					'property_id' => $property->id,
					'images' => $imagePath,
					'featured_image'=> $key == 0 ? $imagePath : null,
				]);
			}
		}
		if ($request->hasFile('upload_floor_plan')) {
			$imageService = new ImageService;
			$pdf = $request->file('upload_floor_plan');
			$pdfPath = $imageService->uploadImage($pdf, 'upload_floor_plan');
			Property::where('id',$property->id)->update(['upload_floor_plan'=>$pdfPath]);
		}
		if ($request->hasFile('ownership_proof')) {
			$imageService = new ImageService;
			$proof = $request->file('ownership_proof');
			$Path = $imageService->uploadImage($proof, 'ownership_proof');
			Property::where('id',$property->id)->update(['ownership_proof'=>$Path]);
		}
		return response()->json(['status' =>'success', 'message' =>'property update successfully','property_id'=>$property->id]);
	}
	public function update2(StoreProjectRequest $request)
	{
		
		$property = Property::findOrFail($request->property_id);

		// Update property fields
		$property->project_size = $request->project_size;
		$property->launch_date = $request->launch_date;
		$property->price_range = $request->price_range;
		$property->possession_status = $request->possession_status;
		$property->configurations = $request->configurations;
		
		$property->save();

		$imageService = new ImageService;

		// --- Handle Floor Plans ---
		if ($request->has('floor_plan')&& count($request->floor_plan)>0) {
			
			foreach ($request->floor_plan as $plan) {
				if(!empty($plan['name']) || (!empty($plan['price']))){
				 if (isset($plan['file']) && is_file($plan['file'])) {
					$fileName = $imageService->uploadImage($plan['file'], 'properties');
				} else {
					$fileName = $plan['file'] ?? ''; // Use existing file name if not uploading a new one
				}
				if (!empty($plan['id'])) {
					// Update existing
					$floorPlan = PropertyFloorPlan::find($plan['id']);
					if ($floorPlan) {
						$floorPlan->update([
							'name'  => $plan['name'],
							'price' => $plan['price'],
							'file'  => $fileName,
						]);
						
					}
				} else {
					// Create new
					$newPlan = PropertyFloorPlan::create([
						'property_id' => $property->id,
						'name'        => $plan['name'],
						'price'       => $plan['price'],
						'file'        => $fileName,
					]);
					
				}
				}
			}

		}

		// --- Handle Location Services ---
		if ($request->has('location') && count($request->location)>0) {
			
			foreach ($request->location as $locat) {
				if(!empty($locat['name']) || (!empty($locat['type']))||(!empty($locat['distance']))){
				if (!empty($locat['id'])) {
					$location = PropertyLocationService::find($locat['id']);
					if ($location) {
						$location->update([
							'name'     => $locat['name'],
							'type'     => $locat['type'],
							'distance' => $locat['distance'],
						]);
						
					}
				} else {
					$newLoc = PropertyLocationService::create([
						'property_id' => $property->id,
						'name'        => $locat['name'],
						'type'        => $locat['type'],
						'distance'    => $locat['distance'],
					]);
					
				}
				}
			}

			
		}
		if ($request->has('faq') && count($request->faq)>0) {
			
			foreach ($request->faq as $faq) {
				if(!empty($faq['question']) || (!empty($faq['answer']))){
				if (!empty($faq['id'])) {
					$faq = PropertyFaq::find($faq['id']);
					if ($faq) {
						$faq->update([
							'question'     => $faq['question'],
							'answer'     => $faq['answer'],
							
						]);
						
					}
				} else {
					PropertyFaq::create([
						'property_id' => $property->id,
						'question'        => $faq['question'],
						'answer'        => $faq['answer'],
					
					]);
					
				}
				}
			}

			
		}


		// --- Handle Brochures (always re-upload if new) ---
		if ($request->hasFile('broucher_images')) {
			foreach ($request->file('broucher_images') as $img) {
				$imagePath = $imageService->uploadImage($img, 'properties');
				PropertyBrochure::create([
					'property_id' => $property->id,
					'image'       => $imagePath,
				]);
			}
		}
		if ($request->hasFile('broucher_pdf')) {
			
			$imageService = new ImageService;
			$pdf = $request->file('broucher_pdf');
			$pdfPath = $imageService->uploadImage($pdf, 'broucher_pdf');
			Property::where('id',$property->id)->update(['broucher_pdf'=>$pdfPath]);
			
			
		}
		return response()->json([
			'status'      => 'success',
			'message'     => 'Property updated successfully',
			'property_id' => $property->id,
		]);
	}

    public function destroy($id)
    {
		
        $property = Property::where('id',$id)->first();
	
		$galleries = PropertyGallery::where('property_id',$id)->get();
		$imageService = new ImageService;
		foreach($galleries as $gallery){
			if ($gallery->images) {
				
				$imageService->deleteImage($gallery->images);
			}
			$gallery->delete();
		}
			  // Delete amenities
		PropertyAmenity::where('property_id', $id)->delete();

		// Delete utilities
		PropertyUtility::where('property_id', $id)->delete();

		// Delete additional features
		PropertyAdditionalFeature::where('property_id', $id)->delete();

		// Delete floor plans with files
		// $floorPlans = PropertyFloorPlan::where('property_id', $id)->get();
		// foreach ($floorPlans as $plan) {
		// 	if ($plan->file) {
		// 		$imageService->deleteImage($plan->file);
		// 	}
		// 	$plan->delete();
		// }

		// PropertyLocationService::where('property_id', $id)->delete();

		// // Delete brochures with images
		// $brochures = PropertyBrochure::where('property_id', $id)->get();
		// foreach ($brochures as $brochure) {
		// 	if ($brochure->image) {
		// 		$imageService->deleteImage($brochure->image);
		// 	}
		// 	$brochure->delete();
		// }

		// Finally, delete the property
		$property->delete();

		return response()->json([
			'status'  => 'success',
			'message' => 'Property and related data deleted successfully!'
		]);
		
    }
	
	public function deleteGalleryImage(Request $request)
	{
		$gallery = PropertyGallery::where('id',$request->id)->first();
		
		if ($gallery->images) {
				$imageService = new ImageService;
				$imageService->deleteImage($gallery->images);
			}
		$gallery->delete();
		return response()->json(['status' =>'success','message' => 'Image deleted successfully']);
	}
	 public function propertyGrid()
    {
		$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$user_id = $authUser->id;
		$type = $authUser->type ?? 'customer';
		$propertyCount = Property::count();
		$propertiesQuery = Property::with('propertyType', 'propertyGallery')->latest();

		if ($type !== 'admin') {
			$propertiesQuery->where('user_id', $user_id);
			$propertyCount = Property::where('user_id', $user_id)->count();
		}

		$properties = $propertiesQuery->paginate(9);
		$imageService = new ImageService;
		foreach ($properties as $property) {
			$firstGallery = $property->propertyGallery->first(); 
			if ($firstGallery) {
				$property->image_url = $imageService->getImageUrl($firstGallery->images);
			} else {
				$property->image_url = asset('images/properties/p-1.jpg');
			}
		}
		
		$districts = District::with('country')->get()->groupBy('country_id')->toarray();
		$propertyTypes = PropertyType::get();
		$amenities = Amenity::get();
        return view('property.grid',compact('properties','propertyCount','districts','propertyTypes','amenities'));
    }
	public function filter(Request $request)
	{
		
		$query = Property::with('propertyType', 'propertyListingType', 'propertyGallery','propertyAmenity');
		
		if ($request->has('amenities') && is_array($request->amenities)) {
			$query->whereHas('propertyAmenity', function ($q) use ($request) {
				$q->whereIn('amenity_id', $request->amenities);
			});
		}

		// Filter by location
		if ($request->filled('location')) {
			$query->where('district_id', $request->location);
		}

		if ($request->filled('title')) {
			$query->where('title', 'like', '%' . $request->title . '%');
		}

		// Filter by number of bedrooms
		if ($request->has('bedrooms') && is_array($request->bedrooms)) {
			$query->whereIn('bedrooms', $request->bedrooms);
		}

		// Filter by property types
		if ($request->has('property_type') && is_array($request->property_type)) {
			$query->whereIn('property_type_id', $request->property_type);
		}

		// Filter by price range
		if ($request->filled('min_price') && $request->filled('max_price')) {
			 
			$minPrice = preg_replace("/[^0-9]/", "", $request->min_price);
			$maxPrice = preg_replace('/[^0-9]/', '', $request->max_price);
			
			$priceColumn = 'price'; // default
			// Debug (remove this in production)
			// echo "<pre>"; print_r($propertyListingType); die;

			if ((float)($minPrice) && (float)($maxPrice)) {
				
				//$query->whereBetween($priceColumn, [$minPrice, $maxPrice]);
			}
		}

		$properties = $query->get();
		//echo"<pre>";print_r($properties->toarray());die;
		$imageService = new ImageService;
		foreach ($properties as $property) {
			$firstGallery = $property->propertyGallery->first(); 
			if ($firstGallery) {
				$property->image_url = $imageService->getImageUrl($firstGallery->images);
			} else {
				$property->image_url = asset('images/properties/p-1.jpg');
			}
		}
		
		return response()->json([
			'html' => view('property.partials.grid', compact('properties'))->render()
		]);
	}
	public function propertyReview(Request $request)
	{
		$id = $request->property_id;
		$property = Property::where('id',$id)->first();
		$property->review_status = $request->review_status;
		$property->is_verified = $request->review_status === 'approved' ? true : false;
		$property->approved_at = $request->review_status === 'approved' ? date('Y-m-d H:i:s') : null;
		$property->date_listed = $request->review_status === 'approved' ? date('Y-m-d') : null;
		$property->save();
		return response()->json(['status' =>'success', 'message' =>'Property review status updated successfully']);
	}
	public function deletePropertyBrochure(Request $request)
	{
		$brochure = PropertyBrochure::where('id',$request->id)->first();
		
		if ($brochure->image) {
				$imageService = new ImageService;
				$imageService->deleteImage($brochure->image);
			}
		$brochure->delete();
		return response()->json(['status' =>'success','message' => 'Property Brochure deleted successfully']);
	}
	public function deletePropertyFloorPlan(Request $request)
	{
		$plan = PropertyFloorPlan::where('id',$request->id)->first();
		
		if ($plan->file) {
				$imageService = new ImageService;
				$imageService->deleteImage($plan->file);
			}
		$plan->delete();
		return response()->json(['status' =>'success','message' => 'Property Floor Plan deleted successfully']);
	}
	public function deletePropertyLocationService(Request $request)
	{
		$location = PropertyLocationService::where('id',$request->id)->first();
		$location->delete();
		return response()->json(['status' =>'success','message' => 'Property Location Service deleted successfully']);
	}
	public function deletePropertyFaq(Request $request)
	{
		$faq = PropertyFaq::where('id',$request->id)->first();
		$faq->delete();
		return response()->json(['status' =>'success','message' => 'Property Faq deleted successfully']);
	}
	public function propertyFeaturedListing(Request $request)
	{
		$property = Property::findOrFail($request->id);
		$userId   = $property->user_id;          // or auth()->id()

		// 1. fetch the active service row
		$fs = UserService::activeFeaturedService($userId);

		if (!$fs) {
			return response()->json([
				'status'  => 'error',
				'message' => 'You have no active “Featured Listing” service. Please purchase or renew.'
			], 422);
		}

		$limit = (int) $fs->no_of_property;       // allowed featured listings
		
		$makeFeatured = $request->value == 1;     // 1 = feature, 0 = unfeature

		// 2. how many are already featured (excluding this property)
		$alreadyFeatured = Property::where('user_id', $userId)
			->where('is_featured', 1)
			->where('id', '!=', $property->id)
			->count();
			
		if ($makeFeatured && $alreadyFeatured >= $limit) {
			return response()->json([
				'status'  => 'error',
				'message' => "Limit reached: you can only feature {$limit} properties at a time."
			], 422);
		}

		// 3. apply the change
		$property->is_featured   = $makeFeatured ? 1 : 0;
		$property->save();

		return response()->json([
			'status'  => 'success',
			'message' => $makeFeatured
				? 'Property featured successfully!'
				: 'Property un‑featured successfully!',
		]);
	}
	public function propertyUrgentTag(Request $request)
    {
        $property = Property::findOrFail($request->id);
        $userId   = $property->user_id;             // or auth()->id()

        /*------------------------------------------------------------
        | 1. Fetch the active “Urgent Tag” service row for this user
        ------------------------------------------------------------*/
        $urgentService = UserService::query()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->whereHas('service', fn ($q) =>
                $q->where('name', 'Urgent Tag')
            )
            ->first();

        if (!$urgentService) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You have no active “Urgent Tag” service. Please purchase or renew.',
            ], 422);
        }

        /*------------------------------------------------------------
        | 2. Check usage limit
        ------------------------------------------------------------*/
        $limit        = (int) $urgentService->no_of_property;      // allowed urgent listings
        $makeUrgent   = $request->value == 1;                      // 1 = mark urgent, 0 = remove
        $currentCount = Property::where('user_id', $userId)
            ->where('is_urgent', 1)
            ->when($makeUrgent, fn ($q) =>                        // ignore self only if making urgent
                $q->where('id', '!=', $property->id)
            )
            ->count();

        if ($makeUrgent && $currentCount >= $limit) {
            return response()->json([
                'status'  => 'error',
                'message' => "Limit reached: you can only tag {$limit} properties as urgent.",
            ], 422);
        }

        /*------------------------------------------------------------
        | 3. Apply the change
        ------------------------------------------------------------*/
        $property->is_urgent   = $makeUrgent ? 1 : 0;
       
        $property->save();

        return response()->json([
            'status'  => 'success',
            'message' => $makeUrgent
                ? 'Property marked as urgent successfully!'
                : 'Urgent tag removed successfully!',
        ]);
    }
	public function getSubPropertyTypes(Request $request)
	{
		$subPropertyTypes = SubPropertyType::where('property_type_id', $request->id)->get();

		if ($subPropertyTypes->isEmpty()) {
			// Nothing found → front‑end will just leave the placeholder empty
			return response()->json(['status' => 'empty']);
		}

		// Build a small HTML chunk (you could also use a Blade partial)
		
		$html = '    <label for="sub_property_type" class="form-label">Sub Property Type</label>';
		$html .= '    <select id="sub_property_type" name="sub_property_type" class="form-control">';
		$html .= '        <option value="">Choose a Sub Property Type</option>';

		foreach ($subPropertyTypes as $type) {
			 $selected = $type->id == $request->sub_property_type_id ? 'selected' : '';
			$html .= '<option value="'.$type->id.'" '.$selected.'>'.$type->name.'</option>';
		}

		$html .= '    </select>';
		$html .= '    <div class="invalid-feedback"></div>';
		

		return response()->json([
			'status' => 'success',
			'data'   => $html,
		]);
	}
	public function requestActiveProperty(Request $request){
		$customer = auth('customer')->user();       
		if (!empty($customer)) {
			$limits = Setting::whereIn('key', [
				'customer_active_property_limit'
			])->pluck('value', 'key');
			$maxActive = (int) ($limits['customer_active_property_limit'] ?? 1);
			$activeListings = Property::where('user_id', $customer->id)
									  ->where('review_status', 'approved')
									  ->count();
			if ($activeListings >= $maxActive) {
				return response()->json(['status' =>'error', 'message' =>"You already have {$maxActive} active listing(s)."],422);
				
			}
		}
		$id = $request->id;
		$property = Property::where('id',$id)->first();
		$property->review_status = 'requested';
		$property->save();
		return response()->json(['status' =>'success', 'message' =>'Property review status updated successfully']);
	}





    public function storeproperty(StorePropertyRequest $request)
    {	
		//echo '<pre>';print_r($request->all());die;
		$validated = $request->validated();
	
		$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		//$type = $authUser->type ?? 'customer';
		//$slug = Property::generateUniqueSlug($validated['title'], $validated['district'], $validated['country']);
		$data = array_merge([
			'title' => $request->title,
			'user_id' => $authUser->id,
			'property_code' => \Str::random(20),
			'district_id' => $validated['district'],
			'country_id' => $validated['country'],
			
			'lease_term' => $request->lease_term,
			'bedrooms' => (int)$request->bedrooms,
			//'unit_size' => $request->unit_size,
			'bathrooms' => (int)$request->bathrooms,
			'floor_unit_no' => $request->floor_unit_no,
			//'zoning_id' => $validated['zoning'],
			'property_listing_type' => $request->property_listing_type,
			//'price' => (float)$request->price,
			'availability_status_id' => $request->availability_status,
			'parking_spaces' => $request->parking_spaces,
			//'accessibility' => $request->accessibility ? json_encode($request->accessibility) : null,
			//'photos_available' => $request->photos_available,
			//'floor_plan_available' => $request->floor_plan_available,
			'google_map_pin' => $request->google_map_pin,
			
			'zip_code'=>$request->zip_code,
			'description'=>$request->description,
			
			//'year_built'=>$request->year_built,
			
			'bed'=>$request->bed,
			'city'=>$request->city,
			'weekday' => $request->weekday,
			'weekendprice' => $request->weekendprice,
		]);   
           
		$property = Property::create($data);
        return response()->json([
        'status' => 'success',
        'property_id' => $property->id,
        'redirect_url' => route('property.step2', ['property_id' => $property->id])
    ]);
    }


	public function step2(Request $request){	
	$propertyId = $request->query('property_id'); 
    $property = Property::find($propertyId);

    if (!$property) {
        return redirect()->back()->with('error', 'Property not found');
    }

    $amenities = Amenity::all(); 
    $utilities = Utility::all();
    $additionalFeatures = AdditionalFeature::all();

    return view('property.propertyFeatures', compact(
        'property', 'amenities', 'utilities', 'additionalFeatures'
    ));
}


public function step3(Request $request)
{
    $property = Property::find($request->query('property_id'));

    if(!$property){
        return redirect()->route('property.step2')->with('error', 'Property not found');
    }

    return view('property.pricing', compact('property'));
}



public function propertyFeature(Request $request)
{
   
    $property = Property::find($request->property_id);

    if (!$property) {
        return response()->json([
            'status' => 'error',
            'message' => 'Property not found'
        ], 404);
    }

    $property->parking_spaces = $request->parking_spaces;
	$property->accessibility = $request->accessibility ? json_encode($request->accessibility) : null;
    $property->save();
	
	if ($request->has('amenities') && count($request->amenities) > 0) {

       foreach ($request->amenities as $amenity) {
            PropertyAmenity::create([
                'property_id' => $property->id,
                'amenity_id' => $amenity,
            ]);
        }
    }
	if ($request->has('utilities') && count($request->utilities) > 0) {
     

        foreach ($request->utilities as $utility) {
            PropertyUtility::create([
                'property_id' => $property->id,
                'utility_id' => $utility,
            ]);
        }
    }

	if ($request->has('additional_features') && count($request->additional_features) > 0) {
      
	 foreach ($request->additional_features as $feature) {
            PropertyAdditionalFeature::create([
                'property_id' => $property->id,
                'features_id' => $feature,
            ]);
        }
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Property features saved successfully',
        'property_id' => $property->id
    ]);
}



public function step4(Request $request)
{
   
    $propertyId = $request->query('property_id');
	$property = null;
    if ($propertyId) {
        $property = Property::find($propertyId);
    }

    
    return view('property.gallary', compact('property'));
}


	public function propertyPricing(Request $request)
	{
    if(!$request->property_id){
        return response()->json([
            'status' => 'error',
            'message' => 'Property ID missing'
        ]);
    }

    $property = Property::find($request->property_id);
    $property->weekday = $request->weekday;
	$property->weekendprice = $request->weekendprice;
 
    $property->save();

    return response()->json([
        'status' => 'success',
        'property_id' => $property->id
    ]);
}
    

public function saveGallery(Request $request)
{

    $request->validate([
        'property_id' => 'required|exists:properties,id',
        'images.*' => 'required|image|mimes:jpg,png,jpeg,gif|max:5120', 
    ]);

    $property = Property::find($request->property_id);
    $imageService = new ImageService;

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $key => $img) {
            $imagePath = $imageService->uploadImage($img, 'properties');
            PropertyGallery::create([
                'property_id' => $property->id,
                'images' => $imagePath,
                'featured_image' => $key == 0 ? $imagePath : null,
            ]);
        }
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Images uploaded successfully',
    ]);
}

public function filtermodelProperty(Request $request)
{
	//dd($request->all());
    $query = Property::with([
        'propertyType',
        'propertyGallery',
        'propertyAmenity',
        'user'
    ])->latest();

	
	if ($request->filled('search')) {
   	 $query->where('title', 'like', '%' . $request->search . '%');
	}	
	if ($request->filled('request_type')) {
		$query->whereHas('bookings', function ($q) use ($request) {
			$q->whereIn('request_type', $request->request_type);
		});
	}


	if ($request->filled('min_price') && $request->filled('max_price')) {
		$query->where(function ($q) use ($request) {
			$q->whereBetween('weekdayprice', [
				$request->min_price,
				$request->max_price
			])
			->orWhereBetween('weekendprice', [
				$request->min_price,
				$request->max_price
			]);
		});
	}

	if ($request->filled('property_place')) {
		$query->whereHas('propertyListingType', function ($q) use ($request) {
			$q->whereIn('id', $request->property_place);
		}); 
	}

    if ($request->filled('selfCheckIn')) {
        $query->where('self_check_in', $request->selfCheckIn);
    }

    if ($request->filled('allowPets')) {
        $query->where('allow_pets', $request->allowPets);
    }

    if ($request->filled('swimmingPool')) {
        $query->where('swimming_pool', $request->swimmingPool);
    }


    if ($request->filled('cancel_policy')) {
        $query->whereIn('cancel_policy', $request->cancel_policy);
    }


	if ($request->filled('amenities')) {
		$query->whereHas('propertyAmenity', function ($q) use ($request) {
			$q->whereIn('amenity_id', $request->amenities);
		});
	}

	if ($request->filled('property_type')) {
		$query->whereHas('propertyType', function ($q) use ($request) {
			$q->whereIn('id', $request->property_type);
		});
	}
	if ($request->filled('self_check_in')) {
    $query->where('self_check_in', (int) $request->self_check_in);
	}


	if ($request->filled('allow_pets')) {
		$query->where('allow_pets', (int) $request->allow_pets);
	}


	if ($request->filled('swimming_pool')) {
		$query->where('swimming_pool', (int) $request->swimming_pool);
	}

	if ($request->filled('bedrooms')) {
		$query->where('bedrooms', (int) $request->bedrooms);
	}
	if ($request->filled('bathrooms')) {
		$query->where('bathrooms', (int) $request->bathrooms);
	}
	if ($request->filled('beds')) {
		$query->where('beds', (int) $request->beds);
	}
	$mapQuery = clone $query;

// 2️⃣ Build map data (FULL dataset – no pagination)
$mapData = $mapQuery
    ->whereNotNull('latitude')
    ->whereNotNull('longitude')
    ->get()
    ->map(function ($p) {
        return [
            'id'    => $p->id,
            'title' => $p->title,
            'lat'   => (float) $p->latitude,
            'lng'   => (float) $p->longitude,
           'weekday_price' => (float) $p->weekdayprice,
        ];
    })
    ->values();
	//dd($mapData);
	
	//$properties = $query->paginate(6)->appends($request->all());
	$properties = $query->paginate(6)->withQueryString();
	$properties->getCollection()->transform(function ($property) {

		if (
			$property->propertyGallery &&
			$property->propertyGallery->count() > 0 &&
			!empty($property->propertyGallery[0]->images)
		) {

			$property->image_url = asset('storage/' . $property->propertyGallery[0]->images);
		} else {
			$property->image_url = asset('images/p-1.jpg');
		}

		return $property;
	});


	return response()->json([
		'status' => true,
		'data' => $properties->items(),
		'mapData' => $mapData,
		'pagination' => [
			'current_page' => $properties->currentPage(),
			'last_page' => $properties->lastPage(),
			'total' => $properties->total(),
		],
		
	]);
}






public function filterProperty(Request $request)
{
    $imageService = new ImageService;
    $checkin = $request->input('checkin');
    $checkout = $request->input('checkout');
	$minPrice = $request->input('min_price');
    $maxPrice = $request->input('max_price');
	
    $query = Property::with(['propertyType', 'propertyGallery', 'propertyAmenity','user'])
        ->latest();


    if ($checkin && $checkout) {
		$query->whereDoesntHave('bookings', function ($q) use ($checkin, $checkout) {
			$q->where(function ($query) use ($checkin, $checkout) {
				$query->whereBetween('checkin_date', [$checkin, $checkout])
					->orWhereBetween('checkout_date', [$checkin, $checkout])
					->orWhere(function ($query) use ($checkin, $checkout) {
						$query->where('checkin_date', '<=', $checkin)
								->where('checkout_date', '>=', $checkout);
					});
			});
		});
	}
	if (!empty($minPrice) && !empty($maxPrice)) {
    $query->where(function ($q) use ($minPrice, $maxPrice) {
        $q->whereBetween('weekdayprice', [$minPrice, $maxPrice]);
        //   ->orWhereBetween('weekendprice', [$minPrice, $maxPrice]);
    });
	}

	if ($request->filled('amenities') && is_array($request->amenities)) {
    $amenities = $request->amenities;

    foreach ($amenities as $amenityId) {
        $query->whereHas('propertyAmenity', function ($q) use ($amenityId) {
            $q->where('amenity_id', $amenityId);
        });
    }
	}
	
	if ($request->has('propertyType') && !empty($request->propertyType)) {
    	$query->whereIn('property_type_id', $request->propertyType);
	}


	if ($request->filled('additionalfeature') && is_array($request->additionalfeature)) {
		$features = $request->additionalfeature;

		$query->whereHas('additionalFeatures', function ($q) use ($features) {
			$q->whereIn('features_id', $features);
		});
	}

// $bedrooms = $request->input('bedrooms');
// $beds = $request->input('beds');
// $bathrooms = $request->input('bathrooms');

// if (!is_null($bedrooms) && is_numeric($bedrooms) && (int)$bedrooms > 0) {
//     $query->where('bedrooms', '>=', (int)$bedrooms);
// }

// if (!is_null($beds) && is_numeric($beds) && (int)$beds > 0) {
//     $query->where('beds', '>=', (int)$beds);
// }

// if (!is_null($bathrooms) && is_numeric($bathrooms) && (int)$bathrooms > 0) {
//     $query->where('bathrooms', '>=', (int)$bathrooms);
// }


	
	$amenities = Amenity::get();
	$propertyType = PropertyType::get();
	$additionalfeature = AdditionalFeature::get();
    $properties = $query->paginate(6);
	
	    if ($request->ajax()) {
        $html = '';

        foreach ($properties as $property) {
            $coverImage = !empty($property->propertyGallery[0]->images)
                ? $imageService->getImageUrl($property->propertyGallery[0]->images)
                : asset('images/p-1.jpg');

            $html .= '
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="detailsImgWrap">
                    <div class="img" style="width:100%; height:240px; overflow:hidden; border-radius:10px; position:relative;">
                        <img src="' . $coverImage . '" alt="' . e($property->title ?? 'Property Image') . '" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
                        <div class="price" style="position:absolute; bottom:10px; left:10px; background:#000000b5; color:#fff; padding:5px 10px; border-radius:5px;">
                            <div>¥' . number_format($property->weekdayprice ?? 0) . ' / night</div>
                            <div>' . ($property->bedrooms ?? 0) . ' beds</div>
                        </div>
                    </div>
                    <div class="cont mt-2">
                        <h5><a href="' . route('detail-list', $property->id) . '">' . e($property->title ?? 'Untitled Property') . '</a></h5>
                        <p>' . e(Str::limit($property->description ?? 'No description available', 100)) . '</p>
                        <h6><i class="icon icon-star"></i> ' . number_format($property->rating ?? 0, 2) . ' (' . ($property->reviews_count ?? 0) . ')</h6>
                    </div>
                </div>
            </div>';
        }
		  $html .= '<div class="paginationWrap">' . $properties->links('pagination::bootstrap-5')->toHtml() . '</div>';
        return $html;
    }
	
	
		//dd($request->propertyTypes, $properties->pluck('id'));
	

    return view('landing-pages.listing-list', compact('properties', 'imageService', 'amenities', 'propertyType', 'additionalfeature'));
}



}


