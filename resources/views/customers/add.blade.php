@extends('layouts.vertical', ['title' => __('messages.add_customer.page_title'), 'subTitle' => __('messages.add_customer.page_sub_title')])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

    <form action="{{ route('customers.store') }}" method="POST"  enctype="multipart/form-data">
         @csrf               
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <h5 class="mb-0 fs-17">{{ __('messages.add_customer.photo.title') }}</h5>
                    </div>
                    
                </div>                  
                <div class="card-body">

                    <div class="message upload-pane file-drop position-relative bigUploadPane">
                        <input type="file" name="image" id="image-input"  accept=".png,.jpg" class="@if($errors->has('image')) is-invalid @endif">
                        <div id="coverEmpty" class="cont text-center">
                          <span class="icon-img icon"></span>
                          <div class="upload-text">
                            Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
                          </div>
                          <p class="upload-format">{{ __('messages.add_customer.photo.note') }}</p>
                        </div>
                    </div>
                   
                       <!-- <div class="message text-center p-4 border rounded bg-light">
                        <i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
                        <h3 class="mt-4">{{ __('messages.add_customer.photo.drop_text') }} <span class="text-primary" style="cursor:pointer;">{{ __('messages.add_customer.photo.browse_text') }}</span></h3>
                        <span class="text-muted fs-13">
                            {{ __('messages.add_customer.photo.note') }}
                        </span>
                        
                    </div> -->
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
                    <div class="card-title">
                        <h5 class="mb-0 fs-17">{{ __('messages.add_customer.info_section.title') }}</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="form-group">
                                    <label for="full_name">{{ __('messages.add_customer.info_section.name') }}<span style="color:red">*</span></label>
                                    <input type="text" id="full_name" 
                                    class="form-control @if($errors->has('full_name')) is-invalid @endif" 
                                    name="full_name" placeholder="{{ __('messages.add_customer.info_section.name_placeholder') }}"  value="{{ old('full_name') }}">
                                    @if($errors->has('full_name'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('full_name') }}
                                        </div>
                                    @endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                            
                                <div class="form-group">
                                    <label for="email_address">{{ __('messages.add_customer.info_section.email') }}<span style="color:red">*</span></label>
                                    <input type="email" id="email_address" name="email_address" 
                                    class="form-control @if($errors->has('email_address')) is-invalid @endif"
                                        placeholder="{{ __('messages.add_customer.info_section.email_placeholder') }}" value="{{ old('email_address') }}">
                                    @if($errors->has('email_address'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('email_address') }}
                                        </div>
                                    @endif   
                                </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            
                                <div class="form-group">
                                    <label for="phone_number">{{ __('messages.add_customer.info_section.number') }}<span style="color:red">*</span></label>
                                    <input type="number" id="phone_number" name="phone_number"
                                    class="form-control @if($errors->has('phone_number')) is-invalid @endif"
                                        placeholder="{{ __('messages.add_customer.info_section.number_placeholder') }}"  value="{{ old('phone_number') }}">
                                         @if($errors->has('phone_number'))
                                        <div class="invalid-feedback">
                                        {{ $errors->first('phone_number') }}
                                            </div>
                                        @endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                          
                                <div class="form-group">
                                    <label for="national-id">{{ __('messages.add_customer.info_section.national_id') }}<span style="color:red">*</span></label>
                                    <input type="text" id="national_id" name="national_id"
                                    class="form-control @if($errors->has('national_id')) is-invalid @endif"
                                        placeholder="{{ __('messages.add_customer.info_section.national_id_placeholder') }}" value="{{ old('national_id') }}">
                                        @if($errors->has('national_id'))
                                        <div class="invalid-feedback">
                                        {{ $errors->first('national_id') }}
                                            </div>
                                        @endif
                                </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                           
                                <div class="form-group">
                                    <label for="area_of_residency">{{ __('messages.add_customer.info_section.address') }}</label>
                                    <textarea class="form-control @if($errors->has('area_of_residency')) is-invalid @endif" id="area_of_residency" name="area_of_residency" rows="3" placeholder="{{ __('messages.add_customer.info_section.address_placeholder') }}">{{ old('area_of_residency') }}</textarea>
                                    @if($errors->has('area_of_residency'))
                                    <div class="invalid-feedback">
                                    {{ $errors->first('area_of_residency') }}
                                        </div>
                                    @endif
                                </div>
                            
                        </div>
                    </div>
                    <div class="row">
                    <!-- Preferred Contact -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="preferred_contact">{{ __('messages.add_customer.info_section.preferred_contact') }}<span style="color:red">*</span></label>
                            <div class="custom-select">
                                <select class="form-control @if($errors->has('preferred_contact')) is-invalid @endif" 
                                id="preferred_contact" name="preferred_contact" data-choices data-placeholder="{{ __('messages.add_customer.info_section.select_contact') }}">
                                  
                                    <option value="Phone" {{ old('preferred_contact') == 'Phone' ? 'selected' : '' }}>{{ __('messages.add_customer.info_section.contact_options.phone') }}</option>
                                    <option value="Email" {{ old('preferred_contact') == 'Email' ? 'selected' : '' }}>{{ __('messages.add_customer.info_section.contact_options.email') }}</option>
                                    <option value="SMS" {{ old('preferred_contact') == 'SMS' ? 'selected' : '' }}>{{ __('messages.add_customer.info_section.contact_options.sms') }}</option>
                                </select>
                            </div>
                            @if($errors->has('preferred_contact'))
                            <div class="invalid-feedback">
                            {{ $errors->first('preferred_contact') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="role_id">{{ __('messages.add_customer.info_section.role') }}<span style="color:red">*</span></label>
                            <div class="custom-select">
                                <select class="form-control @if($errors->has('role_id')) is-invalid @endif" id="role_id" name="role_id" 
                                data-choices data-placeholder="{{ __('messages.add_customer.info_section.select_role') }}">
                                <option value="">{{ __('messages.add_customer.info_section.select_role') }}</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                                </select>
                            </div>
                            @if($errors->has('role_id'))
                            <div class="invalid-feedback">
                            {{ $errors->first('role_id') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                
                </div>
            </div>

            

            <div class="btnWrap mb-3 justify-content-end">
                <a href="#!" class="btn btn-outline-dark sm mnW-110 cancelBtn">{{ __('messages.add_customer.buttons.cancel') }}</a>
                <button type="submit" class="btn btn-dark sm mnW-110">{{ __('messages.add_customer.buttons.create') }}</button>                    
            </div>

        </form>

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
                            <div class="updateImgePreview">
                            <img src="${event.target.result}" alt="${file.name}">
                            </div>
                            <div class="preview-info">
                                <h5>${file.name}</h5>
                                <p>${(file.size / 1024).toFixed(1)} KB</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger sm btn-delete">Delete</button>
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



