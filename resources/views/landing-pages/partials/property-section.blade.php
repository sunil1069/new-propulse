    
 <div class="row">
					@foreach($properties as $property)
					@php 
					$property_url = 'property';
					$main_type = $property->main_type;
					if($main_type === 'projects'){
					$property_url = 'project-details';
					}
					@endphp
                        <div class="col-lg-4 col-md-6 col-sm-12 mt-20">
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
                                        <div class="post-for sale">
                                            <span>By {{ucfirst(@$property->user->type??'admin')}}</span>
                                        </div>
					

                                        <div class="propPulse-save-posts">
                                           <a href="javascript:void(0);" class="toggle-favorite" data-id="{{ $property->id }}">
												<i class="fa{{ in_array($property->id, $favorites ?? []) ? 's' : 'r' }} fa-heart"></i>
											</a>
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
										  @if(!empty($property->monthly_price) && $property->monthly_price > 0)
                                            <span>${{ number_format($property->monthly_price) }}/month</span>
                                        @else
                                            <span>${{ number_format($property->price) }}</span>
                                        @endif
                                        </div>
                                        <div class="post-title">
                                            <a href="{{$property_url}}/{{$property->slug}}">
                                                <h2>{{$property->title}}</h2>
                                            </a>
											
                                        </div>

                                        <div class="post-location">
                                            <span class="p-md">
											<img src="{{asset('public-assets/images/home-new-location-icon.svg')}}" alt="pin">{{$property->district}},{{$property->country}}</span>
                                        </div>
                                        <div class="post-details">
                                            <ul>
                                                <li><span><img src="{{asset('public-assets/images/bed.svg')}}" alt="bed"></span> {{$property->bedrooms}} bed
                                                </li>
                                                <li><span><img src="{{asset('public-assets/images/bath.svg')}}" alt="bed"></span>{{$property->bathrooms}}
                                                    bath </li>
                                                <li><span><img src="{{asset('public-assets/images/car.svg')}}" alt="bed"></span>{{$property->parking_spaces}} Parking</li>
                                                <li><span><img src="{{asset('public-assets/images/area.svg')}}" alt="bed"></span>{{$property->area}}
                                                    sqft
                                                </li>
                                                <!--<li><span><img src="{{asset('public-assets/images/golf.svg')}}" alt="bed"></span>Golf
                                                    course
                                                </li>-->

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
                                                            Share <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                                <path d="M1.875 9C1.875 5.64124 1.875 3.96186 2.91843 2.91843C3.96186 1.875 5.64124 1.875 9 1.875C12.3588 1.875 14.0381 1.875 15.0816 2.91843C16.125 3.96186 16.125 5.64124 16.125 9C16.125 12.3588 16.125 14.0381 15.0816 15.0816C14.0381 16.125 12.3588 16.125 9 16.125C5.64124 16.125 3.96186 16.125 2.91843 15.0816C1.875 14.0381 1.875 12.3588 1.875 9Z" stroke="#717171" stroke-width="1.2"></path>
                                                                <path d="M12 5.85C12.3314 5.85 12.6 5.58137 12.6 5.25C12.6 4.91863 12.3314 4.65 12 4.65V5.85ZM6 4.65C5.66863 4.65 5.4 4.91863 5.4 5.25C5.4 5.58137 5.66863 5.85 6 5.85L6 4.65ZM6.6937 8.72055C6.46334 8.95876 6.46969 9.3386 6.70789 9.56896C6.9461 9.79932 7.32594 9.79297 7.5563 9.55477L6.6937 8.72055ZM8.00563 8.22706L7.57433 7.80995L7.57433 7.80995L8.00563 8.22706ZM9.99437 8.22706L10.4257 7.80995V7.80995L9.99437 8.22706ZM10.4437 9.55477C10.6741 9.79297 11.0539 9.79932 11.2921 9.56896C11.5303 9.3386 11.5367 8.95876 11.3063 8.72055L10.4437 9.55477ZM8.4 12.75C8.4 13.0814 8.66863 13.35 9 13.35C9.33137 13.35 9.6 13.0814 9.6 12.75H8.4ZM12 4.65L6 4.65L6 5.85L12 5.85V4.65ZM7.5563 9.55477L8.43694 8.64416L7.57433 7.80995L6.6937 8.72055L7.5563 9.55477ZM9.56307 8.64416L10.4437 9.55477L11.3063 8.72055L10.4257 7.80995L9.56307 8.64416ZM8.43693 8.64416C8.68323 8.38948 8.82663 8.24306 8.94101 8.15281C9.04244 8.07279 9.04458 8.1 9 8.1L9 6.9C8.66418 6.9 8.40351 7.04838 8.19775 7.21071C8.00495 7.36282 7.79678 7.57992 7.57433 7.80995L8.43693 8.64416ZM10.4257 7.80995C10.2032 7.57992 9.99505 7.36282 9.80225 7.21071C9.5965 7.04838 9.33583 6.9 9 6.9L9 8.1C8.95542 8.1 8.95756 8.07279 9.05899 8.15282C9.17338 8.24306 9.31677 8.38949 9.56307 8.64416L10.4257 7.80995ZM8.4 7.5L8.4 12.75H9.6L9.6 7.5L8.4 7.5Z" fill="#717171"></path>
                                                            </svg>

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
                                                            Hide <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                                <path d="M16.5 6C16.5 6 13.5 10.5 9 10.5C4.5 10.5 1.5 6 1.5 6" stroke="#717171" stroke-width="1.2" stroke-linecap="round"></path>
                                                                <path d="M11.25 10.125L12.375 12" stroke="#717171" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M15 8.25L16.5 9.75" stroke="#717171" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M1.5 9.75L3 8.25" stroke="#717171" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M6.75 10.125L5.625 12" stroke="#717171" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </svg>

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
						
                    </div>
					 
                    
					