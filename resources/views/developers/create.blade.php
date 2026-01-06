@extends('layouts.vertical', ['title' => 'Add Developer', 'subTitle' => 'Developer'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />
    <div class="row">
       
        <div class="col-xl-12 col-lg-12 ">
            <form action="{{ route('developers.store') }}" method="POST" enctype="multipart/form-data" >
         @csrf               
             <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Developer Photo</h4>
                </div>
                <div class="card-body">
                   
                       <div class="message text-center p-4 border rounded bg-light">
						<i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
						<h3 class="mt-4">Drop your images here, or <span class="text-primary" style="cursor:pointer;">click to browse</span></h3>
						<span class="text-muted fs-13">
							1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed
						</span>
						<input type="file" name="image" id="image-input" hidden accept=".png,.jpg" class="@if($errors->has('image')) is-invalid @endif">
					</div>
					<ul class="list-unstyled mt-4" id="img-preview"></ul>
					@if($errors->has('image'))
					<div class="invalid-feedback">
					{{ $errors->first('image') }}
						</div>
					@endif
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Developer Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="mb-3">
                                    <label for="company_name" class="form-label">Company Name<span style="color:red">*</span></label>
                                    <input type="text" id="company_name" 
									class="form-control @if($errors->has('company_name')) is-invalid @endif" 
									name="company_name" value="{{ old('company_name') }}">
                                    @if($errors->has('company_name'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('company_name') }}
                                        </div>
                                    @endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="registration_number" class="form-label">Registration Number<span style="color:red">*</span></label>
                                    <input type="text" id="registration_number" name="registration_number" 
									class="form-control @if($errors->has('registration_number')) is-invalid @endif"
                                        value="{{ old('registration_number') }}">
                                    @if($errors->has('registration_number'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('registration_number') }}
                                        </div>
                                    @endif   
                                </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="national_id" class="form-label">National ID</label>
                                    <input type="number" id="national_id" name="national_id"
									class="form-control @if($errors->has('national_id')) is-invalid @endif"
                                          value="{{ old('national_id') }}">
										 @if($errors->has('national_id'))
                                        <div class="invalid-feedback">
										{{ $errors->first('national_id') }}
											</div>
										@endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                          
                                <div class="mb-3">
                                    <label for="contact_person" class="form-label">Contact Person<span style="color:red">*</span></label>
                                    <input type="text" id="contact_person" name="contact_person"
									class="form-control @if($errors->has('contact_person')) is-invalid @endif"
                                         value="{{ old('contact_person') }}">
										@if($errors->has('contact_person'))
                                        <div class="invalid-feedback">
										{{ $errors->first('contact_person') }}
											</div>
										@endif
                                </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="mb-3">
                                    <label for="phone_number" class="form-label">Phone Number<span style="color:red">*</span></label>
                                     <input type="text" id="phone_number" name="phone_number"
									class="form-control @if($errors->has('phone_number')) is-invalid @endif"
                                        value="{{ old('phone_number') }}">
									@if($errors->has('phone_number'))
									<div class="invalid-feedback">
									{{ $errors->first('phone_number') }}
										</div>
									@endif
								</div>
                            
                        </div>
                    
                    
                    <!-- Preferred Contact -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address<span style="color:red">*</span></label>
                            <input type="email" id="email" name="email"
									class="form-control @if($errors->has('email')) is-invalid @endif"
                                         value="{{ old('email') }}">
							@if($errors->has('email'))
							<div class="invalid-feedback">
							{{ $errors->first('email') }}
								</div>
							@endif
                        </div>
                    </div>
                    </div>
					<div class="row">
                    <!-- Role -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="office_location" class="form-label">Office Location</label>
                            <input type="text" id="office_location" name="office_location"
									class="form-control @if($errors->has('office_location')) is-invalid @endif"
                                         value="{{ old('office_location') }}">
							@if($errors->has('office_location'))
							<div class="invalid-feedback">
							{{ $errors->first('office_location') }}
								</div>
							@endif
                        </div>
                    </div>
					<div class="col-lg-6">
                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" id="website" name="website"
									class="form-control @if($errors->has('website')) is-invalid @endif"
                                        value="{{ old('website') }}">
							@if($errors->has('website'))
							<div class="invalid-feedback">
							{{ $errors->first('website') }}
								</div>
							@endif
                        </div>
                    </div>
                </div>
				<div class="row">
                    <!-- Role -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="properties_to_list" class="form-label">Properties To List</label>
                            <input type="number" id="properties_to_list" name="properties_to_list"
									class="form-control @if($errors->has('properties_to_list')) is-invalid @endif"
                                         value="{{ old('properties_to_list') }}">
							@if($errors->has('properties_to_list'))
							<div class="invalid-feedback">
							{{ $errors->first('properties_to_list') }}
								</div>
							@endif
                        </div>
                    </div>
					<div class="col-lg-6">
                        <div class="mb-3">
                            <label for="ongoing_projects" class="form-label">Ongoing Projects</label>
                            <input type="number" id="ongoing_projects" name="ongoing_projects"
									class="form-control @if($errors->has('ongoing_projects')) is-invalid @endif"
                                         value="{{ old('ongoing_projects') }}">
							@if($errors->has('ongoing_projects'))
							<div class="invalid-feedback">
							{{ $errors->first('ongoing_projects') }}
								</div>
							@endif
                        </div>
                    </div>
					<div class="col-lg-6">
                        <div class="mb-3">
                            <label for="country" class="form-label">Country</label>
                           <select class="form-control" id="country"name="country">
								<option value="">Choose a country</option>
								@foreach($countries as $country)
								<option value="{{$country->id}}">{{$country->name}}</option>
								@endforeach
							</select>
							@if($errors->has('country'))
							<div class="invalid-feedback">
							{{ $errors->first('country') }}
								</div>
							@endif
                        </div>
                    </div>
					<div class="col-lg-6">
                        <div class="mb-3">
                            <label for="city" class="form-label">City</label>
                           <select class="form-control" id="city"name="city">
								<option value="">Choose a City</option>
								@foreach($districts as $district)
								<option value="{{$district->name}}">{{$district->name}}</option>
								@endforeach
							</select>
							@if($errors->has('city'))
							<div class="invalid-feedback">
							{{ $errors->first('city') }}
								</div>
							@endif
                        </div>
                    </div>
					
					<div class="col-lg-6">
                        <div class="mb-3">
                            <label for="zip_code" class="form-label">Zip Code<span style="color:red">*</span></label>
                            <input type="text" id="zip_code" name="zip_code"
									class="form-control @if($errors->has('zip_code')) is-invalid @endif"
                                       >
							@if($errors->has('zip_code'))
							<div class="invalid-feedback">
							{{ $errors->first('zip_code') }}
								</div>
							@endif
                        </div>
                    </div>
                </div>
                
                </div>
            </div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-outline-primary w-100">Create Developer</button>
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
        $("#img-preview").on("click", ".btn-delete", function () {
            $(this).closest("li").remove();
        });
    });

	</script>
@endsection

