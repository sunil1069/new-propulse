@extends('layouts.vertical', ['title' => 'Customer Profile', 'subTitle' => 'Profile'])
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
	 <div class="col-xl-3 col-lg-12">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="customer-bg rounded position-relative">
                        <img src="{{$customer->image_url}}" alt=""
                            class="avatar-xl border border-light border-3 rounded-circle position-absolute top-100 start-0 translate-middle ms-5">
                    </div>
                    <div class="mt-5 pt-3 ms-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0 text-dark fw-semibold">{{$customer->full_name}}</h4>
                            <div>
                                <span class="badge bg-success text-white fs-12 px-2 py-1">Available</span>
                            </div>
                        </div>
                        <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Email Address : </span>
                            {{$customer->email_address}}</p>
                        <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Contact Number : </span>
						{{$customer->phone_number}}</p>
                        <p class="text-muted fw-medium fs-14 mb-1"><span class="text-dark me-1">Address : </span>
						{{$customer->area_of_residency}}</p>
                        <!--<div class="row mt-3 justify-content-between">
                            <div class="col-lg-4">
                                <p class="fw-medium mb-2">View Property</p>
                                <h5 class="mb-0 fw-semibold text-dark">231</h5>
                            </div>
                            <div class="col-lg-4">
                                <p class="fw-medium mb-2">Own Property</p>
                                <h5 class="mb-0 fw-semibold text-dark">27</h5>
                            </div>
                            <div class="col-lg-4">
                                <p class="fw-medium mb-2">Invest Property</p>
                                <h5 class="mb-0 fw-semibold text-dark">$142,465</h5>
                            </div>
                        </div>-->
                       
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-12 ">
        <form action="{{ url('customer/customer-save-profile') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="customer_id" value="{{$customer->id}}">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Customer Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="customer-name" class="form-label">Customer Name</label>
                                <input type="text" id="full_name" 
								class="form-control @if($errors->has('full_name')) is-invalid @endif" 
								name="full_name" value="{{ old('full_name', $customer->full_name) }}" placeholder="Full Name">
                                @if($errors->has('full_name'))
                                    <div class="invalid-feedback">{{ $errors->first('full_name') }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="customer-email" class="form-label">Customer Email</label>
                                <input type="email" id="email_address" name="email_address" 
								class="form-control @if($errors->has('email_address')) is-invalid @endif" 
								value="{{ old('email_address', $customer->email_address) }}" placeholder="Enter Email" readonly>
                                @if($errors->has('email_address'))
                                    <div class="invalid-feedback">{{ $errors->first('email_address') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="customer-number" class="form-label">Customer Number</label>
                                <input type="number" id="phone_number" name="phone_number" 
								class="form-control @if($errors->has('phone_number')) is-invalid @endif" value="{{ old('phone_number', $customer->phone_number) }}" placeholder="Enter Number">
								@if($errors->has('phone_number'))
                                    <div class="invalid-feedback">{{ $errors->first('phone_number') }}</div>
                                @endif
							</div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="national_id" class="form-label">National ID</label>
                                <input type="text" id="national_id" name="national_id" 
								class="form-control @if($errors->has('national_id')) is-invalid @endif" value="{{ old('national_id', $customer->national_id) }}" placeholder="Enter National ID">
								@if($errors->has('national_id'))
                                    <div class="invalid-feedback">{{ $errors->first('national_id') }}</div>
                                @endif
							</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="area_of_residency" class="form-label">Customer Address</label>
                                <textarea class="form-control @if($errors->has('area_of_residency')) is-invalid @endif" id="area_of_residency" name="area_of_residency" rows="3" placeholder="Enter address">{{ old('area_of_residency', $customer->area_of_residency) }}</textarea>
								@if($errors->has('area_of_residency'))
                                    <div class="invalid-feedback">{{ $errors->first('area_of_residency') }}</div>
                                @endif
							</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="preferred_contact" class="form-label">Preferred Contact</label>
                                <select class="form-control @if($errors->has('preferred_contact')) is-invalid @endif" id="preferred_contact" name="preferred_contact" data-choices data-placeholder="Select Contact Method">
                                    <option value="Phone" @if($customer->preferred_contact == 'Phone') selected @endif>Phone</option>
                                    <option value="Email" @if($customer->preferred_contact == 'Email') selected @endif>Email</option>
                                    <option value="SMS" @if($customer->preferred_contact == 'SMS') selected @endif>SMS</option>
                                </select>
								@if($errors->has('preferred_contact'))
                                    <div class="invalid-feedback">{{ $errors->first('preferred_contact') }}</div>
                                @endif
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-outline-primary w-100">Update Customer</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#!" class="btn btn-danger w-100">Cancel</a>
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
							$(this).closest("li").remove();
							$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
							//location.reload();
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