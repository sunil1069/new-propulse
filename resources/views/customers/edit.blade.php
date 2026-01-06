@extends('layouts.vertical', ['title' => 'Edit Customer', 'subTitle' => 'Customers'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />


<div id="responseMessage"></div>
<form action="{{ route('customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- This ensures it's an update request -->

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <h5 class="mb-0 fs-17">Edit Customer Photo</h5>
                    </div>
                </div>
                <div class="card-body">

                        <div class="message upload-pane file-drop position-relative bigUploadPane">
                            <input type="file" name="image" id="image-input"  accept=".png,.jpg">

               

              
                                <div id="coverEmpty" class="cont text-center">
                                  <span class="icon-img icon"></span>
                                  <div class="upload-text">
                                    Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
                                  </div>
                                  <p class="upload-format">1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed</p>
                                </div>
                      </div>
                    
                       <!-- <div class=" text-center p-4 border rounded bg-light">
                        <i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
                        <h3 class="mt-4">Drop your images here, or <span class="text-primary" style="cursor:pointer;">click to browse</span></h3>
                        <span class="text-muted fs-13">
                            1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed
                        </span>
                        
                    </div> -->
                    <ul class="list-unstyled mt-4" id="img-preview">
                        @if(!empty($customer->image_url))
                            <li class="preview-box" data-index="0">
                            <div class="updateImgePreview">
                                <img src="{{@$customer->image_url}}">
                            </div>
                            <div class="preview-info">
                                <h5></h5>
                                <p></p>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger btn-delete sm delete_img" data-id="{{$customer->id}}">Delete</button>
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
                    <div class="card-title">
                        <h5 class="mb-0 fs-17">Customer Information</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="customer-name">Customer Name<span style="color:red">*</span></label>
                                <input type="text" id="full_name" 
                                class=" @if($errors->has('full_name')) is-invalid @endif" 
                                name="full_name" value="{{ old('full_name', $customer->full_name) }}" placeholder="Full Name">
                                @if($errors->has('full_name'))
                                    <div class="invalid-feedback">{{ $errors->first('full_name') }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="customer-email">Customer Email<span style="color:red">*</span></label>
                                <input type="email" id="email_address" name="email_address" 
                                class=" @if($errors->has('email_address')) is-invalid @endif" value="{{ old('email_address', $customer->email_address) }}" placeholder="Enter Email">
                                @if($errors->has('email_address'))
                                    <div class="invalid-feedback">{{ $errors->first('email_address') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="customer-number">Customer Number<span style="color:red">*</span></label>
                                <input type="number" id="phone_number" name="phone_number" 
                                class=" @if($errors->has('phone_number')) is-invalid @endif" value="{{ old('phone_number', $customer->phone_number) }}" placeholder="Enter Number">
                                @if($errors->has('phone_number'))
                                    <div class="invalid-feedback">{{ $errors->first('phone_number') }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="national_id">National ID<span style="color:red">*</span></label>
                                <input type="text" id="national_id" name="national_id" 
                                class=" @if($errors->has('national_id')) is-invalid @endif" value="{{ old('national_id', $customer->national_id) }}" placeholder="Enter National ID">
                                @if($errors->has('national_id'))
                                    <div class="invalid-feedback">{{ $errors->first('national_id') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="area_of_residency">Customer Address</label>
                                <textarea class=" @if($errors->has('area_of_residency')) is-invalid @endif" id="area_of_residency" name="area_of_residency" rows="3" placeholder="Enter address">{{ old('area_of_residency', $customer->area_of_residency) }}</textarea>
                                @if($errors->has('area_of_residency'))
                                    <div class="invalid-feedback">{{ $errors->first('area_of_residency') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="preferred_contact">Preferred Contact<span style="color:red">*</span></label>
                                <div class="custom-select">
                                    <select class=" @if($errors->has('preferred_contact')) is-invalid @endif" id="preferred_contact" name="preferred_contact" data-choices data-placeholder="Select Contact Method">
                                        <option value="Phone" @if($customer->preferred_contact == 'Phone') selected @endif>Phone</option>
                                        <option value="Email" @if($customer->preferred_contact == 'Email') selected @endif>Email</option>
                                        <option value="SMS" @if($customer->preferred_contact == 'SMS') selected @endif>SMS</option>
                                    </select>
                                </div>
                                @if($errors->has('preferred_contact'))
                                    <div class="invalid-feedback">{{ $errors->first('preferred_contact') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="role_id">Role<span style="color:red">*</span></label>
                                <div class="custom-select">
                                    <select name="role_id" id="role_id" class=" @if($errors->has('role_id')) is-invalid @endif" data-choices data-placeholder="Select Contact Role">
                                        <option value="">Select Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ $customer->role_id == $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @if($errors->has('role_id'))
                                    <div class="invalid-feedback">{{ $errors->first('role_id') }}</div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="btnWrap mb-3 justify-content-end">
                <a href="#!" class="btn btn-outline-dark sm mnW-110 cancelBtn">Cancel</a>
                <button type="submit" class="btn btn-dark sm mnW-110">Update Customer</button>                    
            </div>
            
        </form>


@endsection
@section('after-scripts')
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
            
        let row = $(this);
        let id = $(this).data('id');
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
					url: "{{url('/delete-customer-img')}}",  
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