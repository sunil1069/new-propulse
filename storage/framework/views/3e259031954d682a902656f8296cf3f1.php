<!DOCTYPE html>
<html lang="en" <?php echo $__env->yieldContent('html_attribute'); ?>>

<head>

    <?php echo $__env->make('layouts.partials/title-meta', ['title' => $title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <?php echo $__env->make('layouts.partials/head-css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <link href="<?php echo e(asset('/assets/stylesheet/icon.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('/assets/stylesheet/custom-style.css')); ?>" rel="stylesheet">
</head>

<body <?php echo $__env->yieldContent('body_attribute'); ?>>

<div class="wrapper">

    <?php echo $__env->make("layouts.partials/topbar", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make("layouts.partials/main-nav", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="page-content">

        <div class="container-fluid">
           
            
            <?php echo $__env->make("layouts.partials/page-title",['title' => $title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
			<?php echo $__env->make("layouts.partials/message", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
			
            <?php echo $__env->yieldContent('content'); ?>
			<?php echo e($slot ?? ''); ?>

        </div>

        <?php echo $__env->make("layouts.partials/footer", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->yieldContent('modal'); ?>
    </div>

</div>

<?php echo $__env->make("layouts.partials/right-sidebar", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('layouts.partials/footer-scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content'),
            
        }
    });

jQuery(".cancelBtn").click(function(){
  location.reload();
});
	</script>
 <?php echo $__env->yieldContent('after-scripts'); ?>
</body>

</html>
<?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/layouts/vertical.blade.php ENDPATH**/ ?>