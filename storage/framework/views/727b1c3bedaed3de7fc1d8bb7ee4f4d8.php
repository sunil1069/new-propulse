<?php $__env->startSection('content'); ?>

<?php
    use Illuminate\Support\Str;

    $hero = $sections['hero'] ?? [];
    $highlights = $sections['highlights'] ?? [];
    $signature = $sections['signature_villas'] ?? [];
    $beyond = $sections['beyond'] ?? [];
    $spotlight = $sections['spotlight'] ?? [];
    $localStays = $sections['local_stays'] ?? [];
    $testimonials = $sections['testimonials'] ?? [];

    $imagePath = function (?string $path) {
        if (blank($path)) {
            return '';
        }

        return Str::startsWith($path, ['http://', 'https://']) ? $path : asset($path);
    };
?>

<!-- Banner Section Wrap -->
<div class="homeBannerSec">
    <div class="container">
        <div class="homeBannerContWrap">
            <div class="homeBannerCont">
                <h1><?php echo e(data_get($hero, 'title')); ?></h1>
                <p><?php echo e(data_get($hero, 'subtitle')); ?></p>
            </div>
            <div class="homeBannerForm">
                <h5>Search Your Stay</h5>

                <div class="form-group">
                    <label>Where</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="<?php echo e(data_get($hero, 'search.where_placeholder')); ?>">
                        <i class="icon icon-destination"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Check In</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="<?php echo e(data_get($hero, 'search.check_in_placeholder')); ?>">
                        <i class="icon icon-date"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Check out</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="<?php echo e(data_get($hero, 'search.check_out_placeholder')); ?>">
                        <i class="icon icon-date"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Who</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="<?php echo e(data_get($hero, 'search.guests_placeholder')); ?>">
                        <i class="icon icon-guest"></i>
                    </div>
                </div>
                <div class="btnWrap">
                    <a href="<?php echo e(data_get($hero, 'search.action', '#')); ?>" class="btn btn-search w-100">
                        <?php echo e(data_get($hero, 'search.submit_label')); ?> <i class="icon icon-search"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Banner Section Wrap End -->

<!-- Property Section Start -->

<div class="position-relative pt-60 pb-60">
    <div class="container">
        <div class="sectionTitleWrap m-auto mx-w928 text-center mb-4">
            <h2><?php echo e(data_get($highlights, 'title')); ?></h2>
            <p><?php echo e(data_get($highlights, 'subtitle')); ?></p>
        </div>

        <div class="row grid30">
            <?php $__empty_1 = true; $__currentLoopData = data_get($highlights, 'items', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-lg-4">
                    <div class="propImgRWrap">
                        <div class="img">
                            <img src="<?php echo e($imagePath(data_get($item, 'image'))); ?>" alt="<?php echo e(data_get($item, 'title')); ?>" />
                            <div class="locBgWrap">
                                <div class="loc"><i class="icon icon-map"></i><?php echo e(data_get($item, 'location')); ?></div>
                                <?php if(data_get($item, 'rating')): ?>
                                    <div class="rating"><i class="icon icon-star"></i> (<?php echo e(data_get($item, 'rating')); ?>)</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="cont">
                            <h5><a href="<?php echo e(data_get($item, 'link', '#')); ?>"><?php echo e(data_get($item, 'title')); ?></a></h5>
                            <p><?php echo e(data_get($item, 'description')); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <p class="text-center">No highlights configured yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Property Section End -->

<!-- Private Stay Property Slider Section Start -->

<div class="position-relative pt-60 pb-60">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2><?php echo e(data_get($signature, 'title')); ?></h2>
            <p><?php echo e(data_get($signature, 'subtitle')); ?></p>
        </div>

        <div class="row signVillaGrid">
            <?php $__currentLoopData = data_get($signature, 'items', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-<?php echo e($index === 0 ? '8' : '4'); ?>">
                    <div class="signVillWrap <?php echo e($index === 1 ? 'centerCont' : ''); ?>">
                        <div class="img"><img src="<?php echo e($imagePath(data_get($item, 'image'))); ?>" alt="<?php echo e(data_get($item, 'title')); ?>" /></div>
                        <div class="cont">
                            <h4><?php echo e(data_get($item, 'title')); ?></h4>
                            <p><?php echo e(data_get($item, 'location')); ?></p>
                            <p><?php echo e(data_get($item, 'description')); ?></p>
                            <div class="price"><strong><?php echo e(data_get($item, 'price')); ?></strong> / night</div>
                            <a class="btn btn-primary" href="<?php echo e(data_get($item, 'link', '#')); ?>">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if(data_get($signature, 'cta.label')): ?>
                <div class="col-lg-4 offset-lg-8">
                    <div class="btnWrap ">
                        <a class="btn btn-outline-primary arrowBtn w-100 justify-content-between mt-4 mt-lg-0" href="<?php echo e(data_get($signature, 'cta.link', '#')); ?>"><?php echo e(data_get($signature, 'cta.label')); ?></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Private Stay Property Slider Section End -->

<!-- Beyond Renting Villas Section Start -->

<div class="position-relative pt-60 pb-100">
    <div class="container">
        <div class="beyondSecWrap">
            <div class="img"><img src="<?php echo e($imagePath(data_get($beyond, 'image'))); ?>" alt="<?php echo e(data_get($beyond, 'title')); ?>"></div>
            <div class="cont">
                <h3><?php echo e(data_get($beyond, 'title')); ?></h3>
                <p><?php echo e(data_get($beyond, 'subtitle')); ?></p>
                <div class="starList">
                    <ul>
                        <?php $__currentLoopData = data_get($beyond, 'features', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <h6><?php echo e(data_get($feature, 'title')); ?></h6>
                                <p><?php echo e(data_get($feature, 'description')); ?></p>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="d-lg-flex justify-content-between pt-4">
            <div class="sectionTitleWrap">
                <h2><?php echo e(data_get($beyond, 'subheading_title')); ?></h2>
                <p><?php echo e(data_get($beyond, 'subheading_text')); ?></p>
            </div>
            <?php if(data_get($beyond, 'cta.label')): ?>
                <div class="btnWrap mt-4 justify-content-start justify-content-lg-end">
                    <a class="btn btn-outline-primary arrowBtn" href="<?php echo e(data_get($beyond, 'cta.link', '#')); ?>"><?php echo e(data_get($beyond, 'cta.label')); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Beyond Renting Villas Section End -->

<!-- Seasonal Spotlight Section Start -->

<div class="spotlightsec position-relative pt-100 pb-100">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2><?php echo e(data_get($spotlight, 'title')); ?></h2>
            <p><?php echo e(data_get($spotlight, 'subtitle')); ?></p>
        </div>

        <div class="row spotlightGrid grid28">
            <?php $__currentLoopData = data_get($spotlight, 'items', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-6">
                    <div class="spotlightWrap">
                        <div class="img"><img src="<?php echo e($imagePath(data_get($item, 'image'))); ?>" alt="<?php echo e(data_get($item, 'title')); ?>" /></div>
                        <div class="cont">
                            <h4><?php echo e(data_get($item, 'title')); ?></h4>
                            <h6><?php echo e(data_get($item, 'location')); ?></h6>
                            <p><?php echo e(data_get($item, 'description')); ?></p>
                            <div class="price"><strong><?php echo e(data_get($item, 'price')); ?> </strong> / night</div>
                            <a class="btn btn-primary" href="<?php echo e(data_get($item, 'link', '#')); ?>">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<!-- Seasonal Spotlight Section End -->


<!-- Stay With Locals Section Start -->

<div class="position-relative pt-100 pb-100">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2><?php echo e(data_get($localStays, 'title')); ?></h2>
            <p><?php echo e(data_get($localStays, 'subtitle')); ?></p>
        </div>

        <div class="row grid30">
            <?php $__currentLoopData = data_get($localStays, 'items', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4">
                    <div class="staylocalWrap">
                        <div class="img">
                            <img src="<?php echo e($imagePath(data_get($item, 'image'))); ?>" alt="<?php echo e(data_get($item, 'title')); ?>" />
                            <div class="price">
                                <strong><?php echo e(data_get($item, 'price')); ?> </strong>/ night
                            </div>
                        </div>
                        <div class="cont">
                            <h5><a href="<?php echo e(data_get($item, 'link', '#')); ?>"><?php echo e(data_get($item, 'title')); ?></a></h5>
                            <p><?php echo e(data_get($item, 'description')); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<!-- Stay With Locals Section End -->    

<!-- Feedback Section Start -->

<div class="feedback-sec position-relative pt-100 pb-100">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2><?php echo e(data_get($testimonials, 'title')); ?></h2>
        </div>

        <div class="row grid30">
            <?php $__currentLoopData = data_get($testimonials, 'items', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4">
                    <div class="feedbackWrap">
                        <h5><?php echo e(data_get($item, 'headline')); ?></h5>
                        <div class="rate">
                            <div class="stars">
                                <?php for($i = 0; $i < data_get($item, 'rating'); $i++): ?>
                                    <i class="icon icon-star"></i>
                                <?php endfor; ?>
                            </div>
                            <p>(<?php echo e(data_get($item, 'rating')); ?>/5 Rating)</p>
                        </div>
                        <p><?php echo e(data_get($item, 'quote')); ?></p>
                        <div class="d-flex feedback-user">
                            <img src="<?php echo e($imagePath(data_get($item, 'avatar'))); ?>" alt="<?php echo e(data_get($item, 'guest_name')); ?>">
                            <p><i>- <?php echo e(data_get($item, 'guest_name')); ?></i></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<!-- Feedback Section End -->


<?php $__env->stopSection(); ?>

<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/landing-pages/index.blade.php ENDPATH**/ ?>