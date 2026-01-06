<?php $__env->startSection('content'); ?>

<link
  href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css"
  rel="stylesheet"
/>

<!-- custom scrollbar stylesheet -->
    <link rel="stylesheet" href="<?php echo e(asset('public-assets/css/jquery.mCustomScrollbar.css')); ?>" />

<style>
    .roomGallery .img img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }
    .highlight-list {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}
.highlight-list i {
    font-weight: 400 !important;  
        color: #555;                
        font-size: 20px;              
        line-height: 1;
}
.highlight-list span {
     font-weight: 600;             
        color: #333;                  
        font-size: 16px;
}
 .highlightSecTitle h5 {
        font-weight: 600;
        margin-bottom: 10px;
    }

.offer-item-wrap .offer-icon,
.offerItem .offer-icon,
.offerItem .iconWrap i {
  font-size: 20px;       
  line-height: 1;
  color: #333;          
  font-weight: 400 !important; 
  display: inline-block;
  vertical-align: middle;
}

.offerItem .offer-title {
  font-size: 15px;
  font-weight: 400;      
  color: #222;
  margin-left: 6px;
}


.offerItem .iconWrap {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 6px;
  background: #f6f6f6;
}
i.favorite-toggle.fas.active {
    color: red !important; 
    transition: color 0.3s ease;
}

i.favorite-toggle.far {
    color: #ccc;
}

.highlight-card {
    background: #fff;
    border: 1px solid #e5e5e5;
    padding: 12px 16px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    width: 220px; 
    box-shadow: 0 2px 6px rgba(0,0,0,0.07);
    transition: 0.2s ease;
}

.highlight-card:hover {
    transform: translateY(-2px);
}

.highlight-card i {
    font-size: 20px;
    color: #333;
    width: 24px;
    text-align: center;
}

.highlight-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    margin-top: 20px;
}
.highlightSec .row {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-start !important;
    gap: 20px; /* optional spacing */
}

.highlightSec .col {
    flex: 0 0 auto;
    width: auto; /* fit content only */
    text-align: left;
}
.walk-score-card {
    background: #f8f9fa;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    padding: 18px;
    margin-top: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.04);
}
.walk-score-header {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.walk-score-value {
    font-size: 32px;
    font-weight: 700;
    margin: 0;
}
.walk-score-pill {
    display: inline-block;
    background: #e9f7ef;
    color: #198754;
    padding: 6px 12px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 13px;
}
.walk-score-summary {
    display: grid;
    gap: 6px;
    font-size: 13px;
    color: #6c757d;
    text-align: right;
}
.walk-score-list {
    margin-top: 14px;
    display: grid;
    gap: 12px;
}
.walk-score-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px dashed #e5e5e5;
    background: #fff;
}
.walk-score-item .pill {
    background: #edf2ff;
    color: #4c6ef5;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}
.walk-score-footer {
    margin-top: 8px;
    font-size: 13px;
    color: #495057;
}

</style>
<?php
    $mapLocation = $property->google_map_pin ?? $property->location ?? 'Osaka, Japan';
    $mapEmbedUrl = 'https://maps.google.com/maps?q=' . urlencode($mapLocation) . '&t=&z=14&ie=UTF8&iwloc=B&output=embed';
    $locationServices = $property->locationServices ?? collect();
    $distanceToNumber = function ($distance) {
        if (empty($distance)) {
            return null;
        }
        if (preg_match('/([\d\.]+)/', $distance, $matches)) {
            return (float) $matches[1];
        }
        return null;
    };
    $distanceValues = $locationServices->map(fn($service) => $distanceToNumber($service->distance))->filter();
    $averageDistance = $distanceValues->count() ? round($distanceValues->avg(), 1) : null;
    $walkScoreData = $walkScoreData ?? ['status' => 'unavailable'];
    $walkScoreStatus = $walkScoreData['status'] ?? 'unavailable';
    $walkScore = $walkScoreData['score'] ?? null;
    $walkScoreLabel = $walkScoreData['description'] ?? 'Walkability insights unavailable';
    $fallbackWalkScore = $distanceValues->count() ? max(0, min(100, 100 - ($averageDistance * 10))) : null;
    $walkScoreNotice = match ($walkScoreStatus) {
        'missing_key' => 'Add your Walk Score API key to display live walkability data.',
        'missing_location' => 'Add latitude and longitude to show the official Walk Score.',
        'invalid_key' => 'Walk Score key is invalid. Update the API key in your environment file.',
        'rate_limited' => 'Walk Score temporarily unavailable due to rate limiting.',
        'forbidden' => 'Walk Score request was blocked for this referrer.',
        'not_found' => 'Walk Score is not available for this address yet.',
        default => null,
    };
    $closestService = $locationServices->sortBy(function ($service) use ($distanceToNumber) {
        return $distanceToNumber($service->distance) ?? 100000;
    })->first();
?>
        <div class="detailsRoomWrap pb-30">
            <div class="container">

                <div class="propertyDetailsWrap">
                    <div class="propertySecTitle">
                        <div class="BreadcrumbsWrap">
                            <nav class="breadcrumb">
                                <a href="/">Home</a>
                                <!-- <span class="divider">|</span> -->
                                <a href="/search">Osaka, Japan</a>
                                <!-- <span class="divider">|</span> -->
                                <span class="active">Property Details</span>
                            </nav>
                        </div>
                        <div class="likeSec">
                            <div class="btnWrap">
                                <button class="btn"><span class="icon icon-share"></span>Share</button>
                                <button class="btn favorite-toggle" data-id="<?php echo e($property->id); ?>">
                                    <i class="fa-heart favorite-toggle <?php echo e($isFavorited ? 'fas active' : 'far'); ?>" data-id="<?php echo e($property->id); ?>"></i> Save
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="propertySec">
                        <div class="row grid30">
                           <div class="col-lg-8">
                                <div class="row grid16 roomGallery">
                                    <?php if(!empty($property->propertyGallery) && count($property->propertyGallery) > 0): ?>
                                        <?php
                                            $mainImage = $property->propertyGallery->first();
                                            $otherImages = $property->propertyGallery->skip(1);
                                        ?>

                                        
                                        <div class="roomThumbImg col-lg-7">
                                            <div class="img">
                                                <img src="<?php echo e(isset($imageService) ? $imageService->getImageUrl($mainImage->images) : asset('storage/' . $mainImage->images)); ?>" 
                                                    alt="<?php echo e($property->title ?? 'Property Image'); ?>">
                                            </div>
                                        </div>
                                         <?php
                                            $totalImages = $property->propertyGallery->count();
                                            $shownImages = 5;  // 1 main + 4 small
                                            $remainingImages = $totalImages - $shownImages;

                                            // small gallery images
                                            $galleryImages = $property->propertyGallery->skip(1)->take(4);
                                        ?>

                                        <div class="col-lg-5">
                                            <div class="row grid16 RoomImgBlock">
                                                
                                                <?php $__currentLoopData = $galleryImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="roomImg col-lg-6">
                                                        <div class="img">
                                                            <img src="<?php echo e(isset($imageService) ? $imageService->getImageUrl($gallery->images) : asset('storage/' . $gallery->images)); ?>" 
                                                                alt="Gallery Image">
                                                        </div>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                
                                                <?php if($remainingImages > 0): ?>
                                                    <button class="moreImgBtn" data-bs-toggle="modal" data-bs-target="#imagesGridModal">
                                                        <img src="<?php echo e(asset('public-assets/images/images-ic.svg')); ?>" alt="">
                                                        <?php echo e($remainingImages); ?>+
                                                    </button>
                                                <?php endif; ?>

                                            </div>
                                        </div>
                                        
                                       <!-- <div class="col-lg-5">
                                            <div class="row grid30 RoomImgBlock">
                                                <?php $__currentLoopData = $otherImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php 
                                                        $imageUrl = isset($imageService)
                                                            ? $imageService->getImageUrl($gallery->images)
                                                            : asset('storage/' . $gallery->images);
                                                    ?>
                                                    <div class="roomImg col-lg-6">
                                                        <div class="img">
                                                            <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($property->title ?? 'Property Image'); ?>">
                                                        </div>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>   -->
                                    <?php else: ?>
                                        
                                        <div class="roomThumbImg col-lg-7">
                                            <div class="img">
                                                <img src="<?php echo e(asset('images/p-1.jpg')); ?>" alt="Default Image">
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="ownerdeatilsWrap">
                                    <div class="ownerWrap">
                                        <div class="ownerProfile">
                                            <div class="img">
                                                <img src="assets/images/profile-img.png" alt="">
                                            </div>
                                            <div class="cont">
                                                
                                                <h5>Hosted by <?php echo e($property->user->name); ?></h5>
                                                <p>Meet the Host</p>
                                               
                                            </div>
                                        </div>
                                        <div class="ownerResWrap">
                                            <div class="contWrap">
                                                
                                                <div class="cont">
                                                    <p>Response rate:<strong>100%</strong></p>
                                                    <p>Responds within an hour</p>
                                                </div>
                                                <div class="btnWrap">
                                                    <button class="btn">
                                                        <i class="icon icon-message"></i>
                                                        Message
                                                    </button>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <div class="roomRating">
                                            <div class="cont">
                                                <h5>112</h5>
                                                <p>Reviews</p>
                                            </div>
                                            <div class="cont">
                                                <h5>4.71</h5>
                                                <p>Ratings</p>
                                            </div>
                                            <div class="cont">
                                                <h5>6</h5>
                                                <p>Year Hosting</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="roomLocWrap">
                                        <div class="roomLocDetail">
                                            <div class="cont">
                                                <div class="iconWrap">
                                                    <i class="icon icon-speak-lang"></i>
                                                </div>
                                                <p>Speaks Chinese, English and Japanese</p>
                                            </div>
                                            <div class="cont">
                                                <div class="iconWrap">
                                                    <i class="icon icon-location"></i>
                                                </div>
                                               <p><?php echo e($property->user->office_address ?? 'Address not available'); ?>

                                                <?php if(!empty($property->pincode)): ?> - <?php echo e($property->pincode); ?><?php endif; ?></p>
               
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 

                <div class="roomWrap pt-30">
                        <div class="row grid30">
                            <div class="col-lg-8">
                                <div class="roomDetailSec pb-30">
                                    <div class="roomTitle">
                                        <h5> <?php echo e($property->title ?? 'Untitled Property'); ?></h5>
                                        <p></p>
                                    </div>
                                </div>
                                <div class="aboutWrap pt-30 pb-30">
                                    <div class="aboutSecTitle">
                                        <h5>About this place</h5>
                                    </div>
                                    <div class="aboutSec">
                                        <p><?php echo e(Str::limit($property->description ?? 'No description available', 100)); ?></p>
                                       
                                        <div class="btnWrap">
                                            <button class="btn">Read More.</button>
                                        </div>
                                    </div>
                                </div>
                                                <?php 
                        $highlights = !empty($property->property_highlights) 
                            ? json_decode($property->property_highlights, true) 
                            : [];

                        $highlightIcons = [
                            'Peaceful'            => 'icon-public-transport',
                            'Unique'              => 'icon-activity',
                            'Family-friendly'     => 'icon-greatView',
                            'Stylish'             => 'icon-breakfast',
                            'Central'             => 'icon-quick-response',
                            'Spacious'            => 'fa-regular fa-expand',
                        ];
                        ?>
                       <!-- Property highlights -->
                        <div class="highlightWrap offerSec pt-30 mb-3">
                            <div class="row grid30 justify-content-start">
                                <div class="col-lg-12">
                                    <div class="highlightSecTitle">
                                        <h5>Property highlights</h5>
                                    </div>

                                    <div class="highlightSec pt-30 pb-30">
                                        <div class="row grid30">

                                            <?php $__currentLoopData = $highlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $highlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $iconClass = $highlightIcons[$highlight] ?? 'fa fa-star';
                                                    
                                                ?>
                                               

                                                <div class="col">
                                                    <div class="iconWrap">
                                                        <i class="<?php echo e($iconClass); ?>"></i>
                                                    </div>
                                                    <div class="cont">
                                                        <p><?php echo e($highlight); ?></p>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                            </div>
                            <div class="col-lg-4">
                                <div class="map-container">
                                    
                                    <div class="mapContainerHead">
                                        <h5>Where you will be</h5>
                                        <button class="view-map-btn" onclick="window.open('https://www.google.com/maps/search/?api=1&query=<?php echo e(urlencode($mapLocation)); ?>', '_blank')">
                                            View in map
                                        </button>
                                    </div>
                                     <div class="walk-score-card">
                            <div class="walk-score-header">
                                <div>
                                    <span class="walk-score-pill">Walk Score</span>
                                    <?php if($walkScoreStatus === 'ok' && $walkScore !== null): ?>
                                        <h4 class="walk-score-value mt-2 mb-1"><?php echo e(round($walkScore)); ?></h4>
                                        <p class="mb-0 text-muted"><?php echo e($walkScoreLabel); ?></p>
                                    <?php elseif($fallbackWalkScore !== null): ?>
                                        <h4 class="walk-score-value mt-2 mb-1"><?php echo e(round($fallbackWalkScore)); ?></h4>
                                        <p class="mb-0 text-muted">Estimated from nearby places</p>
                                    <?php else: ?>
                                        <h4 class="walk-score-value mt-2 mb-1">N/A</h4>
                                        <p class="mb-0 text-muted">Walkability insights unavailable</p>
                                    <?php endif; ?>
                                </div>
                                <div class="walk-score-summary">
                                    <span><strong><?php echo e($locationServices->count()); ?></strong> nearby spots</span>
                                    <span>
                                        <?php if($walkScoreStatus === 'ok' && !empty($walkScoreData['address'])): ?>
                                            Based on <?php echo e($walkScoreData['address']); ?>

                                        <?php elseif($averageDistance): ?>
                                            <?php echo e($averageDistance . ' km avg distance'); ?>

                                        <?php else: ?>
                                            Distances updating soon
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="walk-score-list">
                                <?php if($walkScoreStatus === 'ok'): ?>
                                    <?php if(!empty($walkScoreData['transit'])): ?>
                                        <div class="walk-score-item">
                                            <span class="pill">Transit</span>
                                            <div>
                                                <p class="mb-0 fw-semibold"><?php echo e($walkScoreData['transit']['description'] ?? 'Transit score'); ?></p>
                                                <small class="text-muted">
                                                    <?php echo e($walkScoreData['transit']['score'] !== null ? $walkScoreData['transit']['score'] . '/100' : 'Not rated'); ?>

                                                    <?php if(!empty($walkScoreData['transit']['summary'])): ?>
                                                        — <?php echo e($walkScoreData['transit']['summary']); ?>

                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if(!empty($walkScoreData['bike'])): ?>
                                        <div class="walk-score-item">
                                            <span class="pill">Bike</span>
                                            <div>
                                                <p class="mb-0 fw-semibold"><?php echo e($walkScoreData['bike']['description'] ?? 'Bike score'); ?></p>
                                                <small class="text-muted">
                                                    <?php echo e($walkScoreData['bike']['score'] !== null ? $walkScoreData['bike']['score'] . '/100' : 'Not rated'); ?>

                                                    <?php if(!empty($walkScoreData['bike']['summary'])): ?>
                                                        — <?php echo e($walkScoreData['bike']['summary']); ?>

                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php elseif($walkScoreNotice): ?>
                                    <p class="mb-0 text-muted"><?php echo e($walkScoreNotice); ?></p>
                                <?php endif; ?>
                                <?php $__empty_1 = true; $__currentLoopData = $locationServices->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="walk-score-item">
                                        <span class="pill"><?php echo e($service->type ?? 'Nearby'); ?></span>
                                        <div>
                                            <p class="mb-0 fw-semibold"><?php echo e($service->name); ?></p>
                                            <small class="text-muted"><?php echo e($service->distance ?? 'Distance unavailable'); ?></small>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <p class="mb-0 text-muted">No nearby services have been added yet.</p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="walk-score-footer">
                                <?php if($walkScoreStatus === 'ok' && !empty($walkScoreData['more_info_link'])): ?>
                                    Powered by <a href="<?php echo e($walkScoreData['more_info_link']); ?>" target="_blank" rel="noopener">Walk Score</a>.
                                <?php elseif($closestService && $closestService->distance): ?>
                                    Closest place: <strong><?php echo e($closestService->name); ?></strong> (<?php echo e($closestService->distance); ?> away)
                                <?php else: ?>
                                    Walkability insights are being updated.
                                <?php endif; ?>
                            </div>
                        </div>
                                    <!-- <div class="map-box">
                                        <iframe 
                                        src="<?php echo e($mapEmbedUrl); ?>"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                        ></iframe>
                                    </div>  -->

                                    
                                    <div class="bookingCard card-sticky">
                                        <div class="bookingPriceRow">
                                            <div class="priceLeft">
                                                <span class="priceMain">
                                                    ₹<?php echo e(number_format($property->price ?? 0)); ?>

                                                </span>
                                                <span class="priceUnit">/ night</span>
                                            </div>
                                            <div class="priceNights" id="bc_night_summary">
                                                for <strong>—</strong> nights
                                            </div>
                                        </div>

                                        <form action="" method="POST" id="bookingForm">
                                            <?php echo csrf_field(); ?>
                                            <div class="bookingGrid">
                                                <div class="bookingCell">
                                                    <label class="bookingLabel">Check-in</label>
                                                    <input class="bookingInput" type="text" placeholder="YYYY/MM/DD" name="check_in" id="bc_check_in"  value="<?php echo e(request('check_in')); ?>" required>
                                                </div>
                                                <div class="bookingCell">
                                                    <label class="bookingLabel">Checkout</label>
                                                    <input class="bookingInput" type="text" placeholder="YYYY/MM/DD" name="check_out" id="bc_check_out"  value="<?php echo e(request('check_out')); ?>"  required>
                                                </div>

                                                <div class="bookingCell bookingCell--full">
                                                    <label class="bookingLabel">Guests</label>
                                                    <div class="bookingSelectWrap">
                                                        <?php
                                                            $maxGuests = $property->maximum_guest ?? 1;
                                                        ?>
                                                        <select class="bookingSelect" name="guests" id="bc_guests">
                                                             <?php for($i = 1; $i <= $maxGuests; $i++): ?>
                                                                 <option value="<?php echo e($i); ?>"><?php echo e($i); ?> <?php echo e(Str::plural('guest', $i)); ?></option>
                                                            <?php endfor; ?>
                                                        </select>
                                                        <i class="fa-solid fa-chevron-down"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="bookingBadge">Free cancellation</div>

                                            <button type="submit" class="bookingReserveBtn">
                                                <?php echo e(($property->approval_type ?? 'instant') === 'instant' ? 'Reserve' : 'Request to book'); ?>

                                            </button>
                                            <p class="bookingSubNote">
                                                <?php echo e(($property->approval_type ?? 'instant') === 'instant' ? "You won't be charged yet" : 'Send a request to the host before paying.'); ?>

                                            </p>

                                            
                                            <div class="bookingBreakdown" id="bc_breakdown" style="display:none;">
                                                <div class="row">
                                                    <span>₹<?php echo e(number_format($property->weekdayprice ?? 0)); ?> × <span id="bc_nights">0</span> nights</span>
                                                    <span id="bc_subtotal">₹0</span>
                                                </div>
                                                <div class="row">
                                                    <span>Cleaning fee</span><span>₹0</span>
                                                </div>
                                                <div class="row total">
                                                    <span>Total before taxes</span><span id="bc_total">₹0</span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    

                                        </div>
                                    </div>
                                </div>
                        </div>

                

                <!-- What this place offers -->
                    <div class="offersWrap pt-30 mb-5">
                            <div class="row grid30">
                                <div class="col-lg-8">
                                    <div class="offerSecTitle">
                                        <h5>What this place offers</h5>
                                    </div>

                                    <div class="offerSec">
                                        <div class="offerList">
                                            <div class="row grid30">

                                                <?php $__currentLoopData = $property->additionalFeatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="col-lg-6">
                                                        <div class="offerItem">
                                                            <div class="iconWrap">
                                                                <i class="<?php echo e($feature->icon); ?>"></i>
                                                            </div>
                                                            <div class="cont">
                                                                <h5><?php echo e($feature->name); ?></h5>
                                                                <?php if($feature->description): ?>
                                                                    <p><?php echo e($feature->description); ?></p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                <!-- review -->
                
                    <?php
                        $totalReviews = $reviews->count();
                        $hiddenReviews = $totalReviews > 6 ? $totalReviews - 6 : 0;
                    ?>                    <div class="reviewWrap mb-5">
                        <div class="reviewSecTitle">
                            <h5>Ratings & Reviews [<?php echo e($property->reviews->count()); ?>]</h5>
                            <div class="btnWrap">
                            <?php if($hiddenReviews > 0): ?>                                              
                                <button id="toggleReviewsBtn">Show All (<?php echo e($hiddenReviews); ?>)</button>
                                
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="reviewSec">
                            <div class="row grid30">

                            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>      
                                    <div class="col-lg-4 review-item <?php echo e($index >= 6 ? 'd-none extra-review' : ''); ?>">
                                        <div class="review-card">
                                            <div class="reviewCardHead">
                                                <div class="img">
                                                    <img src="<?php echo e(asset('assets/images/users/user4.jpg')); ?>" alt="User">
                                                </div>

                                                <div class="cont">
                                                    <?php
                                                        $reviewerName = $review->customer->full_name ?? $review->user->name ?? 'Guest';
                                                    ?>
                                                    <h6><?php echo e($reviewerName); ?></h6>
                                                    <h6><?php echo e(\Carbon\Carbon::parse($review->review_date)->format('F Y')); ?> years on Japanbnb</h6>
                                                </div>
                                            </div>

                                            <div class="reviewRate">
                                                <?php for($i=1; $i <= 5; $i++): ?>
                                                    <span class="<?php echo e($i <= $review->rating ? 'text-warning' : 'text-muted'); ?>">★</span>
                                                <?php endfor; ?>
                                            </div>

                                            <div class="reviewCardBody">
                                                <p><?php echo e(Str::limit($review->review_text, 150)); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        
                            </div>
                        </div>
                    </div>



                <!-- explore -->
                <div class="exploreWrap mb-4">
                    <h4>Explore Similar Properties</h4>
                    <div class="row grid30">
                        <?php $__currentLoopData = $propertyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $properties): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-3">
                                <div class="detailsImgWrap">
                                    <div class="img" style="width:100%; height:220px; overflow:hidden; border-radius:10px;">
                                        <?php 
                                            $coverImage = null;
                                            if (!empty($properties->propertyGallery) && count($properties->propertyGallery) > 0) {
                                                $coverImage = $properties->propertyGallery[0]->images 
                                                    ? $imageService->getImageUrl($properties->propertyGallery[0]->images) 
                                                    : asset('images/p-1.jpg');
                                            } else {
                                                $coverImage = asset('images/p-1.jpg');
                                            }
                                        ?>

                                        <img src="<?php echo e($coverImage); ?>" alt="<?php echo e($properties->title ?? 'Property Image'); ?>"
                                            style="width:100%; height:100%; object-fit:cover;">
                                        <div class="price">
                                            <div>¥<?php echo e(number_format($properties->price ?? 0)); ?> / night</div>
                                            <div><?php echo e($properties->bedrooms ?? 0); ?> beds</div>
                                        </div>
                                    </div>

                                    <div class="cont">
                                        <h5>
                                            <a href="<?php echo e(route('detail-list', $properties->id)); ?>">
                                                <?php echo e($properties->title ?? 'Untitled Property'); ?>

                                            </a>
                                        </h5>
                                        <p><?php echo e(Str::limit($properties->description ?? 'No description available', 100)); ?></p>
                                        <h6>
                                            <i class="icon icon-star"></i>
                                            <?php echo e(number_format($properties->rating ?? 0, 2)); ?> (<?php echo e($properties->reviews_count ?? 0); ?>)
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

        
            </div>
        </div>

        <!-- Modal -->
<div class="modal fade" id="imagesGridModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog imagesGridMain">
    <div class="modal-content">
      <div class="modal-header">
        <div class="grTitle">
            <div class="icon"><img src="<?php echo e(asset('public-assets/images/images-grid.svg')); ?>" alt=""></div>
            <div class="cont">
                <h5>Image Gallery</h5>
                <p>Flat in Namba </p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <div class="snPropImgSec">
                <div class="snPropImgCatlist">
                    <div class="tabs-wrapper">
                        <button class="tab-arrow left"><i class="icon-arrow-left"></i></button>

                        <div class="tabs-slider">
                            <div class="tab active" data-target="#all">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-1.png')); ?>" alt=""></div>
                                    <div class="cont">All Photos</div>
                                </div>
                            </div>
                           <?php if(isset($propertyType['living']) && $propertyType['living']->count() > 0): ?>
                            <div class="tab" data-target="#living">
                                <div class="catImgBlock">
                                    <div class="img">
                                        <img src="<?php echo e(asset('public-assets/images/category/cat-2.png')); ?>" alt="">
                                    </div>
                                    <div class="cont">Living Room</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['dining']) && $propertyType['dining']->count() > 0): ?>
                            <div class="tab" data-target="#dining">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-3.png')); ?>" alt=""></div>
                                    <div class="cont">Dining Room</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['lobby']) && $propertyType['lobby']->count() > 0): ?>
                            <div class="tab" data-target="#lobby">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-4.png')); ?>" alt=""></div>
                                    <div class="cont">Lobby</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['kitchen']) && $propertyType['kitchen']->count() > 0): ?>
                            <div class="tab" data-target="#kitchen">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-5.png')); ?>" alt=""></div>
                                    <div class="cont">Kitchen</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['exterior']) && $propertyType['exterior']->count() > 0): ?>
                            <div class="tab" data-target="#exterior">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-6.png')); ?>" alt=""></div>
                                    <div class="cont">Exterior</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['bedroom']) && $propertyType['bedroom']->count() > 0): ?>
                            <div class="tab" data-target="#bedroom">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-7.png')); ?>" alt=""></div>
                                    <div class="cont">Bed Room</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['utility']) && $propertyType['utility']->count() > 0): ?>
                            <div class="tab" data-target="#utility">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-8.png')); ?>" alt=""></div>
                                    <div class="cont">Utility</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['Washrooms']) && $propertyType['Washrooms']->count() > 0): ?>
                            <div class="tab" data-target="#Washrooms">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-9.png')); ?>" alt=""></div>
                                    <div class="cont">Washrooms</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['amenities']) && $propertyType['amenities']->count() > 0): ?>
                            <div class="tab" data-target="#amenities">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-10.png')); ?>" alt=""></div>
                                    <div class="cont">Amenities</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['entrance']) && $propertyType['entrance']->count() > 0): ?>
                            <div class="tab" data-target="#entrance">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-11.png')); ?>" alt=""></div>
                                    <div class="cont">Entrance</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['carpark']) && $propertyType['carpark']->count() > 0): ?>
                            <div class="tab" data-target="#carpark">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-12.png')); ?>" alt=""></div>
                                    <div class="cont">Carpark</div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if(isset($propertyType['Other']) && $propertyType['Other']->count() > 0): ?>
                            <div class="tab" data-target="#Other">
                                <div class="catImgBlock">
                                    <div class="img"><img src="<?php echo e(asset('public-assets/images/category/cat-13.png')); ?>" alt=""></div>
                                    <div class="cont">Other</div>
                                </div>
                            </div>
                           <?php endif; ?>
                        </div>

                        <button class="tab-arrow right"><i class="icon-arrow-right"></i></button>
                    </div>
                </div>

                <!-- CONTENT SECTIONS -->
                <div class="tab-content">
                    <!-- <div id="all" class="content visible">
                        <div class="imagesGridWrap">
                            <div class="imgCount">
                                All Photos <strong>(28)</strong>         
                            </div>

                            <div class="imagesGridRow">
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-1.png')); ?>" alt=""></div>
                                        <div class="cont">Living Room</div>
                                    </div>
                                </div>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-2.png')); ?>" alt=""></div>
                                        <div class="cont">Dining Room</div>
                                    </div>
                                </div>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-3.png')); ?>" alt=""></div>
                                        <div class="cont">Lobby</div>
                                    </div>
                                </div>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-4.png')); ?>" alt=""></div>
                                        <div class="cont">Kitchen</div>
                                    </div>
                                </div>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-5.png')); ?>" alt=""></div>
                                        <div class="cont">Bedroom</div>
                                    </div>
                                </div>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-6.png')); ?>" alt=""></div>
                                        <div class="cont">Exterior</div>
                                    </div>
                                </div>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-1.png')); ?>" alt=""></div>
                                        <div class="cont">Washroom</div>
                                    </div>
                                </div>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('public-assets/images/gallery/lv-2.png')); ?>" alt=""></div>
                                        <div class="cont">Amenities</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                    </div> -->
                    <div id="all" class="content visible">
                        <div class="imagesGridWrap">
                            <div class="imgCount">
                                All Photos <strong>(<?php echo e($property->propertyGallery->count()); ?>)</strong>
                            </div>

                            <div class="imagesGridRow">
                                <?php $__currentLoopData = $property->propertyGallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img">
                                                <img src="<?php echo e(asset('storage/'.$img->images)); ?>">
                                            </div>
                                            <div class="cont"><?php echo e(ucfirst($img->type)); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>


                    <div id="living" class="content">
                        <div class="imagesGridWrap">
                            <div class="imgCount">
                                Living Room <strong>(<?php echo e(isset($propertyType['living']) ? $propertyType['living']->count() : 0); ?>)</strong>     
                            </div>
                             
                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['living'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"> <img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                        <div class="cont">Living Room</div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>        
                            </div>             
                                   
                           
                        </div>
                    </div>
                    <div id="dining" class="content">
                        <div class="imagesGridWrap">
                            <div class="imgCount">
                                Dining Room <strong>(<?php echo e(isset($propertyType['dining']) ? $propertyType['dining']->count() : 0); ?>)</strong> 
                            </div>

                            <div class="imagesGridRow">
                                <?php $__currentLoopData = $propertyType['dining'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                        <div class="cont">Dining Room</div>
                                    </div>
                                </div>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>               
                            </div>
                        </div>
                    </div>
                    <div id="lobby" class="content">
                        <div class="imagesGridWrap">
                            <div class="imgCount">
                                Loobby <strong>(<?php echo e(isset($propertyType['lobby']) ? $propertyType['lobby']->count() : 0); ?>)</strong>
                            </div>

                            <div class="imagesGridRow">
                                <?php $__currentLoopData = $propertyType['lobby'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                <div class="imagesGridCol">
                                    <div class="galImgBlock">
                                        <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                        <div class="cont">Loobby</div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                        
                        <div id="kitchen" class="content">
                            <div class="imagesGridWrap">
                                <div class="imgCount">
                                    Kitchen <strong>(<?php echo e(isset($propertyType['kitchen']) ? $propertyType['kitchen']->count() : 0); ?>)</strong>       
                                </div>

                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['kitchen'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                            <div class="cont">Kitchen</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                             </div>
                        </div>                        


                        <div id="exterior" class="content">
                            <div class="imagesGridWrap">
                                <div class="imgCount">
                                    Exterior <strong>(<?php echo e(isset($propertyType['exterior']) ? $propertyType['exterior']->count() : 0); ?>)</strong>            
                                </div>

                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['exterior'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                            <div class="cont">Exterior Content</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                             </div>
                        </div>  

                     <div id="utility" class="content">
                            <div class="imagesGridWrap">
                                <div class="imgCount">
                                    Utility <strong>(<?php echo e(isset($propertyType['utility']) ? $propertyType['utility']->count() : 0); ?>)</strong>         
                                </div>

                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['utility'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                            <div class="cont">Utility</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>  
                        
                        <div id="entrance" class="content">
                            <div class="imagesGridWrap">
                                <div class="imgCount">
                                    Entrance <strong>(<?php echo e(isset($propertyType['entrance']) ? $propertyType['entrance']->count() : 0); ?>)</strong>          
                                </div>

                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['entrance'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                            <div class="cont">Entrance</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>  

                            <div id="amenities" class="content">
                            <div class="imagesGridWrap">
                                <div class="imgCount">
                                    
                                    Amenities <strong>(<?php echo e(isset($propertyType['amenities']) ? $propertyType['amenities']->count() : 0); ?>)</strong>           
                                </div>

                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['amenities'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                            <div class="cont">Amenities</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                         <div id="carpark" class="content">
                            <div class="imagesGridWrap">
                                <div class="imgCount">
                                    Carpark <strong>(<?php echo e(isset($propertyType['carpark']) ? $propertyType['carpark']->count() : 0); ?>)</strong>        
                                </div>

                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['carpark'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                            <div class="cont">carpark</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                      <div id="bedroom" class="content">
                            <div class="imagesGridWrap">
                                <div class="imgCount">
                                    Bedroom <strong>(<?php echo e(isset($propertyType['bedroom']) ? $propertyType['bedroom']->count() : 0); ?>)</strong>       
                                </div>

                                <div class="imagesGridRow">
                                    <?php $__currentLoopData = $propertyType['bedroom'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                                    <div class="imagesGridCol">
                                        <div class="galImgBlock">
                                            <div class="img"><img src="<?php echo e(asset('storage/'.$img->images)); ?>"></div>
                                            <div class="cont">bedroom</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <div id="bed" class="content">Bed Room Content…</div>
                </div>
            </div>
      </div>
      
    </div>
  </div>
</div>

<style>
/* Booking Card */
.bookingCard{
    padding:18px; 
    margin: 10px 0 0 0px;
}
.card-sticky{ position: sticky; top: 90px; }

.bookingPriceRow{ display:flex; align-items:baseline; justify-content:space-between; margin-bottom:14px; }
.priceMain{ font-size:24px; font-weight:700; line-height:1; }
.priceUnit{ margin-left:6px; color:#666; font-weight:500; }
.priceNights{ color:#000; font-size:14px; }

.bookingGrid{
    display:grid; grid-template-columns:1fr 1fr; gap:0;
    border:1px solid #d9d9d9; border-radius:5px; overflow:hidden;
}
.bookingCell{ padding:12px 14px; }
/*.bookingCell:nth-child(1){ border-right:1px solid #eee; }*/
.bookingCell:nth-child(2){ border-left:1px solid #eee; }
.bookingCell--full{ grid-column:1 / -1; border-top:1px solid #eee; }

.bookingLabel{ display:block; font-size:11px; letter-spacing:.04em; font-weight:700; color:#6b6b6b; text-transform:uppercase; margin-bottom:6px; }
.bookingInput, .bookingSelect{
    width:100%; border:none; outline:none; font-size:16px; background:#fff;
}
.bookingSelectWrap{ position:relative; }
.bookingSelectWrap i{ position:absolute; right:12px; top:50%; transform:translateY(-50%); pointer-events:none; color:#666; }

.bookingBadge{
    margin:14px 0; width:100%; text-align:center; padding:12px; border-radius:5px;
    background:#f4f4f4; color:#555; font-weight:600; font-size:14px;
}

.bookingReserveBtn{
    width:100%; padding:14px 18px; border:none; border-radius:5px; cursor:pointer;
    background: #251611;
    color:#fff; font-weight:700; font-size:18px;
}
.bookingReserveBtn:active{ transform: translateY(1px); }

.bookingSubNote{ text-align:center; color:#6b6b6b; font-size:14px; margin:10px 0 0; }

.bookingBreakdown{ margin-top:14px; border-top:1px solid #eee; padding-top:12px; }
.bookingBreakdown .row{ display:flex; justify-content:space-between; margin:6px 0; font-size:14px; }
.bookingBreakdown .total{ font-weight:700; }

/* Mobile tweaks */
@media (max-width: 991px){
  .card-sticky{ position: static; }
}

</style>


 <?php $__env->stopSection(); ?>


 <?php $__env->startSection('after-scripts'); ?>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
(function(){
  const pricePerNight = <?php echo e((int)($property->weekdayprice ?? 0)); ?>;
  const ci  = document.getElementById('bc_check_in');
  const co  = document.getElementById('bc_check_out');
  const sel = document.getElementById('bc_guests');

  const nightSummary = document.getElementById('bc_night_summary');
  const bd       = document.getElementById('bc_breakdown');
  const nightsEl = document.getElementById('bc_nights');
  const subEl    = document.getElementById('bc_subtotal');
  const totalEl  = document.getElementById('bc_total');

  // --- helpers
  function formatINR(n){ return '₹' + n.toLocaleString('en-IN'); }
  function diffNights(a,b){ const ms=(b-a)/(1000*60*60*24); return Math.max(0, Math.round(ms)); }

  function update(){
    const d1 = ci.value ? new Date(ci.value) : null;
    const d2 = co.value ? new Date(co.value) : null;
    if(!d1 || !d2 || d2 <= d1){
      nightSummary.innerHTML = 'for <strong>—</strong> nights';
      if (bd) bd.style.display = 'none';
      return;
    }
    const n   = diffNights(d1, d2);
    const sub = pricePerNight * n;
    nightSummary.innerHTML = `for <strong>${n}</strong> night${n>1?'s':''}`;
    if (nightsEl) nightsEl.textContent = n;
    if (subEl)    subEl.textContent    = formatINR(sub);
    if (totalEl)  totalEl.textContent  = formatINR(sub);
    if (bd)       bd.style.display     = 'block';
  }

  // --- Datepickers
  const fpIn = flatpickr(ci, {
    dateFormat: 'Y-m-d',
    minDate: 'today',
    defaultDate: '<?php echo e(request('check_in')); ?>',
    onChange: function(selectedDates){
      if(selectedDates[0]){
        fpOut.set('minDate', selectedDates[0]);
        // ensure checkout is at least the next day
        if(!co.value || new Date(co.value) <= selectedDates[0]){
          const nd = new Date(selectedDates[0]); nd.setDate(nd.getDate()+1);
          fpOut.setDate(nd, true);
        }
      }
      update();
    }
  });

  const fpOut = flatpickr(co, {
    dateFormat: 'Y-m-d',
    minDate: '<?php echo e(request('check_in') ?? 'today'); ?>',
    defaultDate: '<?php echo e(request('check_out')); ?>',
    onChange: update
  });

  // initial calc if query params were present
  update();

  // --- Redirect to confirm-pay on submit (no POST)
  const form = document.getElementById('bookingForm');
  form.addEventListener('submit', function(e){
    e.preventDefault();
    const check_in  = ci.value;
    const check_out = co.value;
    const guests    = sel.value;

    if(!check_in || !check_out){
      alert('Please select check-in and checkout dates.');
      return;
    }

    // Build the confirm-pay URL (uses your named route if available)
   
    // If you must force the exact domain/format, use:
     const base = "https://japanbnb.galaxychamps.in/confirm-pay/<?php echo e($property->id); ?>";

    const url = `${base}?check_in=${encodeURIComponent(check_in)}&check_out=${encodeURIComponent(check_out)}&guests=${encodeURIComponent(guests)}#`;
    window.location.href = url;
  });

  // also recalc when guests change (optional)
  sel.addEventListener('change', update);
})();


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

  const weekdayPrice = <?php echo e($property->weekdayprice ?? 0); ?>;
  const weekendPrice = <?php echo e($property->weekendprice ?? 0); ?>;

  $('#bc_check_in, #bc_check_out').on('change', function () {
    const checkIn = $('#bc_check_in').val();
    const checkOut = $('#bc_check_out').val();

    if (checkIn && checkOut) {
      const inDate = new Date(checkIn);
      const outDate = new Date(checkOut);
      const day = inDate.getDay(); 
      const price = (day === 0 || day === 6) ? weekendPrice : weekdayPrice;

      const diffTime = outDate - inDate;
      const nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

      if (nights > 0) {
     
        $('#bc_nights').text(nights);
        $('#bc_subtotal').text('₹' + (nights * price).toLocaleString());
        $('#bc_total').text('₹' + (nights * price).toLocaleString());
        $('#bc_breakdown').show();
        $('#bc_breakdown .row:first span:first').html('₹' + price.toLocaleString() + ' × <span id="bc_nights">' + nights + '</span> nights');
      } else {
        $('#bc_breakdown').hide();
      }
    }
  });

});



/* Images Gallery  */



$(document).ready(function() {

    // CHANGE TAB + SHOW CONTENT
    $(".snPropImgCatlist .tabs-slider .tab").on("click", function () {

        $(".snPropImgCatlist .tabs-slider .tab").removeClass("active");
        $(this).addClass("active");

        let target = $(this).data("target");

        $(".snPropImgSec .tab-content .content").removeClass("visible");
        $(target).addClass("visible");

        // Scroll tab into center view
        let slider = $(".snPropImgCatlist .tabs-slider");
        let tabPos = $(this).position().left + slider.scrollLeft() - slider.width()/2 + $(this).outerWidth()/2;

        slider.animate({ scrollLeft: tabPos }, 300);
    });

    // LEFT / RIGHT ARROWS
    $(".tab-arrow.left").on("click", function () {
        $(".snPropImgCatlist .tabs-slider").animate({ scrollLeft: "-=200" }, 300);
    });

    $(".tab-arrow.right").on("click", function () {
        $(".snPropImgCatlist .tabs-slider").animate({ scrollLeft: "+=200" }, 300);
    });

});





<!-- custom scrollbar plugin -->

    
  
        (function($){
            $(window).on("load",function(){
                
                $(".snPropImgSec .tab-content").mCustomScrollbar({
                    theme:"minimal"
                });
                
            });
        })(jQuery);
   

    $(document).on('click', '#toggleReviewsBtn', function () {

    let button = $(this);
    let extraReviews = $('.extra-review');

    extraReviews.toggleClass('d-none');

    if (extraReviews.hasClass('d-none')) {
        // Button when reviews are hidden
        let hiddenCount = extraReviews.length;
        button.text(`Show All (${hiddenCount})`);
    } else {
        button.text('Show Less');
    }
});
</script>
    <script src="<?php echo e(asset('public-assets/js/jquery.mCustomScrollbar.concat.min.js')); ?>" alt="">


  <?php $__env->stopSection(); ?>
<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/landing-pages/detail-property.blade.php ENDPATH**/ ?>