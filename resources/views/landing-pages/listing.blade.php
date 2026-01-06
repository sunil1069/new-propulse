@extends('landing-pages.layouts.app')
@section('content')

    <link rel="stylesheet" type="text/css" href="{{asset('public-assets/css/archive.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('public-assets/css/archive5.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('public-assets/css/jquery-ui.css')}}">
        <div class="propPulse-content-container">
		<div id="responseMessage2"></div>
		<form id="realestate-filters">
						@csrf
            <div class="row m-0">
                <div class="col-lg-2 adjust-width-filters">
                    <div class="realestate-search-filters-container propPulse-search-filters-container filters-style" data-select2-id="select2-data-6-cbkg">
                        <div class="archive-filter-header">
                            <h4>Filter</h4>
                            <button id="archive-filter-reset">Reset Filters</button>
                        </div>
                        
                            <div class="realestate-search-filters style-filters-b mb-30">
                                <h2>Bedrooms</h2>
                                <div class="flex-center-properties">
                                    <div class="realestate-search-filters-dropdown">
                                        <select class="select2" id="realestate-min_bed" name="min_bed">
                                            <option value="0" disabled="" selected="">Min</option>
                                            <option value="1">Single</option>
                                            <option value="2">2 Beds</option>
                                            <option value="3">3 Beds</option>
                                            <option value="4">4 Beds</option>
                                        </select>
                                    </div>
                                    <div class="realestate-search-filters-dropdown">
                                        <select class="select2" id="realestate-max_bed" name="max_bed">
                                            <option value="0" disabled="" selected="">Max</option>
                                           
                                            <option value="10">10 Beds</option>
                                            <option value="12">12 Beds</option>
                                            <option value="15">15 Beds</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="realestate-search-filters style-filters-b mb-30">
                                <h2>Bathrooms</h2>
                                <div class="realestate-search-filters-dropdown">
                                    <select class="select2" id="realestate-min_bath" name="min_bath">
                                        <option value="0" disabled="" selected="">All</option>
                                        <option value="1">Single</option>
                                        <option value="2">2 Bathrooms</option>
                                        <option value="3">3 Bathrooms</option>
                                        <option value="4">4 Bathrooms</option>
                                    </select>
                                </div>
                            </div>

                            <div class="propPulse-search-filters realestate-search-filters style-filters-b  pb-30 mb-30">
                                <h5>Price Range</h5>
                              <!--  <div class="realestate-search-filters-dropdown mb-20">
                                    <select class="select2" id="propPulse-Price" name="price">
                                        <option value="" selected="">Price</option>
                                        <option value="0 - 500">Under $500</option>
                                        <option value="500 - 1000">$500 - $1,000</option>
                                        <option value="1000 - 2000">$1,000 - $2,000</option>
                                        <option value="2000 - 5000">$2,000 - $5,000</option>
                                        <option value="5000 - 100000">$5,000 above</option>
                                    </select>
                                </div>
                                <div class="price-range-container">
                                    <label>Custom Price range</label>
                                    <div class="propPulse-price-range-container">
                                        <span id="amount-start">$1000</span>
                                        <div class="chart-container">
                                            <div class="chart-bar one"></div>
                                            <div class="chart-bar tow"></div>
                                            <div class="chart-bar three"></div>
                                            <div class="chart-bar four"></div>
                                            <div class="chart-bar five"></div>
                                            <div class="chart-bar six"></div>
                                            <div class="chart-bar seven"></div>
                                            <div class="chart-bar eight"></div>
                                            <div class="chart-bar nine"></div>
                                            <div class="chart-bar ten"></div>
                                            <div class="chart-bar eleven"></div>
                                            <div class="chart-bar twel"></div>
                                        </div>
                                        <div id="slider-range"></div>
                                        <span id="amount-end">$30000</span>
                                    </div>
                                </div> -->
								@if(request()->get('property_type') == 'rent')
                                <div class="propPulse-search-filters-list">
                                    <ul class="propPulse-search-filters-main-list checkbox">
                                        <li class="propPulse-search-filters-price">
                                            <input type="checkbox" name="price_range[]" id="Under_500" value="0-500">
                                            <label for="Under_500">Under $500</label>
                                        </li>
                                        <li class="propPulse-search-filters-price">
                                            <input type="checkbox" name="price_range[]" id="500_2000" value="500-2000">
                                            <label for="500_2000">$500 - $2,000</label>
                                        </li>
                                        <li class="propPulse-search-filters-price">
                                            <input type="checkbox" name="price_range[]" id="200_3000" value="2000-3000">
                                            <label for="200_3000">$2,000 - $3,000</label>
                                        </li>
                                        <li class="propPulse-search-filters-price propPulse-hide">
                                            <input type="checkbox" name="price_range[]" id="300_4000" value="3000-4000">
                                            <label for="300_4000">$3,000 - $4,000</label>
                                        </li>
                                        <li class="propPulse-search-filters-price propPulse-hide">
                                            <input type="checkbox" name="price_range[]" id="5400_5000" value="4000-5000">
                                            <label for="5400_5000">$4,000 - $5,000</label>
                                        </li>
										<li class="propPulse-search-filters-price propPulse-hide">
                                            <input type="checkbox" name="price_range[]" id="5400_6000" value="5000-10000">
                                            <label for="5400_6000">$5,000 - $10,000</label>
                                        </li>
										<li class="propPulse-search-filters-price propPulse-hide">
                                            <input type="checkbox" name="price_range[]" id="10000" value="10000-null">
                                            <label for="10000">$10,000 - Above</label>
                                        </li>
                                        <li class="propPulse-filters-view-more" data-show="View more" data-less="View Less">View more</li>
                                    </ul>
                                </div>
								 
								@else
								<div class="propPulse-search-filters-list">
									<ul class="propPulse-search-filters-main-list checkbox">

										<li class="propPulse-search-filters-price">
											<input type="checkbox" name="price_range[]" id="under_10m" value="0-10000000">
											<label for="under_10m">Under $10 M</label>
										</li>

										<li class="propPulse-search-filters-price">
											<input type="checkbox" name="price_range[]" id="10m_20m" value="10000000-20000000">
											<label for="10m_20m">$10 M - $20 M</label>
										</li>

										<li class="propPulse-search-filters-price">
											<input type="checkbox" name="price_range[]" id="20m_40m" value="20000000-40000000">
											<label for="20m_40m">$20 M - $40 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="40m_60m" value="40000000-60000000">
											<label for="40m_60m">$40 M - $60 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="60m_80m" value="60000000-80000000">
											<label for="60m_80m">$60 M - $80 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="80m_100m" value="80000000-100000000">
											<label for="80m_100m">$80 M - $100 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="100m_150m" value="100000000-150000000">
											<label for="100m_150m">$100 M - $150 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="150m_200m" value="150000000-200000000">
											<label for="150m_200m">$150 M - $200 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="200m_250m" value="200000000-250000000">
											<label for="200m_250m">$200 M - $250 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="250m_300m" value="250000000-300000000">
											<label for="250m_300m">$250 M - $300 M</label>
										</li>

										<li class="propPulse-search-filters-price propPulse-hide">
											<input type="checkbox" name="price_range[]" id="300m_above" value="300000000-null">
											<label for="300m_above">$300 M - Above</label>
										</li>

										<li class="propPulse-filters-view-more" data-show="View more" data-less="View Less">View more</li>

									</ul>
								</div>

								@endif	
                            </div>


                            <div class="realestate-search-filters list-more-filters  pb-30 mb-30">
                                <div class="realestate-search-filters-list">
                                    <ul class="realestate-search-filters-main-list" id="sidebarCustomize">
                                    
										<li class="realestate-show-sub-filters"> <span>Listing Types</span>
											<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">
													@php
														$selectedMainType = (array) ($main_type ?? []);
													@endphp
												<li>
													<input type="checkbox" name="main_type[]" id="properties" value="properties" {{ in_array('properties', $selectedMainType) ? 'checked' : '' }}>
													<label for="properties">Properties</label>
												</li>
												<li>
													<input type="checkbox" name="main_type[]" id="projects" value="projects" {{ in_array('projects', $selectedMainType) ? 'checked' : '' }}>
													<label for="projects">Projects</label>
												</li>
												
											</ul>
										</li>
										<!-- <li class="realestate-show-sub-filters"> <span>Ownership Types</span>
											<ul class="propPulse-search-filters-main-list radio realestate-search-filters-sub-list realestate-hide">
													@php
														$selectedownership_type = request()->get('ownership_type');
													@endphp
												
											</ul>
										</li> -->
										<li class="realestate-show-sub-filters"> <span>Amenities</span>
											<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">
												@foreach($amenities as $amenity)
													
													
													@php
														$selectedAmenities = (array) request()->get('amenities', []); // keeps state
													@endphp				
														<li>
															<input type="checkbox" name="amenities[]" id="{{$amenity->name}}" value="{{$amenity->id}}" {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
															<label for="{{$amenity->name}}">{{$amenity->name}} </label>
														</li>
													
												@endforeach
											</ul>
										</li>
										<li class="realestate-show-sub-filters"> <span>Utilities</span>
											<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">
												@foreach($utilities as $utility)
												
													
													@php
														$selectedUtilities = (array) request()->get('utilities', []); // keeps state
													@endphp				
														<li>
															<input type="checkbox" name="utilities[]" id="{{$utility->name}}" value="{{$utility->id}}"{{ in_array($utility->id, $selectedUtilities) ? 'checked' : '' }}>
															<label for="{{$utility->name}}">{{$utility->name}} </label>
														</li>
												
												@endforeach
											</ul>
										</li>
									<li class="realestate-show-sub-filters">
	<span>Property Type</span>
	<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">

		@php
			$selectedTypes = (array) request()->get('property_types', []);
			$typeNameFromRequest = request()->get('property_type');

			if ($typeNameFromRequest && !$selectedTypes) {
				$matchedType = $propertyTypes->firstWhere('name', $typeNameFromRequest);
				if ($matchedType) {
					$selectedTypes[] = $matchedType->id;
				}
			}
		@endphp

		@foreach($propertyTypes as $type)
			@php $isChecked = in_array($type->id, $selectedTypes); @endphp

			<li>
				
					<input type="checkbox"
						   name="property_types[]"
						   id="type-{{ $type->id }}"
						   value="{{ $type->id }}"
						   class="property-type-checkbox"
						   data-type-id="{{ $type->id }}"
						   {{ $isChecked ? 'checked' : '' }}>
					
				<label for="type-{{ $type->id }}">{{ $type->name }}</label>
                    @if(!empty($type->subPropertyTypes) && $type->subPropertyTypes->isNotEmpty())
                        <ul class="sub-property-types mt-2"
                            id="sub-types-{{ $type->id }}"
                            style="display: {{ $isChecked ? 'block' : 'none' }}; margin-left:15px">
                            @foreach($type->subPropertyTypes as $sub)
                                <li>
                                    <input type="checkbox"
                                        name="sub_property_types[]"
                                        id="sub-{{ $sub->id }}"
                                        value="{{ $sub->id }}">
                                    <label for="sub-{{ $sub->id }}">{{ $sub->name }}</label>
                                </li>
                            @endforeach
                        </ul>
                    @endif
			</li>
		@endforeach

	</ul>
</li>
                                    </ul>
                                </div>
                            </div>
							 <!--<button type="submit" class="btn btn-outline-primary w-100">Search Property</button>-->
                         <input type="hidden" name="city" value="{{request()->get('city')}}">
                         <input type="hidden" name="address" value="{{request()->get('address')}}">
                         <input type="hidden" name="property_feature" value="{{request()->get('property_feature')}}">
                        
                         <input type="hidden" name="property_listing_type" value="{{request()->get('property_listing_type')}}">
                        
                        <div class="realestate-close-filters propPulse-close-filters  d-lg-none d-md-block">
                            <button class="realestate-not-filled-btn">Close Filters</button>
                        </div>
                    </div>
                </div>

                <!-- sideBar HTMl End Here -->

                <div class="col-lg-10 adjust-width-main">

                    <div class="d-sm-flex align-items-center justify-content-between propPulse-grid-btns-section">
                        <h2 class="propPulse-archive-results-found propPulse-total-results">Properties in Uganda</h2>
                        <div class="propPulse-archive-actions d-flex align-items-center flex-wrap justify-content-start ms-auto">
                            <div class="propPulse-archive-grid-list-switcher d-flex align-items-center flex-wrap justify-content-start">
                                <div class="propPulse-archive-toggle-Listing-style">
                                    <div class="listing-switcher list-view">
                                        <img src="{{asset('public-assets/images/icons/list.svg')}}" alt="list">
                                        <span> List</span>
                                    </div>
                                    <div class="listing-switcher grid-view propPulse-active-style">
                                        <img src="{{asset('public-assets/images/icons/grid.svg')}}" alt="grid">
                                        <span>Grid</span>
                                    </div>
                                    <div class="listing-switcher propPulse-archive-map-toggle">
                                        <img src="{{asset('public-assets/images/icons/map.svg')}}" alt="map">
                                        <label for="propPulse-map-toggle">
                                            <span>Map</span>
                                            <input type="checkbox" class="propPulse-hide" id="propPulse-map-toggle" data-close-map="Map">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="propPulse-mobile-filters d-lg-none d-md-block">
                        <i class="fa-solid fa-filter"></i> Filters
                    </div>

                    <div class="propPulse-archive-content-container">
                        <div class="propPulse-archive-content-header">
                            <div class="propPulse-archive-info-and-actions d-sm-flex align-items-center flex-wrap justify-content-between">
                                <div class="propPulse-archive-actions d-sm-flex align-items-center flex-wrap justify-content-start">
                                    <div class="propCount" id="get-ads-count" data-name-text="ads" data-text-in="in">
                                        <img src="{{asset('public-assets/images/icons/home1.svg')}}">
                                        <p><span id="propertyCount">{{$countProperty}}</span>+ Properties in Uganda</p>
                                    </div>
								
                                    <div class="propPulse-archive-sort">
                                        <label for="propPulse-sorting-filter">Sort by: </label>
                                        <select id="propPulse-sorting-filter" class="propPulse-orderby" name="sort">
                                            <option value="">Sort By</option>
                                            <option value="relevant" selected>Most relevant</option>
                                            <option value="newest">Newest</option>
                                            <option value="oldest">Oldest</option>
                                        </select>
                                    </div>
									
                                </div>
                                <div class="propPulse-images-filter d-flex align-items-center">
                                    <div class="read-about-usa-buttons">
									@if(Auth::guard('customer')->check())
										<input type="hidden" name="user_id" value="{{ Auth::guard('customer')->user()->id }}">
										<a href="javascript:void(0);"class="save-search-buton btn btn-info">
                                            <svg width="20" height="19" viewBox="0 0 20 19" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.2981 2.38954L8.6431 5.74303C8.27893 6.48089 7.57502 6.99231 6.76074 7.11063L3.05995 7.64839L5.73787 10.2587C6.32709 10.8331 6.59596 11.6606 6.45686 12.4715L5.82469 16.1574L9.1348 14.4172C9.8631 14.0343 10.7332 14.0343 11.4615 14.4172L14.7716 16.1574L14.1394 12.4715C14.0003 11.6606 14.2692 10.8331 14.8584 10.2587L17.5363 7.64839L13.8355 7.11063C13.0212 6.99231 12.3173 6.48089 11.9532 5.74303L10.2981 2.38954ZM11.1949 0.817203C10.8281 0.0739532 9.7682 0.0739532 9.4014 0.817203L7.29798 5.07918C7.15232 5.37432 6.87076 5.57889 6.54505 5.62622L1.84167 6.30966C1.02145 6.42884 0.693938 7.43682 1.28746 8.0154L4.69085 11.3328C4.92654 11.5626 5.03409 11.8936 4.97845 12.218L4.17502 16.9023C4.03491 17.7192 4.89234 18.3422 5.62597 17.9565L9.8328 15.7449C10.1241 15.5917 10.4721 15.5917 10.7635 15.7449L14.9703 17.9565C15.7039 18.3422 16.5614 17.7192 16.4212 16.9023L15.6178 12.218C15.5622 11.8936 15.6697 11.5626 15.9054 11.3328L19.3088 8.0154C19.9023 7.43682 19.5748 6.42884 18.7546 6.30966L14.0512 5.62622C13.7255 5.57889 13.4439 5.37432 13.2983 5.07918L11.1949 0.817203Z"
                                                fill="#070026"></path>
                                            </svg> Save Search</a>
									@elseif(Auth::check())
									<input type="hidden" name="user_id" value="{{auth()->user()->id}}">
									<a href="javascript:void(0);" class="save-search-buton btn btn-info">
                                            <svg width="20" height="19" viewBox="0 0 20 19" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.2981 2.38954L8.6431 5.74303C8.27893 6.48089 7.57502 6.99231 6.76074 7.11063L3.05995 7.64839L5.73787 10.2587C6.32709 10.8331 6.59596 11.6606 6.45686 12.4715L5.82469 16.1574L9.1348 14.4172C9.8631 14.0343 10.7332 14.0343 11.4615 14.4172L14.7716 16.1574L14.1394 12.4715C14.0003 11.6606 14.2692 10.8331 14.8584 10.2587L17.5363 7.64839L13.8355 7.11063C13.0212 6.99231 12.3173 6.48089 11.9532 5.74303L10.2981 2.38954ZM11.1949 0.817203C10.8281 0.0739532 9.7682 0.0739532 9.4014 0.817203L7.29798 5.07918C7.15232 5.37432 6.87076 5.57889 6.54505 5.62622L1.84167 6.30966C1.02145 6.42884 0.693938 7.43682 1.28746 8.0154L4.69085 11.3328C4.92654 11.5626 5.03409 11.8936 4.97845 12.218L4.17502 16.9023C4.03491 17.7192 4.89234 18.3422 5.62597 17.9565L9.8328 15.7449C10.1241 15.5917 10.4721 15.5917 10.7635 15.7449L14.9703 17.9565C15.7039 18.3422 16.5614 17.7192 16.4212 16.9023L15.6178 12.218C15.5622 11.8936 15.6697 11.5626 15.9054 11.3328L19.3088 8.0154C19.9023 7.43682 19.5748 6.42884 18.7546 6.30966L14.0512 5.62622C13.7255 5.57889 13.4439 5.37432 13.2983 5.07918L11.1949 0.817203Z"
                                                fill="#070026"></path>
                                            </svg> Save Search</a>
									@endif
                                       
                                        <div class="realestate-archive-results-selction">
                                            <div class="realestate-archive-results-sort stayle-custome">
                                                <img src="{{asset('public-assets/images/icons/sort.svg.svg')}}" alt="sort">
												
                                                <select class="select2" id="top-homes" name="custom_sorting">
                                                    <option value="homes-asc" disabled="" selected="">Our top homes</option>
                                                    <option value="price-asc">Price: Low to High</option>
                                                    <option value="price-desc">Price: High to Low</option>
                                                    <option value="area-asc">Area: Small to Large</option>
                                                    <option value="area-desc">Area: Large to Small</option>
                                                    <option value="beds-asc">Beds: Few to Many</option>
                                                    <option value="beds-desc">Beds: Many to Few</option>
                                                    <option value="baths-asc">Baths: Few to Many</option>
                                                    <option value="baths-desc">Baths: Many to Few</option>
                                                    <option value="newest">Newest Listings</option>
                                                    <option value="oldest">Oldest Listings</option>
                                                </select>
												
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
				
                    <div class="propPulse-search-result-output pb-5 propPulse-grid">
                        <div class="row" id="propPulse-grid">
						@include('landing-pages.partials.property-listing-section', ['properties' => $properties,'imageService'=>$imageService])
                        
                        </div>
						@if(count($properties) > 10)
						<div class="propPulse-archive-results-pagination text-center mt-40 mb-0">
							<a href="javascript:void(0);"class="propPulse-archive-results-pagination-triger">View all Properties</a>
						</div>
						@endif 
                        <div class="propPulse-archive-loader" style="display: none;">
                            <div class="loader"></div>
                        </div>

                    </div>
					@php 
	
	 $mapQuery = urlencode('CHHOTU MAHARAJ CINEMA & THE CHAI THEKA');
	$mapUrl = "https://maps.google.com/maps?q={$mapQuery}&t=&z=14&ie=UTF8&iwloc=B&output=embed"; @endphp

                    <div class="propPulse-archive-content-map">
                         <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2822.7806761080233!2d-93.29138368446431!3d44.96844997909819!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x52b32b6ee2c87c91%3A0xc20dff2748d2bd92!2sWalker+Art+Center!5e0!3m2!1sen!2sus!4v1514524647889"
                            allowfullscreen=""></iframe>-->
						<iframe src="https://www.google.com/maps/d/embed?mid=1abcdEfGhIjKlmnopQrstUvWxYz&ehbc=2E312F" 
        width="100%" 
        height="480" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
</iframe>

                        </div>



                </div>


            </div>
		</form>
        </div>

        @include('landing-pages.partials.requestTourModal')

@endsection
@section('after-scripts')
  <script src="{{asset('public-assets/js/jquery-ui.js')}}"></script>
  
<script>
$(document).ready(function () {
	
	$('#archive-filter-reset').on('click', function (e) {
		e.preventDefault();
		location.reload();
	});
    $('#realestate-filters').on('change', function (e) {
        e.preventDefault();
		 var ignoreSubmit = false;

		// If the button is clicked, prevent form submission
		$('.save-search-button').on('click', function(e) {
			ignoreSubmit = true;
		});
        fetchFilteredProperties();
    });
	
    function fetchFilteredProperties() {
		const formData = $('#realestate-filters').serialize();
	
        $.ajax({
            url: "{{ route('listing-filter') }}",
            method: "POST",
            data: formData,
            success: function (response) {
                $('#propPulse-grid').html(response.html);
                //$('#sidebarCustomize').html(response.sidebar_html);
				//$('.loop-style1-grid-slider').slick('unslick');
				$('.loop-style1-grid-slider').slick({
                dots: true,
                infinite: false,
                arrows: false,
                speed: 600,
                slidesToShow: 1,
                slidesToScroll: 1,
            });	
			 $('#propertyCount').text(response.count);
			if (response.count > 10) {
                $('.propPulse-archive-results-pagination').removeClass('d-none');
            } else {
                $('.propPulse-archive-results-pagination').addClass('d-none');
            }
            }
        });
    }

$('.propPulse-archive-results-pagination-triger').on('click', function (e) {
        e.preventDefault(); 
        $('.extra-property').removeClass('d-none'); // Show hidden properties
        $(this).closest('.propPulse-archive-results-pagination').addClass('d-none'); // Hide the button container
		$('.loop-style1-grid-slider').slick('unslick');
		
		$('.loop-style1-grid-slider').slick({
                dots: true,
                infinite: false,
                arrows: false,
                speed: 600,
                slidesToShow: 1,
                slidesToScroll: 1,
            });
    });
   

$('.propPulse-request-tour').click(function () { 
		$('#tourForm')[0].reset();
		var id = $(this).data('id');
		$('#property_id').val(id);	
		$('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
		var myModal = new bootstrap.Modal(document.getElementById('tourModal'));
		myModal.show();
	
	});
	 $('#tourForm').on('submit', function (e) {
        e.preventDefault(); 
        let formData = $('#tourForm').serialize();
		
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
					$('#tourForm').hide();
					$('#responseMessage').html('<div class="alert alert-success">Sent tour Request Successfully</div>');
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
});	


// add save search jquery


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
document.addEventListener('DOMContentLoaded', function () {
	const checkboxes = document.querySelectorAll('.property-type-checkbox');

	checkboxes.forEach(function (checkbox) {
		checkbox.addEventListener('change', function () {
			const typeId = this.getAttribute('data-type-id');
			const subList = document.getElementById('sub-types-' + typeId);

			if (subList) {
				subList.style.display = this.checked ? 'block' : 'none';
			}
		});
	});
});	
	  
</script>

@endsection