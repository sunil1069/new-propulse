@php
$title = 'Add Property';
$subTitle = 'Property List';
$link = '/properties';
$main_type = request()->segment(1);
$isEdit = isset($property);
if($main_type === 'projects'){
	$title = 'Add Project';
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
    $main_type = request()->segment(1); 
    $type_name = ($main_type === 'projects' ? 'Project' : 'Submit Listing');

	if (Auth::guard('customer')->check()) {
		$property_url = route('customer.properties.store');
		
	}else{
		$property_url = route('properties.store');
	}	
@endphp
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

   <div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add Property - Step <span id="stepNumber">1</span> / 4</h4>
        </div>
        <div class="card-body">
			
   <form action="" id="featureForm" method="post" class="PropertyFeature" enctype="multipart/form-data">

        @csrf
        

    <input type="hidden" name="current_step" id="current_step" value="1">
    <input type="hidden" name="main_type" id="main_type" value="{{ $main_type }}">

    <!-- STEP NAVIGATION -->
    <div class="d-flex justify-content-center mb-3">
        <div class="step mx-2 btn btn-sm btn-primary" id="stepBtn1">1</div>
        <div class="step mx-2 btn btn-sm btn-light" id="stepBtn2">2</div>
        <div class="step mx-2 btn btn-sm btn-light" id="stepBtn3">3</div>
        <div class="step mx-2 btn btn-sm btn-light" id="stepBtn4">4</div>
    </div>
    

    <!-- STEP 1: Property Details + Address -->
    <div class="step-content" id="step1">
        <div class="card-header">
            <h5 class="card-title">Property Details</h5>
        </div>
        <div class="row">
            <div class="col-lg-4 mt-2">
                <label for="title" class="form-label">Property Title</label>
                <input type="text" id="title" name="title" class="form-control" 
                       value="{{ old('title', $property->title ?? '') }}">
            </div>

            <div class="col-lg-4 mt-2 lease_term">
                <label for="lease_term" class="form-label">Lease Term</label>
                <input type="number" id="lease_term" name="lease_term" class="form-control"
                       value="{{ old('lease_term', $property->lease_term ?? '') }}">
            </div>

           

            <div class="col-lg-4 mt-2">
                <label for="bedrooms" class="form-label">Bedrooms</label>
                <input type="number" id="bedrooms" name="bedrooms" class="form-control" 
                       value="{{ old('bedrooms', $property->bedrooms ?? '') }}">
            </div>

            <div class="col-lg-4 mt-2">
                <label for="bathrooms" class="form-label">Bathrooms</label>
                <input type="number" id="bathrooms" name="bathrooms" class="form-control" 
                       value="{{ old('bathrooms', $property->bathrooms ?? '') }}">
            </div>

            <div class="col-lg-4 mt-2">
                <label for="bed" class="form-label">Bed</label>
                <input type="number" id="bed" name="bed" class="form-control" 
                       value="{{ old('bed', $property->bed ?? '') }}">
            </div>

            <div class="col-lg-4 mt-2">
                <label for="floor_unit_no" class="form-label">Floor/Unit No.<span class="starRequired">*</span></label>
                <input type="text" id="floor_unit_no" name="floor_unit_no" class="form-control" 
                       value="{{ old('floor_unit_no', $property->floor_unit_no ?? '') }}">
            </div>

            
        </div>

        <!-- Property Address -->
        <div class="card-header mt-3">
            <h5 class="card-title">Property Address Information</h5>
        </div>
        <div class="row mt-2">
            <div class="col-lg-4">
                <label for="district">District<span class="starRequired">*</span></label>
                <select class="form-control" id="district" name="district">
                    <option value="">Choose a District</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->id }}" 
						{{ isset($property) && $property->district_id == $district->id ? 'selected' : '' }}>
						{{ $district->name }}
					</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-4">
                <label for="country">Country<span class="starRequired">*</span></label>
                <select class="form-control" id="country" name="country">
                    <option value="">Choose a Country</option>
                    @foreach($countries as $country)
                       <option value="{{ $country->id }}" 
						{{ isset($property) && $property->country_id == $country->id ? 'selected' : ($country->name=='Uganda' ? 'selected' : '') }}>
						{{ $country->name }}
					</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-4">
                <label for="zip_code">Zip Code<span class="starRequired">*</span></label>
                <input type="text" id="zip_code" name="zip_code" class="form-control" 
                       value="{{ old('zip_code', $property->zip_code ?? '') }}">
            </div>

            <div class="col-lg-4 mt-2">
                <label for="location">Address<span class="starRequired">*</span></label>
                <input type="text" id="location" name="location" class="form-control" 
                       value="{{ old('location', $property->location ?? '') }}">
            </div>

            <div class="col-lg-4 mt-2">
                <label for="city">City</label>
                <input type="text" id="city" name="city" class="form-control" 
                       value="{{ old('city', $property->city ?? '') }}">
            </div>

            <div class="col-lg-4 mt-2">
                <label for="google_map_pin">Google Map Pin</label>
                <input type="text" id="google_map_pin" name="google_map_pin" class="form-control" 
                       value="{{ old('google_map_pin', $property->google_map_pin ?? '') }}">
            </div>

            <div class="col-lg-12 mt-2">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description">{{ old('description', $property->description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="mt-3 d-flex justify-content-between">
        
        <button type="button" class="btn btn-primary" id="nextBtn">Save & Next</button>
        <button type="submit" class="btn btn-success d-none" id="submitBtn">Submit</button>
    </div>
</form>
        </div>
    </div>
</div>
	@include('property.partials.loader_modal')
@endsection

@section('script-bottom')
    
@endsection
@section('after-scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>



</script>
@endsection

