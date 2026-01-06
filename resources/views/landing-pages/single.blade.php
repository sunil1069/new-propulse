@extends('landing-pages.layouts.app')
@section('content')
<style>
.schedule .propPulse-time-slot {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.schedule .propPulse-time {
    width: calc(33.33% - 10px); /* Fit 3 per row with gap */
    min-width: 90px;
}

.schedule .propPulse-time input[type="radio"] {
    display: none;
}

.schedule .propPulse-time label {
    display: block;
    padding: 10px 0;
    border-radius: 30px;
    border: 1px solid #ccc;
    cursor: pointer;
    background-color: #fff;
    transition: 0.3s;
    font-weight: 500;
    line-height: 1.2;
    font-size: 14px;
    text-align: center;
    white-space: nowrap;
}

.schedule .propPulse-time input[type="radio"]:checked + label {
    background-color: #2d77f4;
    color: white;
    border-color: #2d77f4;
}

.schedule #toggleSlotView {
    margin-top: 10px;
    display: inline-block;
    color: #007bff;
    cursor: pointer;
    text-decoration: underline;
    font-size: 14px;
}
.schedule .propPulse-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}
.schedule .save-button {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 18px;
    padding: 5px;
}
.schedule .save-button i {
    font-size: 18px;
    color: #2d77f4;
}
.propPulse-gallery-style1 .propPulse-gallery-slider-slide a {
    display: block;
}
</style>
<link rel="stylesheet" type="text/css" href="{{asset('public-assets/css/jquery-ui.css')}}">
 <link rel="stylesheet" type="text/css" href="{{asset('public-assets/css/single.css')}}">

        <div class="propPulse-content-container">
            <div class="propPulse-breadcrumb mb-0">
                <div class="container">
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Uganda</a></li>
                    <li><span>Mbarara</span></li>
                </ul>
                </div>
            </div>
            <div class="propPulse-archive-container">
                <div class="propPulse-single-page propPulse-property-single-page pl-10 pr-10 pt-70 pb-30">
                    @php 
										$youtube_link = $property->virtual_tour_link ?? 'https://www.youtube.com/watch?v=8EGKF_QHOuE&ab_channel=ListingProWP';
										$galleryImages = !empty($property->propertyGallery) && count($property->propertyGallery) > 0 ? $property->propertyGallery : null;
										 $firstImage = $galleryImages ? $imageService->getImageUrl($galleryImages[0]->images) : '';
										
										@endphp
                     <div class="propPulse-single-gallery">
                        <div class="propPulse-col-12 realestate-col-lg-12 propPulse-single-full-width-section">
                            <div class="container ">
                                <div class="row propPulse-gallery-style1">
                                    <div class="propPulse-gallery-slider-slide col-md-8">
                                        <a  href="#">
                                           <!-- <i class="fa-regular fa-circle-play propPulse-gallery-slider-slide-play-button"></i>-->
                                            <img src="{{$firstImage}}" alt="Chiller Free | Park Access | Vacant Gallery Image"></a>
                                    </div>
                                    <div class="col-md-4 p-0">
                                        @for ($i = 1; $i <= 2; $i++)
										<div class="propPulse-gallery-slider-slide">
											@php
												$imgSrc = isset($galleryImages[$i]) 
													? $imageService->getImageUrl($galleryImages[$i]->images) 
													: asset("public-assets/images/project/pr-" . ($i + 1) . ".jpg");
											@endphp
											<a  data-fancybox="" class="fancybox" href="{{$imgSrc}}">
												<img src="{{ $imgSrc }}" alt="Gallery Image {{ $i + 1 }}">
											</a>
										</div>
									@endfor
                                    </div>
                                    <div class="realestated_counted_images">
										@php
											$lastImage = isset($galleryImages[3]) 
												? $imageService->getImageUrl($galleryImages[3]->images) 
												: asset('public-assets/images/project/pr-4.jpg');
											$imageCount = $galleryImages ? count($galleryImages) : 0;
										@endphp                                       
									   <a data-fancybox="" class="fancybox" href="{{$lastImage}}">
                                            <svg width="15" height="14" viewBox="0 0 15 14" fill="none">
                                                <g clip-path="url(#clip0_747_7295)">
                                                    <path d="M5.41406 0C6.22656 0 6.91406 0.6875 6.91406 1.5V6.5C6.91406 7.34375 6.22656 8 5.41406 8H2.41406C1.57031 8 0.914062 7.34375 0.914062 6.5V1.5C0.914062 0.6875 1.57031 0 2.41406 0H5.41406ZM13.4141 6C14.2266 6 14.9141 6.6875 14.9141 7.5V12.5C14.9141 13.3438 14.2266 14 13.4141 14H10.4141C9.57031 14 8.91406 13.3438 8.91406 12.5V7.5C8.91406 6.6875 9.57031 6 10.4141 6H13.4141ZM0.914062 11.5C0.914062 10.6875 1.57031 10 2.41406 10H5.41406C6.22656 10 6.91406 10.6875 6.91406 11.5V12.5C6.91406 13.3438 6.22656 14 5.41406 14H2.41406C1.57031 14 0.914062 13.3438 0.914062 12.5V11.5ZM13.4141 0C14.2266 0 14.9141 0.6875 14.9141 1.5V2.5C14.9141 3.34375 14.2266 4 13.4141 4H10.4141C9.57031 4 8.91406 3.34375 8.91406 2.5V1.5C8.91406 0.6875 9.57031 0 10.4141 0H13.4141Z" fill="black"></path>
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_747_7295">
                                                        <rect width="14" height="14" fill="white" transform="translate(0.914062)"></rect>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            View photos ({{$imageCount}})</a>
                                    </div>
                                </div>
                                <div class=" propPulse-item-details propPulse-dragables-single-gallery-buttons">
                                    <a href="#floor-plans"><i class="fa-solid fa-border-none"></i>Floor plans</a>
                                    <a href="#map"><i class="fa-solid fa-location-dot"></i>Map</a>
                                    <a href="#"><img src="{{asset('public-assets/images/icons/men.svg')}}" alt="mens">Street View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <div class="realestate-single-main-cotent pb-40 pt-40">
                        <div class="container">
                            <div class="row realestate-main-content-contaner">

                                <div class="col-lg-8 col-md-12 ">

                                    <div class="propPulse-single-cotent position-relative">
                                        <div class="propPulse-single-section  propPulse-section-details">
                                            <div class="propPulse-section-fields">
                                                <div class="propPulse-single-widget  propPulse-section-details mb-15">
                                                    <div class="propPulse-item-details propPulse-active-details">
                                                        <h1 class="propPulse-price">${{number_format($property->price)}}
                                                            <span>Listing Price</span>
                                                        </h1>
                                                        <ul class="propPulse-property-details">
                                                            <li><b>{{$property->bedrooms}}</b> beds</li>
                                                            <li><b>{{$property->bathrooms}}</b> baths</li>
                                                            <li><b>{{$property->area}}</b> sqft</li>
                                                            <li><b>{{$property->area}}</b> sqft lot</li>
                                                        </ul>
                                                        <p class="propPulse-adress">{{$property->location}}</p>
                                                        <div class="save-property-heart propPulse-save-post"> <a href="javascript:void(0);" class="toggle-favorite" data-id="{{ $property->id }}">
    <i class="fa{{ in_array($property->id, $favorites ?? []) ? 's' : 'r' }} fa-heart"></i>
</a></div>
                                                    </div>
                                                </div>
                                                <div class="propPulse-single-widget ">
                                                    <div class="propPulse-property-item-type-status">
                                                        <i class="propPulse-status-tag propPulse-status-tag-unavailable" aria-hidden="true"></i>
                                                        <h3>For Sale by Owner</h3>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="propPulse-single-section  propPulse-section-details">
                                            <ul class="propPulse-single-hilighted-features">
                                               
												<li>
                                                    <img src="{{asset('public-assets/images/icons/home1.svg')}}" alt="home1">
                                                    <div class="hilighted-features">
                                                        <p>Home type</p>
                                                        <h5>{{$property->propertyType->name}}</h5>
                                                    </div>
                                                </li>
                                                <li>
                                                    <img src="{{asset('public-assets/images/icons/size.svg')}}" alt="size">
                                                    <div class="hilighted-features">
                                                        <p>Price/sqft</p>
                                                        <h5>${{number_format($property->price/$property->area)}}</h5>
                                                    </div>
                                                </li>
												@if(!empty($property->year_built))
                                                <li>
                                                    <img src="{{asset('public-assets/images/icons/mentinace.svg')}}" alt="mentinace">
                                                    <div class="hilighted-features">
                                                        <p>Year Built</p>
                                                        <h5>{{$property->year_built}}</h5>
                                                    </div>
                                                </li> 
												@endif
												@if(!empty($property->virtual_tour_link))
												 <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#videoTourModal"><li>
													
                                                   <img src="{{asset('public-assets/images/icons/video_icon.svg')}}" alt="video_icon" style="width:24px">
                                                    <div class="hilighted-features">
                                                        <p>Video Tour</p>
                                                      
                                                    </div>
													
                                                </li></a>
												@endif
												<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#emiModal"><li>
													
                                                   <img src="{{asset('public-assets/images/icons/calculator-svgrepo-com.svg')}}" alt="calculator" style="width:24px">
                                                    <div class="hilighted-features">
                                                        <p>Mortgage Calculator</p>
                                                      
                                                    </div>
													
                                                </li></a>
                                            </ul>
                                        </div>
                                        <div class="propPulse-single-section  propPulse-section-details">
                                            <ul class="propPulse-item-details propPulse-dragables-single-tabs">
                                                <li><a class="active" href="#description">Description</a></li>
                                                <li> <a class="" href="#overview">Overview</a></li>
                                                <li> <a class="" href="#facts">Facts & Features</a></li>
                                                <li> <a class="" href="#floor-plans">Floor Plans</a></li>
                                                <li> <a class="" href="#property">Property info</a></li>
                                            </ul>
                                        </div>
                                        <div class="propPulse-single-section  propPulse-section-details propPulse-single-section-bordered pb-20 description" id="description">
                                            <h4 class="mb-10">Description</h4>
                                            <div class="propPulse-single-description-content">
                                                <div class="propPulse-single-description">
                                                    <p>{{@$property->description}}</p>
                                                </div>
                                               <!-- <button class="propPulse-list-description" data-show="Readmore" data-less="Readless">
                                                    <span>Readmore </span><i class="fa-solid fa-chevron-down"></i>
                                                </button>-->
                                            </div>
                                        </div>
                                        <div class="propPulse-single-section  propPulse-section-details propPulse-single-section-bordered pb-20 overview" id="overview">
                                            <h4 class="mb-10">Overview</h4>
                                            <div class="row">
											
                                                @if(count($property->propertyAmenity) > 0)
													 <h4 class="mb-10">Property Amenities</h4>
														@foreach($property->propertyAmenity as $amenity)
													 @php $icon = $amenity->amenity->icon ? $imageService->getImageUrl($amenity->amenity->icon) : ''; @endphp
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
														@if(!empty($icon))
                                                            <img src="{{$icon}}" alt="built">
                                                        @endif  
														 
                                                               
                                                               <p>{{$amenity->amenity->name}}</p>
                                                           
                                                        </div>
                                                    </div>
													@endforeach
													@endif
													 @if(count($property->propertyUtility) > 0)
												<h4 class="mt-3">Property Utilities</h4>	
												@foreach($property->propertyUtility as $utility)
													@php $icon = $utility->utility->icon ? $imageService->getImageUrl($utility->utility->icon) : ''; @endphp
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
														  @if(!empty($icon))
                                                            <img src="{{$icon}}" alt="built">
                                                        @endif 
														  
                                                                <p>{{@$utility->utility->name}}</p>
                                                          
                                                        </div>
                                                    </div>
													@endforeach
													@endif
													@if(count($property->additionalFeatures) > 0)
														<h4 class="mt-3">Property Additional Features</h4>
													@foreach($property->additionalFeatures as $features)
													@php $icon = $features->feature->icon ? $imageService->getImageUrl($features->feature->icon) : ''; @endphp
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
														  @if(!empty($icon))
                                                            <img src="{{$icon}}" alt="built">
                                                        @endif 
														   
                                                                <p>{{@$features->feature->name}}</p>
                                                            
                                                        </div>
                                                    </div>
													@endforeach
													@endif
											   <!--<div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/time.svg')}}" alt="time">
                                                        <p>32 hours on Estate PRO</p>
                                                    </div>
                                                </div>-->
												
												
												@php 
														$hasExterior = false;
														$hasInterior = false;
														$hasLaundry = false;
														$hasAC = false;
														$hasSecurity = false;
														/*
													@endphp
													@if(count($property->additionalFeatures)>0)
													@php	
												
  
														foreach ($property->additionalFeatures as $item) {
															if (isset($item['feature']['name']) && $item['feature']['name'] === 'Exterior') {
																$hasExterior = true;
																break;
															}
															if (isset($item['feature']['name']) && $item['feature']['name'] === 'Interior') {
																$hasInterior = true;
																break;
															}
															if (isset($item['feature']['name']) && $item['feature']['name'] === 'Laundry') {
																$hasLaundry = true;
																break;
															}
															if (isset($item['feature']['name']) && $item['feature']['name'] === 'A/C') {
																$hasAC = true;
																break;
															}
															if (isset($item['feature']['name']) && $item['feature']['name'] === 'CCTV Security') {
																$hasSecurity = true;
																break;
															}
														}
														@endphp
													@endif	
												
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/car.svg')}}" alt="time">
                                                        <p>{{@$property->parking_spaces}} garage spaces</p>
                                                    </div>
                                                </div>
												@if(!empty($property->home_type))
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/home-05.svg')}}" alt="home">
                                                        <p>{{$property->home_type}}</p>
                                                    </div>
                                                </div>
												@endif
												@if ($hasAC)
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/thermometer-cold.svg')}}" alt="thermometer">
                                                        <p>Has A/C</p>
                                                    </div>
                                                </div>
												@endif
												@if(!empty($property->year_built))
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/built.svg')}}" alt="built">
                                                        <p>Built in {{$property->year_built}}</p>
                                                    </div>
                                                </div>
												@endif
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/diagonal-scroll-point-01-sharp.svg')}}" alt="time">
                                                        <p>{{$property->area}} sqft lot</p>
                                                    </div>
                                                </div>
												@if(!empty($property->buyer_agent_fee))
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/user-circle.svg')}}" alt="circle">
                                                        <p>{{$property->buyer_agent_fee}}% buyer’s agent fee</p>
                                                    </div>
                                                </div>
												@endif
												@if ($hasSecurity)
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/cctv-camera.svg')}}" alt="camera">
                                                        <p>Security</p>
                                                    </div>
                                                </div>
												@endif
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="propPulse-single-section-overvierw">
                                                        <img src="{{asset('public-assets/images/icons/ruler.svg')}}" alt="ruler">
                                                        <p>${{number_format($property->price/$property->area)}} per sqft</p>
                                                    </div>
                                                </div>
												@php */@endphp
                                            </div>
                                        </div>
                                        <div class="propPulse-single-section  propPulse-section-details single-s-features propPulse-single-section-bordered pb-20 facts" id="facts">
                                            <h4 class="mb-15">Rental facts and features</h4>
                                            <div class="row">
                                                <div class="col-lg-6 col-md-12">
                                                    <h5>Interior</h5>
                                                    <div class="propPulse-single-section-features bedrooms-bathrooms">
                                                        <h6>Bedrooms & bathrooms</h6>
                                                        <ul>
                                                            <li>Bedrooms: {{$property->bedrooms}}</li>
                                                            <li>Bathrooms: {{$property->bathrooms}}</li>
                                                            <li>Full bathrooms: {{$property->bathrooms}}</li>
                                                        </ul>
                                                    </div>
													
													@if ($hasLaundry)
													<div class="propPulse-single-section-features appliances">
                                                        <h6>Appliances</h6>
                                                        <ul>
                                                            <li>Laundry features: Hookups</li>
                                                        </ul>
                                                    </div>
													@endif
													@if ($hasInterior) 
    
                                                    <div class="propPulse-single-section-features interior-features">
                                                        <h6>Interior features</h6>
                                                        <ul>
                                                            <li>Interior features: WD Hookup</li>
                                                        </ul>
                                                        <h5>Construction</h5>
                                                    </div>
													@endif
													
													@if(!empty($property->home_type))
                                                    <div class="propPulse-single-section-features">
                                                        <h6>Type & style</h6>
                                                        <ul>
                                                            <li>Home type: {{$property->home_type}}</li>
                                                        </ul>
                                                    </div>
													@endif
                                                </div>
                                                <div class="col-lg-6 col-md-12">
                                                    <h5 class="property">Property</h5>
                                                    <div class="propPulse-single-section-features parking">
                                                        <h6>Parking</h6>
                                                        <ul>
                                                            <li>Parking features: Attached</li>
                                                            <li>Other parking information: Contact manager</li>
                                                        </ul>
                                                    </div>
													@if ($hasExterior)
                                                    <div class="propPulse-single-section-features exterior-features">
                                                        <h6>Property</h6>
                                                        <ul>
                                                            <li>Exterior features: Pet Fee $35 per month per pet,</li>
                                                            <li>Tenant pays utilities</li>
                                                        </ul>
                                                    </div>
													@endif
                                                    <h5>Community & neighborhood</h5>
                                                    <div class="propPulse-single-section-features Location">
                                                        <h6>Location</h6>
                                                        <ul>
                                                            <li>Region: {{$property->country->name}}</li>
                                                        </ul>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
										
                                @if(count($propertyFloorPlans) > 0)
								<div class="propPulse-single-section propPulse-section-details floor-plans" id="floor-plans">
									<div class="proPulseSectionHeader">
										<div class="title">Floor Plans</div>
									</div>

									<div class="propPulse-section-floor-plans pt-4">
										<div class="propPulse-repeating-floor-plans-navs cwp-cpt-single-repeating-field-inner nav nav-tabs" id="nav-tab" role="tablist">
											@foreach($propertyFloorPlans as $index => $plan)
												<button class="nav-link {{ $index === 0 ? 'active' : '' }}" id="nav-floor-plans{{ $index }}-tab"
													data-bs-toggle="tab" data-bs-target="#floor-plans{{ $index }}" type="button" role="tab"
													aria-controls="floor-plans{{ $index }}" aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
													<h6>{{ $plan->name }}</h6>
													<div class="price">${{ number_format($plan->price) }}</div>
												</button>
											@endforeach
										</div>
											<div class="propPulse-plans-tabs tab-content" id="nav-tabContent">
													@foreach($propertyFloorPlans as $index => $plan)
													<div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="floor-plans{{ $index }}" role="tabpanel"
														aria-labelledby="nav-floor-plans{{ $index }}-tab">
														@php	$plan_file = $plan->file ? $imageService->getImageUrl($plan->file) : '';@endphp
														@if($plan_file)
														<div class="cwp-cpt-single-image-container cwp-cpt-single-field-container">
															<a data-fancybox="" class="fancybox-single" href="{{ $plan_file }}">
																<img src="{{ $plan_file }}" alt="Floor Plan" >
															</a>
														</div>
														@endif

													</div>
													@endforeach
												</div>
									</div>
								</div>

							@elseif(!empty($property->upload_floor_plan)) 
								@php
									$floor_plan = $property->upload_floor_plan;
									$floor_plan_img = $imageService->getImageUrl($floor_plan);
								@endphp

								<div class="propPulse-single-section propPulse-highlighted-section propPulse-section-details pb-20 floor-plans" id="floor-plans">
									<h4 class="mb-10 p-0">Floor Plans </h4>
									<div class="propPulse-section-floor-plans">
										<div class="propPulse-repeating-floor-plans-navs cwp-cpt-single-repeating-field-inner nav nav-tabs" id="nav-tab" role="tablist">
											<button class="nav-link active" id="nav-floor-plans0-tab" data-bs-toggle="tab" data-bs-target="#floor-plans0" type="button" role="tab" aria-controls="floor-plans0" aria-selected="true">
												<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
													<path d="M16 6.21176V0.941176C16 0.691561 15.9008 0.452169 15.7243 0.275664C15.5478 0.0991594 15.3084 0 15.0588 0L10.5412 0V1.50588H14.4941V6.21176H10.5412V7.52941H14.4941V14.4H7.52941V12.2353H6.02353V14.5882H1.50588V7.62353H6.02353V9.12941H7.52941V6.21176H1.50588V1.50588H7.52941V0H0.941176C0.691561 0 0.452169 0.0991594 0.275664 0.275664C0.0991594 0.452169 0 0.691561 0 0.941176L0 15.0588C0 15.3084 0.0991594 15.5478 0.275664 15.7243C0.452169 15.9008 0.691561 16 0.941176 16H15.0588C15.3084 16 15.5478 15.9008 15.7243 15.7243C15.9008 15.5478 16 15.3084 16 15.0588V6.21176Z" fill="black"></path>
												</svg>
												First Floor
											</button>
										</div>
										<div class="propPulse-plans-tabs tab-content" id="nav-tabContent">
											<div class="tab-pane fade show active" id="floor-plans0" role="tabpanel" aria-labelledby="nav-floor-plans0-tab">
												<div class="cwp-cpt-single-image-container cwp-cpt-single-field-container">
													<a data-fancybox="" class="fancybox-single" href="{{ $floor_plan_img }}">
														<img src="{{ $floor_plan_img }}" alt="Floor Plan">
													</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							@endif

										@if(!empty($property->google_map_pin))
											@php 
												$mapQuery = urlencode($property->google_map_pin); // Safe URL encoding
												$mapUrl = "https://maps.google.com/maps?q={$mapQuery}&t=&z=14&ie=UTF8&iwloc=B&output=embed"; 
											@endphp
                                        <div class="propPulse-single-section  propPulse-section-details  pb-20 map" id="map">
                                            <h4 class="mb-10">Property Information</h4>
                                            <div class="propPulse-map-section">
                                                <div id="propPulse-map" class="propPulse-map">
                                                    <iframe src="{{$mapUrl}}"></iframe>
                                                </div>
                                                <div class="propPulse-add-commute mt-2">
                                                    <a href="#" class="propPulse-commute-link"><i class="fa-solid fa-car"></i><strong>-- min •</strong> Add a
                                                        commute</a>
                                                </div>
                                            </div>
                                        </div>
										@endif
										<!--		
										<div class="propPulse-parks">
                                            <div class="heading">
                                                <h4>Parks and Recreation</h4>
                                            </div>
                                            <div class="parks-gallery">
                                                <div class="row parks-gallery-slider">
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle1.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <a href="#">
                                                                        <h6>DeBoer Park</h6>
                                                                    </a>
                                                                    <p>5 mins walk</p>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">Baseball/Softball</a></li>
                                                                        <li><a href="#">Dog Park</a></li>
                                                                        <li><a href="#">Track</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle2.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <h6>Observatory Park</h6>
                                                                    <p>5 mins walk</p>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">Baseball/Softball</a></li>
                                                                        <li><a href="#">Dog Park</a></li>
                                                                        <li><a href="#">Track</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle1.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <a href="#">
                                                                        <h6>DeBoer Park</h6>
                                                                    </a>
                                                                    <p>5 mins walk</p>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">Baseball/Softball</a></li>
                                                                        <li><a href="#">Dog Park</a></li>
                                                                        <li><a href="#">Track</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle2.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <h6>Observatory Park</h6>
                                                                    <p>5 mins walk</p>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">Baseball/Softball</a></li>
                                                                        <li><a href="#">Dog Park</a></li>
                                                                        <li><a href="#">Track</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>-->
                                        <!--<div class="propPulse-parks two">
                                            <div class="heading">
                                                <h4>Schools</h4>
                                            </div>
                                            <div class="parks-gallery">
                                                <div class="row parks-gallery-slider">
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle1.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <a href="#">
                                                                        <h6>University Park Elementary School</h6>
                                                                    </a>
                                                                    <div class="save-button">
                                                                        <p>5 mins walk</p>
                                                                        <span><i class="fa-regular fa-heart"></i></span>
                                                                    </div>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">K to 5th</a></li>
                                                                        <li><a href="#">Public</a></li>
                                                                    </ul>
                                                                    <div class="parks-card-tags">
                                                                        <p class="yellow">C+</p>
                                                                        <p class="green">3</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle2.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <h6>Merrill Middle School</h6>
                                                                    <div class="save-button">
                                                                        <p>5 mins walk</p>
                                                                        <span><i class="fa-regular fa-heart"></i></span>
                                                                    </div>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">K to 5th</a></li>
                                                                        <li><a href="#">Public</a></li>
                                                                    </ul>
                                                                    <div class="parks-card-tags">
                                                                        <p class="yellow">C+</p>
                                                                        <p class="green">3</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle1.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <a href="#">
                                                                        <h6>University Park Elementary School</h6>
                                                                    </a>
                                                                    <div class="save-button">
                                                                        <p>5 mins walk</p>
                                                                        <span><i class="fa-regular fa-heart"></i></span>
                                                                    </div>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">K to 5th</a></li>
                                                                        <li><a href="#">Public</a></li>
                                                                    </ul>
                                                                    <div class="parks-card-tags">
                                                                        <p class="yellow">C+</p>
                                                                        <p class="green">3</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 parks-gallery-item">
                                                        <div class="parks-box">
                                                            <div class="parks-thumb">
                                                                <a href="#"><img src="{{asset('public-assets/images/Rectangle2.png')}}" alt="pakrs-thumbnail"></a>
                                                            </div>
                                                            <div class="content">
                                                                <div class="tilte">
                                                                    <h6>Merrill Middle School</h6>
                                                                    <div class="save-button">
                                                                        <p>5 mins walk</p>
                                                                        <span><i class="fa-regular fa-heart"></i></span>
                                                                    </div>
                                                                </div>
                                                                <div class="parks-card-links">
                                                                    <ul>
                                                                        <li><a href="#">K to 5th</a></li>
                                                                        <li><a href="#">Public</a></li>
                                                                    </ul>
                                                                    <div class="parks-card-tags">
                                                                        <p class="yellow">C+</p>
                                                                        <p class="green">3</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>-->
                                        <div class="propPulse-single-section propPulse-highlighted-section-border propPulse-section-details price-details">
                                            <h4 class="mb-10">Price Details</h4>
                                            <div class="propPulse-single-widget ">
                                                <div class="propPulse-item-id-price">
                                                    <div class="propPulse-item-price">
                                                        <img src="{{asset('public-assets/images/icons/dollar-icons.jpg')}}" alt="dollar-icons">
                                                        <p>Listing Price</p>
                                                    </div>
                                                    <p class="propPulse-item-id p-lg">
                                                        Price Summary </p>
                                                    <ul>
                                                        <li>List Price: ${{number_format($property->price)}}</li>
                                                        <li>Price Per SqFt: ${{number_format($property->price/$property->area)}}</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>

                                </div>
                                <!-- lEft single Content END -->

                                <!--  Right Side Bar HTML Start -->

                                <div class="col-lg-4 col-md-12 sticky-top position-relative">
                                <div class="propPulse-single-sidebar single-propPulse-sidebar-top">
                                    <div class="propPulse-highlighted-section-border">
                                        <div class="propPulse-main-profile">
                                            <div class="propPulse-profile-content">
                                                <img src="{{$property->user_img_url}}" alt="user">
                                                <div class="content-name">
                                                    <h4>{{@$property->user->name?? @$property->customer->full_name}}</h4>
                                                    <p>No reviews <a href="#">Write a review > </a></p>
                                                </div>
                                            </div>
											
                                            <div class="propPulse-profile-icons">
											@php 
											$authUser = auth('customer')->check() ? auth('customer')->user() : auth()->user();
											$email = @$property->user->email?? @$property->customer->email_address;
											$phone_number = @$property->user->phone_number?? @$property->customer->phone_number;
											@endphp
											@if(!empty($authUser))
												
                                                <a class="call" href="tel:{{ $phone_number ?? '' }}"><i class="fa-solid fa-phone"></i>Call</a>
                                                <a class="mail" href="mailto:{{ $email ?? '' }}"><i class="fa-solid fa-envelope"></i>Email</a>
                                                <a class="whatsapp" href="https://wa.me/{{ $phone_number ?? '' }}" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                                            @else
												 <a class="call" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#propPulse-login-modal" title="Login to see contact details and reach out to this agent."><i class="fa-solid fa-phone"></i>Call</a>
                                                <a class="mail" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#propPulse-login-modal" title="Login to see contact details and reach out to this agent."><i class="fa-solid fa-envelope"></i>Email</a>
                                                <a class="whatsapp" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#propPulse-login-modal" title="Login to see contact details and reach out to this agent."><i class="fa-brands fa-whatsapp"></i></a>
                                           
												
											@endif	
											</div>
                                            <div class="propPulse-profile-line">
                                                <!--<h6>Metropolitan Capital Real Estate</h6>-->
                                                <a href="{{url('/search')}}">View all properties <i class="fa-solid fa-chevron-right"></i> </a>
                                            </div>
                                        </div>
                                    </div>
									
										<div class="propPulse-highlighted-section-border single-agency-review-form mt-3">
											<div id="responseMessage"></div>
											<form Method="POST" action="{{route('lead-save')}}" id="realestate-agency-review-form" class="realestate-agency-review-form">
												@csrf
												<div class="single-agency-review-form-content">
													<h5 class="mb-2">Please share your contact</h5>
													<div class="single-agency-review-form-gruop">
														<label for="name">Enter your name</label>
														<input type="hidden" name="property_id" value="{{$property->id}}">
														<input type="hidden" name="type" value="enquiry">
														<input type="text" name="name" id="name" placeholder="Name">
														<div class="invalid-feedback"></div> 
													</div>
													<div class="single-agency-review-form-gruop">
														<label for="name">Select your Mobile Code</label>
															<select id="mobile_code" name="mobile_code">
															  <option value="+1">United States (+1)</option>
															  <option value="+44">United Kingdom (+44)</option>
															  <option value="+91">India (+91)</option>
															  <option value="+256" selected>Uganda (+256)</option>
															</select>
														 <div class="invalid-feedback"></div>
													</div>
													 <div class="single-agency-review-form-gruop">
														<label for="name">Enter your Phone Number</label>
														 <input type="text" name="phone_number" id="phone_number" placeholder="Phone number">
														<div class="invalid-feedback"></div>
													</div>
													<div class="single-agency-review-form-gruop">
														<label for="name">Enter your email</label>
														<input type="email" name="email" id="email" placeholder="Email">
														<div class="invalid-feedback"></div>
													</div>
													<div class="single-agency-review-form-gruop">
														<label for="message">Write a message</label>
														<textarea name="message" id="message"></textarea>
														<div class="invalid-feedback"></div>
													</div>
													<div class="single-agency-review-form-gruop">
														<label>How would you like to be contacted? (required)</label>
													</div>
													<div class="single-agency-review-form-gruop-two">
														<div class="single-agency-review-form-gruop-radio">
															<input checked type="radio" name="contact_preference" id="Call" value="call">
															<label for="Call">Call</label>
														</div>
														<div class="single-agency-review-form-gruop-radio">
															<input type="radio" name="contact_preference" id="sms" value="sms">
															<label for="sms">SMS</label>
														</div>
														<div class="single-agency-review-form-gruop-radio">
															<input type="radio" name="contact_preference" id="Email" value="email">
															<label for="Email">Email</label>
														</div>
														<div class="invalid-feedback"></div>
													</div>
												</div>
												<input class="btn btn-primary w-100 custom-btn" type="submit" id="submit-reviews" value="Send enquiry">
											</form>
                                        </div>
										@php
										use Carbon\Carbon;
										$today = Carbon::now();
										$monthYear = $today->format('F Y'); // e.g., June 2025
										@endphp
									
									<div class="schedule d-none">
										<div class="propPulse-highlighted-section-border">
											<div class="propPulse-booking-form">
												<div style="display:flex; justify-content:space-between; align-items:center;">
												<h2 class="propPulse-title">Go tour this home</h2>
													<div class="propPulse-header">
														<button class="save-button" title="Save">
															<i class="fa fa-save"></i>
														</button>
													</div>
												</div>
												<p class="propPulse-subtitle">Choose an available schedule,<br>Appointment can only be made this month</p>
												<input type="hidden" id="property_id_value" value="{{$property->id}}">
												<input type="hidden" class="year"  value="{{$monthYear}}">
													<h4 class="sub-propPulse-title">Choose Day · {{ $monthYear }}</h4>
													<div class="propPulse-day-selector">
														@for($i = 0; $i < 5; $i++)
															@php
																$date = $today->copy()->addDays($i);
																$dayNum = $date->day;
																$dayName = $date->format('D');
																$id = "day" . $dayNum;
															@endphp
															<div class="propPulse-day">
																<input type="radio" class="scheduled_date" id="{{ $id }}" name="scheduled_date" value="{{ $dayNum }}" {{ $i == 0 ? 'checked' : '' }}>
																<label for="{{ $id }}">{{ $dayName }}<span>{{ $dayNum }}</span></label>
															</div>
														@endfor
													</div>
													<h4 class="sub-propPulse-title">Time Slot</h4>
													<div class="propPulse-time-slot" id="timeSlotContainer">
													@foreach($timeSlots as $index => $slot)
														@php
															$timeId = 'time' . str_replace([':', ' '], '', $slot);
															$isHidden = $index >= 3 ? 'd-none extra-slot' : ''; // hide slots after 3
														@endphp
														<div class="propPulse-time {{ $isHidden }}">
															<input type="radio" class="scheduled_time" id="{{ $timeId }}" name="scheduled_time" value="{{ $slot }}"
																{{ $index == 0 ? 'checked' : '' }}>
															<label for="{{ $timeId }}">{{ $slot }}</label>
														</div>
													@endforeach
												</div>
												@if(count($timeSlots) > 3)
													<a href="javascript:void(0);" id="toggleSlotView" style="display:block; margin-top:10px; color:#007bff; cursor:pointer;">View More</a>
												@endif
											</div>
										</div>
									</div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	

@include('landing-pages.partials.videoTourModal',['virtual_tour_link'=>$property->virtual_tour_link])
@include('landing-pages.partials.scheduleTourModal')
@include('landing-pages.partials.emiCalculatorModal',['price'=>$property->price])
@endsection
@section('after-scripts')
 <script src="{{asset('public-assets/js/jquery-ui.js')}}"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <script>
 $('.toggle-favorite').on('click', function () {
    let propertyId = $(this).data('id');
    let $icon = $(this).find('i');

    $.ajax({
        url: "{{url('/toggle-favorite')}}",
        method: 'POST',
        data: {
            property_id: propertyId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            if (response.status === 'added') {
                $icon.removeClass('far').addClass('fas');
            } else {
                $icon.removeClass('fas').addClass('far');
            }
        }
    });
});
$('.save-button').click(function () { 
		$('#propPulse-appointment-form')[0].reset();
		var property_id = $('#property_id_value').val();
		var scheduled_date = $('.scheduled_date').val();
		var scheduled_time = $('.scheduled_time').val();
		var year = $('.year').val();
		$('#property_id').val(property_id);	
		$('#year').val(year);	
		$('#scheduled_time').val(scheduled_time);	
		$('#scheduled_date').val(scheduled_date);	
		$('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
		var myModal = new bootstrap.Modal(document.getElementById('scheduleTourModal'));
		myModal.show();
	
	});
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
					$('#propPulse-appointment-form').hide();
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
	 

$(document).on('click', '#toggleSlotView', function () {
    const hiddenSlots = $('.extra-slot');
    const isHidden = hiddenSlots.hasClass('d-none');
    if (isHidden) {
        hiddenSlots.removeClass('d-none');
        $(this).text('View Less');
    } else {
        hiddenSlots.addClass('d-none');
        $(this).text('View More');
    }
});
  $('#realestate-agency-review-form').on('submit', function (e) {
        e.preventDefault(); 
        var formData = new FormData(this);
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
			cache:false,
            contentType: false,
            processData: false,
            success: function (response) {
				if (response.status === 'success') {
					$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
					location.reload();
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
	
	$('#emiCalculator').on('submit', function (e) {
    e.preventDefault();

    var formData = new FormData(this);
    $('#emi_table').html('');
    // Clear previous validation styles and messages
    $('.is-invalid').removeClass("is-invalid");
    $('.invalid-feedback').html("");
    $('.has-danger').removeClass("has-danger");

    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        cache: false,

        success: function (response) {
            if (response.status === 'success') {
                $('#emi_table').removeClass('d-none'); // Assuming 'response.html' contains the EMI result table
                $('#emi_table').html(response.html); // Assuming 'response.html' contains the EMI result table
                
            } 
        },

        error: function (xhr) {
            if (xhr.status === 422) {
                var errors = xhr.responseJSON.errors;

                $.each(errors, function (key, value) {
                    var $field = $('#' + key);
                    $field.addClass('is-invalid');
                    $field.closest('.mb-3').addClass('has-danger');
                    $field.siblings('.invalid-feedback').html(value[0]);
                });
            } 
        }
    });
});

	  
 </script>
@endsection