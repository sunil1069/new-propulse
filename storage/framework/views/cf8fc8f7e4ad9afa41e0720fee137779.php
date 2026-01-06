<!DOCTYPE html>
<html lang="en">

<head>
    <?php echo $__env->make('layouts.partials/title-meta', ['title' => $title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials/head-css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <link href="<?php echo e(asset('/assets/stylesheet/custom-style.css')); ?>" rel="stylesheet">
</head>

<body>

    <div class="loginWrap account-pages">
        <div class="loginPageRightSide">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
        <!-- <div class="container">
            <div class="row justify-content-center">
                
            </div>
        </div> -->
    </div>

    <?php echo $__env->make('layouts.partials/footer-scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content'),
            
        }
    });


	</script>
 <?php echo $__env->yieldContent('after-scripts'); ?>
</body>

</html>
<?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/layouts/auth.blade.php ENDPATH**/ ?>