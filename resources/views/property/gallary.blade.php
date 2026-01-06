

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

<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />


<form method="POST" action="{{ route('property.saveGallery') }}" class="PropertyForm" id="galleryForm">
    @csrf
   	<input type="hidden" name="current_step" id="current_step" value="4">
      <input type="hidden" name="property_id" value="{{ request('property_id') }}">
<div class="d-flex justify-content-center mb-3">
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn1">1</div>
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn2">2</div>
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn3">3</div>
    <div class="step mx-2 btn btn-sm btn-light" id="stepBtn4">4</div>
</div>
 <div class="step-content" id="step4">
        <div class="card mt-3">
            <div class="card-header"><h4>Add Property Photo</h4></div>
            <div class="card-body">
                <div class="message text-center p-4 border rounded bg-light">
                    <i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
                   
                     <h3><label for="image-input" class="text-primary" style="cursor:pointer;">click to browse</label></h3>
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

    <div class="mt-3 d-flex justify-content-between">
        <button type="button" class="btn btn-secondary prevBtn">Back</button>
        <button type="submit" class="btn btn-success">Submit</button>
    </div>
</form>
@include('property.partials.loader_modal')
@endsection

@section('script-bottom')
    
@endsection
@section('after-scripts')
<script>

$(document).ready(function() {
    $('#galleryForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this); 

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                alert(response.message);

                if(response.status === 'success'){
                    window.location.href = "{{ url('properties') }}";
                } 
              
                let files = $('#image-input')[0].files;
                $('#img-preview').empty();
                $.each(files, function(index, file) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        $('#img-preview').append('<img src="'+e.target.result+'" alt="Property Image" style="max-width:150px; margin:5px;">');
                    }
                    reader.readAsDataURL(file);
                });
            },
            error: function(xhr) {
                let err = xhr.responseJSON?.message || 'Something went wrong';
                alert('Error: ' + err);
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