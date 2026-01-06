<?php

namespace App\Http\Controllers\LandingPage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Property;
use App\Models\PropertyListingType;
use App\Models\PropertyListingsType;
use App\Models\PropertyType;
use App\Models\District;
use App\Models\Review;
use App\Models\Amenity;
use App\Models\Utility;
use App\Models\PropertyAmenity;
use App\Models\PropertyUtility;
use App\Models\PropertyFloorPlan;
use App\Models\PropertyBrochure;
use App\Models\PropertyFavorite;
use App\Models\OwnershipType;
use App\Models\Article;
use App\Models\Setting;
use App\Models\AdditionalFeature;
use App\Models\SubPropertyType;
use App\Services\ImageService;
use App\Services\WalkScoreService;
use MongoDB\BSON\Regex;
use App\Models\Booking\Booking;
use App\Services\HomePageContentService;
use App\Services\NearbyPlacesService;
class LandingPageController extends Controller
{
	
	public function __construct(private HomePageContentService $homePageContentService)
    {
    }
    
//     public function index()
// {     
//     $imageService = new ImageService;

//     // Get agents and developers
//     $agents = User::where('type','agent')->get();
//     $developers = User::where('type','developer')->get();

//     // Get all properties (without review_status or main_type filters)
//     $properties = Property::with(['propertyType','district','propertyGallery','country','user'])
//         ->get();

//     // Latest 3 properties for "Rent" and "Sale" 
//     $propertiesRent = Property::with(['propertyType','propertyGallery','country','user'])
//         ->latest()
//         ->take(3)
//         ->get();

//     $propertiesSale = Property::with(['propertyType','propertyGallery','country','user'])
//         ->latest()
//         ->take(3)
//         ->get();

//     // Featured properties (still keeping is_featured filter)
//     $featuredProperties = Property::with(['propertyType','propertyGallery','country','user'])
//         ->latest()
//         ->take(3)
//         ->get();

//     // Property types with counts and image URLs
//     $propertyTypes = PropertyType::get();
//     foreach($propertyTypes as $type){
//         $type->property_type_count = Property::where('property_type_id', $type->id)->count();
//         $type->property_image_url = $type->image 
//             ? $imageService->getImageUrl($type->image) 
//             : asset('public-assets/images/dummy.png');
//     }

//     // Districts with counts and image URLs
//     // $districts = District::get();
//     // foreach($districts as $dist){
//     //     $dist->district_count = Property::where('district_id', $dist->id)->count();
//     //     $dist->district_image_url = $dist->image 
//     //         ? $imageService->getImageUrl($dist->image) 
//     //         : asset('public-assets/images/Kampala.png');
//     // }

//     // Favorites for logged in users or session
//     $favorites = [];
//     if (auth()->check() || auth('customer')->check()) {
//         $user = auth()->user() ?? auth('customer')->user();
//         $favorites = PropertyFavorite::where('user_id', $user->id)
//             ->pluck('property_id')
//             ->toArray();
//     } elseif (session()->has('favorites')) {
//         $favorites = session('favorites');
//     }

//     // Articles
//     $articles = Article::where('status','published')
//         ->latest()
//         ->take(6)
//         ->get(); 

//     // SEO meta
//     $seo = [
//         'title'       => 'PropPulse | Smart & Secure Real Estate Marketplace for Uganda',
//         'description' => 'PropPulse is Uganda trusted real estate platform for buying, selling, and renting properties. Discover residential, commercial, industrial, and agricultural listings all in one secure and user-friendly marketplace.',
//     ];

//     return view('landing-pages.index', compact(
//         'properties',
//         'developers',
//         'agents',
//         'imageService',
//         'propertiesRent',
//         'propertiesSale',
//         //'districts',
//         'propertyTypes',
//         'favorites',
//         'articles',
//         'featuredProperties',
//         'seo'
//     ));
// }

	public function index()
    {     
        $sections = $this->homePageContentService->getSections();

		return view('landing-pages.index', compact('sections'));
	}


	// public function wishlist(){     
	
	// 	return view('landing-pages.wishlist');
	// }

	// public function bookings(){     
	
	// 	return view('landing-pages.bookings');
	// }

	// public function messages(){     
	
	// 	return view('landing-pages.messages');
	// }

	// public function profile(){     
	
	// 	return view('landing-pages.profile');
	// }
	public function dashboard(){     
	
		return view('landing-pages.dashboard');
	}


	public function agents(Request $request){
		$imageService = new ImageService;
		$search = $request->post_code;
		$agents = User::where('type','agent')->Where('zip_code', $search)->get(); 
		$seo = [
			'title'         => 'Find Real Estate Agents Near You | PropPulse Uganda',
			'description'   => 'Search for trusted real estate agents in your area. Connect with verified professionals across Uganda to help you buy, sell, or rent property with ease.',
		];
		return view('landing-pages.agents-list',compact('agents','imageService','seo'));	
	}
	public function agencies(Request $request){
		$imageService = new ImageService;
		$search = $request->post_code;
		
		$agents = User::where('type','developer')->Where('zip_code', $search)->get(); 
		$seo = [
			'title'         => 'Search Real Estate Agencies | PropPulse Property Platform',
			'description'   => 'Explore top-rated real estate agencies near you. Find agencies that specialize in residential, commercial, or rental services across Uganda.',
		];
		return view('landing-pages.developer-list',compact('agents','imageService','seo'));	
	}
	public function AgentSearch(Request $request)
	{ 
		$search = $request->post_code;
		$agents = User::where('type','agent')->where('zip_code', 'like', "%{$search}%")->get();
		$imageService = new ImageService;
		$params =[];
		return response()->json([
			'html' => view('landing-pages.partials.agents-section', compact('agents','imageService','params'))->render()
		]);
	}
	public function DeveloperSearch(Request $request)
	{ 
		$search = $request->post_code;
		$agents = User::where('type','developer')->where('zip_code', 'like', "%{$search}%")->get();
		
		$imageService = new ImageService;
		$params =[];
		return response()->json([
			'html' => view('landing-pages.partials.agents-section', compact('agents','imageService','params'))->render()
		]);
	}
	public function aboutUs(Request $request)
	{ 
		
		$seo = [
			'title'         => 'About PropPulse | Trusted Real Estate Platform in Uganda',
			'description'   => 'PropPulse is a leading real estate platform in Uganda, connecting buyers, sellers, agents, and agencies through innovative property solutions.',
		];
		return view('landing-pages.about-us',compact('seo'));
	}
	public function contactUs(Request $request)
	{ 
		$seo = [
			'title'         => 'Contact Us | PropPulse - Real Estate Support & Inquiries',
			'description'   => "Have questions or need help? Contact PropPulse for property inquiries, support, and real estate assistance. We're here to help you buy, sell, or rent.",
		];
		return view('landing-pages.contact-us',compact('seo'));
	}
	public function single($slug)
	{ 	
	$property = Property::pluck('slug');
		$imageService = new ImageService;
		
		$property = Property::where('review_status','approved')
		->where('slug',$slug)
		->with(['propertyType', 'propertyListingType', 
		'propertyGallery','country','user','additionalFeatures.feature'])
			->first();
		//$property_id = $property->id;
		$propertyTypes = PropertyType::get();
		$params = [];
		//$project_id = $property->project_id;
		
		$propertyFloorPlans = []; // Default to empty collection

		if (!empty($project_id)) {
			$propertyFloorPlans = PropertyFloorPlan::where('property_id', $project_id)->get();
		}
		
		if ($property->customer && $property->customer->image) {
			$property->user_img_url = $imageService->getImageUrl($property->customer->image);
		} elseif ($property->user && $property->user->image) {
			$property->user_img_url = $imageService->getImageUrl($property->user->image);
		} else {
			$property->user_img_url = asset('images/default.png');
		}
		$favorites = [];
		if (auth()->check() || auth('customer')->check()) {
			$user = auth()->user() ?? auth('customer')->user();
			$favorites = PropertyFavorite::where('user_id', $user->id)->pluck('property_id')->toArray();
		} elseif (session()->has('favorites')) {
			$favorites = session('favorites');
		}
		
		$setting = Setting::where('key', 'time_slots')->first();
		
		$timeSlots = json_decode($setting->value);
		
		$seo = [
			'title' => ($property->title ?? 'Property') . ' for ' 
				. (optional($property->propertyType)->name ?? 'sale') . ' in ' 
				. (optional($property->district)->name ?? 'Uganda') . ' | PropPulse',

			'description' => 'Explore this ' 
				. ($property->bedrooms ?? 'spacious') . ' bedroom ' 
				. (optional($property->propertyType)->name ?? 'property') . ' in ' 
				. (optional($property->district)->name ?? 'Uganda') . '. Price: ' 
				. ($property->price ?? 'Contact for price') . '. Contact the agent now on PropPulse.',
		];
		return view('landing-pages.single',compact('property','imageService','propertyFloorPlans','favorites','timeSlots','seo'));
	}
	public function termsCondition(Request $request)
	{ 
		$seo = [
			'title'         => 'Terms and Conditions | PropPulse Real Estate Services',
			'description'   => 'Read the terms and conditions for using PropPulse. Understand your rights, responsibilities, and the policies that govern our real estate services.',
		];
		
		return view('landing-pages.terms-conditions',compact('seo'));
	}
	
   	public function listing(Request $request){
		$imageService = new ImageService;
		$query = Property::with(['propertyType', 'propertyGallery', 'country', 'district', 'user', 'bookings'])->latest();
		
		$amenities = Amenity::get();

		 $bookingOptions = Booking::select('request_type')
        ->whereNotNull('request_type')
        ->distinct()
        ->pluck('request_type');
		
		$cancelPolicies = Property::select('cancel_policy')
        ->whereNotNull('cancel_policy')
        ->distinct()
        ->pluck('cancel_policy');
		
		$listingTypes = PropertyListingsType::get();
		//echo '<pre>';print_r($listingTypes);die;	
		$propertyType = PropertyType::get();
		$properties = $query->paginate(6);
		$additionalfeature = AdditionalFeature::get();
		
		$userId = auth()->check() || auth('customer')->check() ? (auth()->user() ?? auth('customer')->user())->id : null;
   		$guestToken = session('guest_token');
		
		$minPrice = Property::selectRaw('LEAST(MIN(weekdayprice), MIN(weekendprice)) as min_price')
                    ->value('min_price');

		$maxPrice = Property::selectRaw('GREATEST(MAX(weekdayprice), MAX(weekendprice)) as max_price')
                    ->value('max_price');
			
    $properties->getCollection()->transform(function($property) use ($userId, $guestToken) {
        if($userId){
            $property->isFavorited = PropertyFavorite::where('user_id', $userId)
                                        ->where('property_id', $property->id)
                                        ->exists();
        } elseif($guestToken){
            $property->isFavorited = PropertyFavorite::where('guest_token', $guestToken)
                                        ->where('property_id', $property->id)
                                        ->exists();
        } else {
            $property->isFavorited = false;
        }
        return $property;
    });
		$mapData = collect($properties->items())->map(function ($p) {
		return [
			'id' => $p->id,
			'title' => $p->title,
			'lat' => (float) $p->latitude,
			'lng' => (float) $p->longitude,
			'weekday_price' => (float) $p->weekdayprice,
		];
	})->values();
	//dd($mapData);
		
	return view('landing-pages.listing-list', compact('properties', 'imageService', 'amenities', 'propertyType', 'additionalfeature','bookingOptions', 'cancelPolicies','minPrice',
    'maxPrice', 'listingTypes','mapData'));
	}




	public function  detaillist($id){

		
		$property = Property::with([
			'propertyType',
			'propertyGallery',
			'country',
			'district',
			'user',
			'additionalFeatures',
			'locationServices',
			'reviews.user',
            'reviews.customer',
		])->find($id);
		$propertyType = $property->propertyGallery->groupBy('type');
		
		
		$imageService = new ImageService;
		$propertyList = Property::with(['propertyGallery'])->take(4)->get();
		$walkScoreService = app(WalkScoreService::class);
		$walkScoreData = $property ? $walkScoreService->getWalkScore($property) : ['status' => 'error'];
		
		//	echo '<pre>';print_r($walkScoreData);die;
		$isFavorited = false;
		if(auth()->check() || auth('customer')->check()){
			$user = auth()->user() ?? auth('customer')->user();
			$isFavorited = PropertyFavorite::where('user_id', $user->id)
							->where('property_id', $property->id)
							->exists();
		} else {
			$guestToken = session('guest_token');
			if($guestToken){
				$isFavorited = PropertyFavorite::where('guest_token', $guestToken)
								->where('property_id', $property->id)
								->exists();
			}
		}
		$reviews = Review::with(['customer','user'])
        ->where('property_id', $id)
        ->orderBy('id', 'desc')
        ->get();
		//echo '<pre>';print_r($reviews);die;
		return view('landing-pages.detail-property', compact('property', 'propertyList', 'imageService', 'isFavorited', 'propertyType', 'reviews', 'walkScoreData'));
	}


	public function listingFilter(Request $request)
	{	
		
		$imageService = new ImageService;
		
		$query = Property::with('propertyType', 'propertyListingType', 'propertyGallery','propertyAmenity','propertyUtility',
		'user','country', 'district')->where('review_status','approved');
		
			if ($request->filled('min_bed')) {
				$minBed =(int)($request->min_bed ?? 0);
				$query->where('bedrooms', '>=',$minBed);
			}
			if ($request->filled('max_bed')) {
			
				$maxBed = (int)($request->max_bed ?? 15);
				$query->where('bedrooms', '<=', $maxBed);
				
			}
			$main_type = [];

			if ($request->filled('main_type') && is_array($request->main_type)) {
				$main_type = $request->main_type;
				$query->whereIn('main_type', $main_type);
			}
			if ($request->filled('property_feature')) {
			
				if ($request->property_feature == 'is_featured') {
					$query->where('is_featured', 1);
				}
			}
			
			// Filter by bathrooms range
			if ($request->filled('min_bath')) {
				$minBath = (int)($request->min_bath ?? 0);
				$query->where('bathrooms',$minBath);
			}
			if ($request->filled('price')) {
				$priceRange = explode('-', $request->price);

				if (count($priceRange) == 2) {
					$minPrice = (float) preg_replace('/[^0-9]/', '', $priceRange[0]);
					$maxPrice = (float) preg_replace('/[^0-9]/', '', $priceRange[1]);
					
					$query->where('price', '>=', $minPrice)
						  ->where('price', '<=', $maxPrice);
				}
			}
			if ($request->filled('price_range')) {
				$price_range = $request->price_range;
				$query->where(function ($q) use ($price_range) {
					foreach ($price_range as $range) {
						[$min, $max] = explode('-', $range);
						$max = $max === 'null' ? 999999999 : $max; // large number for "above"
						$q->orWhereBetween('price', [(float)$min, (float)$max]);
					}
				});
			}
			if ($request->filled('amenities') && is_array($request->amenities)) {
				$amenities = $request->amenities;
				$query->whereHas('propertyAmenity', function ($q) use ($amenities) {
					$q->whereIn('amenity_id', $amenities);
				});
			}
			if ($request->filled('utilities') && is_array($request->utilities)) {
				$utilities = $request->utilities;
				$query->whereHas('propertyUtility', function ($q) use ($utilities) {
					$q->whereIn('utility_id', $utilities);
				});
			}
			if ($request->filled('property_types') && is_array($request->property_types)) {
					$query->whereIn('property_type_id', $request->property_types);
				}
			if ($request->filled('sub_property_types') && is_array($request->sub_property_types)) {
				$query->whereIn('sub_property_type_id', $request->sub_property_types);
			}
			if ($request->filled('ownership_type')) {
				$query->where('ownership_type_id', $request->ownership_type);
			}
			
			
		// Filter by property type (e.g., Rent, Sale)
		if ($request->filled('property_listing_type')) {
			$property_type = ucfirst($request->property_listing_type);
			$listingType = PropertyListingType::where('name',$property_type )->first();
			
			if ($listingType) {
				$query->where('property_listing_type', $listingType->id);
				
			}
		}else{
			$listingType = PropertyListingType::where('name','Rent')->first();
			$query->where('property_listing_type','!=',$listingType->id);
		}

		

		// Filter by address (location or related names)
		if ($request->filled('address')) {
			$address = $request->address;
			$query->where(function ($q) use ($address) {
				$q->where('location', 'like', '%' . $address . '%')
				->orWhere('zip_code', 'like', '%' . $address . '%')
				  ->orWhereHas('country', function ($q2) use ($address) {
					  $q2->where('name', 'like', '%' . $address . '%');
				  })
				  ->orWhereHas('district', function ($q3) use ($address) {
					  $q3->where('name', 'like', '%' . $address . '%');
				  });
			});
			
		}

		// Filter by city (district name)
		if ($request->filled('city')) {
			$city = ucfirst($request->city);
			$district = District::where('name',$city )->first();
			
			if ($district) {
				$query->where('district_id', $district->id);
				
			}
		}
		 $requestedSort = $request->get('custom_sorting', $request->get('sort'));

    // Column -> direction map (add/remove as needed)
    $sortMap = [
        // core chronological
        'newest'     => ['created_at', 'desc'],
        'oldest'     => ['created_at', 'asc'],

        // money
        'price-asc'  => ['price', 'asc'],
        'price-desc' => ['price', 'desc'],

        // area
        'area-asc'   => ['area', 'asc'],
        'area-desc'  => ['area', 'desc'],

        // beds / baths
        'beds-asc'   => ['bedrooms', 'asc'],
        'beds-desc'  => ['bedrooms', 'desc'],
        'baths-asc'  => ['bathrooms', 'asc'],
        'baths-desc' => ['bathrooms', 'desc'],
    ];

    if ($requestedSort === 'relevant') {
      
        $query->orderBy('created_at', 'desc');
			  
    } elseif (isset($sortMap[$requestedSort])) {
        [$column, $direction] = $sortMap[$requestedSort];
        $query->orderBy($column, $direction);
    } else {
        // sane default
        $query->orderBy('created_at', 'desc');
    }
		
		$properties = $query->get();
		$favorites = [];
		if (auth()->check() || auth('customer')->check()) {
			$user = auth()->user() ?? auth('customer')->user();
			$favorites = PropertyFavorite::where('user_id', $user->id)->pluck('property_id')->toArray();
		} elseif (session()->has('favorites')) {
			$favorites = session('favorites');
		}
		$amenities = Amenity::get();
		$utilities = Utility::get();
		$ownershipTypes = OwnershipType::get();
		$propertyTypes = PropertyType::get();
		$propertyIds = $properties->pluck('id');
		$propertyTypeCount = [];  
		foreach($propertyTypes as $key=> $type){
			$type->property_count = Property::where('property_type_id',$type->id)->whereIn('id', $propertyIds)->count();
			
		}
		foreach($amenities as $amenity){
			$amenity->amenity_count = PropertyAmenity::where('amenity_id',$amenity->id)->whereIn('property_id', $propertyIds)->count();
		}
		foreach($utilities as $utility){
			$utility->utility_count = PropertyUtility::where('utility_id',$utility->id)->whereIn('property_id', $propertyIds)->count();
		}                
		return response()->json([
			'html' => view('landing-pages.partials.property-listing-section', compact('properties','imageService','favorites'))->render(),
			//'sidebar_html' => view('landing-pages.partials.property-listing-sidebar-section', compact('amenities','utilities',
			//'propertyTypes','main_type','ownershipTypes'))->render(),
			'count' => $properties->count()
		]);
	}
	
	public function projectDetails($slug) 
	{ 
		$imageService = new ImageService;
		
		
		$property = Property::where('main_type','projects')->where('review_status','approved')
		->where('slug',$slug)
		->with(['propertyType','propertyListingType','propertyGallery','country','propertyAmenity.Amenity','locationServices'])
		->first();
		$property_id = $property->id;
		//echo"<pre>";print_r($property);die;
		$propertyFloorPlans = PropertyFloorPlan::where('property_id', $property_id)->get();
		$propertyBrochures = PropertyBrochure::where('property_id', $property_id)->get();
		foreach($propertyBrochures as $key=> $val){
			$val->image_url = $val->image ? $imageService->getImageUrl($val->image) : '';
		}
		$favorites = [];
		if (auth()->check() || auth('customer')->check()) {
			$user = auth()->user() ?? auth('customer')->user();
			$favorites = PropertyFavorite::where('user_id', $user->id)->pluck('property_id')->toArray();
		} elseif (session()->has('favorites')) {
			$favorites = session('favorites');
		}
		$seo = [
			'title' => ($property->title ?? 'Property') . ' in ' . optional($property->district)->name . ', Uganda | New Real Estate Project | PropPulse',
			
			'description' => 'Discover ' . ($property->title ?? 'this property') . ', a new ' 
				. optional($property->propertyType)->name . ' development located in ' 
				. optional($property->district)->name . ', Uganda. View prices, amenities, floor plans, and connect with agents on PropPulse.',
		];
		return view('landing-pages.project-details',compact('property','imageService','propertyFloorPlans','propertyBrochures',
		'favorites','seo'));
	}
}
