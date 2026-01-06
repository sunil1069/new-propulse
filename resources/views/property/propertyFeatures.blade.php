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

<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

   <div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add Property - Step <span id="stepNumber">1</span> / 4</h4>
        </div>
        <div class="card-body">
			
    <form action="{{ route('property.features') }}"  id="featureForm"
      method="post" class="PropertyFeature2" enctype="multipart/form-data">
    @csrf
       <input type="hidden" name="property_id" value="{{ request()->query('property_id') }}">
       
       
    <input type="hidden" name="current_step" id="current_step" value="2">
    <input type="hidden" name="main_type" id="main_type" value="{{ $main_type }}">
    
      <!-- STEP NAVIGATION -->
    <div class="d-flex justify-content-center mb-3">
        <div class="step mx-2 btn btn-sm btn-primary" id="stepBtn1">1</div>
        <div class="step mx-2 btn btn-sm btn-light" id="stepBtn2">2</div>
        <div class="step mx-2 btn btn-sm btn-light" id="stepBtn3">3</div>
        <div class="step mx-2 btn btn-sm btn-light" id="stepBtn4">4</div>
    </div>


    <!-- STEP 2: Features -->
    <div class="step-content" id="step2">
        <div class="card mt-3">
            <div class="card-header"><h4>Property Features</h4></div>
            <div class="card-body row">
                <div class="col-lg-6 mt-2">
                    <label for="parking_spaces">Parking Spaces</label>
                    <input type="number" class="form-control" id="parking_spaces" name="parking_spaces" 
                           >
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
                        @foreach($utilities as $utility)
                            <option value="{{ $utility->id }}" 
                                {{ isset($property) && in_array($utility->id, $utilities->pluck('id')->toArray()) ? 'selected' : '' }}>
                                {{ $utility->name }}
                            </option>
                        @endforeach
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
					
                <div class="col-lg-4 mt-2">
                    <label class="form-label d-block">Accessibility</label>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="accessibility_wheelchair" name="accessibility[]" value="Wheelchair-friendly"
								>
							<label class="form-check-label" for="accessibility_wheelchair">Wheelchair-friendly</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="accessibility_lift" name="accessibility[]" value="Lift"
							>
						<label class="form-check-label" for="accessibility_lift">Lift</label>
                    </div>
                </div>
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
<script>

$(document).ready(function() {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#nextBtn').on('click', function(e) {
        e.preventDefault();
        let form = $('.PropertyFeature2')[0];
        let formData = new FormData(form);

        $.ajax({
            url: "{{ route('property.features') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                if(response.status === 'success'){
                    window.location.href = "{{ route('property.pricing') }}?property_id=" + response.property_id;
                } else {
                    alert("Something went wrong!");
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert("Error while saving step 1 data");
            }
        });
    });

});

$(document).ready(function () {

    const currentStep = parseInt($("#current_step").val());
    $("#stepNumber").text(currentStep);

    for (let i = 1; i <= 4; i++) {
        if (i === currentStep) {
            $("#stepBtn" + i).removeClass("btn-light").addClass("btn-primary");
        } else {
            $("#stepBtn" + i).removeClass("btn-primary").addClass("btn-light");
        }
    }

   
    $("#prevBtn, .prevBtn").on("click", function (e) {
        e.preventDefault();

        const propertyId = $("input[name='property_id']").val();
        const step = parseInt($("#current_step").val());

        if (step === 1) {
           
            window.location.href = "{{ route('properties.create') }}";
        } else if (step === 2) {
        
            window.location.href = "{{ route('properties.create') }}?property_id=" + propertyId;
        } else if (step === 3) {
           
            window.location.href = "{{ route('property.features') }}?property_id=" + propertyId;
        } else if (step === 4) {
         
            window.location.href = "{{ route('property.pricing') }}?property_id=" + propertyId;
        }
    });

});

</script>
@endsection

