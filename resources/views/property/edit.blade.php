@php
$title = 'Edit Property';
$subTitle = 'Property List';
$link = '/properties';
$main_type = request()->segment(1);
if($main_type === 'projects'){
	$title = 'Edit Project';
	$subTitle = 'Project List';
	$link = '/projects';	
}

@endphp
@extends('layouts.vertical', ['title' => $title, 'subTitle' => $subTitle,'link'=>$link])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
@php
    $main_type = request()->segment(1);  // default to 'properties' if not set
    $type_name = $main_type === 'projects' ? 'Project' : 'Update Listing';
	if (Auth::guard('customer')->check()) {
		$property_url = route('customer.properties.update', $property->id);
	}else{
		$property_url = route('properties.update', $property->id);
	}
@endphp 
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />
    <div class="row">
	<div id="responseMessage"></div>

        <div class="col-xl-12 col-lg-8 ">
		<form  action="{{$property_url}}" method="post" class="PropertyForm" enctype="multipart/form-data">
						@csrf
						 @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Property Photo</h4>
                </div>
                <div class="card-body">
                    
                       <div class="message text-center p-4 border rounded bg-light">
						<i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
						<h3 class="mt-4">Drop your images here, or <span class="text-primary" style="cursor:pointer;">click to browse</span></h3>
						<span class="text-muted fs-13">
							1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed
						</span>
						<input type="file" name="images[]" id="image-input" multiple hidden accept=".png,.jpg">
					</div>
					<ul class="list-unstyled mt-4" id="img-preview">
					
					@if(count($propertyGallery)>0)
						@foreach($propertyGallery as $key=>$gallery)
							
							<li class="preview-box" data-index="{{$key}}">
							<img src="{{$gallery->image_url}}" style="height: 50px; width: 50px;">
                            <div class="preview-info">
                                <h5>{{basename($gallery->image_url)}}</h5>
                                <p></p>
                            </div>
							@if (Auth::guard('customer')->check())
                            <button type="button" class="btn btn-sm btn-danger btn-delete delete_img" 
							data-id="{{$gallery->id}}"
							data-url="{{url('/customer/delete-property-img')}}" 
							>Delete</button>
							@else
								 <button type="button" class="btn btn-sm btn-danger btn-delete delete_img" 
							data-id="{{$gallery->id}}"
							data-url="{{url('/delete-property-img')}}" 
							>Delete</button>
							@endif	
                        </li>
						@endforeach
					@endif	
					</ul>
                </div>
            </div>
			<div class="card">
				<div class="card-header">
					<h4 class="card-title">Property Details</h4>
				</div>
				<div class="card-body">
					<div class="row">
						<div class="col-lg-4 mt-2">
							<label for="title" class="form-label">Property Title<span class="starRequired">*</span></label>
							<input type="text" id="title" name="title" class="form-control" title="Property Title" value="{{$property->title}}">
							<span>Property title unavailable?</span> <a target="_blank"href="https://auth.mlhud.go.ug/auth/realms/nalisep-realm/protocol/openid-connect/auth?client_id=nalisep-portal-mobile&redirect_uri=https%3A%2F%2Fugnlis.mlhud.go.ug%2Fpublic%3F_gl%3D1*1azakzp*_ga*MTQwNTEyMTcxMS4xNzUxNTIyNDUx*_ga_3H4RT1RW4C*czE3NTE1MjI0NTEkbzEkZzAkdDE3NTE1MjI0NTEkajYwJGwwJGgw&state=62d34cb3-07d5-4d1c-a2ba-f64cea8708db&response_mode=query&response_type=code&scope=openid&nonce=357a9293-5411-40fb-a191-5e0c803c8ca9&ui_locales=en">Get it here</a>
							
							<div class="invalid-feedback"></div>
                        </div>
						
						<!-- <div class="col-lg-4 mt-2">
							<label for="ownership_type" class="form-label">Ownership Type<span class="starRequired">*</span></label>
							<select class="form-control" id="ownership_type"name="ownership_type">
								<option value="">Choose a Ownership Type</option>
								@foreach($ownershipTypes as $ownershipType)
								<option value="{{$ownershipType->id}}" {{ $property->ownership_type_id === $ownershipType->id ? 'selected' : '' }} >{{$ownershipType->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div> -->
						<div class="col-lg-4 mt-2">
                            <label for="lease_term" class="form-label">Lease Term</label>
                            <input type="number" id="lease_term" name="lease_term" class="form-control" title="Remaining lease years" value="{{$property->lease_term}}">
							<div class="invalid-feedback"></div>
                        </div>
						@if(($main_type === 'properties') && ($user_type ==='admin'))
						<div class="col-lg-4 mt-2">
							<label for="project_id" class="form-label">Project</label>
							<select class="form-control" id="project_id"name="project_id">
								<option value="">Choose Project</option>
								@foreach($projects as $project)
								<option value="{{$project->id}}">{{$project->title}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						@endif
					
						
						<div class="col-lg-4 mt-2">
                            <label for="bedrooms" class="form-label">Bedrooms</label>
							<div class="input-group ">
								<span class="input-group-text fs-20">
								<iconify-icon icon="solar:bed-broken" class="align-middle"></iconify-icon>
								</span>
								<input type="number" id="bedrooms" name="bedrooms" class="form-control" title="Bedrooms" value="{{$property->bedrooms}}" >
								<div class="invalid-feedback"></div>
							</div>
                        </div>
                        <div class="col-lg-4 mt-2">
							<label for="bathrooms" class="form-label">Bathroom</label>
							<div class="input-group">
								<span class="input-group-text fs-20">
								<iconify-icon icon="solar:bath-broken" class="align-middle"></iconify-icon>
								</span>
								<input type="number" id="bathrooms" name="bathrooms" class="form-control" title="bathrooms" value="{{$property->bathrooms}}">
								<div class="invalid-feedback"></div>
							</div>
                        </div>
						 <div class="col-lg-4 mt-2">
							<label for="bed" class="form-label">Bed</label>
                            <div class="input-group">
								<span class="input-group-text fs-20">
									<iconify-icon icon="solar:bath-broken" class="align-middle"></iconify-icon>
								</span>
								<input type="number" id="bed" name="bed" class="form-control" title="bed" min="0" value="{{$property->bed}}">
								<div class="invalid-feedback"></div>
							</div>
                        </div>
						<div class="col-lg-4 mt-2">
							<label for="city" class="form-label">City</label>
							<input type="text" id="city" name="city" class="form-control" title="city" value="{{$property->city}}">
							<div class="invalid-feedback"></div>
                        </div>
                        <!-- <div class="col-lg-4 mt-2">
							<label for="unit_size" class="form-label">Unit Size</label>
							<input type="number" id="unit_size" name="unit_size" class="form-control" title="Unit Size" value="{{$property->unit_size}}">
							<div class="invalid-feedback"></div>
                        </div> -->
						<div class="col-lg-4 mt-2">
							<label for="property-square-foot" class="form-label">Floor/Unit No.<span class="starRequired">*</span></label>
							<div class="input-group mb-3">
								<span class="input-group-text fs-20">
								<iconify-icon icon="solar:double-alt-arrow-up-broken" class="align-middle"></iconify-icon>
								</span>
								<input type="text" id="floor_unit_no"name="floor_unit_no" class="form-control" title="Floor or unit identifier" value="{{$property->floor_unit_no}}">
								<div class="invalid-feedback"></div>
							</div>
                        </div>
                        <!-- <div class="col-lg-4 mt-2">
							<label for="zoning" class="form-label">Zoning<span class="starRequired">*</span></label>
							<select class="form-control" id="zoning"name="zoning">
								<option value="">Choose a zoning</option>
								@foreach($zonings as $zoning)
								<option value="{{$zoning->id}}" {{ $property->zoning_id === $zoning->id ? 'selected' : '' }} >{{$zoning->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div> -->
						<!-- <div class="col-lg-4 mt-2">
                            <label for="year_built" class="form-label">Year Built</label>
                           <input type="number" id="year_built" name="year_built" class="form-control" title="Year Built" min="2000" max="2099" step="1" placeholder="e.g. 2020" value="{{$property->year_built}}">

							<div class="invalid-feedback"></div>
                        </div> 
						<div class="col-lg-4 mt-2">
							<label for="area" class="form-label">Area</label>
							<div class="input-group">
								<input type="number" id="area" name="area" class="form-control" title="Size (acres/hectares)" value="{{$property->area}}">
								<div class="invalid-feedback"></div>
							</div>
                        </div>-->
                       <div class="col-lg-4 mt-2">
							<label for="property_listing_type" class="form-label">Listing Type<span class="starRequired">*</span></label>
							<select class="form-control" id="property_listing_type" name="property_listing_type">
								<option value="">Choose a Listing Type</option>
								@foreach($propertyListingTypes as $type)
								<option value="{{$type->id}}" data-name="{{$type->name}}" {{ $property->property_listing_type === $type->id ? 'selected' : '' }} >{{$type->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2 priceSection">
							<label for="property-price" class="form-label">Price<span class="starRequired">*</span></label>
							<div class="input-group mb-3">
								<span class="input-group-text fs-20 px-2 py-0">
								<i class="ri-money-dollar-circle-line"></i>
								</span>
								<input type="number" id="price" name="price" class="form-control" title="00" value="{{$property->price}}">
								<div class="invalid-feedback"></div>
							</div>
                        </div>
						<div class="col-lg-4 mt-2 monthlyPriceSection">
							<label for="property-price" class="form-label">Monthly Price<span class="starRequired">*</span></label>
							<div class="input-group mb-3">
								<span class="input-group-text fs-20 px-2 py-0">
								<i class="ri-money-dollar-circle-line"></i>
								</span>
								<input type="number" id="monthly_price" name="monthly_price" class="form-control" title="00" value="{{$property->monthly_price}}">
								<div class="invalid-feedback"></div>
							</div>
                        </div>
							<!-- <div class="col-lg-4 mt-2">
							<label for="property_type" class="form-label">Property Type<span class="starRequired">*</span></label>
							<select class="form-control" id="property_type"name="property_type">
								<option value="">Choose a Property Type</option>
								@foreach($propertyTypes as $propertyType)
								<option value="{{$propertyType->id}}" data-name="{{$propertyType->name}}" {{ $property->property_type_id === $propertyType->id ? 'selected' : '' }} >{{$propertyType->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div> -->
						
						<div class="col-lg-4 mt-2 subproperty d-none"></div>
					</div>
				
				</div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Property Address Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
						<div class="col-lg-3 mt-2">
							<label for="district" class="form-label">District<span class="starRequired">*</span></label>
							<select class="form-control" id="district"name="district">
								<option value="">Choose a District</option>
								@foreach($districts as $district)
								<option value="{{$district->id}}" {{ $property->district_id === $district->id ? 'selected' : '' }} >{{$district->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-3 mt-2">
							<label for="country" class="form-label">Country<span class="starRequired">*</span></label>
							<select class="form-control" id="country"name="country">
								<option value="">Choose a country</option>
								@foreach($countries as $country)
								<option value="{{$country->id}}" {{ $property->country_id === $country->id ? 'selected' : '' }}>{{$country->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						
						<div class="col-lg-3 mt-2">
                            <label for="zip_code" class="form-label">Zip Code<span class="starRequired">*</span></label>
                            <input type="text" id="zip_code" name="zip_code" class="form-control" title="Zip Code" value="{{@$property->zip_code}}">
							<div class="invalid-feedback"></div>
                        </div>
						<!-- <div class="col-lg-3 mt-2">
                            <label for="plot_no" class="form-label">Plot No.<span class="starRequired">*</span></label>
                            <input type="text" id="plot_no" name="plot_no" class="form-control" title="Plot no." value="{{$property->plot_no}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-3 mt-2">
                            <label for="block_no" class="form-label">Block No.<span class="starRequired">*</span></label>
                            <input type="text" id="block_no" name="block_no" class="form-control" title="Block No." value="{{$property->block_no}}">
							<div class="invalid-feedback"></div>
                        </div>
						
						<div class="col-lg-3 mt-2">
                            <label for="volume_no" class="form-label">Volume No.</label>
                            <input type="text" id="volume_no" name="volume_no" class="form-control"	title="Land registry volume" value="{{$property->volume_no}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-3 mt-2">
                            <label for="foil_number" class="form-label">Foil No.</label>
                            <input type="text" id="foil_number" name="foil_number" class="form-control" title="Foil reference" value="{{$property->foil_number}}">
							<div class="invalid-feedback"></div>
                        </div>
						 -->
						
						
						
						<div class="col-lg-6 mt-2">
							<label for="Location" class="form-label">Address<span class="starRequired">*</span></label>
							<input type="text" id="location" name="location" class="form-control" title="Location" value="{{$property->location}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-6 mt-2">
                            <label for="google_map_pin" class="form-label">Google Map Pin</label>
                            <input type="text" id="google_map_pin" name="google_map_pin" class="form-control" title="Google Map Pin" value="{{$property->google_map_pin}}">
							<div class="invalid-feedback"></div>
                        </div>
					</div>
                </div>
            </div>
			<div class="card">
                <div class="card-header">
                    <h4 class="card-title">Property Features</h4>
                </div>
                <div class="card-body">
						<div class="row">
					<div class="col-lg-6 mt-2">
                            <label for="parking_spaces" class="form-label">Parking Spaces</label>
                            <input type="number" class="form-control" id="parking_spaces" name="parking_spaces" title="Total parking slots" value="{{$property->parking_spaces}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-6 mt-2">
							<label for="amenities" class="form-label">Amenities</label>
							<select class="form-control" id="amenities" name="amenities[]" multiple data-choices>
								<option value="">Choose a Amenity</option>
								@foreach($amenities as $amenity)
									<option value="{{ $amenity->id }}" {{ in_array((string) $amenity->id, $propertyAmenity, true) ? 'selected' : '' }}>
										{{ $amenity->name }}
									</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
						</div>
						<div class="col-lg-6 mt-2">
							<label for="utilities" class="form-label">Utilities</label>
							<select class="form-control" id="utilities" name="utilities[]" multiple data-choices>
								<option value="">Choose a Utility</option>
								@foreach($utilities as $utility)
								<option value="{{$utility->id}}" {{ in_array((string) $utility->id, $propertyUtility, true) ? 'selected' : '' }}>{{$utility->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-6 mt-2">
							<label for="additional_features" class="form-label">Additional Features</label>
							<select class="form-control" id="additional_features" name="additional_features[]" multiple data-choices>
								<option value="">Choose a Additional Features</option>
								@foreach($additionalFeatures as $features)
								<option value="{{$features->id}}" {{ in_array((string) $features->id, $propertyAdditionalFeature, true) ? 'selected' : '' }}>{{$features->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						
						<div class="col-lg-4 mt-2">
							<label class="form-label d-block">Accessibility</label>
							@php $accessibility = []; 
							if (!empty($property->accessibility)) {
								$decoded = json_decode($property->accessibility, true);
								$accessibility = is_array($decoded) ? $decoded : [];
							}
						
							@endphp
							<div class="form-check form-check-inline">
								<input type="checkbox" class="form-check-input" id="accessibility_wheelchair" name="accessibility[]" value="Wheelchair-friendly" {{ in_array('Wheelchair-friendly', @$accessibility) ? 'checked' : '' }}>
								<label class="form-check-label" for="accessibility_wheelchair">Wheelchair-friendly</label>
							</div>
							<div class="form-check form-check-inline">
								<input type="checkbox" class="form-check-input" id="accessibility_lift" name="accessibility[]" value="Lift" {{ in_array('Lift', @$accessibility) ? 'checked' : '' }}>
								<label class="form-check-label" for="accessibility_lift">Lift</label>
							</div>
							<div class="invalid-feedback"></div>
						</div>
						<div class="col-lg-12 mt-4">
							<label for="description" class="form-label">Description</label>
							<textarea class="form-control" id="description" name="description">{{$property->description}}</textarea>
							<div class="invalid-feedback"></div>
                        </div>
						<!-- <div class="col-lg-4 mt-2">
							<label class="form-label d-block">Photos Available</label>
							<div class="form-check form-check-inline">
								<input type="radio" class="form-check-input" id="photos_available_yes" name="photos_available" value="Yes" {{ $property->photos_available === 'Yes' ? 'checked' : '' }}>
								<label class="form-check-label" for="photos_available_yes">Yes</label>
							</div>
							<div class="form-check form-check-inline">
								<input type="radio" class="form-check-input" id="photos_available_no" name="photos_available" value="No" {{ $property->photos_available === 'No' ? 'checked' : '' }}>
								<label class="form-check-label" for="photos_available_no">No</label>
							</div>
							<div class="invalid-feedback"></div>
						</div> 
						<div class="col-lg-4 mt-2">
							<label class="form-label d-block">Floor Plan Available</label>
							<div class="form-check form-check-inline">
								<input type="radio" class="form-check-input" id="floor_plan_available_yes" name="floor_plan_available" value="Yes" {{ $property->floor_plan_available === 'Yes' ? 'checked' : '' }} >
								<label class="form-check-label" for="floor_plan_available_yes">Yes</label>
							</div>
							<div class="form-check form-check-inline">
								<input type="radio" class="form-check-input" id="floor_plan_available_no" name="floor_plan_available" value="No" {{ $property->floor_plan_available === 'No' ? 'checked' : '' }}>
								<label class="form-check-label" for="floor_plan_available_no">No</label>
							</div>
							<div class="invalid-feedback"></div>
						</div>
						<div class="col-lg-4 mt-4  d-none UploadFloorPlan">
                            <label for="upload_floor_plan" class="form-label">Upload Floor Plan</label>
                            <input type="file" id="upload_floor_plan" name="upload_floor_plan" class="form-control"
							title="Upload Floor Plan" accept=".pdf">
							<div class="invalid-feedback"></div>
                        </div> -->
						
						
                    </div>
				</div>
			</div>
			<!--<div class="card">
                 <div class="card-header">
                    <h4 class="card-title">Property Additional Informtion</h4>
                </div>
                 <div class="card-body">
					<div class="row">
					
						<div class="col-lg-4 mt-2">
							<label for="ownership_proof" class="form-label">Ownership Proof</label>
							<input type="file" id="ownership_proof" name="ownership_proof" class="form-control" accept=".png,.jpg">
							<div class="invalid-feedback"></div>
                        </div>
                    <div class="col-lg-4 mt-2">
                            <label for="buyer_agent_fee" class="form-label">Buyer’s Agent Fee</label>
                           <input type="number" id="buyer_agent_fee" name="buyer_agent_fee" class="form-control" title="Year Built" min="0" max="20" step="1" placeholder="buyer’s agent fee" value="{{$property->buyer_agent_fee}}">

							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
							<label for="home_type" class="form-label">Home Type</label>
							<select class="form-control" id="home_type"name="home_type">
								<option value="">Choose a Family Type</option>
								<option value="Single Family" {{ $property->home_type === 'Single Family' ? 'selected' : '' }}>Single Family</option>
								<option value="Joint Family" {{ $property->home_type === 'Joint Family' ? 'selected' : '' }}>Joint Family</option>
								
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="availability_status" class="form-label">Availability Status</label>
                            <select class="form-control" id="availability_status" name="availability_status">
								<option value="">Choose a Listing Type</option>
								@foreach($availabilityStatus as $status)
								<option value="{{$status->id}}" {{ $property->availability_status_id === $status->id ? 'selected' : '' }}>{{$status->name}}</option>
								@endforeach
                            </select>
							<div class="invalid-feedback"></div>
                        </div>
						@if($videoTourUpload > 0)
						<div class="col-lg-4 mt-2">
							<label for="virtual_tour_link" class="form-label">Virtual Tour Link</label>
                            <input type="url" id="virtual_tour_link" name="virtual_tour_link" class="form-control" title="Virtual Tour Link" value="{{$property->virtual_tour_link}}">
							<div class="invalid-feedback"></div>
                        </div>
						@endif
						<div class="col-lg-12 mt-4">
							<label for="description" class="form-label">Description</label>
							<textarea class="form-control" id="description" name="description">{{$property->description}}</textarea>
							<div class="invalid-feedback"></div>
                        </div>
					</div>
				</div>
			</div> -->
			<!-- <div class="card CommercialSpaceDetails">
                <div class="card-header">
                    <h4 class="card-title">Commercial Space Details</h4>
                </div>
                <div class="card-body">
					<div class="row">
						<div class="col-lg-4 mt-2">
							<label for="commercial_type_id" class="form-label">Commercial Type</label>
							<select class="form-control" id="commercial_type_id" name="commercial_type_id">
								<option value="">Choose a Commercial Type</option>
								@foreach($commercialTypes as $type)
								<option value="{{$type->id}}" {{ $property->commercial_type_id === $type->id ? 'selected' : '' }}>{{$type->name}}</option>
								@endforeach
							</select>
							<div class="invalid-feedback"></div>
                        </div>
                        <div class="col-lg-4 mt-2">
                            <label for="total_floor_area" class="form-label">Total Floor Area</label>
                            <input type="number" id="total_floor_area" name="total_floor_area" class="form-control" title="Total Floor Area" value="{{$property->total_floor_area}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="ceiling_height" class="form-label">Ceiling Height</label>
                            <input type="number" id="ceiling_height" name="ceiling_height" class="form-control" title="Total Floor Area" value="{{$property->ceiling_height}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
							<label for="partitioning" class="form-label">Partitioning</label>
							<select class="form-control" id="partitioning" name="partitioning">
								<option value="">Choose a Partitioning</option>
								<option value="Open Plan" {{ $property->partitioning === 'Open Plan' ? 'selected' : '' }} >Open Plan</option>
								<option value="Partitioned" {{ $property->partitioning === 'Partitioned' ? 'selected' : '' }} >Partitioned</option>
								<option value="Customizable" {{ $property->partitioning === 'Customizable' ? 'selected' : '' }} >Customizable</option>
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="current_use" class="form-label">Current Use</label>
							<input type="text" id="current_use" name="current_use" class="form-control" title="Current tenant/business" value="{{$property->current_use}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="ideal_for" class="form-label">Ideal For</label>
                            <input type="text" id="ideal_for" name="ideal_for" class="form-control" title="Cafe, Clinic, Shop, etc." value="{{$property->ideal_for}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="power_backup" class="form-label">Power Backup</label>
                            <input type="text" id="power_backup" name="power_backup" class="form-control" title="Generator/solar type" value="{{$property->power_backup}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="internet_providers" class="form-label">Internet Providers</label>
                            <input type="text" id="internet_providers" name="internet_providers" class="form-control" title="Internet Providers" value="{{$property->internet_providers}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="air_conditioning" class="form-label">Air Conditioning</label>
                            <select class="form-control" id="air_conditioning" name="air_conditioning">
								<option value="">Choose a Air Conditioning</option>
								<option value="Split" {{ $property->air_conditioning === 'Split' ? 'selected' : '' }}>Split</option>
								<option value="Central" {{ $property->air_conditioning === 'Central' ? 'selected' : '' }}>Central</option>
								<option value="None" {{ $property->air_conditioning === 'None' ? 'selected' : '' }}>None</option>
							</select>
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="service_charge" class="form-label">Service Charge</label>
                            <input type="number" id="service_charge" name="service_charge" class="form-control" title="Service Charge" value="{{$property->service_charge}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="monthly_rent" class="form-label">Monthly Rent</label>
                            <input type="number" id="monthly_rent" name="monthly_rent" class="form-control" title="Monthly Rent" value="{{$property->monthly_rent}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="deposit_required" class="form-label">Deposit Required</label>
                            <input type="number" id="deposit_required" name="deposit_required" class="form-control" title="Security deposit" value="{{$property->deposit_required}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="commercial_lease_term" class="form-label">Lease Term</label>
                            <input type="text" id="commercial_lease_term" name="commercial_lease_term" class="form-control" title="e.g., 1 year, 3 years" value="{{$property->commercial_lease_term}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="escalation_clause" class="form-label">Escalation Clause</label>
                            <input type="text" id="escalation_clause" name="escalation_clause" class="form-control" title="e.g., 10% annual increase" value="{{$property->escalation_clause}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
                            <label for="vat_tax_details" class="form-label">VAT/Tax Details</label>
                            <input type="text" id="vat_tax_details" name="vat_tax_details" class="form-control" title="Tax obligations" value="{{$property->vat_tax_details}}">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
							<label class="form-label">Fire Safety Compliance</label>
							<div class="form-check">
								<input type="radio" class="form-check-input" id="fire_safety_compliance_yes" name="fire_safety_compliance" value="Yes" {{ $property->fire_safety_compliance === 'Yes' ? 'checked' : '' }}>
								<label class="form-check-label" for="floor_plan_available_yes">Yes</label>
							</div>
							<div class="form-check">
								<input type="radio" class="form-check-input" id="fire_safety_compliance" name="fire_safety_compliance" value="No" {{ $property->fire_safety_compliance === 'No' ? 'checked' : '' }} >
								<label class="form-check-label" for="fire_safety_compliance_no">No</label>
							</div>
							<div class="invalid-feedback"></div>
						</div>
                    </div>
                </div>
            </div> -->
			 <input type="hidden" name="main_type" id="main_type" value="{{$main_type}}">
            <div class="mb-3 rounded">
                <div class="row justify-content-end">
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-outline-primary w-100">{{$type_name}}</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#!" class="btn btn-danger w-100 cancelBtn">Cancel</a>
                    </div>
                </div>
            </div>
			</form>
        </div>
    </div>
	@include('property.partials.loader_modal')
@endsection
@section('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

	$('.PropertyForm').on('submit', function (e) {
        e.preventDefault(); 
        var formData = new FormData(this);
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
		var myModal = new bootstrap.Modal(document.getElementById('loaderModal'));
		myModal.show();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
			cache:false,
            contentType: false, 
            processData: false,
            success: function (response) {
				if (response.status === 'success') {
					myModal.hide();
					$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
					var type = $('#main_type').val();
					if (type === 'projects') { 
						window.location.href = "{{ url('/projects/edit2') }}?property_id=" + response.property_id;
					} else if(type === 'customer') {
						window.location.href = "{{ url('/customer/properties') }}";
					}else{
						window.location.href = "{{ url('/properties') }}";
					}
				}
            },
             error: function (data) {
				if (data.status === 422) {	
					myModal.hide();				
					var errors = [];
					errors = data.responseJSON.errors
					$.each(errors, function(key, value) {				   
						$('#' + key).parent().addClass('has-danger');
						$('#' + key).addClass('is-invalid');
						$('#' + key).parent('.has-danger').find('.invalid-feedback').html(value);
						$('#' + key).next().children().children().css({
							"border": "1px solid #f86c6b"
						});
					})
				}
			}
        });
    });
	$(document).ready(function () {
        // Trigger file input on click
        $(".message span").on("click", function () {
            $("#image-input").click();
        });

        // Preview images
		
        $("#image-input").on("change", function (e) {
            let files = e.target.files;
            //$("#img-preview").empty(); // clear previous

            Array.from(files).forEach((file, index) => {
                if (!file.type.startsWith("image/")) return;

                let reader = new FileReader();
                reader.onload = function (event) {
                    let preview = `
                        <li class="preview-box" data-index="${index}">
                            <img src="${event.target.result}" alt="${file.name}">
                            <div class="preview-info">
                                <h5>${file.name}</h5>
                                <p>${(file.size / 1024).toFixed(1)} KB</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger btn-delete">Delete</button>
                        </li>
                    `;
                    $("#img-preview").append(preview);
                };
                reader.readAsDataURL(file);
            });
        });

        // Remove image preview on delete click
       
    });
	</script>
	<script>
 // On select change
 
    // $('#property_type').on('change', function() {
    //     var selectedName = $(this).find('option:selected').data('name');
    //     var selectedid = $(this).val();
    //     var sub_property_type_id = "{{$property->sub_property_type_id}}";

    //     if (selectedName === 'Commercial') {
    //         $('.CommercialSpaceDetails').show();
    //     } else {
    //         $('.CommercialSpaceDetails').hide();
    //     }
	// 	if (!selectedid) return;                // nothing chosen

    //     $.ajax({
    //         url:  "{{ route('get-sub-property-types') }}", 
    //         type: 'GET',
    //         data: { id: selectedid,sub_property_type_id:sub_property_type_id },            
    //         dataType: 'json',

    //         success: function (response) {
    //             if (response.status === 'success') {
	// 				$('.subproperty').removeClass("d-none");
    //                 $('.subproperty').html(response.data); 
										
    //             }else{
	// 				$('.subproperty').addClass("d-none");
	// 				$('.subproperty').html('');
					
	// 			}
                
    //         },

    //         error: function (xhr) {
    //             console.error(xhr);
                
    //         }
    //     });
    // });
	
   // $('#property_type').trigger('change');
	
	 $("#img-preview").on("click", ".btn-delete", function () {
        let id = $(this).data('id');
        let url = $(this).data('url');
		 let row = $(this);
		if (id && id !== 'undefined') {
		Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
					url: url,  
					type: 'POST', 
					data: {_token: $('meta[name="csrf-token"]').attr('content'),'id':id},
					success: function(response) {
						if(response.status == 'success'){
							row.closest("li").remove();
							$('#responseMessage').html('<div class="alert alert-success" id="responseMsg">' + response.message + '</div>');
							setTimeout(function () {
								var alert = document.getElementById('responseMsg');
								if (alert) {
									var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
									bsAlert.close();
								}
							}, 3000);
						}						
					},
					error: function(xhr) {
					   // alert('Error: ' + xhr.responseJSON.message);  // Show error message
					}
				});
            }
        });
		}else{
			
			$(this).closest("li").remove();
		}
    });
	$('#property_listing_type').on('change', function() {
        var selectedName = $(this).find('option:selected').data('name');
		
        if (selectedName === 'Rent') {
            $('.monthlyPriceSection').show();
			$('.priceSection').hide();
        } else {
			$('.monthlyPriceSection').hide();
            $('.priceSection').show();
        }
    });

    $('#property_listing_type').trigger('change');
	$('input[name="floor_plan_available"]').trigger('change');
	
	 $('input[name="floor_plan_available"]').on('change', function () {
        if ($(this).val() === 'Yes') {
            $('.UploadFloorPlan').removeClass('d-none');
        } else {
            $('.UploadFloorPlan').addClass('d-none');
        }
    });
	document.addEventListener('DOMContentLoaded', function () {
		const elements = document.querySelectorAll('[data-choices]');
		elements.forEach(function (el) {
			new Choices(el, {
				removeItemButton: true,
			});
		});
	});
	
</script>
@endsection