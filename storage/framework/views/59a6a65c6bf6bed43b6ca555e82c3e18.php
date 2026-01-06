<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $__env->yieldContent('title', 'Japan BNB'); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/stylesheet/bootstrap.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/stylesheet/custom-style.css')); ?>">
</head>
<body>
    <div class="mainWrapper">
        <?php echo $__env->make('landing-pages.layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo $__env->make('landing-pages.layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <?php echo $__env->yieldContent('after-scripts'); ?>
</body>
</html><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/landing-pages/layouts/app.blade.php ENDPATH**/ ?>