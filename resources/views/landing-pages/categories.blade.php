@extends('landing-pages.layouts.app')
@section('content')
    <div class="propPulse-content-container">
            <!-- Start Banner code  -->
           <div class="propPulse-banner-home1">
                <!--<div class="container position-relative">
                    
                    <div class="propPulse-home-banner-headings position-relative mt-20">
                        <h1>Smart and Secure Real Estate <br> <span>Marketplace for East Africa </span></h1>
                        <p>East Africa’s Real Estate — All    Together, All in One Place</p>
                    </div>
                    <div class="propPulse-home-banner-search style1 position-relative">
                         <form id="propPulse-search-results" action="{{route('search')}}" method="GET">
                            <div class="propPulse-search-toggle">
                                <div class="propPulse-toggle-buttons">
                                    <input type="radio" value="Sale" name="property_type" id="sell">
                                    <label for="sell">Sell</label>
                                </div>
                                <div class="propPulse-toggle-buttons">
                                   <input checked="" type="radio" value="Buy" name="property_type" id="Buy">
                                    <label for="Buy">Buy</label>
                                </div>
                                <div class="propPulse-toggle-buttons">
                                  <input type="radio" value="Rent" name="property_type" id="Rent">
                                    <label for="Rent">Rent</label>
                                </div>
                                
                            </div>
                            <div class="propPulse-form-content">
                                <div class="propPulse-form">
                                    <div class="propPulse-form-inputs">
                                        <img src="{{asset('public-assets/images/home-new-location.svg')}}" alt="location">
                                        <input type="text" name="address" id="address-search" placeholder="Enter an address, city or ZIP code">
                                    </div>
                                </div>
                                <div class="propPulse-form">
                                    <div class="propPulse-form-inputs">
                                        <select class="form-control propPulse-input select2" id="propPulse-property-type" name="category">
                                            <option value="" disabled="" selected="">Property Type</option>
                                           @foreach($propertyTypes as $type)
											     <option value="{{$type->name}}">{{$type->name}}</option>
											@endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="propPulse-form search">
                                    <button type="submit" class="form-control propPulse-input-search" id="propPulse-submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="propPulse-category-style1">
                        <ul class="propPulse-category-style1-list-iterms">
                            <li>
                                <a href="#"> <span><img src="{{asset('public-assets/images/ho5.svg')}}" alt="Residential "></span>Residential</a>
                            </li>
                            <li>
                                <a href="#"> <span><img src="{{asset('public-assets/images/ho4.svg')}}" alt="Commercial"></span>
                                    Commercial
                                </a>
                            </li>
                            <li>
                                <a href="#"> <span><img src="{{asset('public-assets/images/ho3.svg')}}" alt="Industrial"></span>
                                    Industrial
                                </a>
                            </li>
                            <li>
                                <a href="#"> <span><img src="{{asset('public-assets/images/ho2.svg')}}" alt="Agricultural"></span>Agricultural</a>
                            </li>
                            <li>
                                <a href="#">
                                    <span><img src="{{asset('public-assets/images/ho1.svg')}}" alt="Vacant Land "></span> Vacation Rentals
                                </a>
                            </li>
                            
                            <li>
                                <a href="#"> <span><img src="{{asset('public-assets/images/ho6.svg')}}" alt="View More"></span>Student Accommodations 
                                </a>
                            </li>
                        </ul>
                    </div>
                </div> 
                    
                    
            </div>-->

            <!-- Start Realestate Classic Category Style 2  -->
            <section class="propPulse-element-section propPulse-section-bg-color-light pt-90 pb-90">
                <div class="reaestate-section-headings text-center">
                    <h2>Popular Categories</h2>
                    <p>Explore popular property types across Uganda —  from cozy apartments <br/>to spacious plots and commercial spaces.</p>
                </div>
                <div class="container">
                    <div class="row">
                       @foreach($propertyTypes as $type)
						@php
							$property_url =  $type->property_type_count > 0 
    ? route('search', ['property_type' => urlencode($type->name)]) 
    : '#';
						@endphp
						<div class="col-lg-3 col-md-6 col-sm-12 mt-20 mb-20">
							<div class="prop-Pulse-categories-item text-center">
								<div class="re-categories-thumbnail">
									<a href="{{ $property_url }}">
										<img src="{{ $type->property_image_url ?? asset('images/default.jpg') }}" alt="propPulse-location-image">
									</a>
								</div>
								<div class="recategories-details">
									<a href="{{ $property_url }}">
										<h4 class="item-title">{{ $type->name }}</h4>
									</a>
									<p>{{ $type->property_type_count }} available</p>
								</div>
							</div>
						</div>
					@endforeach
                        
                       
                    </div>
                </div>
            </section>
          
        </div>





@endsection
