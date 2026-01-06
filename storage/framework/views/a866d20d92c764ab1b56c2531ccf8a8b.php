
<?php $__env->startSection('content'); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
.propPulse-item {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.real-listings-post-item {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.real-listings-post-thumbnail img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}
.detailsImgWrap .img {
    width: 100%;
    height: 240px;
    overflow: hidden;
    border-radius: 10px;
    position: relative;
}

.detailsImgWrap .img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
}

.detailsImgWrap .price {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(0, 0, 0, 0.7);
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
}

.detailsImgWrap .iconWrap {
    position: absolute;
    top: 10px;
    right: 10px;
}

.filter-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}



.view-toggle .btn {
    border-radius: 8px !important;
    padding: 10px 14px;
    border: 1px solid #ddd;
    background: #fff;
    font-weight: 600;
}
.view-toggle .btn.active {
    background: #0d6efd;
    color: #fff;
    border-color: #0d6efd;
}





#searchMapFrame {
    width: 100%;
    height: 100%;
    min-height: 320px;
    border: 0;
}

.modal .filter-sidebar .accordion-button {
    font-weight: 600;
}

i.favorite-toggle.fas.active {
    color: red !important; 
    transition: color 0.3s ease;
}

i.favorite-toggle.far {
    color: #fff;
}
.paginationWrap {
 display: flex;
 justify-content:center;
 margin-top: 20px;
 } 
.paginationWrap .page-link {
 color: #000; border: 1px solid #dee2e6;
 margin: 0 3px; padding: 6px 12px;
 border-radius: 6px; 
text-decoration: none;
 } 
.paginationWrap .page-link:hover {
 background-color: #f1f1f1; 
} 
.paginationWrap .page-link.active {
 background-color: #000;
 color: #fff;
 border-color: #000;
 pointer-events: none; 
}

.map-price-label {
    background: #000;
    color: #fff;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.price-marker {
    background: #ffffff;
    color: #000;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(0,0,0,0.25);
    border: 1px solid #e5e5e5;
    white-space: nowrap;
    cursor: pointer;
}

.price-marker:hover {
    background: #000;
    color: #fff;
}

</style>

<?php
    $mapLocation = optional($properties->first())->google_map_pin ?? optional($properties->first())->location ?? 'Osaka, Japan';
    $mapEmbedUrl = 'https://maps.google.com/maps?q=' . urlencode($mapLocation) . '&t=&z=13&ie=UTF8&iwloc=B&output=embed';
?>

<form class="search-box" action="<?php echo e(route('filter-property')); ?>" method="GET">

    <div class="container">
        <div class="searchWrap">

            <div class="search-item flex-grow-1">
                <p>City Property Name or Location</p>
                <h5><input type="text" name="location" value="<?php echo e(request('location', 'Osaka, Japan')); ?>"></h5>
            </div>

            <div class="search-item">
                <p>Check In</p>
                <div class="input-wrap">
                    <input type="date" name="checkin" value="<?php echo e(request('checkin')); ?>">
                    <span class="arrow"></span>
                </div>
            </div>

            <div class="search-item">
                <p>Check Out</p>
                <div class="input-wrap">
                    <input type="date" name="checkout" value="<?php echo e(request('checkout')); ?>">
                    <span class="arrow"></span>
                </div>
            </div>

            <div class="search-item">
                <p>Who?</p>
                <div class="input-wrap">
                    <input type="number" id="guestCount" name="guestCount" value="<?php echo e(request('guestCount')); ?>" min="1">
                    <select name="guestType" id="guestType">
                        <option value="Adults" selected>Adults</option>
                        <option value="Children">Children</option>
                    </select>
                    <span class="arrow"></span>
                </div>
            </div>

            <div class="btnWrap">
                <button type="submit"><i class="icon icon-search"></i></button>
            </div>

        </div>
    </div>

    <!-- Details starts here -->
    <div class="pt-30 pb-30 mb-5">
        <div class="container">
            <!-- <div class="filter-toolbar">
                <div class="view-toggle btn-group">
                    <button class="btn active" type="button" id="gridViewBtn">Grid View</button>
                    <button class="btn" type="button" id="mapViewBtn">Map View</button>
                </div>
                
            </div> -->
            <div class="listingSection">
                <div class="listingSecHead">
                   <h5><span id="propertyCount"><?php echo e(number_format($properties->total())); ?> </span>
                        homes in Japan
                    </h5>
                    <div class="fiterToolWrap">
                        <div class="fiterToolM-ButtonWrap">
                            <button type="button" class="filter-toggle-btn" id="mapViewBtn"><i class="icon-map1"></i> View in Map</button>
                            <button type="button" class="filter-toggle-btn d-none " id="gridViewBtn"><i class="icon-grid"></i> View in Grid</button>
                            <button type="button" class="filter-toggle-btn" data-bs-toggle="modal" data-bs-target="#filterModal"><i class="icon-filter"></i> Filter</button>
                        </div>
                        <div class="search-bar">
                            <i class="icon icon-search"></i>
                            <input type="text" class="search-input" id="propertySearch" placeholder="Search by property name" />
                        </div>    
                    </div>
                </div>
            </div>

            <div class="listingSection" id="gridView">
                <!-- <div class="listingSecHead">
                    <h5><?php echo e(number_format($properties->total())); ?> homes in Japan</h5>
                    <div class="fiterToolWrap">
                        <div class="fiterToolM-ButtonWrap">
                            <button type="button" class="filter-toggle-btn" id="mapViewBtn"><i class="icon-map1"></i> View in Map</button>
                            <button type="button" class="filter-toggle-btn" data-bs-toggle="modal" data-bs-target="#filterModal"><i class="icon-filter"></i> Filter</button>
                        </div>
                        <div class="search-bar">
                            <i class="icon icon-search"></i>
                            <input type="text" class="search-input" placeholder="Search by property name" />
                        </div>    
                    </div>
                    
                </div> -->

                <div class="listWrap">
                    <div class="property-list-container">
                        <div class="row grid30">
                            <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="detailsImgWrap">

                                        
                                        <div class="img" style="width:100%; height:240px; overflow:hidden; border-radius:10px; position:relative;">
                                            <?php 
                                                if (!empty($property->propertyGallery) && count($property->propertyGallery) > 0) {
                                                    $coverImage = $property->propertyGallery[0]->images 
                                                        ? $imageService->getImageUrl($property->propertyGallery[0]->images) 
                                                        : asset('images/p-1.jpg');
                                                } else {
                                                    $coverImage = asset('images/p-1.jpg');
                                                }
                                            ?>

                                            
                                            <a href="<?php echo e(route('detail-list', $property->id)); ?>">
                                                <img src="<?php echo e($coverImage); ?>" 
                                                    alt="<?php echo e($property->title ?? 'Property Image'); ?>" 
                                                    style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
                                            </a>

                                            
                                            <div class="price" 
                                                style="position:absolute; bottom:10px; left:10px; background:#000000b5; color:#fff; padding:5px 10px; border-radius:5px;">
                                                <div>¥<?php echo e(number_format($property->weekdayprice ?? $property->weekendprice ?? 0)); ?> / night</div>
                                                <div><?php echo e($property->bedrooms ?? 0); ?> beds</div>
                                            </div>

                                            
                                            <div class="iconWrap" 
                                                style="position:absolute; top:10px; right:10px; cursor:pointer; z-index:10;">
                                                <i class="favorite-toggle <?php echo e($property->isFavorited ? 'fas active' : 'far'); ?> fa-heart" 
                                                    data-id="<?php echo e($property->id); ?>" style="font-size:22px; cursor:pointer;"></i>
                                            </div>
                                        </div>

                                        
                                        <div class="cont mt-2">
                                            <h5>
                                                <a href="<?php echo e(route('detail-list', $property->id)); ?>" 
                                                    style="text-decoration:none; color:#000;">
                                                    <?php echo e($property->title ?? 'Untitled Property'); ?>

                                                </a>
                                            </h5>

                                            <p><?php echo e(Str::limit($property->description ?? 'No description available', 100)); ?></p>

                                            <h6>
                                                <i class="icon icon-star"></i>
                                                <?php echo e(number_format($property->rating ?? 0, 2)); ?> (<?php echo e($property->reviews_count ?? 0); ?>)
                                            </h6>
                                        </div>

                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </div>
                        <div class="paginationWrap">
                            <?php echo e($properties->links('pagination::bootstrap-5')); ?>

                        </div>
                    </div>
                </div>
                <!-- Pagination -->

            </div>

            <div class="listingSection d-none" id="mapView">
                <!-- <div class="listingSecHead">
                    <h5>Map view of <?php echo e(number_format($properties->total())); ?> stays</h5>
                </div> -->
                <div class="map-view-wrapper">
                    <div class="MavViewSide">
                        <div class="listWrap map-property-list">
                        
                            <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <div class="detailsImgWrap">
                                        <div class="img">
                                            <?php 
                                                if (!empty($property->propertyGallery) && count($property->propertyGallery) > 0) {
                                                    $coverImage = $property->propertyGallery[0]->images 
                                                        ? $imageService->getImageUrl($property->propertyGallery[0]->images) 
                                                        : asset('images/p-1.jpg');
                                                } else {
                                                    $coverImage = asset('images/p-1.jpg');
                                                }
                                            ?>
                                            <a href="<?php echo e(route('detail-list', $property->id)); ?>"><img src="<?php echo e($coverImage); ?>"  alt="<?php echo e($property->title ?? 'Property Image'); ?>">
                                            </a>
                                            
                                        </div>
                                        <div class="cont ">
                                            <h5>
                                                <a href="<?php echo e(route('detail-list', $property->id)); ?>" 
                                                    style="text-decoration:none; color:#000;">
                                                    <?php echo e($property->title ?? 'Untitled Property'); ?>

                                                </a>
                                            </h5>

                                            <div class="proPrice">¥<?php echo e(number_format($property->weekdayprice ?? $property->weekendprice ?? 0)); ?> / night</div>

                                            <!-- <p><?php echo e(Str::limit($property->description ?? 'No description available', 100)); ?></p> -->

                                            <h6>
                                                <i class="icon icon-star"></i>
                                                <?php echo e(number_format($property->rating ?? 0, 2)); ?> (<?php echo e($property->reviews_count ?? 0); ?>)
                                            </h6>
                                        </div>
                                    </div>
                                
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        </div>
                    </div>
                    <div class="MavViewFrameRight">
                        <div class="map-frame">
                            <!-- <iframe id="searchMapFrame" src="<?php echo e($mapEmbedUrl); ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                            <div class="MavViewFrameRight">
                                <div class="map-frame">
                                    <div id="propertyMap" style="width:100%; height:600px;"></div>
                                </div>
                            </div>
                            
                             <!-- <div class="mapPriceCordinatesWrap">
                                <div class="mapPriceCordinate">¥11,200</div>
                                <div class="mapPriceCordinate" style="right:20%; bottom: 20%;">¥6,300</div>
                                <div class="mapPriceCordinate" style="right:26%; bottom: 10%;">¥8,500</div>
                            </div>  -->
                        </div>
                    </div>
                    
                </div>
                <script>
                    window.initialMapData = <?php echo json_encode($mapData, 15, 512) ?>;
                </script>
            </div>
        </div>
    </div>
</form>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable filterModalWrap">
        <div class="modal-content">
            <div class="modal-header">
                <div class="icon-title">
                    <div class="icon"><i class="icon-filter-img"></i></div>
                    <div class="cont">
                        <h5>Filters</h5>
                        <p>Lorem Ipsum is dummy text</p>    
                    </div>
                    

                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="font-size16 font500 mb-2">Apply Filter</div>
                <div class="modalFiltersWrap">
                    <div class="modalFiltersSide" role="tablist">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#Booking-Options" type="button" role="tab"  aria-selected="true">Booking Options</button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#Cancellation-Options" type="button" role="tab" aria-selected="false">Cancellation Options</button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#Types-place" type="button" role="tab" aria-selected="false">Types of place</button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#Price-Range" type="button" role="tab" aria-selected="false">Price Range</button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#Rooms-Beds" type="button" role="tab" aria-selected="false">Rooms & Beds</button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#Amenities" type="button" role="tab" aria-selected="false">Amenities</button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#Property-Type" type="button" role="tab" aria-selected="false">Property Type</button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#Accessibility-Features" type="button" role="tab" aria-selected="false">Accessibility Features</button>
                    </div>
                    <div class="modalFiltersContWrap">
                        <div class="tab-content" >
                            <div class="tab-pane fade show active" id="Booking-Options" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Booking Options</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>
                                <div class="filterSecBody">
                                    <div class="customCheckbox-inline">
                                           <?php $__currentLoopData = $bookingOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="customCheckbox">
                                                <input type="checkbox" name="request_type[]" value="<?php echo e($option); ?>"
                                                    id="booking_<?php echo e(Str::slug($option)); ?>" >
                                                <label for="booking_<?php echo e(Str::slug($option)); ?>">
                                                    <?php echo e(ucfirst($option)); ?> Booking
                                                </label>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>      
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Cancellation-Options" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Cancellation Option</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>
                                <div class="filterSecBody">
                                    <div class="customCheckbox-inline">
                                     <?php $__currentLoopData = $cancelPolicies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($policy)): ?>
                                            <div class="customCheckbox">
                                                <input
                                                    type="checkbox"
                                                    name="cancel_policy[]"
                                                    value="<?php echo e($policy); ?>"
                                                    id="cancel_<?php echo e($policy); ?>"
                                                >
                                                <label for="cancel_<?php echo e($policy); ?>">
                                                    <?php echo e(ucfirst($policy)); ?>

                                                </label>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                           <div class="tab-pane fade" id="Types-place" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Type of Place</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>
                                <div class="filterSecBody">
                                    <div class="customCheckbox-inline">
                                       <?php $__currentLoopData = $listingTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="customCheckbox">
                                                    <input
                                                        type="checkbox"
                                                        name="amenities[]"
                                                        value="<?php echo e($type->id); ?>"
                                                        id="property_place<?php echo e($type->id); ?>"
                                                    >
                                                    <label for="property_place<?php echo e($type->id); ?>">
                                                        <?php echo e($type->name); ?>

                                                    </label>
                                                </div>
                                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Price-Range" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Price Range</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>
                                <div class="filterSecBody">
                                    <div class="price-range">
                                        <div class="priceRangeWrap">
                                        <div class="histogram" id="histogram"></div>
                                        <div class="slider-container">
                                           <input type="range" min="<?php echo e($minPrice); ?>"  max="<?php echo e($maxPrice); ?>"  value="<?php echo e($minPrice); ?>" id="minRange"  step="100" >
                                           <input type="range" min="<?php echo e($minPrice); ?>" max="<?php echo e($maxPrice); ?>" value="<?php echo e($maxPrice); ?>" id="maxRange" step="100"
>
                                        </div>
                                        </div>

                                        <div class="labels">
                                        <div>
                                            <p>Minimum</p>
                                            <div class="d-flex">
                                                <h5>¥</h5>
                                                <h5 id="minLabel"><?php echo e(number_format($minPrice)); ?></h5>
                                            </div>
                                        </div>
                                        <div>
                                            <p>Maximum</p>
                                            <div class="d-flex">
                                                <h5>¥</h5>
                                                <h5 id="maxLabel"><?php echo e(number_format($maxPrice)); ?></h5>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                  
                            <div class="tab-pane fade" id="Rooms-Beds" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Rooms & Beds</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>
                                <div class="filterSecBody">
                                     <div class="counter-box">
                                        <span class="label">Bedrooms</span>
                                        <div class="counter" data-max="10" data-target="bedrooms">
                                            <button class="counter-btn" data-type="minus">−</button>
                                            <span class="counter-value">Any</span>
                                            <button class="counter-btn" data-type="plus">+</button>
                                        </div>
                                        <input type="hidden" name="bedrooms" value="">
                                    </div>

                                    <div class="counter-box">
                                        <span class="label">Beds</span>
                                        <div class="counter" data-max="10" data-target="beds">
                                            <button class="counter-btn" data-type="minus">−</button>
                                            <span class="counter-value">Any</span>
                                            <button class="counter-btn" data-type="plus">+</button>
                                        </div>
                                        <input type="hidden" name="beds" value="">
                                    </div>

                                    <div class="counter-box">
                                        <span class="label">Bathrooms</span>
                                        <div class="counter" data-max="10" data-target="bathrooms">
                                            <button class="counter-btn" data-type="minus">−</button>
                                            <span class="counter-value">Any</span>
                                            <button class="counter-btn" data-type="plus">+</button>
                                        </div>
                                        <input type="hidden" name="bathrooms" value="">
                                    </div>               
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Amenities" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Amenities</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>
                                <div class="filterSecBody">
                                    <div class="customCheckbox-inline">
                                        <?php $__currentLoopData = $amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="customCheckbox">
                                            <input type="checkbox" value="<?php echo e($amenity->id); ?>" name="amenities_<?php echo e($amenity->id); ?>" id="amenities_<?php echo e($amenity->id); ?>">
                                            <label for="amenity_<?php echo e($amenity->id); ?>"><?php echo e($amenity->name); ?></label>
                                        </div>
                                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>         
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Property-Type" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Property Type</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>
                                <div class="filterSecBody">
                                    <div class="customCheckbox-inline">
                                        <?php $__currentLoopData = $propertyType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="customCheckbox">
                                                    <input
                                                        type="checkbox"
                                                        name="property_type[]"
                                                        value="<?php echo e($type->id); ?>"
                                                        id="property_type_<?php echo e($type->id); ?>"
                                                    >
                                                    <label for="property_type_<?php echo e($type->id); ?>">
                                                        <?php echo e($type->name); ?>

                                                    </label>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Accessibility-Features" role="tabpanel">
                                <div class="filterSecTitle">
                                    <h5>Accessibility Features</h5>
                                    <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
                                </div>

                                <div class="filterSecBody">
                                    <div class="accessibilityCheckListWrap">

                                        <div class="accessibilityCheckList">
                                            <h6>Self check-in</h6>
                                            <div class="accessibilityCheckBlock">
                                                <div class="customCheckbox">
                                                    <input type="radio"
                                                        name="self_check_in"
                                                        value="1"
                                                        <?php echo e(request('self_check_in') === '1' ? 'checked' : ''); ?>>
                                                    <label>Yes</label>
                                                </div>
                                                <div class="customCheckbox">
                                                    <input type="radio"
                                                        name="self_check_in"
                                                        value="0"
                                                        <?php echo e(request('self_check_in') === '0' ? 'checked' : ''); ?>>
                                                    <label>No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accessibilityCheckList">
                                            <h6>Allow Pets</h6>
                                            <div class="accessibilityCheckBlock">
                                                <div class="customCheckbox">
                                                    <input type="radio"
                                                        name="allow_pets"
                                                        value="1"
                                                        <?php echo e(request('allow_pets') === '1' ? 'checked' : ''); ?>>
                                                    <label>Yes</label>
                                                </div>
                                                <div class="customCheckbox">
                                                    <input type="radio"
                                                        name="allow_pets"
                                                        value="0"
                                                        <?php echo e(request('allow_pets') === '0' ? 'checked' : ''); ?>>
                                                    <label>No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accessibilityCheckList">
                                            <h6>Swimming Pool</h6>
                                            <div class="accessibilityCheckBlock">
                                                <div class="customCheckbox">
                                                    <input type="radio"
                                                        name="swimming_pool"
                                                        value="1"
                                                        <?php echo e(request('swimming_pool') === '1' ? 'checked' : ''); ?>>
                                                    <label>Yes</label>
                                                </div>
                                                <div class="customCheckbox">
                                                    <input type="radio"
                                                        name="swimming_pool"
                                                        value="0"
                                                        <?php echo e(request('swimming_pool') === '0' ? 'checked' : ''); ?>>
                                                    <label>No</label>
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
            <div class="modal-footer justify-content-center">
                <div class="btnWrap">
                    <button type="button" class="btn btn-outline-dark p-2 mnW-134" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-dark p-2 mnW-134" id="applyFiltersBtn">Apply Filters</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>       
<?php $__env->startSection('after-scripts'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


<script>
     // map initialization + updateMapMarkers() + applyFiltersmodel()
$(document).ready(function () {

    const histogram = document.getElementById('histogram');
    histogram.innerHTML = '';

    const minRange = document.getElementById('minRange');
    const maxRange = document.getElementById('maxRange');
    const minLabel = document.getElementById('minLabel');
    const maxLabel = document.getElementById('maxLabel');
    const minValue = parseInt(minRange.min);
    const maxValue = parseInt(maxRange.max);

    const numBars = 60;
    const step = (maxValue - minValue) / numBars;
    const bars = [];

    for (let i = 0; i < numBars; i++) {
        const bar = document.createElement('div');
        bar.className = 'bar';
        bar.dataset.value = Math.round(minValue + i * step);
        bar.style.height = (Math.random() * 40 + 10) + 'px';
        histogram.appendChild(bar);
        bars.push(bar);
    }

    function updateDisplay() {
        let minVal = parseInt(minRange.value);
        let maxVal = parseInt(maxRange.value);

        if (minVal > maxVal) {
            [minVal, maxVal] = [maxVal, minVal];
        }

        minLabel.textContent = minVal.toLocaleString();
        maxLabel.textContent = maxVal.toLocaleString();

        bars.forEach(bar => {
            const val = parseInt(bar.dataset.value);
            bar.classList.toggle('grey', val < minVal || val > maxVal);
        });
    }

    minRange.addEventListener('input', updateDisplay);
    maxRange.addEventListener('input', updateDisplay);

    updateDisplay();
});


   

    // $(document).on('click', '.counter-btn', function(e) {
    //     e.preventDefault();
    //     let counter = $(this).closest('.counter');
    //     let valueElem = counter.find('.counter-value');
    //     let max = parseInt(counter.data('max')) || 10;
    //     let current = valueElem.text() === 'Any' ? 0 : parseInt(valueElem.text()) || 0;

    //     if ($(this).data('type') === 'plus' && current < max) {
    //         current++;
    //     } else if ($(this).data('type') === 'minus' && current > 0) {
    //         current--;
    //     }

    //     valueElem.text(current === 0 ? 'Any' : current);
    //     applyFilters(); 
    // });

    // $('.amenity-btn').on('click', function() {
    //     $(this).toggleClass('active'); 
    //     applyFilters(); 
    // });

    // $('.propertytype-btn').on('click', function() {
    //     $(this).toggleClass('active');
    //     applyFilters();
    // });

    // $('.additional-feature-btn').on('click', function() {
    //     $(this).toggleClass('active');
    //     applyFilters();
    // });

    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let pageUrl = $(this).attr('href');
        let page = pageUrl.split('page=')[1];
        applyFilters(page); 
    });

    $('#gridViewBtn').on('click', function() {
        $('#mapView').toggleClass('d-none');
        $('#gridView').toggleClass('d-none');
        $('#mapViewBtn').toggleClass('d-none');
        $('#gridViewBtn').toggleClass('d-none');
        // $(this).addClass('active');
    });

    $('#mapViewBtn').on('click', function() {
        $('#gridView').toggleClass('d-none');
        $('#mapView').toggleClass('d-none');
        $('#mapViewBtn').toggleClass('d-none');
        $('#gridViewBtn').toggleClass('d-none');
        // $(this).toggleClass('active');
    });



    function applyFilters(page = 1) {
        let amenities = [];
        $('.amenity-btn.active').each(function() {
            amenities.push($(this).data('id'));
        });
        let propertyTypes = [];
        $('.propertytype-btn.active').each(function() {
            propertyTypes.push($(this).data('id'));
        });

        let additionalfeature = [];
        $('.additional-feature-btn.active').each(function() {
            additionalfeature.push($(this).data('id'));
        });

        let bedrooms = $('.counter-box:contains("Bedrooms") .counter-value').text();
        let beds = $('.counter-box:contains("Beds") .counter-value').text();
        let bathrooms = $('.counter-box:contains("Bathrooms") .counter-value').text();
        bedrooms = bedrooms === 'Any' ? null : parseInt(bedrooms);
        beds = beds === 'Any' ? null : parseInt(beds);
        bathrooms = bathrooms === 'Any' ? null : parseInt(bathrooms);

        let formData = {
            amenities: amenities,
            propertyType: propertyTypes,
            additionalfeature: additionalfeature,
            bedrooms: bedrooms,
            beds: beds,
            bathrooms: bathrooms,
            page: page
        };

        $.ajax({
            url: "<?php echo e(route('filter-property')); ?>",
            method: "GET",
            data: formData,
            success: function(response) {
                let htmlContent = response.html !== undefined ? response.html : response;
                let mapLocation = response.mapLocation !== undefined ? response.mapLocation : null;
                $('.paginationWrap').remove();
                $('.property-list-container .row.grid30').html(htmlContent);
                $('.map-property-list .row.grid30').html(htmlContent);
                if (mapLocation) {
                    const mapUrl = `https://maps.google.com/maps?q=${encodeURIComponent(mapLocation)}&t=&z=13&ie=UTF8&iwloc=B&output=embed`;
                    $('#searchMapFrame').attr('src', mapUrl);
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }



$(document).on('click', '.favorite-toggle', function(e) {
    e.preventDefault();
    e.stopPropagation();

    let icon = $(this);
    let propertyId = icon.data('id');

    $.ajax({
        url: '/toggle-favorite',
        type: 'POST',
        data: {  
            property_id: propertyId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if(response.status === 'added'){
                icon.removeClass('far').addClass('fas active');
            } else {
                icon.removeClass('fas active').addClass('far');
            }
        },
        error: function(xhr) {
            console.error('Error:', xhr);
        }
    });
});

$(document).ready(function () {

    $('#applyFiltersBtn').on('click', function () {
        applyFiltersmodel(1);

        if (window.bootstrap) {
            const modalEl = document.getElementById('filterModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal && modal.hide();
        }
    });

    let searchTimer = null;
    $('#propertySearch').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            applyFiltersmodel(1);
        }, 400);
    });


    $('#filterModal').on('show.bs.modal', function () {
        $('#propertySearch').val('');
    });

});


let priceChanged = false;

$('#minRange, #maxRange').on('input change', function () {
    priceChanged = true;
});

function applyFiltersmodel(page = 1) {
    let requestType = [];
   
    let search = $('#propertySearch').val().trim();    
    
    $('input[name="request_type[]"]:checked').each(function () {
        requestType.push($(this).val());
    });


    let cancelPolicy = [];
    $('input[name="cancel_policy[]"]:checked').each(function () {
        cancelPolicy.push($(this).val());
    });


    let propertyType = [];
    $('input[name="property_type[]"]:checked').each(function () {
        propertyType.push($(this).val());
    });
    
    let propertyPlace = [];
    $('input[name="property_place[]"]:checked').each(function () {
        propertyPlace.push($(this).val());
    });


    let amenities = [];
    $('[id^="amenities_"]:checked').each(function () {
        amenities.push($(this).val());
    });


    let bedrooms = $('.counter[data-target="bedrooms"] .counter-value').text().trim();
    let beds = $('.counter[data-target="beds"] .counter-value').text().trim();
    let bathrooms = $('.counter[data-target="bathrooms"] .counter-value').text().trim();

    bedrooms = bedrooms && bedrooms !== 'Any' && !isNaN(bedrooms) ? Number(bedrooms) : null;
    beds = beds && beds !== 'Any' && !isNaN(beds) ? Number(beds) : null;
    bathrooms = bathrooms && bathrooms !== 'Any' && !isNaN(bathrooms) ? Number(bathrooms) : null;
    let selfCheckIn   = $('input[name="self_check_in"]:checked').val() ?? null;
    let allowPets    = $('input[name="allow_pets"]:checked').val() ?? null;
    let swimmingPool = $('input[name="swimming_pool"]:checked').val() ?? null;

    let formData = {
        request_type: requestType,
        cancel_policy: cancelPolicy,
        property_place: propertyPlace,
        property_type: propertyType,
        amenities: amenities,
        bedrooms: bedrooms,
        beds: beds,
        bathrooms: bathrooms,
        self_check_in: selfCheckIn,
        allow_pets: allowPets,
        search: search,
        swimming_pool: swimmingPool,
        page: page
    };

    if (priceChanged) {
        formData.min_price = parseInt($('#minRange').val());
        formData.max_price = parseInt($('#maxRange').val());
    }
     $.ajax({
            url: "<?php echo e(route('filter-model-property')); ?>",
            method: "GET",
            data: formData,
            success: function (response) {
            console.log('PAGINATION OBJECT:', response.mapData);
            //console.log('Filter data come today:', response);
    
            let html = '';
            let mapHtml = '';

            if (!response.data || response.data.length === 0) {
                html = `<div class="col-12 text-center"><p>No properties found</p></div>`;
                $('.property-list-container .row.grid30').html(html);
                $('.map-property-list').html('');
                $('.paginationWrap').html(''); 
                $('#propertyCount').text(0);
                return;
            }
             $('#propertyCount').text(
                Number(response.pagination.total).toLocaleString()
            );
             updateMapMarkers(response.mapData);
                setTimeout(() => {
                 map.invalidateSize();
            }, 300);
            $.each(response.data, function (index, property) {

                let image = property.image_url || '<?php echo e(asset("images/p-1.jpg")); ?>';
                let detailUrl = `/detail-list/${property.id}`;

                html += `
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="detailsImgWrap">
                        <div class="img"
                            style="width:100%; height:240px; overflow:hidden; border-radius:10px; position:relative;">

                            <a href="${detailUrl}">
                                <img src="${image}"
                                    alt="${property.title ?? ''}"
                                    style="width:100%; height:100%; object-fit:cover; border-radius:10px;"
                                    onerror="this.src='<?php echo e(asset("images/p-1.jpg")); ?>'">
                            </a>

                            <div class="price"
                                style="position:absolute; bottom:10px; left:10px;
                                        background:#000000b5; color:#fff;
                                        padding:5px 10px; border-radius:5px;">
                                <div>¥${Number(property.weekdayprice ?? property.weekendprice ?? 0).toLocaleString()} / night</div>
                                <div>${property.bedrooms ?? 0} beds</div>
                            </div>

                            <div class="iconWrap"
                                style="position:absolute; top:10px; right:10px; cursor:pointer; z-index:10;">
                                <i class="far fa-heart" style="font-size:22px;"></i>
                            </div>
                        </div>

                        <div class="cont mt-2">
                            <h5>
                                <a href="${detailUrl}" style="text-decoration:none; color:#000;">
                                    ${property.title ?? 'Untitled Property'}
                                </a>
                            </h5>

                            <p>${property.description ? property.description.substring(0, 100) : ''}</p>

                            <h6>
                                <i class="icon icon-star"></i>
                                ${(property.rating ?? 0).toFixed(2)} (${property.reviews_count ?? 0})
                            </h6>
                        </div>
                    </div>
                </div>`;

                mapHtml += `
                <div class="detailsImgWrap">
                    <div class="img">
                        <a href="${detailUrl}">
                            <img src="${image}"
                                alt="${property.title ?? ''}"
                                style="width:100%; height:160px; object-fit:cover; border-radius:8px;">
                        </a>
                    </div>

                    <div class="cont mt-2">
                        <h6>
                            <a href="${detailUrl}" style="color:#000; text-decoration:none;">
                                ${property.title ?? 'Untitled Property'}
                            </a>
                        </h6>

                        <div class="proPrice">
                            ¥${Number(property.weekdayprice ?? property.weekendprice ?? 0).toLocaleString()} / night
                        </div>

                        <small>${property.bedrooms ?? 0} beds</small>
                    </div>
                </div>
            `;


            });

        $('.property-list-container .row.grid30').html(html);
        $('.map-property-list').html(mapHtml);
        if (response.pagination && response.pagination.last_page > 1) {
            const currentPage = parseInt(response.pagination.current_page);
            const lastPage = parseInt(response.pagination.last_page);

            let paginationHtml = '';
            if (currentPage > 1) {
                paginationHtml += `<a href="#" class="page-link" data-page="${currentPage - 1}">Prev</a>`;
            }
        for (let i = 1; i <= lastPage; i++) {
                paginationHtml += `<a href="#" class="page-link ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</a>`;
            }
            if (currentPage < lastPage) {
                paginationHtml += `<a href="#" class="page-link" data-page="${currentPage + 1}">Next</a>`;
            }
            $('.paginationWrap').html(paginationHtml);
            $('.paginationWrap .page-link').off('click').on('click', function(e) {
                e.preventDefault();
                const page = $(this).data('page');
                if (page) {
                    applyFiltersmodel(page);
                }
            });
        } else {
            $('.paginationWrap').html(''); 
        }
},
});
}

let map;
let markers = [];

document.addEventListener('DOMContentLoaded', function () {

    map = L.map('propertyMap').setView([30.7046, 76.7179], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    if (window.initialMapData && window.initialMapData.length) {
        updateMapMarkers(window.initialMapData);
    }
});


function updateMapMarkers(properties) {

    markers.forEach(m => map.removeLayer(m));
    markers = [];

    if (!properties || !properties.length) return;

    const bounds = [];

    properties.forEach(p => {

        const lat = parseFloat(p.lat);
        const lng = parseFloat(p.lng);

     
        if (!lat || !lng || lat === 0 || lng === 0 || isNaN(lat) || isNaN(lng)) {
            return;
        }

        const price = Number(p.weekday_price || 0).toLocaleString();

        const marker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'price-marker',
                html: `¥${price}`,
                iconAnchor: [30, 15]
            })
        }).addTo(map);

        marker.on('click', () => {
            window.location.href = `/detail-list/${p.id}`;
        });

        markers.push(marker);
        bounds.push([lat, lng]);
    });

    if (bounds.length) {
        map.fitBounds(bounds, { padding: [40, 40] });
    }
}



let searchTimer = null;

$('#propertySearch').on('keyup', function () {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(function () {
        applyFiltersmodel(1); // always start from page 1
    }, 400); // debounce
});

$(document).ready(function () {
    $('.counter').each(function () {
        let counter = $(this);
        let target = counter.data('target');
        let input = $('input[name="' + target + '"]');

        counter.find('.counter-btn').on('click', function () {
            let type = $(this).data('type');
            let valueSpan = counter.find('.counter-value');
            let current = valueSpan.text() === 'Any' ? 0 : parseInt(valueSpan.text());
            if (type === 'plus') current++;
            if (type === 'minus' && current > 0) current--;

            if (current === 0) {
                valueSpan.text('Any');
                input.val('');
            } else {
                valueSpan.text(current);
                input.val(current);
            }
        });
    });

});
</script>

<?php $__env->stopSection(); ?> 
<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/landing-pages/listing-list.blade.php ENDPATH**/ ?>