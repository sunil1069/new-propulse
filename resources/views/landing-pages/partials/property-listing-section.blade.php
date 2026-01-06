@if(count($properties)>0)
@foreach($properties as $index=>$property)
@php 
$property_url = 'property';
$main_type = $property->main_type;
if($main_type === 'projects'){
$property_url = 'project-details';
}
@endphp

<div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mt-20 propPulse-archive-loop {{ $index >= 10 ? 'd-none extra-property' : '' }}" >
	<div class="propPulse-item loop-style1">
		<div class="real-listings-post-item">
			<div class="real-listings-post-thumbnail">
				<div class="post-img loop-style1-grid-slider">
					@if(!empty($property->propertyGallery) && count($property->propertyGallery) > 0)
						@foreach($property->propertyGallery as $gallery)
							@php 
								$imageUrl = $gallery->images 
									? $imageService->getImageUrl($gallery->images) 
									: asset('images/p-1.jpg');
							@endphp
							<img src="{{ $imageUrl }}" alt="Property Image">
						@endforeach
					@else
						<img src="{{ asset('images/p-1.jpg') }}">
					@endif
				</div>
				<div class="post-for rent">
					<span>By {{ucfirst(@$property->user->type??'admin')}}</span>
				</div>


				<div class="propPulse-save-posts" >
				<a href="javascript:void(0);" class="toggle-favorite" data-id="{{ $property->id }}">
					<i class="fa{{ in_array($property->id, $favorites ?? []) ? 's' : 'r' }} fa-heart"></i>
				</a>
					<!--<i class="fa-regular fa-heart"></i>-->
				</div>
				
				<a href="{{$property_url}}/{{$property->slug}}" class="propPulse-strech-link position-absolute"></a>
			</div>
			<div class="real-listings-post-content">
			<div class="mt-2 mb-2">
										@if($property->is_featured)
												<span class="badge bg-warning ">
													⭐ Featured
												</span>
											@endif
											@if($property->is_urgent)
												<span class="badge bg-warning text-dark">
												<i class="fas fa-tag me-1"></i> Urgent Tag
											</span>
											@endif
									</div>
				<div class="post-price">
					<div class="post-price">
    <span>${{ number_format($property->price ?? $property->monthly_price ?? 0) }}</span>
</div>
				</div>
				<div class="post-title">
					<a href="{{$property_url}}/{{$property->slug}}">
						<h2>{{$property->title}}</h2>
					</a>
				</div>

				<div class="post-location">
					<span class="p-md">
						<img src="{{asset('public-assets/images/icons/map.svg')}}" alt="pin">
						{{ $property->district }}, {{ $property->country }}
						</span>
				</div>
				<div class="post-details">
					<ul>
						<li><span><img src="{{asset('public-assets/images/bed.svg')}}" alt="bed"></span> {{$property->bedrooms}} bed</li>
						<li><span><img src="{{asset('public-assets/images/bath.svg')}}" alt="bed"></span>{{$property->bathrooms}} bath </li>
						<li><span><img src="{{asset('public-assets/images/car.svg')}}" alt="bed"></span>{{$property->parking_spaces}} Parking</li>
						<li><span><img src="{{asset('public-assets/images/area.svg')}}" alt="bed"></span>{{$property->area}} sqft</li>
						<!--<li><span><img src="{{asset('public-assets/images/golf.svg')}}" alt="bed"></span>Golf course</li>-->

					</ul>
				</div>

				<div class="propPulse-post-quick-actions">
					<a href="javascript:void(0);" class="propPulse-request-tour" data-id="{{$property->id}}">Request a tour</a>
					<a href="https://wa.me/{{ $globalSettings['phone_number'] ?? '' }}" class="propPulse-whatsapp">
						<i class="fa-brands fa-whatsapp"></i>WhatsApp</a>
				</div>
				<div class="propPulse-post-hidden-menus">
					<i class="fa-solid fa-ellipsis"></i>
					<ul>
						<li>
							<div class="propPulse-quick d-inline-flex d-lg-flex propPulse-dropdown">
								<p>
									Share <i class="fa-solid fa-share" aria-hidden="true"></i>
								</p>

								<div class="propPulse-dropdown-items propPulse-social-share">
									<ul>
										<li><a href="{{ $globalSettings['facebook_url'] ?? '#' }}"><i class="fa-brands fa-facebook-f"></i></a>
										</li>
										<li>
											<a href="{{ $globalSettings['youtube_url'] ?? '#' }}"><i class="fa-brands fa-youtube"></i></a>
										</li>
										<li>
											<a href="{{ $globalSettings['indeed_url'] ?? '#' }}"><i class="fa-brands fa-linkedin-in"></i></a>
										</li>
										<li>
											<a href="{{ $globalSettings['twitter_url'] ?? '#' }}"><i class="fa-brands fa-twitter"></i></a>
										</li>
										<li>
											<a href="{{ $globalSettings['instagram_url'] ?? '#' }}"><i class="fa-brands fa-instagram"></i></a>
										</li>
									</ul>
								</div>
							</div>
						</li>
						<li>
							<a href="#">
								<p>
									Hide <i class="fa-regular fa-eye-slash"></i>
								</p>
							</a>

						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>

@endforeach

@else
<div class="propPulse-archive-results-pagination1 text-center mt-40 mb-0">
	<div class="alert alert-warning text-center mt-4" role="alert">
    <strong>No properties found.</strong> Try adjusting your filters or search criteria.
</div>
</div>
@endif