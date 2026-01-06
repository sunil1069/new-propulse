<?php $__env->startSection('content'); ?>
  <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 ">Total Listings</h4>
                            <p class="text-muted fw-medium fs-22 mb-0"><?php echo e(@$totalListings); ?> Unit</p>
                        </div>
                        <div>
                           <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 ">Active Listings</h4>
                            <p class="text-muted fw-medium fs-22 mb-0"><?php echo e(@$activeListings); ?> Unit</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
					
                </div>
            </div>
        </div>		
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 ">Pending Approvals</h4>
                            <p class="text-muted fw-medium fs-22 mb-0"><?php echo e(@$pendingListings); ?> Unit</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                               <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewListingModal">
								<i class="iconoir-plus"></i> Add New Listing
							</button>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
    </div>
	
 
	
<!-- Add Modal -->
<div class="modal fade" id="addNewListingModal" tabindex="-1">
    <div class="modal-dialog">
       
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Listing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
				<p>Do you have your title number?</p>
                    <div class="d-flex gap-3">
                        <button class="btn btn-success title_yes">Yes</button>
                        <button class="btn btn-danger title_no">No</button>
                    </div>
                    <div class="mt-3 title_block d-none">
						<label for="titleNumber">Enter Title Number:</label>
						<input type="text" id="titleNumber" name="titleNumber" class="form-control">
					</div>
					<div class="mt-3 url_block d-none">
						<a href="https://auth.mlhud.go.ug/auth/realms/nalisep-realm/protocol/openid-connect/auth?client_id=nalisep-portal-mobile&redirect_uri=https%3A%2F%2Fugnlis.mlhud.go.ug%2Fpublic%3F_gl%3D1*1azakzp*_ga*MTQwNTEyMTcxMS4xNzUxNTIyNDUx*_ga_3H4RT1RW4C*czE3NTE1MjI0NTEkbzEkZzAkdDE3NTE1MjI0NTEkajYwJGwwJGgw&state=62d34cb3-07d5-4d1c-a2ba-f64cea8708db&response_mode=query&response_type=code&scope=openid&nonce=357a9293-5411-40fb-a191-5e0c803c8ca9&ui_locales=en" target="_blank" class="btn btn-link title_url">
							Search your title on Uganda National Land Information System (UgNLIS)
						</a>
					</div>
					
						
					
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline-primary continue d-none">Continue</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('after-scripts'); ?>
<script>
$(document).ready(function () {
    let destinationUrl = "https://dev.proppulse.io/customer/properties/create";
   $('#addNewListingModal').on('shown.bs.modal', function () {
        // Reset all sections
        $('.title_block').addClass('d-none');
        $('.url_block').addClass('d-none');
        $('.continue').addClass('d-none');
        $('#titleNumber').val('');
        $('.title_yes, .title_no').closest('.d-flex').removeClass('d-none');
    });
    // YES button click
    $('.title_yes').on('click', function () {
        $('.title_block').removeClass('d-none');
        $('.continue').removeClass('d-none');
        $('.title_yes, .title_no').closest('.d-flex').addClass('d-none'); // Hide Yes/No buttons
        $('.url_block').addClass('d-none'); // Hide URL block in case of switching
    });

    // NO button click
    $('.title_no').on('click', function () {
        $('.url_block').removeClass('d-none');
        $('.continue').removeClass('d-none');
        $('.title_yes, .title_no').closest('.d-flex').addClass('d-none'); // Hide Yes/No buttons
        $('.title_block').addClass('d-none'); // Hide Title input in case of switching
    });

    // CONTINUE button click
    $('.continue').on('click', function () {
        if (!$('.title_block').hasClass('d-none')) {
            // User clicked YES
            let title = $('#titleNumber').val().trim();
            if (title === '') {
                alert("Please enter your title number.");
                return;
            }
            window.location.href = destinationUrl + "?title=" + encodeURIComponent(title);
        } else if (!$('.url_block').hasClass('d-none')) {
            // User clicked NO
            let ugNLISurl = $('.title_url').attr('href');
            window.open(ugNLISurl, '_blank');
			location.reload();
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vertical', ['title' => 'Customer Dashboard', 'subTitle' => 'Dashboard'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/customer-panel/dashboard/index.blade.php ENDPATH**/ ?>