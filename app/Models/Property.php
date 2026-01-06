<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PropertyType;
use App\Models\PropertyListingsType;
use App\Models\PropertyAdditionalFeature;
use App\Models\PropertyUtility;
use App\Models\PropertyAmenity;
use App\Models\AdditionalFeature;
use App\Models\PropertyGallery;
use App\Models\PropertyFavorite;
use App\Models\District;
use App\Models\Country;
use App\Models\Booking\Booking;
use App\Models\User;
use App\Models\Customer;
use App\Models\Review;
use Illuminate\Support\Str;
class Property extends Model
{
	
     protected $fillable = [
        'property_type_id',
        'property_listing_type_id',
        'address1',
        'address2',
        'landmark',
        'pincode',
        'city',
        'district',
        'state',
        'country',
        'bedrooms',
        'bathrooms',
        'beds',
        'guests',
        'title',
        'description',
        'property_highlights',
        'welcome_type',
        'approval_type',
        'safety_features',    
        'user_id',
        'publish',
        'weekdayprice',
        'publish_date',
        'date_listed',
        'slug',
        'weekendprice',
        'is_verified',
		'safety_details',
		'min_night',
		'max_night',
		'cleaning_fee',
		'pet_fee',
		'extra_guest_fee',
		'cancel_policy',
		'maximum_guest',
		'latitude',
		'longitude',
		'allow_pets',
		'self_check_in',
		'swimming_pool',

    ];

	protected $casts = [
    'safety_features' => 'array',
	'self_check_in'  => 'boolean',
    'allow_pets'    => 'boolean',
    'swimming_pool' => 'boolean',
	];

	public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
	public function customer()
	{
		return $this->belongsTo(Customer::class, 'user_id');
	}
    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class, 'property_type_id');
    }
	public function propertyListingType()
    {
        return $this->belongsTo(PropertyListingsType::class, 'property_listing_type_id');
    }
	public function propertyGallery()
	{
		return $this->hasMany(PropertyGallery::class, 'property_id', 'id');
	}
	public function propertyAmenity()
	{
		return $this->hasMany(PropertyAmenity::class, 'property_id', 'id');
	}
	public function propertyUtility()
	{
		return $this->hasMany(PropertyUtility::class, 'property_id');
	}
	// public function additionalFeatures()
	// {
	// 	return $this->hasMany(PropertyAdditionalFeature::class, 'property_id');
	// }
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }
	public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

	public function additionalFeatures()
	{
		return $this->belongsToMany(
			AdditionalFeature::class,
			'property_additional_features', 
			'property_id', 
			'features_id'  
		);
	}
	
	
	public function floorPlans()
	{
		return $this->hasMany(PropertyFloorPlan::class);
	}
	public function locationServices()
	{
		return $this->hasMany(PropertyLocationService::class);
	}
	public function brochures()
	{
		return $this->hasMany(PropertyBrochure::class);
	}
	public function faqs()
	{
		return $this->hasMany(PropertyFaq::class);
	}
	public function purchases()
	{
		return $this->hasMany(UserService::class);
	}
    // public function reviews()
    // {
    //     return $this->hasMany(Review::class);
    // }
	public function availabilityStatus()
	{
		return $this->belongsTo(AvailabilityStatus::class);
	}
	public static function generateUniqueSlug($title, $cityId, $countryId, $propertyId = null)
	{
		$district = District::find($cityId);
		$country = Country::find($countryId);

		if (!$district || !$country) {
			throw new \Exception('Invalid district or country ID.');
		}

		// Base slug
		$baseSlug = Str::slug("{$title} {$district->name} {$country->name}");

		// Get all similar slugs
		$allSlugs = self::where('slug', 'LIKE', $baseSlug . '%')
			->when($propertyId, fn($q) => $q->where('id', '!=', $propertyId))
			->pluck('slug')
			->toArray();

		// If baseSlug doesn't exist, return it directly
		if (!in_array($baseSlug, $allSlugs)) {
			return $baseSlug;
		}

		// Find the highest numbered suffix
		$max = 1;
		foreach ($allSlugs as $slug) {
			if (preg_match('/^' . preg_quote($baseSlug, '/') . '-(\d+)$/', $slug, $matches)) {
				$num = intval($matches[1]);
				if ($num >= $max) {
					$max = $num + 1;
				}
			}
		}

		return $baseSlug . '-' . $max;
	}
	public function getUserTypeAttribute()
	{
		return $this->user->type ?? 'customer';
	}

	public function bookings()
	{
		return $this->hasMany(Booking::class, 'property_id');
	}

	public function reviews()
	{
		return $this->hasMany(Review::class)->where('status', 1);
	}

	 public function favorites()
    {
        return $this->hasMany(PropertyFavorite::class, 'property_id');
    }
}
