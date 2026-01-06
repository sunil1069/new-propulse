@extends('layouts.vertical', ['title' => 'Add Property', 'subTitle' => 'Real Estate'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')

<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

    <div class="row">
		<div id="responseMessage"></div>
		
        <div class="col-xl-12 col-lg-8 ">
		 <form action="{{route('properties.store2')}}" method="post" class="PropertyForm">
						@csrf
			<input type="hidden" name="property_id" value="{{$property_id}}">			
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Project Broucher</h4>
                </div>
                <div class="card-body">
                   
                       <div class="message text-center p-4 border rounded bg-light">
						<i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
						<h3 class="mt-4">Drop your images here, or <span class="text-primary" style="cursor:pointer;">click to browse</span></h3>
						<span class="text-muted fs-13">
							1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed
						</span>
						<input type="file" name="broucher_images[]" id="image-input" multiple hidden accept=".png,.jpg,.pdf">
					</div>
					<ul class="list-unstyled mt-4" id="img-preview"></ul>
                </div>
            </div>
			
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Property Location Services</h4>
                </div>
                <div class="card-body">
                    <div class="row">
					
						<div class="col-lg-3 mt-2">
                            <label for="location_type" class="form-label">Name</label>
                            <input type="text" id="location_name"  name="location[0][name]" class="form-control">
                         
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-3 mt-2">
                            <label for="location_type" class="form-label">Type</label>
                            <input type="text" id="location_type" name="location[0][type]"  class="form-control">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-3 mt-2">
							<label for="location_distance" class="form-label">Distance</label>
							<input type="text" id="location_distance" name="location[0][distance]" class="form-control">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-2 mt-4">
							
							<button id="addMore"class="btn btn-outline-primary w-100">Add More</button>
							<div class="invalid-feedback"></div>
                        </div>
                    </div>
                   <div id="appendFields"></div>
				</div>
			</div>
			 
			<div class="card">
                <div class="card-header">
                    <h4 class="card-title">Property Floor Plan</h4>
                </div>
                <div class="card-body">
                    <div class="row">
					
						<div class="col-lg-4 mt-2">
                            <label for="floor_plan_name" class="form-label">Name</label>
                            <input type="text" id="floor_plan_name" name="floor_plan[0][name]" class="form-control">
                         
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-3 mt-2">
                            <label for="floor_plan_name" class="form-label">Price</label>
                            <input type="number" id="floor_plan_price" name="floor_plan[0][price]" class="form-control">
                         
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-3 mt-2">
                            <label for="floor_plan_file" class="form-label">File</label>
                            <input type="file" id="floor_plan_file" name="floor_plan[0][file]" name=""class="form-control">
							<div class="invalid-feedback"></div>
                        </div>
						
						<div class="col-lg-2 mt-4">
							
							<button id="addMore2"class="btn btn-outline-primary w-100">Add More</button>
							<div class="invalid-feedback"></div>
                        </div>
                    </div>
                   <div id="appendFields2"></div>
				</div>
			</div>
			<div class="card">
				<div class="card-header">
					<h4 class="card-title">Property Details</h4>
				</div>
				<div class="card-body">
					<div class="row">
						 <div class="col-lg-4 mt-2">
							<label for="price_range" class="form-label">Price Range</label>
							<input type="text" id="price_range" name="price_range" class="form-control">
							<div class="invalid-feedback"></div>
                        </div>
						<div class="col-lg-4 mt-2">
								<label for="project_size" class="form-label">Project Size</label>
								<input type="text" id="project_size" name="project_size" class="form-control">
								<div class="invalid-feedback"></div>
							</div>
							<div class="col-lg-4 mt-2">
								<label for="launch_date" class="form-label">Launch Date</label>
								<input type="date" id="launch_date" name="launch_date" class="form-control">
								<div class="invalid-feedback"></div>
							</div>
							<div class="col-lg-4 mt-2">
								<label for="possession_status" class="form-label">Possession Status</label>
								<input type="text" id="possession_status" name="possession_status" class="form-control">
								<div class="invalid-feedback"></div>
							</div>
							<div class="col-lg-4 mt-2">
								<label for="configurations" class="form-label">Configurations</label>
								<input type="text" id="configurations" name="configurations" class="form-control">
								<div class="invalid-feedback"></div>
							</div>
							<div class="col-lg-4 mt-2">
								<label for="configurations" class="form-label">Upload Broucher PDF</label>
								<input type="file" id="broucher_pdf" name="broucher_pdf" class="form-control" accept=".pdf">
								<div class="invalid-feedback"></div>
							</div>
							
                        </div>
						
                </div>
            </div>
			 <div class="card">
				<div class="card-header"> 
					<h4 class="card-title">Property FAQs</h4>
				</div>
				<div class="card-body">
					<div class="faq-item row align-items-end" id="faqRow0">
						<div class="col-lg-4 mt-2">
							<label for="faq_question_0" class="form-label">Question</label>
							<input type="text" id="faq_question_0" name="faq[0][question]" class="form-control" placeholder="Enter question">
							<div class="invalid-feedback"></div>
						</div>
						<div class="col-lg-5 mt-2">
							<label for="faq_answer_0" class="form-label">Answer</label>
							<textarea id="faq_answer_0" name="faq[0][answer]" class="form-control" rows="2" placeholder="Enter answer"></textarea>
							<div class="invalid-feedback"></div>
						</div>
						<div class="col-lg-3 mt-4">
							<button type="button" id="addMoreFaq" class="btn btn-outline-primary w-100">Add More</button>
						</div>
					</div>

					<div id="appendFieldsFaq"></div>
				</div>
			</div>
			
			   
            <div class="mb-3 rounded">
                <div class="row justify-content-end ">
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-outline-primary w-100">Create Project</button>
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

@section('script-bottom')
    
@endsection
@section('after-scripts')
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
					window.location.href = "{{ url('/projects') }}";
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
  let index = 1;

  $('#addMore').on('click', function (e) {
    e.preventDefault();


    const rowId = `locationRow${index}`;

    const html = `
      <div class="row" id="${rowId}">
        <div class="col-lg-3 mt-2">
          <input type="text" name="location[${index}][name]" class="form-control" value="">
          <div class="invalid-feedback"></div>
        </div>
        <div class="col-lg-3 mt-2">
          <input type="text" name="location[${index}][type]" class="form-control" value="">
          <div class="invalid-feedback"></div>
        </div>
        <div class="col-lg-4 mt-2">
          <input type="text" name="location[${index}][distance]" class="form-control" value="">
          <div class="invalid-feedback"></div>
        </div>
        <div class="col-lg-2 mt-2">
          <button type="button" class="btn btn-outline-danger w-100 removeRowBtn" data-id="${rowId}">Remove</button>
        </div>
      </div>
    `;

    $('#appendFields').append(html);
    index++;
	
  });

  // Delegate remove button click
  $(document).on('click', '.removeRowBtn', function () {
    const rowId = $(this).data('id');
    $('#' + rowId).remove();
  });
</script>
<script>
  let index2 = 1;

  $('#addMore2').on('click', function (e) {
    e.preventDefault();

   
    const rowId = `floorPlanRow${index2}`;

    const html = `
      <div class="row" id="${rowId}">
        <div class="col-lg-4 mt-2">
          <input type="text" name="floor_plan[${index2}][name]" class="form-control" value="">
          <div class="invalid-feedback"></div>
        </div>
		<div class="col-lg-3 mt-2">
          <input type="number" name="floor_plan[${index2}][price]" class="form-control" value="">
          <div class="invalid-feedback"></div>
        </div>
        <div class="col-lg-3 mt-2">
          <input type="file" name="floor_plan[${index2}][file]" class="form-control" value="">
          <div class="invalid-feedback"></div>
        </div>
        <div class="col-lg-2 mt-2">
          <button type="button" class="btn btn-outline-danger w-100 removeRowBtn2" data-id="${rowId}">Remove</button>
        </div>
      </div>
    `;

    $('#appendFields2').append(html);
    index2++;

  });

  // Delegate remove button click
  $(document).on('click', '.removeRowBtn2', function () {
    const rowId = $(this).data('id');
    $('#' + rowId).remove();
  });
  
  
</script>
<script>
 let faqIndex = 1;

    $('#addMoreFaq').on('click', function (e) {
        e.preventDefault();

        const rowId = `faqRow${faqIndex}`;

        const html = `
            <div class="faq-item row align-items-end" id="${rowId}">
                <div class="col-lg-4 mt-2">
                    <input type="text" name="faq[${faqIndex}][question]" class="form-control" placeholder="Enter question">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-lg-5 mt-2">
                    <textarea name="faq[${faqIndex}][answer]" class="form-control" rows="2" placeholder="Enter answer"></textarea>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-lg-3 mt-2">
                    <button type="button" class="btn btn-outline-danger w-100 removeFaqBtn" data-id="${rowId}">Remove</button>
                </div>
            </div>
        `;

        $('#appendFieldsFaq').append(html);
        faqIndex++;
    });

    $(document).on('click', '.removeFaqBtn', function () {
        const rowId = $(this).data('id');
        $('#' + rowId).remove();
    });
</script>


@endsection