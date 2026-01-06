@extends('admin.layout.vertical', ['title' =>  __('messages.add_user.title'), 'subTitle' =>  __('messages.add_user.sub_title')])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

    <div class="row">
		
        <div class="col-xl-12 col-lg-8 ">
            <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf            

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('messages.add_user.add_user_photo') }}</h4>
                </div>
                <div class="card-body">
                   
                       <div class="message text-center p-4 border rounded bg-light">
						<i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
						<h3 class="mt-4">{{ __('messages.add_user.upload_message_title') }} <span class="text-primary" style="cursor:pointer;">{{ __('messages.add_user.upload_message') }}</span></h3>
						<span class="text-muted fs-13">
							{{ __('messages.add_user.upload_message_sub') }} 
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
                    <h4 class="card-title">{{ __('messages.add_user.user_information') }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="mb-3">
                                    <label for="full_name" class="form-label">{{ __('messages.add_user.user_name') }}<span class="starRequired">*</span></label>
                                    <input type="text" id="full_name" name="full_name" class="form-control @if($errors->has('full_name')) is-invalid @endif" 
									placeholder="{{ __('messages.add_user.user_name_placeholder') }}" value="{{old('full_name')}}">
									
                                    @if($errors->has('full_name'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('full_name') }}
                                        </div>
                                    @endif
                                </div>

                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="agent-email" class="form-label">{{ __('messages.add_user.user_email') }}<span class="starRequired">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control @if($errors->has('email')) is-invalid @endif"
                                        placeholder="{{ __('messages.add_user.user_email_placeholder') }}" value="{{old('email')}}">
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
                                    <label for="agent-number" class="form-label">{{ __('messages.add_user.user_phone_number') }}<span class="starRequired">*</span></label>
                                    <input type="number" id="phone_number" name="phone_number" 
									class="form-control @if($errors->has('phone_number')) is-invalid @endif"
                                        placeholder="{{ __('messages.add_user.user_phone_placeholder') }}" value="{{old('phone_number')}}">
										
                                    @if($errors->has('phone_number'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('phone_number') }}
                                        </div>
                                    @endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="properties-number" class="form-label">{{ __('messages.add_user.years_of_experience') }}</label>
                                    <input type="number" id="years_of_experience" name="years_of_experience" 
									class="form-control @if($errors->has('years_of_experience')) is-invalid @endif"
                                        placeholder="{{ __('messages.add_user.experience_placeholder') }}" value="{{old('years_of_experience')}}">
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
                                    <label for="agency-company" class="form-label">{{ __('messages.add_user.agency_company') }}<span class="starRequired">*</span></label>
                                    <input type="text" id="agency_company" name="agency_company" 
									class="form-control @if($errors->has('agency_company')) is-invalid @endif"
                                        placeholder="{{ __('messages.add_user.agency_company_placeholder') }}" value="{{old('agency_company')}}">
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
                                        placeholder="Enter National ID" value="{{old('national_id')}}">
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
									class="form-control @if($errors->has('company_reg_no')) is-invalid @endif" 
									placeholder="Enter Company Reg No." value="{{old('company_reg_no')}}">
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
						
						<label for="country" class="form-label">{{ __('messages.add_user.country') }}</label>
							<select class="form-control" id="country"name="country">
								<option value="">{{ __('messages.add_user.select_country') }}</option>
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
					<div class="col-lg-4">
                        <div class="mb-3">
                            <label for="city" class="form-label">{{ __('messages.add_user.city') }}</label>
                            <select class="form-control" id="city"name="city">
								<option value="">{{ __('messages.add_user.select_city') }}</option>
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
					
					<div class="col-lg-4">
                        <div class="mb-3">
                            <label for="zip_code" class="form-label">{{ __('messages.add_user.zip_code') }}<span class="starRequired">*</span></label>
                            <input type="text" id="zip_code" name="zip_code"
									class="form-control @if($errors->has('zip_code')) is-invalid @endif" placeholder="{{ __('messages.add_user.zip_code_placeholder') }}"
                                       value="{{old('zip_code')}}">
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
                                    <label for="office-address" class="form-label">{{ __('messages.add_user.user_office_address') }}</label>
                                    <textarea class="form-control @if($errors->has('office_address')) is-invalid @endif" id="office_address" name="office_address" rows="3" placeholder="{{ __('messages.add_user.office_address_placeholder') }}">{{old('office_address')}}</textarea>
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
                        <button type="submit" class="btn btn-outline-primary w-100">{{ __('messages.add_user.create_user') }}</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#" class="btn btn-danger w-100 cancelBtn">{{ __('messages.add_user.cancel') }}</a>
                    </div>
                </div>
            </div>

            </form>
        </div>
    </div>
@endsection
@section('after-scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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