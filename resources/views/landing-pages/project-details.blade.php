@extends('landing-pages.layouts.app')
@section('content')
<style>
.propPulse-gallery-style1 .propPulse-gallery-slider-slide a {
    display: block;
}

</style>
    <link rel="stylesheet" type="text/css" href="{{asset('public-assets/css/single.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('public-assets/css/jquery-ui.css')}}">
        <div class="propPulse-content-container">
            <div class="propPulse-breadcrumb mb-0">
                <div class="container">
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Uganda</a></li>
                        <li><a href="#">Mbarara</a></li>
                       <!-- <li><span>Victoria Palms</span></li>-->
                    </ul>
                </div>
            </div>
            <div class="propPulse-archive-container">
                <div class="propPulse-single-page propPulse-property-single-page pt-40">

                    <div class="propPulse-single-gallery">
                        <div class="propPulse-col-12 realestate-col-lg-12 propPulse-single-full-width-gallery2">
                            <div class="container">
                                <div class="row align-items-center pb-30">
                                    <div class="col-lg-8">

                                        <div class="projectName-details realestate-single-agency-info">
                                            <div class="reaestate-section-headings">
                                                <h2>{{@$property->title}}</h2>
                                                <p class="address">
                                                    <svg width="22" height="20" viewBox="0 0 22 20" fill="none">
                                                        <path d="M20.1677 5C21.2774 7.54418 21.2774 10.4558 20.1677 13M1.83226 13C0.722581 10.4558 0.722581 7.54418 1.83226 5" stroke="#4081FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M14 9C14 10.6569 12.6569 12 11 12C9.34315 12 8 10.6569 8 9C8 7.34315 9.34315 6 11 6C12.6569 6 14 7.34315 14 9Z" stroke="#4081FF" stroke-width="1.5"></path>
                                                        <path d="M11 1.5C15.0588 1.5 18.5 4.92803 18.5 9.0869C18.5 13.312 15.0028 16.277 11.7725 18.2932C11.5371 18.4287 11.2709 18.5 11 18.5C10.7291 18.5 10.4629 18.4287 10.2275 18.2932C7.00325 16.2573 3.5 13.3266 3.5 9.0869C3.5 4.92803 6.9412 1.5 11 1.5Z" stroke="#4081FF"
                                                        stroke-width="1.5"></path>
                                                    </svg> {{@$property->location}}
                                                </p>

                                                <div class="realestate-agency-grid-details">
                                                    <div class="agency-reviews">
                                                        <ul>
                                                            <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                            <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                            <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                            <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                            <li><i class="fa-solid fa-star"></i></li>
                                                        </ul>
                                                        <p>4.6 out of 5 (547)</p>
                                                    </div>
                                                    <h5><strong>99%</strong>Recommendations from users</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 d-flex justify-content-lg-end mt-4 mt-lg-0">
                                        <div class="propPulse-Price-right">
                                            <div class="propPulse-Price"><span class="price">${{number_format($property->price)}}
											</span><span class="domension">${{number_format($property->price/$property->area)}}/sq.ft</span> </div>

                                            <div class="realestate-post-quick-actions-main">
                                                <div class="realestate-post-quick-actions-tour">
                                                    <a href="#sideBarScroll" class="realestate-mail">
                                                        Request a free tour
                                                    </a>
                                                </div>
                                                <div class="realestate-post-quick-actions">
												<a href="#" data-bs-toggle="modal" data-bs-target="#propPulse-login-modal" class="realestate-phone">
                                                        <svg width="20" height="20" viewBox="0 0 25 24" fill="none">
                                                            <path d="M4.27762 11.9424C3.3296 10.2893 2.87185 8.93948 2.59584 7.57121C2.18762 5.54758 3.12181 3.57081 4.66938 2.30947C5.32345 1.77638 6.07323 1.95852 6.46 2.6524L7.33318 4.21891C8.02529 5.46057 8.37134 6.08139 8.3027 6.73959C8.23407 7.39779 7.76737 7.93386 6.83397 9.00601L4.27762 11.9424ZM4.27762 11.9424C6.19651 15.2883 9.20784 18.3013 12.5576 20.2224M12.5576 20.2224C14.2107 21.1704 15.5605 21.6282 16.9288 21.9042C18.9524 22.3124 20.9292 21.3782 22.1905 19.8306C22.7236 19.1766 22.5415 18.4268 21.8476 18.04L20.2811 17.1668C19.0394 16.4747 18.4186 16.1287 17.7604 16.1973C17.1022 16.2659 16.5661 16.7326 15.494 17.666L12.5576 20.2224Z"
                                                            stroke="#959199" stroke-width="1.5" stroke-linejoin="round"></path>
                                                        </svg>Call Seller
                                                    </a>
                                                    <!--<a href="tel:02005200323" class="realestate-phone">
                                                        <svg width="20" height="20" viewBox="0 0 25 24" fill="none">
                                                            <path d="M4.27762 11.9424C3.3296 10.2893 2.87185 8.93948 2.59584 7.57121C2.18762 5.54758 3.12181 3.57081 4.66938 2.30947C5.32345 1.77638 6.07323 1.95852 6.46 2.6524L7.33318 4.21891C8.02529 5.46057 8.37134 6.08139 8.3027 6.73959C8.23407 7.39779 7.76737 7.93386 6.83397 9.00601L4.27762 11.9424ZM4.27762 11.9424C6.19651 15.2883 9.20784 18.3013 12.5576 20.2224M12.5576 20.2224C14.2107 21.1704 15.5605 21.6282 16.9288 21.9042C18.9524 22.3124 20.9292 21.3782 22.1905 19.8306C22.7236 19.1766 22.5415 18.4268 21.8476 18.04L20.2811 17.1668C19.0394 16.4747 18.4186 16.1287 17.7604 16.1973C17.1022 16.2659 16.5661 16.7326 15.494 17.666L12.5576 20.2224Z"
                                                            stroke="#959199" stroke-width="1.5" stroke-linejoin="round"></path>
                                                        </svg>Call Seller
                                                    </a>-->
                                                    <a href="#sideBarScroll" class="realestate-mail">
                                                        <svg width="20" height="20" viewBox="0 0 25 24" fill="none">
                                                            <path d="M2.5 5.5L9.41302 9.41697C11.9616 10.861 13.0384 10.861 15.587 9.41697L22.5 5.5" stroke="#959199" stroke-width="1.5" stroke-linejoin="round"></path>
                                                            <path d="M22.4953 10.0284C22.4299 6.96114 22.3972 5.42749 21.2655 4.29141C20.1337 3.15532 18.5586 3.11574 15.4083 3.03659C13.4668 2.98781 11.5443 2.9878 9.60276 3.03658C6.45252 3.11573 4.8774 3.1553 3.74564 4.29139C2.61389 5.42748 2.58118 6.96113 2.51577 10.0284C2.49474 11.0147 2.49474 11.9951 2.51577 12.9814C2.58119 16.0487 2.61389 17.5823 3.74565 18.7184C4.8774 19.8545 6.45252 19.8941 9.60277 19.9732C10.071 19.985 10.5382 19.9939 11.0047 20"
                                                            stroke="#959199" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M15.8477 20.8557L15.6909 20.1223H15.6909L15.8477 20.8557ZM14.6443 19.6523L15.3777 19.8091L14.6443 19.6523ZM15.5207 17.1117L14.9903 16.5814H14.9903L15.5207 17.1117ZM18.3883 19.9793L18.9186 20.5097L18.3883 19.9793ZM22.2963 14.4773L22.9458 14.1023L22.2963 14.4773ZM21.6961 16.6715L21.1658 16.1412L21.6961 16.6715ZM22.2963 15.9981L22.9458 16.3731L22.2963 15.9981ZM21.0227 13.2037L21.3977 12.5542V12.5542L21.0227 13.2037ZM18.8285 13.8039L19.3588 14.3342L18.8285 13.8039ZM19.5019 13.2037L19.1269 12.5542V12.5542L19.5019 13.2037ZM21.1658 16.1412L17.858 19.449L18.9186 20.5097L22.2265 17.2018L21.1658 16.1412ZM16.051 17.642L19.3588 14.3342L18.2982 13.2735L14.9903 16.5814L16.051 17.642ZM15.6909 20.1223C15.5155 20.1598 15.3753 20.1897 15.2548 20.2121C15.1333 20.2347 15.0536 20.2454 14.9996 20.2488C14.9441 20.2524 14.9479 20.2458 14.9825 20.2547C15.0296 20.2669 15.0936 20.2972 15.1482 20.3518L14.0876 21.4124C14.4113 21.7362 14.8158 21.7636 15.0948 21.7458C15.3603 21.7289 15.6839 21.6577 16.0045 21.5891L15.6909 20.1223ZM13.9109 19.4955C13.8423 19.8161 13.7711 20.1397 13.7542 20.4052C13.7364 20.6842 13.7638 21.0887 14.0876 21.4124L15.1482 20.3518C15.2028 20.4064 15.2331 20.4704 15.2453 20.5175C15.2542 20.5521 15.2476 20.5559 15.2512 20.5004C15.2546 20.4464 15.2653 20.3667 15.2879 20.2452C15.3103 20.1247 15.3402 19.9845 15.3777 19.8091L13.9109 19.4955ZM21.1658 14.3342C21.5333 14.7017 21.6084 14.786 21.6467 14.8523L22.9458 14.1023C22.7839 13.8218 22.5257 13.5728 22.2265 13.2735L21.1658 14.3342ZM22.2265 17.2018C22.5257 16.9026 22.7839 16.6535 22.9458 16.3731L21.6467 15.6231C21.6084 15.6894 21.5333 15.7737 21.1658 16.1412L22.2265 17.2018ZM21.6467 14.8523C21.7844 15.0908 21.7844 15.3846 21.6467 15.6231L22.9458 16.3731C23.3514 15.6705 23.3514 14.8049 22.9458 14.1023L21.6467 14.8523ZM22.2265 13.2735C21.9272 12.9743 21.6782 12.7161 21.3977 12.5542L20.6477 13.8533C20.714 13.8916 20.7983 13.9667 21.1658 14.3342L22.2265 13.2735ZM19.3588 14.3342C19.7263 13.9667 19.8106 13.8916 19.8769 13.8533L19.1269 12.5542C18.8465 12.7161 18.5974 12.9743 18.2982 13.2735L19.3588 14.3342ZM21.3977 12.5542C20.6951 12.1486 19.8295 12.1486 19.1269 12.5542L19.8769 13.8533C20.1154 13.7156 20.4092 13.7156 20.6477 13.8533L21.3977 12.5542ZM17.858 19.449C17.6624 19.6445 17.3952 19.771 17.0155 19.8679C16.8253 19.9165 16.6224 19.954 16.3963 19.9931C16.179 20.0306 15.9303 20.0711 15.6909 20.1223L16.0045 21.5891C16.2063 21.546 16.4131 21.5124 16.6517 21.4712C16.8814 21.4315 17.1346 21.3856 17.3866 21.3213C17.8914 21.1924 18.4533 20.975 18.9186 20.5097L17.858 19.449ZM15.3777 19.8091C15.4289 19.5697 15.4694 19.321 15.5069 19.1037C15.546 18.8776 15.5835 18.6747 15.6321 18.4845C15.729 18.1048 15.8555 17.8376 16.051 17.642L14.9903 16.5814C14.525 17.0467 14.3076 17.6086 14.1787 18.1134C14.1144 18.3654 14.0685 18.6186 14.0288 18.8483C13.9876 19.0869 13.954 19.2937 13.9109 19.4955L15.3777 19.8091Z"
                                                            fill="#959199"></path>
                                                        </svg> Enquire
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
							@php 
							$youtube_link = $property->virtual_tour_link ?? 'https://www.youtube.com/watch?v=8EGKF_QHOuE&ab_channel=ListingProWP';
							$galleryImages = !empty($property->propertyGallery) && count($property->propertyGallery) > 0 ? $property->propertyGallery : null;
							 $firstImage = $galleryImages ? $imageService->getImageUrl($galleryImages[0]->images) : asset('images/p-1.jpg');
							$gallery = $property->propertyGallery ?? [];
							@endphp
                            <div class="containerWrap ">
                                <div class="row propPulse-gallery-style1">
                                    <div class="propPulse-gallery-slider-slide col-md-8">
										
                                        <a href="#">
                                            <!--<i class="fa-regular fa-circle-play propPulse-gallery-slider-slide-play-button"></i>-->
                                            <img src="{{$firstImage}}" alt="Victoria Palms"></a>
                                    </div>
                                    <div class="col-md-4 p-0">
									 @for ($i = 1; $i <= 2; $i++)
										<div class="propPulse-gallery-slider-slide">
											@php
												$imgSrc = isset($galleryImages[$i]) 
													? $imageService->getImageUrl($galleryImages[$i]->images) 
													: asset("public-assets/images/project/pr-" . ($i + 1) . ".jpg");
											@endphp
											<a  data-fancybox="" class="fancybox-slider" href="{{ $imgSrc }}">
												<img src="{{ $imgSrc }}" alt="Gallery Image {{ $i + 1 }}">
											</a>
										</div>
									@endfor
                                        <!--<div class="propPulse-gallery-slider-slide">
                                            <a data-fancybox="" class="fancybox" href="{{asset('public-assets/images/project/pr-2.jpg')}}"><img src="{{asset('public-assets/images/project/pr-2.jpg')}}" alt="Victoria Palms"></a>
                                        </div>
                                        <div class="propPulse-gallery-slider-slide">
                                            <a data-fancybox="" class="fancybox" href="{{asset('public-assets/images/project/pr-3.jpg')}}"><img src="{{asset('public-assets/images/project/pr-3.jpg')}}" alt="Victoria Palms"></a>
                                        </div>-->
                                    </div>
                                    <div class="realestated_counted_images">
									 @php
											$lastImage = isset($galleryImages[3]) 
												? $imageService->getImageUrl($galleryImages[3]->images) 
												: asset('public-assets/images/project/pr-4.jpg');
											$imageCount = $galleryImages ? count($galleryImages) : 4;
										@endphp
                                        <a data-fancybox="" class="fancybox-slider" href="{{$lastImage }}">
                                            <svg width="15" height="14" viewBox="0 0 15 14" fill="none">
                                                <g clip-path="url(#clip0_747_7295)">
                                                    <path d="M5.41406 0C6.22656 0 6.91406 0.6875 6.91406 1.5V6.5C6.91406 7.34375 6.22656 8 5.41406 8H2.41406C1.57031 8 0.914062 7.34375 0.914062 6.5V1.5C0.914062 0.6875 1.57031 0 2.41406 0H5.41406ZM13.4141 6C14.2266 6 14.9141 6.6875 14.9141 7.5V12.5C14.9141 13.3438 14.2266 14 13.4141 14H10.4141C9.57031 14 8.91406 13.3438 8.91406 12.5V7.5C8.91406 6.6875 9.57031 6 10.4141 6H13.4141ZM0.914062 11.5C0.914062 10.6875 1.57031 10 2.41406 10H5.41406C6.22656 10 6.91406 10.6875 6.91406 11.5V12.5C6.91406 13.3438 6.22656 14 5.41406 14H2.41406C1.57031 14 0.914062 13.3438 0.914062 12.5V11.5ZM13.4141 0C14.2266 0 14.9141 0.6875 14.9141 1.5V2.5C14.9141 3.34375 14.2266 4 13.4141 4H10.4141C9.57031 4 8.91406 3.34375 8.91406 2.5V1.5C8.91406 0.6875 9.57031 0 10.4141 0H13.4141Z"
                                                    fill="black"></path>
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_747_7295">
                                                        <rect width="14" height="14" fill="white" transform="translate(0.914062)"></rect>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            View photos ({{ $imageCount }})</a>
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



                    <div class="container">
                        <div class="projectDomensionDetailsWrap">
                            <div class="projectDomensionDetails">
                                <h5>{{@$property->configurations}}</h5>
                                <p>Configurations</p>
                            </div>
                            <div class="projectDomensionDetails">
                                <h5>{{@$property->possession_status}}</h5>
                                <p>Possession Status</p>
                            </div>
                            <div class="projectDomensionDetails">
                                <h5>${{number_format($property->price/$property->area)}}/sq.ft</h5>
                                <p>Avg. Price</p>
                            </div>
                            <div class="projectDomensionDetails">
                                <h5>{{@$property->area}} sq.ft</h5>
                                <p class="fs-13">(Super Builtup Area) Sizes</p>
                            </div>
                        </div>
                    </div>


                    <div class="realestate-single-main-cotent bg-lighr-grey pb-40">
                        <div class="propPulse-single-section  propPulse-section-details propPulse-dragables-single-tabs-wrap">
                            <div class="container">
                                <ul class="propPulse-item-details propPulse-dragables-single-tabs">
                                    <li><a class="active" href="#description">Overview</a></li>
                                    <li> <a class="" href="#around_project">Around This Project</a></li>
                                    <li> <a class="" href="#overview">More About Project</a></li>
                                    <li> <a class="" href="#floor-plans">Floor Plan</a></li>
                                    <li> <a class="" href="#tour_project">Tour This Project</a></li>
                                    <li> <a class="" href="#amenities">Amenities</a></li>
                                    <li> <a class="" href="#brochure">Brochure</a></li>
                                    <li> <a class="" href="#review">Ratings and Reviews</a></li>
                                    <li> <a class="" href="#map">Locality</a></li>
                                    <li> <a class="" href="#faq">FAQ</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="container">

                            <div class="row realestate-main-content-contaner">

                                <div class="col-lg-8 col-md-12 ">

                                    <div class="propPulse-single-cotent proPulse-project-single-wrap position-relative">
                                        <div class="propPulse-single-section  propPulse-section-details" id="description">
                                            <h4 class="mb-10">Description</h4>
                                            <div class="propPulse-single-description-content">
                                                <div class="propPulse-single-description">
                                                    <p>{{$property->description}}</p>
                                                </div>
                                                <!--<button class="propPulse-list-description" data-show="Readmore" data-less="Readless">
                                                    <span>Readmore </span><i class="fa-solid fa-chevron-down"></i>
                                                </button>-->
                                            </div>
                                        </div>
										@if(count($property->locationServices) > 0)
										
                                        <div class="propPulse-single-section  propPulse-section-details" id="around_project">
                                            <div class="T_containerStyle">
                                                <img class="img" decoding="async" src="{{asset('public-assets/images/icons/viewOnMap.svg')}}">
                                                <div class="infoStyle">
                                                    <div class="T_titleStyle">Property Location</div>
                                                    <div class="T_addressStyle">{{$property->location}}</div>
                                                </div>
                                            </div>

							
                                            <div class="around_Project-amentise_wrap">
                                                <div class="block_title">
                                                    <h5>Around This Project</h5>
                                                </div>

                                                <div class="amentise_slider_wrap circleSliderArrow">
												@foreach($property->locationServices as $service)
                                                    <div class="amentise_slide">
                                                        <div class="icon_title"><i class="icon">
														<img src="{{asset('public-assets/images/ho4.svg')}}" /></i>{{$service->type}}</div>
                                                        <div class="contWrap">
                                                            <div class="name">{{$service->name}}</div>
                                                            <div class="distance">
                                                                <h6>{{$service->distance}}</h6>
                                                                <!--<span>(0.5km)</span>-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach 
                                                </div>
                                            </div>

                                           
                                        </div>
										@endif
										@php
										$download_brochure = !empty($property->broucher_pdf) && $property->broucher_pdf !== null
        ? $imageService->getImageUrl($property->broucher_pdf)
        : '#';
											
										@endphp
                                        <div class="propPulse-single-section  propPulse-section-details propPulse-single-section-bordered pb-20 overview" id="overview">
                                            <div class="proPulseSectionHeader">
                                                <div class="title">More About Project</div>
                                                <a href="{{@$download_brochure}}" download ><i class="icon"><img src="{{asset('public-assets/images/icons/download.svg')}}" /></i>Download Brochure</a>
                                            </div>

                                            <div class="pt-3">
                                                <div class="row">
												@if(!empty($property->area))
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
                                                            <img src="{{asset('public-assets/images/icons/diagonal-scroll-point-01-sharp.svg')}}" alt="time">
                                                            <div class="cont">
                                                                <h6>Size</h6>
                                                                <p>{{number_format(@$property->area)}} sqft</p>
                                                            </div>
                                                        </div>
                                                    </div>
													@endif
													@if(!empty($property->project_size))
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
                                                            <img src="{{asset('public-assets/images/icons/size.svg')}}" alt="home">
                                                            <div class="cont">
                                                                <h6>Project Size</h6>
                                                                <p>{{@$property->project_size}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
													@endif
													@if(!empty($property->launch_date))
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
                                                            <img src="{{asset('public-assets/images/icons/time.svg')}}" alt="time">
                                                            <div class="cont">
                                                                <h6>Launch Date</h6>
                                                                <p>@if(!empty($property->launch_date)){{date('d M, Y',strtotime($property->launch_date))}}@endif</p>
                                                            </div>

                                                        </div>
                                                    </div>
													@endif
													@if(!empty($property->price))
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
                                                            <img src="{{asset('public-assets/images/icons/ruler.svg')}}" alt="ruler">
                                                            <div class="cont">
                                                                <h6>Avg. Price</h6>
                                                                <p>${{number_format($property->price/$property->area)}} per sq ft</p>
                                                            </div>
                                                        </div>
                                                    </div>
													@endif
													@if(!empty($property->possession_status))
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
                                                            <img src="{{asset('public-assets/images/area.svg')}}" alt="time">
                                                            <div class="cont">
                                                                <h6>Possession Status</h6>
                                                                <p>{{$property->possession_status}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
													@endif
													@if(!empty($property->configurations))
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
                                                            <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M1.95312 11.25V16.875H7.57812V11.25H1.95312ZM8.70312 10.125V18H0.828125V10.125H8.70312ZM12.0781 1.125V6.75H17.7031V1.125H12.0781ZM18.8281 0V7.875H10.9531V0H18.8281ZM1.95312 1.125V6.75H7.57812V1.125H1.95312ZM8.70312 0V7.875H0.828125V0H8.70312ZM12.0781 11.25V16.875H17.7031V11.25H12.0781ZM18.8281 10.125V18H10.9531V10.125H18.8281Z"
                                                                fill="#000" />
                                                            </svg>

                                                            <div class="cont">
                                                                <h6>Configurations</h6>
                                                                <p>{{$property->configurations}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
													@endif
													@if(!empty($property->year_built))
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
                                                            <img src="{{asset('public-assets/images/icons/built.svg')}}" alt="built">
                                                            <div class="cont">
                                                                <h6>Construction Age</h6>
                                                                <p>Built in {{$property->year_built}}</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    @endif
													

                                                </div>
                                            </div>
                                        </div>



                                         @if($propertyFloorPlans->count() > 0)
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
											@endif

                                        <div class="propPulse-single-section propPulse-section-details floor-plans" id="tour_project">
                                            <div class="proPulseSectionHeader">
                                                <div class="title">Photos & Videos: Tour this project virtually</div>
												@if(!empty($property->virtual_tour_link))
													<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#videoTourModal">
													
													<div class="title"><img src="{{asset('public-assets/images/icons/video_icon.svg')}}" alt="video_icon" style="width:20px"> Video Tour</div>
													</a>
														@endif
                                            </div>

                                            <div class="block_title mt-4">
                                                <h5 class="fw-500 fs-15">Project Tour & Photos</h5>
                                            </div>
											
                                            <div class="mt-2 tourGridImges">
                                                <div class="mt-2 tourGridImges">
												{{-- First 4 Gallery Items --}}
												@for ($i = 0; $i < 4; $i++)
													@php
														$imageUrl = isset($gallery[$i]) && $gallery[$i]->images
															? $imageService->getImageUrl($gallery[$i]->images)
															: asset('public-assets/images/project/pr-' . (($i % 3) + 1) . '.jpg');
													@endphp

													<div class="tourGridSlide">
														<a data-fancybox class="fancybox" href="{{ $imageUrl }}">
															<img src="{{ $imageUrl }}" alt="Property Image {{ $i + 1 }}">
														</a>

														@if ($i === 3)
															<div class="realestated_counted_images">
																<a data-fancybox class="fancybox" href="{{ $imageUrl }}">
																	{{ count($gallery) > 4 ? (count($gallery) - 3) . '+' : '4+' }}
																</a>
															</div>
														@endif
													</div>
												@endfor
											</div>
                                            </div>

                                        </div>


                                        <div class="propPulse-single-section  propPulse-section-details propPulse-single-section-bordered pb-20 overview" id="amenities">
                                            <div class="proPulseSectionHeader">
                                                <div class="title">Project Amenities</div>
                                            </div>

                                            <div class="pt-3">
                                                <div class="row">                                                   
                                                    @if(count($property->propertyAmenity) > 0)
														@foreach($property->propertyAmenity as $amenity)
													 @php $icon = $amenity->amenity->icon ? $imageService->getImageUrl($amenity->amenity->icon) : ''; @endphp
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
														@if(!empty($icon))
                                                            <img src="{{$icon}}" alt="built">
                                                        @endif  
														   <div class="cont">
                                                                <h6>{{$amenity->amenity->name}}</h6>
                                                                <!--<p>2 garage spaces</p>-->
                                                            </div>

                                                        </div>
                                                    </div>
													@endforeach
													@endif
													
                                                </div>
                                            </div>
											 </div>
											 @if(count($property->propertyUtility) > 0)
											<div class="propPulse-single-section  propPulse-section-details propPulse-single-section-bordered pb-20 overview" >
											 
											 <div class="proPulseSectionHeader">
                                                <div class="title">Project Utilities</div>
                                            </div>

                                            <div class="pt-3">
                                                <div class="row">                                                    
                                                   
														@foreach($property->propertyUtility as $utility)
													 @php $icon = $utility->utility->icon ? $imageService->getImageUrl($utility->utility->icon) : ''; @endphp
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
															@if(!empty($icon))
                                                            <img src="{{$icon}}" alt="built">
															@endif 
														   <div class="cont">
                                                                <h6>{{@$utility->utility->name}}</h6>
                                                            </div>

                                                        </div>
                                                    </div>
													@endforeach
													
													
                                                </div>
                                            </div>
											
                                        </div>
										@endif
										 @if(count($property->additionalFeatures) > 0)
										<div class="propPulse-single-section  propPulse-section-details propPulse-single-section-bordered pb-20 overview" >
											
											 <div class="proPulseSectionHeader">
                                                <div class="title">Project Additional Features</div>
                                            </div>

                                            <div class="pt-3">
                                                <div class="row">                                                    
                                                   
														@foreach($property->additionalFeatures as $features)
														@php $icon = $features->feature->icon ? $imageService->getImageUrl($features->feature->icon) : ''; @endphp
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="propPulse-single-section-overvierw">
															@if(!empty($icon))
                                                            <img src="{{$icon}}" alt="built">
															@endif 
														   <div class="cont">
                                                                <h6>{{@$features->feature->name}}</h6>
                                                            </div>

                                                        </div>
                                                    </div>
													@endforeach
													
													
                                                </div>
                                            </div>
											
                                        </div>
										@endif
                                        <div class="propPulse-single-section  propPulse-section-details propPulse-single-section-bordered pb-20 overview" id="brochure">
                                            <div class="proPulseSectionHeader">
                                                <div class="title">Project Brochure</div>
                                            </div>

                                            <div class="pt-3">
                                                <div class="brochure_Wrap circleSliderArrow">
												@if(count($propertyBrochures) > 0)
													@foreach($propertyBrochures as $brochures)
													<div class="brochure_Block">
                                                        <a data-fancybox="" class="brochure_Block_img" href="{{$brochures->image_url}}">
                                                            <img src="{{$brochures->image_url}}" alt="Victoria Palms">
                                                        </a>
                                                    </div>
													@endforeach
												@endif
                                                    <!--
													
                                                    <div class="brochure_Block">
                                                        <a data-fancybox="" class="brochure_Block_img" href="{{asset('public-assets/images/brochure.jpg')}}">
                                                            <img src="{{asset('public-assets/images/brochure.jpg')}}" alt="Victoria Palms">
                                                        </a>
                                                    </div>
                                                    <div class="brochure_Block">
                                                        <a data-fancybox="" class="brochure_Block_img" href="{{asset('public-assets/images/brochure.jpg')}}">
                                                            <img src="{{asset('public-assets/images/brochure.jpg')}}" alt="Victoria Palms">
                                                        </a>
                                                    </div>
                                                    <div class="brochure_Block">
                                                        <a data-fancybox="" class="brochure_Block_img" href="{{asset('public-assets/images/brochure.jpg')}}">
                                                            <img src="{{asset('public-assets/images/brochure.jpg')}}" alt="Victoria Palms">
                                                        </a>
                                                    </div>
                                                    <div class="brochure_Block">
                                                        <a data-fancybox="" class="brochure_Block_img" href="{{asset('public-assets/images/brochure.jpg')}}">
                                                            <img src="{{asset('public-assets/images/brochure.jpg')}}" alt="Victoria Palms">
                                                        </a>
                                                    </div>
													-->
                                                </div>

                                                <div class="text-center mt-4 mb-3">
                                                        <a href="{{@$download_brochure}}" download class="btn btn-outline-primary custom-btn"><svg xmlns="http://www.w3.org/2000/svg" width="59" height="54" viewBox="0 0 59 54">
  <path id="Union_1" data-name="Union 1" d="M10,53A10.014,10.014,0,0,1,0,43V39a2,2,0,1,1,4,0v4a6.007,6.007,0,0,0,6,6H48a6.006,6.006,0,0,0,6-6V39a2,2,0,0,1,4,0v4A10.014,10.014,0,0,1,48,53ZM24.215,39.02l-9.64-9.609A2,2,0,0,1,14,27.821a2.026,2.026,0,0,1,.871-1.48,1.8,1.8,0,0,1,1.031-.309,2.4,2.4,0,0,1,1.672.711L27,36.172V2a1.994,1.994,0,1,1,3.988,0l-.007,34.156,9.429-9.43a2.192,2.192,0,0,1,2.7-.4,1.952,1.952,0,0,1,.871,1.481A2,2,0,0,1,43.4,29.4L33.754,39.02a6.761,6.761,0,0,1-9.539,0ZM28.988,0h0Z" transform="translate(0.5 0.5)" fill="#0092fe" stroke="#0092fe" stroke-width="1"/>
</svg>
 Download Brochure</a>
                                                </div>
                                            </div>
                                        </div>

                                        
<!--
                                        <div class="propPulse-single-section propPulse-section-details floor-plans" id="review">
                                            <div class="proPulseSectionHeader">
                                                <div class="title realestate-single-agency-info">
                                                    <span class="small d-block">Resident reviews for</span>
                                                    <div class="d-flex">Victoria Palms
                                                        <div class="realestate-agency-grid-details mt-0 ms-2">
                                                            <div class="agency-reviews">
                                                                <ul>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                                </ul>
                                                                <p>4.6 / 5</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="block_title mt-4">
                                                <h5 class="fw-500 fs-15">Ratings based on features</h5>
                                            </div>


                                            <div class="rbfWrap">
                                                <div class="rbfBlock">
                                                    <div class="icon"><img src="{{asset('public-assets/images/icons/connectivity.svg')}}" /></div>
                                                    <div class="cont">
                                                        <h6>4.5/5</h6>
                                                        <p>Connectivity</p>
                                                    </div>
                                                </div>
                                                <div class="rbfBlock">
                                                    <div class="icon"><img src="{{asset('public-assets/images/icons/neighbourhood.svg')}}" /></div>
                                                    <div class="cont">
                                                        <h6>4.5/5</h6>
                                                        <p>Neighbourhood</p>
                                                    </div>
                                                </div>
                                                <div class="rbfBlock">
                                                    <div class="icon"><img src="{{asset('public-assets/images/icons/safety.svg')}}" /></div>
                                                    <div class="cont">
                                                        <h6>4.5/5</h6>
                                                        <p>Safety</p>
                                                    </div>
                                                </div>
                                                <div class="rbfBlock">
                                                    <div class="icon"><img src="{{asset('public-assets/images/icons/livability.svg')}}" /></div>
                                                    <div class="cont">
                                                        <h6>4.5/5</h6>
                                                        <p>Livability</p>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="around_Project-amentise_wrap mt-4">
                                                <div class="block_title">
                                                    <h5>All resident reviews <small>(134 reviews)</small></h5>
                                                </div>

                                                <div class="review_slider_wrap">
                                                    <div class="realestate-single-agency-reivews circleSliderArrow">
                                                        <div class="realestate-single-agency-reivews-loop">
                                                            <div class="agency-reviews">
                                                                <ul>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li><i class="fa-solid fa-star"></i></li>
                                                                </ul>
                                                                <p><strong>4.6</strong> out of 5 (547)</p>
                                                            </div>
                                                            <h6>Seller of House in Merewether, NSW</h6>
                                                            <div class="realestate-single-description-content">
                                                                <div class="realestate-single-description">
                                                                    <p>Troy &amp; the team at Altitude are professionals. Helping us secure our new home in Redhead, Troy also achieved a great price on the sale of our ... Troy &amp; the team at Altitude are
                                                                        professionals. Helping us secure our new home in Redhead, Troy also achieved a great price on the sale of our ...
                                                                    </p>
                                                                </div>
                                                                <button class="realestate-list-description" data-show="Read More" data-less="Read Less">
                                                                    <span>Read More</span><i class="fa-solid fa-chevron-down"></i>
                                                                </button>
                                                            </div>
                                                            <div class="review-owner">
                                                                <img src="{{asset('public-assets/images/re-agent-img.png')}}" alt="user">
                                                                <p>Troy Reeves</p>
                                                            </div>
                                                        </div>
                                                        <div class="realestate-single-agency-reivews-loop">
                                                            <div class="agency-reviews">
                                                                <ul>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li><i class="fa-solid fa-star"></i></li>
                                                                </ul>
                                                                <p><strong>4.6</strong> out of 5 (547)</p>
                                                            </div>
                                                            <h6>Seller of House in Merewether, NSW</h6>
                                                            <div class="realestate-single-description-content">
                                                                <div class="realestate-single-description">
                                                                    <p>Troy &amp; the team at Altitude are professionals. Helping us secure our new home in Redhead, Troy also achieved a great price on the sale of our ... Troy &amp; the team at Altitude are
                                                                        professionals. Helping us secure our new home in Redhead, Troy also achieved a great price on the sale of our ...
                                                                    </p>
                                                                </div>
                                                                <button class="realestate-list-description" data-show="Read More" data-less="Read Less">
                                                                    <span>Read More</span><i class="fa-solid fa-chevron-down"></i>
                                                                </button>
                                                            </div>
                                                            <div class="review-owner">
                                                                <img src="{{asset('public-assets/images/re-agent-img.png')}}" alt="user">
                                                                <p>Troy Reeves</p>
                                                            </div>
                                                        </div>
                                                        <div class="realestate-single-agency-reivews-loop">
                                                            <div class="agency-reviews">
                                                                <ul>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li class="filled"><i class="fa-solid fa-star"></i>
                                                                    </li>
                                                                    <li><i class="fa-solid fa-star"></i></li>
                                                                </ul>
                                                                <p><strong>4.6</strong> out of 5 (547)</p>
                                                            </div>
                                                            <h6>Seller of House in Merewether, NSW</h6>
                                                            <div class="realestate-single-description-content">
                                                                <div class="realestate-single-description">
                                                                    <p>Troy &amp; the team at Altitude are professionals. Helping us secure our new home in Redhead, Troy also achieved a great price on the sale of our ... Troy &amp; the team at Altitude are
                                                                        professionals. Helping us secure our new home in Redhead, Troy also achieved a great price on the sale of our ...
                                                                    </p>
                                                                </div>
                                                                <button class="realestate-list-description" data-show="Read More" data-less="Read Less">
                                                                    <span>Read More</span><i class="fa-solid fa-chevron-down"></i>
                                                                </button>
                                                            </div>
                                                            <div class="review-owner">
                                                                <img src="{{asset('public-assets/images/re-agent-img.png')}}" alt="user">
                                                                <p>Troy Reeves</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="text-center mt-4 mb-3">
                                                        <button class="realestate-load-more-lisitngs  realestate-not-filled-btn"><i class="fa-solid fa-plus"></i>Show more</button>
                                                    </div>
                                                </div>
                                            </div>





                                        </div>
-->



										@if(!empty($property->google_map_pin))
                                        <div class="propPulse-single-section  propPulse-section-details  pb-20 map" id="map">
                                            <div class="proPulseSectionHeader">
                                                <div class="title">Map Location</div>
                                            </div>
											
													@php 
													
													 $mapQuery = urlencode($property->google_map_pin); // Safe URL encoding
													$mapUrl = "https://maps.google.com/maps?q={$mapQuery}&t=&z=14&ie=UTF8&iwloc=B&output=embed"; 
													@endphp
                                            <div class="propPulse-map-section mt-4">
                                                <div id="propPulse-map" class="propPulse-map">
                                                    <!--<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.7392484942163!2d-73.85607758459318!3d40.72750407933047!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25d304bbd4e47%3A0x9372f451c314a2b8!2sResurrection%20Ascension%20Roman%20Catholic%20Church!5e0!3m2!1sen!2sus!4v1659465680508!5m2!1sen!2sus"></iframe>-->
                                                    <iframe src="{{$mapUrl}}"></iframe>
                                                </div>
                                                <div class="propPulse-add-commute mt-2">
                                                    <a href="#" class="propPulse-commute-link"><i class="fa-solid fa-car"></i><strong>-- min •</strong> Add a
                                                        commute</a>
                                                </div>
                                            </div>
											
                                        </div>
										@endif
										@if(count($property->faqs)>0)
										
                                        <div class="propPulse-single-section  propPulse-section-details  pb-20 map" id="faq">
                                            <div class="proPulseSectionHeader">
                                                <div class="title">Frequently Asked Questions</div>
                                            </div>

                                            <div class="mt-4">
                                                <ul class="realestate-faqs-list realestate-faqs-accordians-list">
                                                    @foreach($property->faqs as $faq)
													<li class="accordians1">
                                                        <h5>{{$faq->question}}<i class="fa-solid fa-chevron-down"></i></h5>
                                                        <div class="realestate-hide">
                                                            <p>{{$faq->answer}}</p>
                                                        </div>

                                                    </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
										
										@endif

                                    </div>

                                </div>
                                <!-- lEft single Content END -->

                                <!--  Right Side Bar HTML Start -->

                                <div class="col-lg-4 col-md-12 position-relative">
                                    <div id="sideBarScroll" class="propPulse-single-sidebar single-propPulse-sidebar-top propPulse-project-sidebar sticky-top">
                                        <div class="propPulse-highlighted-section-border">

						
                                            <div class="projectName-details realestate-single-agency-info">
                                                <div class="reaestate-section-headings">
                                                    <h2>Contact {{@$property->title}}</h2>
                                                    <p class="address">
                                                    <svg width="22" height="20" viewBox="0 0 22 20" fill="none">
                                                        <path d="M20.1677 5C21.2774 7.54418 21.2774 10.4558 20.1677 13M1.83226 13C0.722581 10.4558 0.722581 7.54418 1.83226 5" stroke="#4081FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M14 9C14 10.6569 12.6569 12 11 12C9.34315 12 8 10.6569 8 9C8 7.34315 9.34315 6 11 6C12.6569 6 14 7.34315 14 9Z" stroke="#4081FF" stroke-width="1.5"></path>
                                                        <path d="M11 1.5C15.0588 1.5 18.5 4.92803 18.5 9.0869C18.5 13.312 15.0028 16.277 11.7725 18.2932C11.5371 18.4287 11.2709 18.5 11 18.5C10.7291 18.5 10.4629 18.4287 10.2275 18.2932C7.00325 16.2573 3.5 13.3266 3.5 9.0869C3.5 4.92803 6.9412 1.5 11 1.5Z" stroke="#4081FF" stroke-width="1.5"></path>
                                                    </svg> {{@$property->location}}
                                                    </p>
                                                    <div class="realestate-agency-grid-details">
                                                        <div class="agency-reviews">
                                                            <ul>
                                                                <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                                <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                                <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                                <li class="filled"><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                            </ul>
                                                            <p>4.6 out of 5 (547)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="single-agency-review-form mt-3">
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
                                                                <input checked="" type="radio" name="contact_preference" id="Call" value="call">
                                                                <label for="Call">Call</label>
                                                            </div>
                                                            <div class="single-agency-review-form-gruop-radio">
                                                                <input checked="" type="radio" name="contact_preference" id="sms" value="sms">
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
                                        </div>

                                    </div>
                                </div>



                                <!-- Right Side Bar Details ENd -->


                            </div>
                            <!-- Row End -->

                        </div>
                    </div>


                </div>
            </div>

        </div>
@include('landing-pages.partials.videoTourModal',['virtual_tour_link'=>$property->virtual_tour_link])
@endsection
@section('after-scripts')
  <script src="{{asset('public-assets/js/jquery-ui.js')}}"></script>
  <script>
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
	</script>
@endsection 
