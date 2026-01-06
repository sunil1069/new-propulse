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
} else {
	$title = $isEdit ? 'Edit Property' : 'Add Property';
	$subTitle = 'Property List';
	$link = '/properties';
}

@endphp
@extends('layouts.vertical', ['title' => $title, 'subTitle' => $subTitle,'link'=>$link])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')


<form method="POST" action="{{ route('property.save-step3') }}" class="PricingForm" id="PricingForm">
    @csrf
   <input type="hidden" name="current_step" id="current_step" value="3">
           <input type="hidden" name="property_id" value="{{ $property->id }}">

<div class="d-flex justify-content-center mb-3">
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn1">1</div>
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn2">2</div>
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn3">3</div>
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn4">4</div>
</div>

   <div class="step-content" id="step3">
        <div class="card-header">
            <h5 class="card-title">Property Pricing</h5>
        </div>
        <div class="card-body row">
            <div class="col-lg-4 mt-2">
               <label for="weekday">Weekday<span class="starRequired">*</span></label>
                <input type="text" id="weekday" name="weekday" class="form-control">
            </div>
            <div class="col-lg-4 mt-2">
              <label for="weekendprice">Weekend Price</label>
                <input type="text" id="weekendprice" name="weekendprice" class="form-control">
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-between">
        <button type="button" class="btn btn-secondary prevBtn">Back</button>
        <button type="button" class="btn btn-primary nextBtn" id="nextBtn">Save & Next</button>
    </div>
</form>



@include('property.partials.loader_modal')
@endsection

@section('script-bottom')
    
@endsection
@section('after-scripts')
<script>

$(document).ready(function() {

    $('#nextBtn').on('click', function(e) {
        e.preventDefault();
       
        let form = $('.PricingForm')[0];
        let formData = new FormData(form);
        formData.append('_token', $('input[name=_token]').val());
        $.ajax({
             url: "{{ route('property.save-step3') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);

               if(response.status === 'success'){
         
           window.location.href = "{{ route('property.gallery') }}?property_id=" + response.property_id;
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
            window.location.href = "{{ route('property.step2') }}?property_id=" + propertyId;
        } else if (step === 4) {
           
            window.location.href = "{{ route('property.pricing') }}?property_id=" + propertyId;
        }
    });

});


</script>
@endsection


