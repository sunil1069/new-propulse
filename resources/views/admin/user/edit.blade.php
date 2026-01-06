@extends('admin.layout.vertical', ['title' => 'Edit Agents', 'subTitle' => 'Real Estate'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<style>
input[readonly] {
    background-color: #e9ecef; 
    color: #6c757d;           
    cursor: not-allowed;
}
</style>
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />


    <div class="row">
		<div id="responseMessage"></div>
        <div class="col-xl-12 col-lg-8 ">
            <form action="{{ route('admin.user.update', $agent->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')            

           
             <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Agent Photo</h4>
                </div>
                <div class="card-body">
                    
                       <div class="message text-center p-4 border rounded bg-light">
						<i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
						<h3 class="mt-4">Drop your images here, or <span class="text-primary" style="cursor:pointer;">click to browse</span></h3>
						<span class="text-muted fs-13">
							1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed
						</span>
						<input type="file" name="image" id="image-input" hidden accept=".png,.jpg">
					</div>
					<ul class="list-unstyled mt-4" id="img-preview">
						@if(!empty($agent->image_url))
						<li class="preview-box" data-index="0">
							<img src="{{@$agent->image_url}}" style="height: 50px; width: 50px;">
                            <div class="preview-info">
                                <h5></h5>
                                <p></p>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger btn-delete delete_img" data-id="{{$agent->id}}">Delete</button>
                        </li>
						@endif
					</ul>
					@if($errors->has('image'))
					<div class="invalid-feedback">
					{{ $errors->first('image') }}
						</div>
					@endif
                </div>
            </div>
          
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Agent Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="mb-3">
                                    <label for="agent-name" class="form-label">Agent Name<span class="starRequired">*</span></label>
                                    <input type="text" id="full_name" name="full_name" class="form-control @if($errors->has('full_name')) is-invalid @endif" placeholder="Agent Full Name" value="{{ old('full_name', $agent->full_name) }}">

                                    @if($errors->has('full_name'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('full_name') }}
                                        </div>
                                    @endif
                                </div>

                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="agent-email" class="form-label">Agent Email<span class="starRequired">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control @if($errors->has('email')) is-invalid @endif"
                                        placeholder="Enter Agent Email"
                                        value="{{ old('email', $agent->email) }}" readonly>
                                    @if($errors->has('email'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('email') }}
                                        </div>
                                    @endif    

                                </div>
                           
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="agent-number" class="form-label">Agent Phone Number<span class="starRequired">*</span></label>
                                    <input type="number" id="phone_number" name="phone_number" 
									class="form-control @if($errors->has('phone_number')) is-invalid @endif"
                                        placeholder="Enter Phone Number"
                                        value="{{ old('phone_number', $agent->phone_number) }}">
										@if($errors->has('phone_number'))
                                        <div class="invalid-feedback">
										{{ $errors->first('phone_number') }}
											</div>
										@endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="properties-number" class="form-label">Years of Experience</label>
                                    <input type="number" id="years_of_experience" name="years_of_experience" 
									class="form-control @if($errors->has('years_of_experience')) is-invalid @endif"
                                        placeholder="Enter Years of Experience"
                                        value="{{ old('years_of_experience', $agent->years_of_experience) }}">
										@if($errors->has('years_of_experience'))
                                        <div class="invalid-feedback">
										{{ $errors->first('years_of_experience') }}
                                        </div>
										@endif
                        </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            
                                <div class="mb-3">
                                    <label for="agency-company" class="form-label">Agency Company<span class="starRequired">*</span></label>
                                    <input type="text" id="agency_company" name="agency_company" 
									class="form-control @if($errors->has('agency_company')) is-invalid @endif"
                                        placeholder="Enter Agency Company"
                                        value="{{ old('agency_company', $agent->agency_company) }}">
										@if($errors->has('agency_company'))
                                        <div class="invalid-feedback">
										{{ $errors->first('agency_company') }}
                                        </div>
										@endif
                                </div>
                            
                        </div>
                        <div class="col-lg-4">
                           
                                <div class="mb-3">
                                    <label for="national-id" class="form-label">National ID<span class="starRequired">*</span></label>
                                    <input type="text" id="national_id" name="national_id" 
									class="form-control @if($errors->has('national_id')) is-invalid @endif"
                                        placeholder="Enter National ID"
                                        value="{{ old('national_id', $agent->national_id) }}">
										@if($errors->has('national_id'))
                                        <div class="invalid-feedback">
										{{ $errors->first('national_id') }}
                                        </div>
										@endif
                                </div>
                           
                        </div>
                   
                        <div class="col-lg-4">
                           
                                <div class="mb-3">
                                    <label for="company-reg-no" class="form-label">Company Reg No.<span class="starRequired">*</span></label>
                                    <input type="text" id="company_reg_no" name="company_reg_no" 
									class="form-control @if($errors->has('company_reg_no')) is-invalid @endif" placeholder="Enter Company Reg No."
                                    value="{{ old('company_reg_no', $agent->company_reg_no) }}">
									@if($errors->has('company_reg_no'))
                                        <div class="invalid-feedback">
										{{ $errors->first('company_reg_no') }}
                                        </div>
										@endif
                                </div>
                           
                        </div>
                         </div>
						 <div class="row">
                       <div class="col-lg-4">
                        <div class="mb-3">
                            <label for="country" class="form-label">Country</label>
                            <select class="form-control" id="country"name="country">
								<option value="">Choose a Country</option>
								@foreach($countries as $country)
								<option value="{{$country->name}}" {{ $agent->country === $country->name ? 'selected' : '' }} >{{$country->name}}</option>
								@endforeach
							</select>
							@if($errors->has('country'))
							<div class="invalid-feedback">
							{{ $errors->first('country') }}
								</div>
							@endif
                        </div>
                    </div>
					<div class="col-lg-4">
                        <div class="mb-3">
                            <label for="city" class="form-label">City</label>
                            <select class="form-control" id="city"name="city">
								<option value="">Choose a City</option>
								@foreach($districts as $district)
								<option value="{{$district->name}}" {{ $agent->city === $district->name ? 'selected' : '' }} >{{$district->name}}</option>
								@endforeach
							</select>
							@if($errors->has('city'))
							<div class="invalid-feedback">
							{{ $errors->first('city') }}
								</div>
							@endif
                        </div>
                    </div>
					
					<div class="col-lg-4">
                        <div class="mb-3">
                            <label for="zip_code" class="form-label">Zip Code<span class="starRequired">*</span></label>
                            <input type="text" id="zip_code" name="zip_code"
									class="form-control @if($errors->has('zip_code')) is-invalid @endif"
                                       value="{{ $agent->zip_code }}">
							@if($errors->has('zip_code'))
							<div class="invalid-feedback">
							{{ $errors->first('zip_code') }}
								</div>
							@endif
                        </div>
                    </div>
                         </div>
                        <div class="row">
                        <div class="col-lg-12">
                           
                                <div class="mb-3">
                                    <label for="office-address" class="form-label">Agent Office Address</label>
                                    <textarea class="form-control @if($errors->has('office_address')) is-invalid @endif" id="office_address" name="office_address" rows="3" placeholder="Enter Office address">{{ old('office_address', $agent->office_address) }}</textarea>
									@if($errors->has('office_address'))
                                        <div class="invalid-feedback">
										{{ $errors->first('office_address') }}
                                        </div>
										@endif
								</div>
                            
                        </div>
						
                      </div>
                    </div>
                    </div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-2">
                        <button type="submit" class="btn btn-outline-primary w-100">Update Agent</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#!" class="btn btn-danger w-100 cancelBtn">Cancel</a>
                    </div>
                </div>
            </div>

            </form>
        </div>
    </div>
@endsection
@section('after-scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

	$(document).ready(function () {
        // Trigger file input on click
        $(".message span").on("click", function () {
            $("#image-input").click();
        });

        // Preview images
        $("#image-input").on("change", function (e) {
            let files = e.target.files;
            $("#img-preview").empty(); // clear previous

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
	 $("#img-preview").on("click", ".btn-delete", function () {
            
        
        let id = $(this).data('id');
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
					url: "{{url('/admin/delete-agent-img')}}",  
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
	
	</script>
@endsection