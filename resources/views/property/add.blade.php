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
			
    <form action="{{ isset($property) ? route('properties.update', $property->id) : $property_url }}" 
      method="post" class="PropertyForm" enctype="multipart/form-data">
        @csrf
        @if(isset($property))
            @method('PUT')
        @endif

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

            @if(($main_type === 'properties') && ($user_type === 'admin'))
            <div class="col-lg-4 mt-8">
                <label for="project_id" class="form-label">Project</label>
                <select class="form-control" id="project_id" name="project_id">
                    <option value="">Choose Project</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" 
                            {{ isset($property) && $property->project_id == $project->id ? 'selected' : '' }}>
                            {{ $project->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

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

            <div class="col-lg-4 mt-2">
                <label for="property_listing_type" class="form-label">Listing Type<span class="starRequired">*</span></label>
                <select class="form-control" id="property_listing_type" name="property_listing_type">
                   
                </select>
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

    <!-- STEP 2: Features -->
    <div class="step-content d-none" id="step2">
        <div class="card mt-3">
            <div class="card-header"><h4>Property Features</h4></div>
            <div class="card-body row">
                <div class="col-lg-6 mt-2">
                    <label for="parking_spaces">Parking Spaces</label>
                    <input type="number" class="form-control" id="parking_spaces" name="parking_spaces" 
                           value="{{ old('parking_spaces', $property->parking_spaces ?? '') }}">
                </div>

                <div class="col-lg-6 mt-2">
                    <label for="amenities">Amenities</label>
                    <select class="form-control" id="amenities" name="amenities[]" multiple data-choices>
                        @foreach($amenities as $amenity)
                            <option value="{{ $amenity->id }}" 
                                {{ isset($property) && in_array($amenity->id, $amenities->pluck('id')->toArray()) ? 'selected' : '' }}>
                                {{ $amenity->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-6 mt-2">
                    <label for="utilities">Utilities</label>
                    <select class="form-control" id="utilities" name="utilities[]" multiple data-choices>
                       
                    </select>
                </div>

                <div class="col-lg-6 mt-2">
                    <label for="additional_features">Additional Features</label>
                    <select class="form-control" id="additional_features" name="additional_features[]" multiple data-choices>
                        @foreach($additionalFeatures as $feature)
                            <option value="{{ $feature->id }}" 
                                {{ isset($property) && in_array($feature->id, $additionalFeatures->pluck('id')->toArray()) ? 'selected' : '' }}>
                                {{ $feature->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
					@php
						$accessibilities = isset($property->accessibility) && $property->accessibility ? explode(',', $property->accessibility) : [];
					@endphp
                <div class="col-lg-4 mt-2">
                    <label class="form-label d-block">Accessibility</label>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="accessibility_wheelchair" name="accessibility[]" value="Wheelchair-friendly"
								{{ in_array('Wheelchair-friendly', $accessibilities) ? 'checked' : '' }}>
							<label class="form-check-label" for="accessibility_wheelchair">Wheelchair-friendly</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="accessibility_lift" name="accessibility[]" value="Lift"
							{{ in_array('Lift', $accessibilities) ? 'checked' : '' }}>
						<label class="form-check-label" for="accessibility_lift">Lift</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STEP 3: Pricing -->
    <div class="step-content d-none" id="step3">
        <h5>Pricing</h5>
        <div class="row mt-2">
            <div class="col-lg-4 mt-2">
                <label for="weekday">Weekday<span class="starRequired">*</span></label>
                <input type="text" id="weekday" name="weekday" class="form-control" 
                       value="{{ old('weekday', $property->weekday ?? '') }}">
            </div>
            <div class="col-lg-4 mt-2">
                <label for="weekendprice">Weekend Price</label>
                <input type="text" id="weekendprice" name="weekendprice" class="form-control" 
                       value="{{ old('weekendprice', $property->weekendprice ?? '') }}">
            </div>
        </div>
    </div>

    <!-- STEP 4: Image Gallery -->
    <div class="step-content d-none" id="step4">
        <div class="card mt-3">
            <div class="card-header"><h4>Add Property Photo</h4></div>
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
                   @if(isset($property->images) && $property->images->count() > 0)
						@foreach($property->images as $image)
							<img src="{{ $image->image_url ?? '' }}" alt="Property Image">
						@endforeach
					@endif
                </ul>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="mt-3 d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" id="prevBtn">Back</button>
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
						window.location.href = "{{ url('/projects/create2') }}?property_id=" + response.property_id;

					}else if(type === 'customer') {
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
           // $("#img-preview").empty(); // clear previous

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
        $("#img-preview").on("click", ".btn-delete", function () {
            $(this).closest("li").remove();
        });
    });
	</script>
	<script>
 // On select change
   
    // Optional: trigger it on page load in case of edit form
   // $('#property_type').trigger('change');
	
   
	
	$('#property_listing_type').on('change', function() {
        var selectedName = $(this).find('option:selected').data('name');

        if (selectedName === 'Rent') {
            $('.monthlyPriceSection').show();
			$('.priceSection').hide();
        } else {
            $('.priceSection').show();
			$('.monthlyPriceSection').hide();
        }
    });
    $('#property_listing_type').trigger('change');
	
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


$(document).ready(function () {
    let currentStep = 1;
    const totalSteps = 4;

    // Show initial step
    showStep(currentStep);

    // Next button
    $("#nextBtn").click(function () {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
        }
    });

    // Prev button
    $("#prevBtn").click(function () {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });

   
    $(".step").click(function () {
        let stepId = $(this).attr("id");
        let stepNum = stepId.replace("stepBtn", "");
        currentStep = parseInt(stepNum);
        showStep(currentStep);
    });


    function showStep(step) {
			$("#current_step").val(step);
        $(".step-content").addClass("d-none");
        $("#step" + step).removeClass("d-none");
        $("#stepNumber").text(step);
        $(".step").removeClass("btn-primary").addClass("btn-light");
        $("#stepBtn" + step).removeClass("btn-light").addClass("btn-primary");

        if (step === 1) {
            $("#prevBtn").hide();
            $("#nextBtn").show();
            $("#submitBtn").addClass("d-none");
        } else if (step === totalSteps) {
            $("#prevBtn").show();
            $("#nextBtn").hide();
            $("#submitBtn").removeClass("d-none");
        } else {
            $("#prevBtn").show();
            $("#nextBtn").show();
            $("#submitBtn").addClass("d-none");
        }
    }

    $("#prevBtn").hide();
});
</script>
@endsection

