@extends('layouts.vertical', ['title' => 'Property Overview', 'subTitle' => 'Real Estate'])

@section('content')
    <div class="row">
	<div id="responseMessage"></div>
        <div class="col-xl-3 col-lg-4">
            <div class="card">
                <div class="card-header bg-light-subtle">
                    <h4 class="card-title">Property Owner Details</h4>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <img src="/images/users/avatar-1.jpg" alt=""
                            class="avatar-xl rounded-circle border border-2 border-light mx-auto">
                        <div class="mt-2">
						@if(auth('customer')->user())
							 <a href="#!" class="fw-medium text-dark fs-16">{{auth('customer')->user()->full_name}}</a>
						@elseif(auth()->user())
						 <a href="#!" class="fw-medium text-dark fs-16">{{auth()->user()->name}}</a>
						@endif	
                           
                            <p class="mb-0">({{$property->user_type}})</p>
                        </div>
                        <div class="mt-3">
                            <ul class="list-inline justify-content-center d-flex gap-1 mb-0 align-items-center">
                                <li class="list-inline-item">
                                    <a href="{{ $globalSettings['facebook_url'] ?? '#' }}"
                                        class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-primary fs-20">
                                        <i class='ri-facebook-fill'></i>
                                    </a>
                                </li>

                                <li class="list-inline-item">
                                    <a href="{{ $globalSettings['instagram_url'] ?? '#' }}"
                                        class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-danger fs-20">
                                        <i class='ri-instagram-fill'></i>
                                    </a>
                                </li>

                                <li class="list-inline-item">
                                    <a href="{{ $globalSettings['twitter_url'] ?? '#' }}"
                                        class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-info fs-20">
                                        <i class='ri-twitter-fill'></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="https://wa.me/{{ $globalSettings['phone_number'] ?? '' }}"
                                        class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-success fs-20">
                                        <i class='ri-whatsapp-fill'></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light-subtle">
                    <div class="row g-2">
                        <div class="col-lg-6">
                            <a href="tel:{{ $globalSettings['phone_number'] ?? '' }}" class="btn btn-primary w-100"><iconify-icon
                                    icon="solar:phone-calling-bold-duotone" class="align-middle fs-18"></iconify-icon> Call
                                Us</a>
                        </div>
                        <div class="col-lg-6">
                            <a href="https://wa.me/{{ $globalSettings['phone_number'] ?? '' }}" class="btn btn-success w-100"><iconify-icon
                                    icon="solar:chat-round-dots-bold-duotone" class="align-middle fs-16"></iconify-icon>
                                Message</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-light-subtle">
                    <h4 class="card-title">Schedule A Tour</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('lead-save') }}" method="POST" id="propPulse-appointment-form" >
					@csrf
					<input type="hidden" id="property_id" name="property_id" value="{{$property->id}}">
                        <div class="mb-3">
                            <input type="date" id="scheduled_date" name="scheduled_date2" class="form-control" placeholder="">
                       <div class="invalid-feedback"></div>
					   </div>
                        <div class="mb-3">
                            <input type="time" id="scheduled_time" name="scheduled_time" class="form-control" placeholder="">
                        <div class="invalid-feedback"></div>
						</div>
                        <div class="mb-3">
                            <input type="text" id="name" name="name" class="form-control"
                                placeholder="Your Full Name">
								<div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <input type="email" id="email" name="email" class="form-control"
                                placeholder="Email">
								<input type="hidden" name="type" value="Schedule Tour"/>
								<div class="invalid-feedback"></div>
                        </div>
						 <div class="mb-3">
						<select class="form-select" id="mobile_code" name="mobile_code" placeholder="mobile code">
							  <option value="+1">(+1) US</option>
							  <option value="+44">(+44) UK</option>
							  <option value="+91">(+91) IN</option>
							  <option value="+256" selected="">(+256) UG</option>
							</select>
						 </div>
                        <div class="mb-3">
                            <input type="number" id="phone_number" name="phone_number" class="form-control"
                                placeholder="Number">
								<div class="invalid-feedback"></div>
                        </div>
						
                        <div>
                            <textarea class="form-control" id="message" name="message" rows="5" placeholder="Message"></textarea>
							<div class="invalid-feedback"></div>
                        </div>
						<div class="single-agency-review-form-gruop mt-2">
							<label>How would you like to be contacted? (required)</label>
						</div>
					<div class="single-agency-review-form-gruop-two">
						<div class="single-agency-review-form-gruop-radio">
							<input checked="" type="radio" name="contact_preference" id="Call" value="call">
							<label for="Call">Call</label>
							<input checked="" type="radio" name="contact_preference" id="sms" value="sms">
							<label for="sms">SMS</label>
							<input type="radio" name="contact_preference" id="Email" value="email">
							<label for="Email">Email</label>
						</div>
						
						<div class="invalid-feedback"></div>
					</div>

                </div>
                <div class="card-footer bg-light-subtle">
                    <button type="submit" class="btn btn-primary w-100">Send Information</button>
                </div>
				 </form>
            </div>
        </div>
        <div class="col-xl-9 col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="position-relative">
                        <img src="{{@$property->image_url}}" alt="" class="img-fluid rounded" style="width:100%">
                        <!-- <span class="position-absolute top-0 start-0 p-2">
                            <span class="badge bg-warning text-light px-2 py-1 fs-13">For {{@$property->propertyListingType->name}}</span>
                        </span> -->
                    </div>
                    <div class="d-flex flex-wrap justify-content-between my-3 gap-2">
                        <div>
                            <a href="#!" class="fs-18 text-dark fw-medium">{{@$property->title}}</a>
                            <p class="d-flex align-items-center gap-1 mt-1 mb-0"><iconify-icon
                                    icon="solar:map-point-wave-bold-duotone" class="fs-18 text-primary"></iconify-icon>{{@$property->location}}</p>
                        </div>
                        <div>
                            <ul class="list-inline float-end d-flex gap-1 mb-0 align-items-center">
                                <li class="list-inline-item fs-20 dropdown">
                                    <a href="javascript: void(0);"
                                        class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-dark fs-20"
                                        data-bs-toggle="modal" data-bs-target="#videocall">
                                        <iconify-icon icon="solar:share-bold-duotone"></iconify-icon>
                                    </a>
                                </li>

                                <li class="list-inline-item fs-20 dropdown">
                                    <a href="javascript: void(0);"
                                        class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-danger fs-20"
                                        data-bs-toggle="modal" data-bs-target="#voicecall">
                                        <iconify-icon icon="solar:heart-angle-bold-duotone"></iconify-icon>
                                    </a>
                                </li>

                                <li class="list-inline-item fs-20 dropdown">
                                    <a data-bs-toggle="offcanvas" href="#user-profile"
                                        class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-warning fs-20">
                                        <iconify-icon icon="solar:star-bold-duotone"></iconify-icon>
                                    </a>
                                </li>

                                <li class="list-inline-item fs-20 dropdown d-none d-md-flex">
                                    <a href="javascript: void(0);" class="dropdown-toggle arrow-none text-dark"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="javascript: void(0);"><i
                                                class="ri-user-6-line me-2"></i>View Profile</a>
                                        <a class="dropdown-item" href="javascript: void(0);"><i
                                                class="ri-music-2-line me-2"></i>Media, Links and Docs</a>
                                        <a class="dropdown-item" href="javascript: void(0);"><i
                                                class="ri-search-2-line me-2"></i>Search</a>
                                        <a class="dropdown-item" href="javascript: void(0);"><i
                                                class="ri-image-line me-2"></i>Wallpaper</a>
                                        <a class="dropdown-item" href="javascript: void(0);"><i
                                                class="ri-arrow-right-circle-line me-2"></i>More</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-sm bg-success-subtle rounded">
                            <iconify-icon icon="solar:wallet-money-bold-duotone"
                                class="fs-24 text-success avatar-title"></iconify-icon>
                        </div>
						
                    </div>
                    <div class="bg-light-subtle p-2 mt-3 rounded border border-dashed">
                        <div class="row align-items-center text-center g-2">
                            <div class="col-xl-2 col-lg-3 col-md-6 col-6 border-end">
                                <p
                                    class="text-muted mb-0 fs-15 fw-medium d-flex align-items-center justify-content-center gap-1">
                                    <iconify-icon icon="solar:bed-broken" class="fs-18 text-primary"></iconify-icon> {{@$property->bedrooms}}
                                    Bedroom
                                </p>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 col-6 border-end">
                                <p
                                    class="text-muted mb-0 fs-15 fw-medium d-flex align-items-center justify-content-center gap-1">
                                    <iconify-icon icon="solar:bath-broken" class="fs-18 text-primary"></iconify-icon> {{@$property->bathrooms}}
                                    Bathrooms
                                </p>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 col-6 border-end">
                                <p
                                    class="text-muted mb-0 fs-15 fw-medium d-flex align-items-center justify-content-center gap-1">
                                    <iconify-icon icon="solar:scale-broken" class="fs-18 text-primary"></iconify-icon>
                                    {{@$property->area}}sqft
                                </p>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 col-6 border-end">
                                <p
                                    class="text-muted mb-0 fs-15 fw-medium d-flex align-items-center justify-content-center gap-1">
                                    <iconify-icon icon="solar:double-alt-arrow-up-broken"
                                        class="fs-18 text-primary"></iconify-icon> {{@$property->floor_unit_no}} Floor
                                </p>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 col-6 border-end">
                                <p
                                    class="text-muted mb-0 fs-15 fw-medium d-flex align-items-center justify-content-center gap-1">
                                    <span class="badge p-1 bg-light fs-12 text-dark"><i
                                            class="ri-star-fill align-text-top fs-14 text-warning me-1"></i> 4.4</span>
                                    Review

                                </p>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 col-6">
                                <!-- <p
                                    class="text-muted mb-0 fs-15 fw-medium d-flex align-items-center justify-content-center gap-1">
                                    <iconify-icon icon="solar:check-circle-broken"
                                        class="fs-18 text-primary"></iconify-icon> For {{@$property->propertyListingType->name}}
                                </p> -->
                            </div>

                        </div>
                    </div>
                    <h5 class="text-dark fw-medium mt-3">Some Facility :</h5>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
				

					

                        	@if(!empty($property->propertyAmenity))
                    @foreach($property->propertyAmenity as $amenityItem)
                        @if(!empty($amenityItem->amenity)) 
                            <span class="badge bg-light-subtle text-muted border fw-medium fs-13 px-2 py-1">
                                {{ $amenityItem->amenity->name }}
                            </span>
                        @endif
                    @endforeach
                     @endif
                       
                    </div>
                    <h5 class="text-dark fw-medium mt-3">Property Details :</h5>
                    <p class="mt-2">{{@$property->description}}</p>
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="#!" class="link-primary fw-medium">View More Detail <i
                                class="ri-arrow-right-line"></i></a>
                        <div>
                            <p class="mb-0 d-flex align-items-center gap-1"><iconify-icon
                                    icon="solar:calendar-date-broken" class="fs-18 text-primary"></iconify-icon> {{date('d F Y',strtotime($property->created_at))}}
                               </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
	@if(!empty($property->google_map_pin))
	@php 
	
	 $mapQuery = urlencode($property->google_map_pin); // Safe URL encoding
	$mapUrl = "https://maps.google.com/maps?q={$mapQuery}&t=&z=14&ie=UTF8&iwloc=B&output=embed"; @endphp
    <div class="row">
	
        <div class="col-lg-12">
            <div class="mapouter">
                <div class="gmap_canvas mb-2"><iframe class="gmap_iframe rounded" width="100%" style="height: 400px;"
                        frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                        src="{{$mapUrl}}"></iframe>
                </div>
            </div>
        </div>
    </div>
	@endif
@endsection
@section('after-scripts')
<script>
 $('#propPulse-appointment-form').on('submit', function (e) {
        e.preventDefault(); 
        let formData = $('#propPulse-appointment-form').serialize();
		
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function (response) {
                if(response.status == 'success'){
					
					$('#responseMessage').html('<div class="alert alert-success">Schedule tour save Successfully</div>');
					 setTimeout(function() {
						location.reload();
					}, 3000);
				}
            },
            error: function (data) {
				if (data.status === 422) {			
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
</script>
@endsection