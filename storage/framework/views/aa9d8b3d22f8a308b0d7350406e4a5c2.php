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
.previewBox {
    display: none;
}

.previewImg {
    width: 100%;
    height: 200px;
    object-fit: cover;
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


		    <!-- 
			<?php if(session('success')): ?>
			    <div class="alert alert-success alert-dismissible fade show" role="alert">
			        <?php echo e(session('success')); ?>

			        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			    </div>
			<?php endif; ?> -->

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
                                <a href="/guest-security" class="nav-link "> <i class="icon-login-security-o"></i> Login & Security</a>
                                <a href="/guest-uploads" class="nav-link active"> <i class="icon-upload-id"></i> Upload ID Proof</a>
                                 <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a>
                                <!-- <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a>-->
                                <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a> 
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
					<form action="<?php echo e(route('upload.id.proof')); ?>" method="POST" enctype="multipart/form-data">
						<?php echo csrf_field(); ?>
                    <div class="profileSettingTitle">
                        <h5>Upload ID Proof</h5>
                        <p><?php echo e($customerInformation->about_me); ?></p>
                    </div>

                    <div class="form-group mt-4 mb-0">
		                <label class="mb-0">Choose an ID Type</label>
		                <div class="smallText">We’ll need you to add an official government ID. This step helps make sure you’re really you.</div>

		                <div class="uploadIdType">
		                	<div class="custom-select">
	                            <select name="id_type" class="selectpicker" title="- Select -">
	                                <option value="Driving Licence">Driving Licence</option>
	                                <option value="Passport">Passport</option>
	                                <option value="Pancard">Pancard</option>
	                            </select>
	                        </div>
	                        <div class="btnWrap">
		                        <button class="btn btn-dark mnW-110" disabled>Add</button>
		                    </div>
		                </div>	                
	              	</div>

	              	<div class="idUploadBlock">
		              	<div class="seprateTitle br-b-0">
			                <h5 class="color-brown font-size14">Upload Images for your driving licence</h5>
			                <p class="subText font-size13">Make sure your photos aren’t blurry and the front of your driving licence clearly shows your face.</p>
			            </div>

			            <div class="row grid14">
		                  <div class="col-md-6">
		                  	<div class="form-group mb-0">
		                  		<label class="font-size14">Front View</label>
		                  		<div class="upload-pane file-drop position-relative idUploadWrap">
			                      <!-- <input type="file" name="images[]" class="upload-input" accept="image/*"> -->
								  <input type="file" name="id_images[front]" accept="image/*">
			                      <div class="cont text-center">
			                        <span class="icon-img icon"></span>
			                        <div class="upload-text">
			                          Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
			                        </div>
			                        <p class="upload-format">Supported Format: JPEG &amp; PNG</p>
			                      </div>
			                       <div class="previewBox">
								        <img class="previewImg" src="" alt="" />
								        <div class="preivewBtnWrap">
								        	<button type="button" class="preview" data-bs-toggle="modal" data-bs-target="#uploadPreviewModal"><i class="icon-eye1"></i>Preview</button>
								        	<button type="button" class="removeImgBtn"><i class="icon-delete"></i>Delete</button>
								        </div>
								    </div>
			                    </div>
		                  	</div>
		                  </div>
		                  <div class="col-md-6 mt-4 mt-md-0">
		                  	<div class="form-group mb-0">
		                  		<label class="font-size14">Front View</label>
			                    <div class="upload-pane file-drop position-relative  idUploadWrap">
			                      <!-- <input type="file" name="images[]" class="upload-input" accept="image/*"> -->
								   <input type="file" name="id_images[back]" accept="image/*">
			                      <div class="cont text-center">
			                        <span class="icon-img icon"></span>
			                        <div class="upload-text">
			                          Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
			                        </div>
			                        <p class="upload-format">Supported Format: JPEG &amp; PNG</p>
			                      </div>
			                      <div class="previewBox">
								        <img class="previewImg" src="" alt="" />
								        <div class="preivewBtnWrap">
								        	<button type="button" class="preview" data-bs-toggle="modal" data-bs-target="#uploadPreviewModal"><i class="icon-eye1"></i>Preview</button>
								        	<button type="button" class="removeImgBtn"><i class="icon-delete"></i>Delete</button>
								        </div>
								    </div>
			                    </div>
			                </div>
		                  </div>
		                </div>
		            </div>

	              	<div class="btnWrap mt-4">
                        <button type="submit" class="btn btn-dark mnW-134">Save </button>
                    </div>




	              	<hr class="seprateDivider">

	              	<div class="notesBlockWrap mb-4">
			            <h5>Notes</h5>
			            <div class="noteBlock">
			                <div class="cont">
			                    <p>To help protect your personal info, <strong class="fw-600">don’t submit your Aadhaar or your UIDAI ID card or number.</strong> Instead, you can submit a <a href="#" class="theme-color text-decoration-underline">driving licence, PAN ID or passport.</a></p>
			                </div>
			                
			            </div>
			        </div>
					</form>

                </div>
            		</div>
            	</div>
            </div>
		</div>
	</div>
</div>
<div class="profileBannerWrap">
	<?php if(session('success')): ?>
    <div class="alert alert-success" id="successAlert">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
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
</div>



<div class="guest-account-settings-wrap">
    <div class="contentArea-center">
        <!-- <div class="pageTitle">
        <h4>Account Settings</h4>
        <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
      </div> -->

        <div class="container">

            <div class="profileCard mt-0">

                
                <div class="profileSideBar">
                    <div class="profileSideTabs nav flex-column">
                        <a href="/guest-account" class="nav-link "> <i class="icon-user-profile-o"></i> Personal Information</a>
                        <a href="/guest-security" class="nav-link"> <i class="icon-login-security-o"></i> Login & Security</a>
                        <a href="/guest-uploads" class="nav-link active"> <i class="icon-upload-id"></i> Upload ID Proof</a>
                        <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a>
                        <!-- <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a> -->
                        <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a>
                        <a href="/guest-language" class="nav-link"> <i class="icon-lang-o"></i> Languages & Currency </a>
                        <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a>
                    </div>
                </div>

                
                <div class="profileContentRight">
					<form action="<?php echo e(route('upload.id.proof')); ?>" method="POST" enctype="multipart/form-data">
						<?php echo csrf_field(); ?>
                    <div class="profileSettingTitle">
                        <h5>Upload ID Proof</h5>
                        <p><?php echo e($customerInformation->about_me); ?></p>
                    </div>

                    <div class="form-group mt-4 mb-0">
		                <label class="mb-0">Choose an ID Type</label>
		                <div class="smallText">We’ll need you to add an official government ID. This step helps make sure you’re really you.</div>

		                <div class="uploadIdType">
		                	<div class="custom-select">
	                            <select name="id_type" class="selectpicker" title="- Select -">
	                                <option value="Driving Licence">Driving Licence</option>
	                                <option value="Passport">Passport</option>
	                                <option value="Pancard">Pancard</option>
	                            </select>
	                        </div>
	                        <div class="btnWrap">
		                        <button class="btn btn-dark mnW-110" disabled>Add</button>
		                    </div>
		                </div>	                
	              	</div>

	              	<div class="idUploadBlock">
		              	<div class="seprateTitle br-b-0">
			                <h5 class="color-brown font-size14">Upload Images for your driving licence</h5>
			                <p class="subText font-size13">Make sure your photos aren’t blurry and the front of your driving licence clearly shows your face.</p>
			            </div>

			            <div class="row grid14">
		                  <div class="col-md-6">
		                  	<div class="form-group mb-0">
		                  		<label class="font-size14">Front View</label>
		                  		<div class="upload-pane file-drop position-relative idUploadWrap">
			                      <!-- <input type="file" name="images[]" class="upload-input" accept="image/*"> -->
								  <input type="file" name="id_images[front]" accept="image/*">
			                      <div class="cont text-center">
			                        <span class="icon-img icon"></span>
			                        <div class="upload-text">
			                          Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
			                        </div>
			                        <p class="upload-format">Supported Format: JPEG &amp; PNG</p>
			                      </div>
			                       <div class="previewBox">
								        <img class="previewImg" src="" alt="" />
								        <div class="preivewBtnWrap">
								        	<button type="button" class="preview" data-bs-toggle="modal" data-bs-target="#uploadPreviewModal"><i class="icon-eye1"></i>Preview</button>
								        	<button type="button" class="removeImgBtn"><i class="icon-delete"></i>Delete</button>
								        </div>
								    </div>
			                    </div>
		                  	</div>
		                  </div>
		                  <div class="col-md-6 mt-4 mt-md-0">
		                  	<div class="form-group mb-0">
		                  		<label class="font-size14">Front View</label>
			                    <div class="upload-pane file-drop position-relative  idUploadWrap">
			                      <!-- <input type="file" name="images[]" class="upload-input" accept="image/*"> -->
								   <input type="file" name="id_images[back]" accept="image/*">
			                      <div class="cont text-center">
			                        <span class="icon-img icon"></span>
			                        <div class="upload-text">
			                          Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
			                        </div>
			                        <p class="upload-format">Supported Format: JPEG &amp; PNG</p>
			                      </div>
			                      <div class="previewBox">
								        <img class="previewImg" src="" alt="" />
								        <div class="preivewBtnWrap">
								        	<button type="button" class="preview" data-bs-toggle="modal" data-bs-target="#uploadPreviewModal"><i class="icon-eye1"></i>Preview</button>
								        	<button type="button" class="removeImgBtn"><i class="icon-delete"></i>Delete</button>
								        </div>
								    </div>
			                    </div>
			                </div>
		                  </div>
		                </div>
		            </div>

	              	<div class="btnWrap mt-4">
                        <button type="submit" class="btn btn-dark mnW-134">Save </button>
                    </div>




	              	<hr class="seprateDivider">

	              	<div class="notesBlockWrap mb-4">
			            <h5>Notes</h5>
			            <div class="noteBlock">
			                <div class="cont">
			                    <p>To help protect your personal info, <strong class="fw-600">don’t submit your Aadhaar or your UIDAI ID card or number.</strong> Instead, you can submit a <a href="#" class="theme-color text-decoration-underline">driving licence, PAN ID or passport.</a></p>
			                </div>
			                
			            </div>
			        </div>
					</form>

                </div>

            </div>

        </div>

    </div>
</div>


<div class="modal fade" id="uploadPreviewModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog uploadPreviewModal">
    <div class="modal-content">
      
      <div class="modal-body">
      	<div class="uploadPreviewWrap">
      		<h5>Preview Front View</h5>
      		<div class="img">
				<img class="modalPreviewImg" src="" alt="" />
			</div>
      	</div>
      	<div class="btnWrap justify-content-center">
      		<button type="button" class="btn btn-dark mnW-134" data-bs-dismiss="modal">Ok</button>	
      	</div>
        
      </div>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('after-scripts'); ?>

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


		$('.idUploadWrap .upload-input').on('change', function () {

	    let parent = $(this).closest('.idUploadWrap');
	    let file = this.files[0];

	    if (file) {
	        let reader = new FileReader();

	        reader.onload = function (e) {
	            parent.addClass('active'); 
	            parent.find('.previewImg').attr('src', e.target.result);
	        };

	        reader.readAsDataURL(file);
	    }
	});

	$('.removeImgBtn').on('click', function () {
	    let parent = $(this).closest('.idUploadWrap');

	    parent.removeClass('active');    
	    parent.find('.previewImg').attr('src', ''); 
	    parent.find('.upload-input').val(''); 
	});

	$('.uploadIdType .selectpicker').on('changed.bs.select', function () {
    
    var value = $(this).val();
    var parentDiv = $(this).closest('.profileContentRight').find('.idUploadBlock'); 

    if (value) {
        parentDiv.slideDown();   
    } else {
        
    }

});


$(document).ready(function () {

    $('input[type="file"]').on('change', function () {

        var file = this.files[0];
        if (!file) return;

        var reader = new FileReader();
        var $wrapper = $(this).closest('.idUploadWrap');

        reader.onload = function (e) {
            $wrapper.find('.previewImg').attr('src', e.target.result);
            $wrapper.find('.previewBox').show();
            $wrapper.find('.cont').hide();
        };

        reader.readAsDataURL(file);
    });

    $('.removeImgBtn').on('click', function () {
        var $wrapper = $(this).closest('.idUploadWrap');
        $wrapper.find('input[type="file"]').val('');
        $wrapper.find('.previewImg').attr('src', '');
        $wrapper.find('.previewBox').hide();
        $wrapper.find('.cont').show();
    });

});

$(document).ready(function () {

    $('.preview').on('click', function () {

        var $wrapper = $(this).closest('.idUploadWrap');
        var imgSrc = $wrapper.find('.previewImg').attr('src');

        if (imgSrc) {
            $('.modalPreviewImg').attr('src', imgSrc);
        }
    });

});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/apps/uploads.blade.php ENDPATH**/ ?>