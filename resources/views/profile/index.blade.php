@extends('layouts.vertical', ['title' => __('messages.user_profile.title'), 'subTitle' => __('messages.user_profile.sub_title')])


@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

<style>
input[readonly] {
    background-color: #e9ecef; 
    color: #6c757d;           
    cursor: not-allowed;
}

</style>
    <div class="row">
		<div id="responseMessage"></div>
		
		 <div class="col-xl-3 col-lg-4">
	<form action="{{route('upload-profile-img')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-body text-center">
            <div class="position-relative d-inline-block">
                <img src="{{ @$user->image_url }}" alt="" id="profileImagePreview"
                    class="avatar-lg rounded-3 border border-light border-3">

                <!-- Camera Icon -->
                <label for="profileImageInput" class="position-absolute bottom-0 end-0 bg-white p-1 rounded-circle shadow" style="cursor:pointer;">
                    <iconify-icon icon="mdi:camera" class="fs-20 text-dark"></iconify-icon>
                </label>
				 <input type="hidden" name="user_id" value="{{$user->id}}">
                <input type="file" name="image" id="profileImageInput" class="d-none" accept=".png,.jpg">
            </div>

            <div class="mt-3">
                <a href="#!" class="text-dark fw-medium fs-16">{{ @$user->name }}</a>
                <p class="mb-0">{{ @$user->email }}</p>
            </div>

            <p class="mt-3 d-flex align-items-center justify-content-center gap-2 mb-2">
                <iconify-icon icon="solar:home-bold-duotone" class="fs-18 text-primary"></iconify-icon>
                {{@$countProperty}}  {{ __('messages.user_profile.profile_count') }}
            </p>
            <p class="d-flex align-items-center justify-content-center gap-2 mt-2">
                <iconify-icon icon="solar:map-point-wave-bold-duotone" class="fs-18 text-primary"></iconify-icon>
                {{ @$user->office_address }}
            </p>
        </div>

        <div class="card-footer bg-light-subtle">
            <div class="row g-2">
                <div class="col-lg-6">
                    <button type="submit" class="btn btn-outline-primary w-100">{{ __('messages.user_profile.edit_button') }} </button>
                </div>
                <div class="col-lg-6">
                    <a href="#" class="btn btn-danger w-100 cancelBtn">{{ __('messages.user_profile.cancel') }}</a>
                </div>
            </div>
        </div>
    </div>
</form>

        </div>

        <div class="col-xl-9 col-lg-8 ">
        
            <form action="{{ route('save-profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                        
			 <input type="hidden" name="user_id" value="{{$user->id}}">
           
            
           
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('messages.user_profile_info.heading') }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="mb-3">
                                    <label for="agent-name" class="form-label">{{ __('messages.user_profile_info.name') }} <span class="starRequired">*</span></label>
                                    <input type="text" id="full_name" name="full_name" class="form-control @if($errors->has('full_name')) is-invalid @endif" placeholder="{{ __('messages.user_profile_info.placeholder.name') }}" value="{{ old('full_name', $user->full_name) }}">

                                    @if($errors->has('full_name'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('full_name') }}
                                        </div>
                                    @endif
                                </div>

                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="agent-email" class="form-label">{{ __('messages.user_profile_info.email') }}<span class="starRequired">*</span></label>
                                    <input type="email" id="email" name="email" 
									class="form-control @if($errors->has('email')) is-invalid @endif"
                                        placeholder="{{ __('messages.user_profile_info.placeholder.email') }} "
                                        value="{{ old('email', $user->email) }}" readonly>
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
                                    <label for="agent-number" class="form-label">{{ __('messages.user_profile_info.phone') }}<span class="starRequired">*</span></label>
                                    <input type="number" id="phone_number" name="phone_number" 
									class="form-control @if($errors->has('phone_number')) is-invalid @endif"
                                        placeholder="{{ __('messages.user_profile_info.placeholder.phone') }}"
                                        value="{{ old('phone_number', $user->phone_number) }}">
										@if($errors->has('phone_number'))
                                        <div class="invalid-feedback">
										{{ $errors->first('phone_number') }}
											</div>
										@endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="properties-number" class="form-label">{{ __('messages.user_profile_info.experience') }}</label>
                                    <input type="number" id="years_of_experience" name="years_of_experience" 
									class="form-control @if($errors->has('years_of_experience')) is-invalid @endif"
                                        placeholder="{{ __('messages.user_profile_info.placeholder.experience') }}"
                                        value="{{ old('years_of_experience', $user->years_of_experience) }}">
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
                                    <label for="agency-company" class="form-label">{{ __('messages.user_profile_info.agency') }}<span class="starRequired">*</span></label>
                                    <input type="text" id="agency_company" name="agency_company" 
									class="form-control @if($errors->has('agency_company')) is-invalid @endif"
                                        placeholder="{{ __('messages.user_profile_info.placeholder.agency') }}"
                                        value="{{ old('agency_company', $user->agency_company) }}">
										@if($errors->has('agency_company'))
                                        <div class="invalid-feedback">
										{{ $errors->first('agency_company') }}
                                        </div>
										@endif
                                </div>
                            
                        </div>
                        <div class="col-lg-4">
                           
                                <div class="mb-3">
                                    <label for="national-id" class="form-label">{{ __('messages.user_profile_info.national_id') }}<span class="starRequired">*</span></label>
                                    <input type="text" id="national_id" name="national_id" 
									class="form-control @if($errors->has('national_id')) is-invalid @endif"
                                        placeholder="{{ __('messages.user_profile_info.placeholder.national_id') }}"
                                        value="{{ old('national_id', $user->national_id) }}">
										@if($errors->has('national_id'))
                                        <div class="invalid-feedback">
										{{ $errors->first('national_id') }}
                                        </div>
										@endif
                                </div>
                           
                        </div>
                   
                        <div class="col-lg-4">
                           
                                <div class="mb-3">
                                    <label for="company-reg-no" class="form-label">{{ __('messages.user_profile_info.company_reg') }}<span class="starRequired">*</span></label>
                                    <input type="text" id="company_reg_no" name="company_reg_no" 
									class="form-control @if($errors->has('company_reg_no')) is-invalid @endif" placeholder="{{ __('messages.user_profile_info.placeholder.company_reg') }}"
                                    value="{{ old('company_reg_no', $user->company_reg_no) }}">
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
                            <label for="country" class="form-label">{{ __('messages.user_profile_info.country') }} </label>
                            <select class="form-control" id="country"name="country">
								<option value="">Choose a Country</option>
								@foreach($countries as $country)
								<option value="{{$country->name}}" {{ $user->country === $country->name ? 'selected' : '' }} >{{$country->name}}</option>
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
                            <label for="city" class="form-label">{{ __('messages.user_profile_info.city') }}</label>
                            <select class="form-control" id="city"name="city">
								<option value="">Choose a City</option>
								@foreach($districts as $district)
								<option value="{{$district->name}}" {{ $user->city === $district->name ? 'selected' : '' }} >{{$district->name}}</option>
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
                            <label for="zip_code" class="form-label">{{ __('messages.user_profile_info.zip') }}<span class="starRequired">*</span></label>
                            <input type="text" id="zip_code" name="zip_code"
									class="form-control @if($errors->has('zip_code')) is-invalid @endif"
                                       value="{{ $user->zip_code }}" placeholder="{{ __('messages.user_profile_info.placeholder.zip') }}">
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
                                    <label for="office-address" class="form-label">{{ __('messages.user_profile_info.office_address') }}<span class="starRequired">*</span></label>
                                    <textarea class="form-control @if($errors->has('office_address')) is-invalid @endif" id="office_address" name="office_address" rows="3" placeholder="{{ __('messages.user_profile_info.placeholder.office_address') }}">{{ old('office_address', $user->office_address) }}</textarea>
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
                        <button type="submit" class="btn btn-outline-primary w-100">{{ __('messages.user_profile_info.update_btn') }}</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#" class="btn btn-danger w-100 cancelBtn">{{ __('messages.user_profile_info.cancel_btn') }}</a>
                    </div>
                </div>
            </div>

            </form>
        </div>
    </div>
@endsection
@section('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
 const input = document.getElementById('profileImageInput');
    const preview = document.getElementById('profileImagePreview');

    input.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection