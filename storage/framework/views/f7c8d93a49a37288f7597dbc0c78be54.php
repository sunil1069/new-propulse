<?php $__env->startSection('content'); ?>
<style>
.profileImgBlock-top .img {
    width: 90px;
    height: 90px;
    min-width: 90px;
    min-height: 90px;
    position: relative;
    background: #fff;
}


.profileImgBlock-top .img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    display: block;
}


</style>


<div class="contarea-main guest-account-settings-wrap">
    <div class="container">
    	<div class="pageTitleHeader">
            <div class="pageTitle">
                <h4>Account Settings</h4>
                <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
            </div>
        </div>


        <?php if(session('success')): ?>
			<div class="alert alert-success" id="successAlert">
				<?php echo e(session('success')); ?>

			</div>
		<?php endif; ?>


		    
			<?php if(session('success')): ?>
			    <div class="alert alert-success alert-dismissible fade show" role="alert">
			        <?php echo e(session('success')); ?>

			        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			    </div>
			<?php endif; ?>

		<div class="row mb-5 grid14">
            <div class="col-xl-3 col-lg-4">
            	<div class="myProfileSide">
                    <div class="myProfileBGBox">
                        <?php
							$img = $customerInformation->profile_image 
							? asset('storage/customer/'.$customerInformation->profile_image)
							: asset('images/customer/default.png');
						?>
                        <div class="profileEditBlock">
                            <div class="img">
                                 <img id="previewImage" src="<?php echo e($img); ?>" class="img-fluid rounded-circle mb-3" alt="Customer Image">
                                <button class="profileUploadBtn" id="profileUpload"><i class="icon-camera"></i></button>
                                 <form id="uploadForm" action="<?php echo e(route('customer.profileupdateImage')); ?>" method="POST" enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <input type="file" id="profileInput" name="profile_image" accept="image/*" style="display:none;">
                                </form>
                            </div>

                            <div class="cont">
                                <h5><?php echo e($customerInformation->full_name); ?></h5>
                                <p><?php echo e($customerInformation->email); ?></p>
                            </div>
                        </div>


                         
                        <div class="profileSideBar">
                            <div class="profileSideBarTitle">Settings</div>
                            <div class="profileSideTabs nav flex-column">
                                <a href="/guest-account" class="nav-link"> <i class="icon-user-profile-o"></i> Personal Information</a>
                                <a href="/guest-security" class="nav-link active"> <i class="icon-login-security-o"></i> Login & Security</a>
                                <a href="/guest-uploads" class="nav-link "> <i class="icon-upload-id"></i> Upload ID Proof</a>
                            	 <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a>
                                <!-- <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a>
                                <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a> -->
                                <a href="/guest-language" class="nav-link"> <i class="icon-lang-o"></i> Languages & Currency </a>
                                 <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a> 
                            </div>
                        </div>



                    </div>
                </div>
            </div>

            <div class="col-xl-9 col-lg-8">
            	<div class="myProfileWrap mt-4 mt-lg-0">
            		<div class="myProfileBGBox">

            			<div class="pfRightContWrap">
					<form method="POST" action="<?php echo e(route('customer.update.password')); ?>">
						<?php echo csrf_field(); ?>
                    <div class="profileSettingTitle">
                        <h5>Login & Security</h5>
                        <p><?php echo e($customerInformation->about_me); ?></p>
                    </div>

                    
	              	

	              	<div class="seprateTitle br-b-0">
				      <h5 class="theme-color">Set Login password</h5>
				    </div>

				    <div class="row grid14">
				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>New Password</label>
				          <div class="passwordField">
				            <input type="password" name="password" placeholder="Enter password">
				            <button type="button" class="viewPass">
				              <i class="icon-eye"></i>
				            </button>
				          </div>
						   <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
								<span class="text-danger"><?php echo e($message); ?></span>
							<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
				        </div>
				      </div>

				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Confirm password</label>
				          <div class="passwordField">
				            <input type="password" name="password_confirmation" placeholder="Enter confirm password">
				            <button type="button" class="viewPass">
				              <i class="icon-eye"></i>
				            </button>
				          </div>
				        </div>
				      </div>
				    </div>

				    <hr class="seprateDivider mt-2" />


				    

				    <div class="deviceHistoryWrap mt-3">
				      <h5>Device History</h5>
				      <div class="deviceHistoryBlock">
				        <div class="label">Current Session</div>
				        <div class="value">20 November 2024 at 12 :10 PM</div>
				      </div>
				    </div>


				     
    

				    <div class="deviceHistoryWrap greenBox mt-3">
				      <h5>Social Account</h5>
				      <div class="deviceHistoryBlock">
				        <div class="label">Google</div>

				        <div class="d-flex align-items-center gap-3">
				          <span class="value color-dark">Connected</span>

				          <div class="switchBtn">
				            <input type="checkbox" id="google_connected" name="google_connected">
				            <label for="google_connected"></label>
				          </div>
				        </div>
				      </div>
				    </div>


				     

				    <div class="notesBlockWrap mt-3 mb-4">
				      <h6>Account</h6>
				      <div class="noteBlock">
				        <div class="cont">
				          <h5>Deactivate your account</h5>
				          <p>This action cannot be done</p>
				        </div>
				        <div class="btnWrap">
				          <button type="button" class="btn btn-dark">Deactivate</button>
				        </div>
				      </div>
				    </div>

				    <div class="btnWrap">
				      <button class="btn btn-dark mnW-134"  type="submit">Save</button>
				    </div>

					</form>

                </div>
            		</div>
            	</div>
            </div>
        </div>

    </div>
</div>

<!-- <div class="profileBannerWrap">
	
    <div class="container">

		 <?php
			$img = $customerInformation->profile_image 
			? asset('storage/customer/'.$customerInformation->profile_image)
			: asset('images/customer/default.png');
		?>
        <div class="profileEditBlock profileImgBlock-top">
            <div class="img">
                <img id="previewImage" src="<?php echo e($img); ?>" alt="Customer Image">
                 <button class="profileUploadBtn" id="profileUpload"><i class="icon-camera"></i></button>
				  <form id="uploadForm" action="<?php echo e(route('customer.profileupdateImage')); ?>" method="POST" enctype="multipart/form-data">
					<?php echo csrf_field(); ?>
					<input type="file" id="profileInput" name="profile_image" accept="image/*" style="display:none;">
				  </form>
            </div>
            <div class="cont">
                <h5><?php echo e($customerInformation->full_name); ?></h5>
                <p><?php echo e($customerInformation->email); ?></p>
            </div>
        </div>
    </div>
</div> -->


<!-- <div class="guest-account-settings-wrap">
    <div class="contentArea-center">
       
<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
        <div class="container">

            <div class="profileCard mt-0">

                
                <div class="profileSideBar">
                    <div class="profileSideTabs nav flex-column">
                        <a href="/guest-account" class="nav-link "> <i class="icon-user-profile-o"></i> Personal Information</a>
                        <a href="/guest-security" class="nav-link active"> <i class="icon-login-security-o"></i> Login & Security</a>
                        <a href="/guest-uploads" class="nav-link "> <i class="icon-upload-id"></i> Upload ID Proof</a>
                        <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a>
                        <a href="/guest-language " class="nav-link"> <i class="icon-lang-o"></i> Languages & Currency </a>
                        <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a>
                    </div>
                </div>

                
                <div class="profileContentRight">
					<form method="POST" action="<?php echo e(route('customer.update.password')); ?>">
						<?php echo csrf_field(); ?>
                    <div class="profileSettingTitle">
                        <h5>Login & Security</h5>
                        <p><?php echo e($customerInformation->about_me); ?></p>
                    </div>

                    
	              	

	              	<div class="seprateTitle br-b-0">
				      <h5 class="theme-color">Set Login password</h5>
				    </div>

				    <div class="row grid14">
				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>New Password</label>
				          <div class="passwordField">
				            <input type="password" name="password" placeholder="Enter password">
				            <button type="button" class="viewPass">
				              <i class="icon-eye"></i>
				            </button>
				          </div>
						   <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
								<span class="text-danger"><?php echo e($message); ?></span>
							<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
				        </div>
				      </div>

				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Confirm password</label>
				          <div class="passwordField">
				            <input type="password" name="password_confirmation" placeholder="Enter confirm password">
				            <button type="button" class="viewPass">
				              <i class="icon-eye"></i>
				            </button>
				          </div>
				        </div>
				      </div>
				    </div>

				    <hr class="seprateDivider mt-2" />


				    

				    <div class="deviceHistoryWrap mt-3">
				      <h5>Device History</h5>
				      <div class="deviceHistoryBlock">
				        <div class="label">Current Session</div>
				        <div class="value">20 November 2024 at 12 :10 PM</div>
				      </div>
				    </div>


				     
    

				    <div class="deviceHistoryWrap greenBox mt-3">
				      <h5>Social Account</h5>
				      <div class="deviceHistoryBlock">
				        <div class="label">Google</div>

				        <div class="d-flex align-items-center gap-3">
				          <span class="value color-dark">Connected</span>

				          <div class="switchBtn">
				            <input type="checkbox" id="google_connected" name="google_connected">
				            <label for="google_connected"></label>
				          </div>
				        </div>
				      </div>
				    </div>


				     

				    <div class="notesBlockWrap mt-3 mb-4">
				      <h6>Account</h6>
				      <div class="noteBlock">
				        <div class="cont">
				          <h5>Deactivate your account</h5>
				          <p>This action cannot be done</p>
				        </div>
				        <div class="btnWrap">
				          <button type="button" class="btn btn-dark">Deactivate</button>
				        </div>
				      </div>
				    </div>

				    <div class="btnWrap">
				      <button class="btn btn-dark mnW-134"  type="submit">Save</button>
				    </div>

					</form>

                </div>

            </div>

        </div>

    </div>
</div> -->



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {	
 setTimeout(() => {
            document.getElementById('successAlert').style.display = 'none';
        }, 3000);
});
$(document).ready(function () {

     $("#profileUpload").on("click", function () {
        $("#profileInput").click();
    });

    $("#profileInput").on("change", function (e) {
        let file = this.files[0];

        if (file) {
            $("#previewImage").attr("src", URL.createObjectURL(file));
        }

        $("#uploadForm").submit();
    });

});

$(document).on('click', '.viewPass', function () {

    const input = $(this).siblings('input');
    const icon  = $(this).find('i');

    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        icon.removeClass('icon-eye').addClass('icon-eye-off'); 
    } else {
        input.attr('type', 'password');
        icon.removeClass('icon-eye-off').addClass('icon-eye');
    }

});

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/apps/guest-security.blade.php ENDPATH**/ ?>