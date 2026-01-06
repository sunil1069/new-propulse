<?php $__env->startSection('content'); ?>
    <div class="loginPageContBlock">
        <div class="loginPageContHead">
            <a href="<?php echo e(url('home')); ?>" class="logo-dark">
                <img src="<?php echo e(asset('/public-assets/images/japan-BNB-logo.png')); ?>" class="logo-lg" alt="logo dark">
            </a>
        </div>

        <div class="loginPageContBodyBlock">
            <div class="loginPageContBody">

            <div class="loginSecTitle">
                <h4>Welcome To Japanbnb</h4>
                <p>Please sign-in to your account and start the adventure</p>
            </div>

            <form method="POST" action="<?php echo e(route('login')); ?>" class="authentication-form" id="loginForm">
                 <?php echo csrf_field(); ?>
                    <div class="form-group formLabelUp">
                        <label for="example-email"><?php echo e(__('messages.login.email')); ?></label>
                        <input type="email" id="email" name="email"  placeholder="<?php echo e(__('messages.login.email_placeholder')); ?>"  value="<?php echo e(old('email')); ?>">
                             <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group formLabelUp">
                        <label for="example-password"><?php echo e(__('messages.login.password')); ?></label>
                        <input type="password" id="password" placeholder="<?php echo e(__('messages.login.email_placeholder')); ?> " name="password">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="forGotLinksWrap">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="checkbox-signin">
                            <label class="form-check-label" for="checkbox-signin"><?php echo e(__('messages.login.remember')); ?></label>
                        </div>
                        <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>"
                            class="ms-1"><?php echo e(__('messages.login.reset_password')); ?></a>
                            <?php endif; ?>
                    </div>
                    <input type="hidden" name="user_type" value="agent">
                    <div class="mb-1 text-center d-grid">
                        <button class="btn btn-dark" type="submit"><?php echo e(__('messages.login.sign_in')); ?></button>
                    </div>
                </form>

                    <p class="mb-0 registerLik mt-4 text-center">Don't have an account yet? 
                        <!-- <?php echo e(__('messages.login.sign_up_text')); ?>  -->
                        <a href="<?php echo e(route('register')); ?>" class="ms-1"><?php echo e(__('messages.login.sign_up_btn')); ?></a></p>
            </div>

        </div>
        <!-- <div class="card auth-card">
            <div class="card-body px-3 py-5">
                <div class="mx-auto mb-4 text-center auth-logo">
                   

                    <a href="#" class="logo-light">
                        <img src="<?php echo e(asset('images/logo-light.png')); ?>" height="28" alt="logo light">
                    </a>
                </div>

                <h2 class="fw-bold text-uppercase text-center fs-18"><?php echo e(__('messages.login.heading')); ?></h2>
                <p class="text-muted text-center mt-1 mb-4"><?php echo e(__('messages.login.sub_heading')); ?></p>

                <div class="px-4">
                      
                    
					
                </div>

                 
            </div> 
        </div>  -->

        <!--
        <p class="mt-3 fw-semibold no-span">OR sign with</p>

        <div class="text-center">
            <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                    class='bx bxl-google fs-20'></i></a>
            <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                    class='bx bxl-facebook fs-20'></i></a>
            <a href="javascript:void(0);" class="btn btn-outline-light shadow-none"><i
                    class='bx bxl-github fs-20'></i></a>
        </div>--->

        
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('after-scripts'); ?>
<script>
 $('#loginForm').on('submit', function (e) {
        e.preventDefault(); 
        let formData = $('#loginForm').serialize();
		
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function (response) {
                console.log(response);
                if(response.status == 'success'){
					
					window.location.href = response.redirect_url;
					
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
	<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', ['title' => 'Login'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/auth/login.blade.php ENDPATH**/ ?>