<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
         'title' => 'required|string|max:255',
        'district' => 'required|exists:districts,id',
          'country' => 'required|exists:countries,id',
           // 'plot_no' => 'required|string|max:255',
           // 'block_no' => 'required|string|max:255',
            //'ownership_type' => 'required|exists:ownership_types,id',
            //'lease_term' => 'required|integer|min:0',
            //'volume_no' => 'required|string|max:255',
            //'foil_number' => 'required|string|max:255',
            //'area' => 'required|numeric',
           // 'property_type' => 'required|exists:property_types,id',
            'bedrooms' => 'required|integer|min:0',
           // 'location' => 'required|string|max:255',
            //'unit_size' => 'required|numeric',
            'bathrooms' => 'required|integer|min:0',
            'floor_unit_no' => 'required|string|max:255',
            //'zoning' => 'required|exists:zonings,id',
           //'property_listing_type' => 'required|exists:property_listing_types,id',
            //'price' => 'required|numeric|min:0',
            //'availability_status' => 'required|exists:availability_statuses,id',
            //'date_listed' => 'required|date',
            //'expiry_date' => 'required|date|after_or_equal:date_listed',
            //'amenities' => 'required|array',
            //'utilities' => 'required|array',
            //'additional_features' => 'required|array',
            //'parking_spaces' => 'required|integer|min:0',
            //'accessibility' => 'required',
            //'photos_available' => 'required',
			//'floor_plan_available' => 'required',
            //'google_map_pin' => 'required|url',
            //'virtual_tour_link' => 'required|url',

			'zip_code' => 'required|string',
        ];
		$listingTypeId = $this->input('property_listing_type');
			
		// if ($listingTypeId) {
		// 	$listingType = \App\Models\PropertyListingType::find($listingTypeId);

		// 	if ($listingType && strtolower($listingType->name) === 'rent') {
		// 		$rules['weekendprice'] = 'required|numeric|min:0';
		// 	} else {
		// 		$rules['weekday'] = 'required|numeric|min:0';
		// 	}
		// }
        if ($this->hasFile('images')) {
            $rules['images.*'] = 'image|mimes:jpg,jpeg,png|max:20480';
        }
		if ($this->hasFile('upload_floor_plan')) {
            $rules['upload_floor_plan'] = 'image|mimes:jpg,jpeg,png|max:10240';
        }
        
        $propertyTypeId = $this->property_type;
        if ($propertyTypeId) {
            $propertyType = \App\Models\PropertyType::find($propertyTypeId);
            if ($propertyType && $propertyType->name === 'Commercial') {
                $rules = array_merge($rules, [
                    //'commercial_type_id' => 'required|exists:commercial_types,id',
                    //'total_floor_area' => 'required|numeric|min:0',
                    //'ceiling_height' => 'required|numeric|min:0',
                    //'partitioning' => 'required|in:Open Plan,Partitioned,Customizable',
                    //'current_use' => 'required|string|max:255',
                    //'ideal_for' => 'required|string|max:255',
                    //'power_backup' => 'required|string|max:255',
                    //'internet_providers' => 'required|string|max:255',
                    //'air_conditioning' => 'required|in:Split,Central,None',
                    //'service_charge' => 'required|numeric|min:0',
                    //'monthly_rent' => 'required|numeric|min:0',
                    //'deposit_required' => 'required|numeric|min:0',
                    //'commercial_lease_term' => 'required|string|max:255',
                    //'escalation_clause' => 'required|string|max:255',
                    //'vat_tax_details' => 'required|string|max:255',
                    //'fire_safety_compliance' => 'required',
                ]);
            }
        }

        return $rules;
    }
}
