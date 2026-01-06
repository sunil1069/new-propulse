<?php $__env->startSection('content'); ?>
<style>
.btn.btn-outline-primary{
    background-color: rgb(186.4, 82.4, 82.4);
    color: #FFE;
	margin-top: 31px;
}

</style>
<div class="contarea-main">
	<div class="container">
		<div class="pageTitleHeader">
			<div class="pageTitle">
				<h4>My Profile</h4>
				<p> <?php echo e($customer->about_me ?? 'No description added yet.'); ?></p>
			</div>
		</div>

		<div class="row mb-5 grid14">
			<div class="col-xl-3 col-lg-4">
				<div class="myProfileSide">
					<div class="myProfileBGBox">
						<div class="profileEditBlock">
							<?php
								$img = $customer->profile_image 
								? asset('storage/customer/'.$customer->profile_image)
								: asset('images/customer/default.png');
							?>

							<div class="img">
								 <img id="previewImage" src="<?php echo e($img); ?>" 
									class="img-fluid rounded-circle mb-3" 
									style="width:150px;height:150px;object-fit:cover" 
									alt="Customer Image">
								<button class="profileUploadBtn" id="profileUpload"><i class="icon-camera"></i></button>
								<form id="uploadForm" action="<?php echo e(route('customer.updateImage')); ?>" method="POST" enctype="multipart/form-data">
									<?php echo csrf_field(); ?>
									<input type="file" id="profileInput" name="profile_image" accept="image/*" style="display:none;">
								</form>
							</div>

							<div class="cont">
								<h5><?php echo e($customer->full_name); ?></h5>
								<p><?php echo e($customer->profession); ?></p>
								<div class="loc"><?php echo e($customer->live_place ?: ''); ?></div>
							</div>
						</div>

						<div class="btnWrap flex-wrap">
							<a class="btn btn-outline-dark arrowBtn w-100" href="#">Go to account settings</a>
							<a class="btn btn-outline-dark arrowBtn w-100" href="#">Add your Government Id</a>
						</div>
					</div>

					<div class="myProfileBGBox">
						<?php
						  if (is_array($customer->interests)) {
								$interests = $customer->interests;
							} 
							
						?>	
						<div class="interestBlock">
							<h5>Interest In</h5>
							<div class="interestTagsWrap">
								<?php if(!empty($interests)): ?>	
									<?php $__currentLoopData = $interests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<span><?php echo e($interest); ?></span>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								<?php else: ?>
									<span>No interests added</span>
								<?php endif; ?>
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-9 col-lg-8">
				<form action="" id="customer_profile">
					<div class="myProfileWrap mt-4 mt-lg-0">
						<div class="myProfileBGBox">
							<div class="profileSecTitle">
								<h5>My Profile</h5>
							</div>

							<div class="form-group">
								<label>About Me</label>
								<textarea placeholder="Self Intro" name="about_me"><?php echo e(($customer->about_me ?? '')); ?></textarea>
							</div>

							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label>Tell us what your profession is</label>
										<input type="text" name="profession" id="profession" value="<?php echo e($customer->profession); ?>" placeholder="Enter your profession " />
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label>Where I've always wanted to go</label>
										<input type="text" name="destination" id="destination" value="<?php echo e($customer->destination); ?>" placeholder="Enter your destination " />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label>My most useless skill</label>
										<input type="text" name="uses_less_kill" id="uses_less_kill" value="uses_less_kill" placeholder="Enter your useless skill " />
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label>Do you have any pets in your life?</label>
										<div class="custom-select">
											<select class="selectpicker" name="pets">
												<option>- Select -</option>
												   <option value="No"  <?php echo e($customer->pets == 'No' ? 'selected' : ''); ?>>No</option>
													<option value="Dog" <?php echo e($customer->pets == 'Dog' ? 'selected' : ''); ?>>Dog</option>
													<option value="Cat" <?php echo e($customer->pets == 'Cat' ? 'selected' : ''); ?>>Cat</option>
												
												
											</select>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label>Show the decade I was born</label>
										<div class="custom-select">
											<select class="selectpicker" name="born_decade">
												<option>- Select -</option>
												  <option value="1950" <?php echo e($customer->born_decade == '1950' ? 'selected' : ''); ?>>1975</option>
													<option value="1960" <?php echo e($customer->born_decade == '1960' ? 'selected' : ''); ?>>1976</option>
													<option value="1970" <?php echo e($customer->born_decade == '1970' ? 'selected' : ''); ?>>1977</option>
													<option value="1980" <?php echo e($customer->born_decade == '1980' ? 'selected' : ''); ?>>1985</option>
													<option value="1990" <?php echo e($customer->born_decade == '1990' ? 'selected' : ''); ?>>1990</option>
													<option value="2000" <?php echo e($customer->born_decade == '2000' ? 'selected' : ''); ?>>2000</option>
													<option value="2010" <?php echo e($customer->born_decade == '2010' ? 'selected' : ''); ?>>2008</option>
													<option value="2020" <?php echo e($customer->born_decade == '2020' ? 'selected' : ''); ?>>2009</option>
											</select> 
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label>Where I went to school</label>
										<input type="text" name="went_to_school" id="went_to_school" value="<?php echo e($customer->went_to_school); ?>"  placeholder="Enter" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label>What do you spend too much time doing?</label>
										<input type="text" name="spend_time" id="spend_time" value="<?php echo e($customer->spend_time); ?>" placeholder="I spend too much time..." />
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label>Languages you speak</label>
										<div class="custom-select">
											<select class="selectpicker" name="languages">
												<option>- Select -</option>
												  <option value="English"  <?php echo e($customer->languages == 'English' ? 'selected' : ''); ?>>English</option>
												<option value="Japanese" <?php echo e($customer->languages == 'Japanese' ? 'selected' : ''); ?>>Japanese</option>
												<option value="Spanish"  <?php echo e($customer->languages == 'Spanish' ? 'selected' : ''); ?>>Spanish</option>
												
												
											</select>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label>Where you live</label>
										<div class="custom-select">
											<select class="selectpicker" name="live_place">
												<option value="">- Select -</option>
												<option value="India" <?php echo e($customer->live_place == 'India' ? 'selected' : ''); ?>>India</option>
												<option value="Japan" <?php echo e($customer->live_place == 'Japan' ? 'selected' : ''); ?>>Japan</option>
												<option value="United States" <?php echo e($customer->live_place == 'United States' ? 'selected' : ''); ?>>United States</option>
												<option value="Canada" <?php echo e($customer->live_place == 'Canada' ? 'selected' : ''); ?>>Canada</option>
												<option value="United Kingdom" <?php echo e($customer->live_place == 'United Kingdom' ? 'selected' : ''); ?>>United Kingdom</option>
												
											</select>
										</div>
									</div>
								</div>
							</div>


						<div class="profileSecTitle mt-2">
							<h5>My Interest</h5>
						</div>

						<div class="interestMainWrap">
							<div class="interestTagsWrap selectedInterestWrap">
								 <?php if(!empty($customer->interests)): ?>
									<?php $__currentLoopData = $customer->interests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<span><?php echo e($interest); ?></span>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								<?php endif; ?>
							</div>


							<div class="form-group mb-2 mt-3">
								<label>Select your interest</label>
							</div>

							<div class="interestTagsWrap InterestWrap">
								<span>Food Scenes</span>
								<span>Live Music</span>
								<span>Films</span>
								<span>Shopping</span>
								<span>Reading</span>
								<span>Fitness</span>
								<span>Live Sports</span>
								<span>Theatre</span>
								<span>Swimming Pool</span>
								<span>Walking</span>
							</div>

							
								<div class="row g-2">
									<div class="col-lg-4">
										<button type="button" id="customer_btn" class="btn btn-outline-primary save w-100">Save</button>
									</div>
									
								</div>
						</div>
					</div>
				</div>
			</form>	
			</div>

		</div>
	</div>
</div>




<?php $__env->stopSection(); ?>

<?php $__env->startSection('after-scripts'); ?>
<script>
	$(document).on('click', '.InterestWrap span', function() {
    	$(this).appendTo('.selectedInterestWrap');
	});

	$(document).on('click', '.selectedInterestWrap span', function() {
	    $(this).appendTo('.InterestWrap');
	});

	$(document).ready(function(){
		$('#customer_btn').on('click', function(e){
			 e.preventDefault();

		let formData = $("#customer_profile").serializeArray();
		let interests = [];
        $(".selectedInterestWrap span").each(function () {
            interests.push($(this).text());
        });	 	
		formData.push({ name: "interests", value: JSON.stringify(interests) });

		$.ajax({
            url: "/guest-profile-save",
            type: "POST",
            data: formData,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            },
            success: function (response) {
                alert("Profile saved!");
                console.log(response);
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        });


		});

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

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/landing-pages/profile.blade.php ENDPATH**/ ?>