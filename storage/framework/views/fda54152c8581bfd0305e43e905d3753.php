<?php
    $type = request()->segment(1);  // default to 'properties' if not set
    $type_name = __('messages.property_list.' . $type);
	
?>


<?php $__env->startSection('content'); ?>

<div id="responseMessage"></div>
<?php if($type == 'properties'): ?>   
   <div class="row">
       
        <div class="col-md-6 col-xl-3">

        	<div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle"><?php echo e(__('messages.property_list.total_properties')); ?></div>
                    <div class="revenueCardPricingBlock">
                        <div class="price"><?php echo e(@$propertyCount); ?> <?php echo e(__('messages.property_list.unit_text')); ?></div>
                        <div class="revenueRatio revenueRatioIcon">
                        	<iconify-icon icon="solar:home-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                	<?php if($propertyPercentageChange>0): ?>
                        <div class="lastView"><strong class="text-success fw-medium mb-0"><i class="ri-arrow-up-line"></i><?php echo e((int)@$propertyPercentageChange); ?>%</strong> <?php echo e(__('messages.property_list.vs_last_month')); ?></div>
					<?php else: ?>
						<div class="lastView"><strong class="text-danger fw-medium mb-0"><i class="ri-arrow-down-line"></i><?php echo e((int)@$propertyPercentageChange); ?>%</strong> <?php echo e(__('messages.property_list.vs_last_month')); ?></div>
					<?php endif; ?>	
                    
                    <a href="<?php echo e(route('properties.index', ['filter' => 'properties'])); ?>"><?php echo e(__('messages.property_list.see_details')); ?></a>
                </div>
            </div>


            <!-- <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 "></h4>
                            <p class="text-muted fw-medium fs-22 mb-0"></p>
                        </div>
                        <div>
                            
                        </div>
                    </div>
					
					
                    <div class="d-flex align-items-center justify-content-between mt-3">
					
                        <div>
                            <a href="" class="link-primary fw-medium"> <i
                                    class='ri-arrow-right-line align-middle'></i></a>

                        </div>
                    </div>
                </div>
            </div> -->
        </div>
		

							
							
        <div class="col-md-6 col-xl-3">

        	<div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle"><?php echo e(__('messages.property_list.unit_sold')); ?></div>
                    <div class="revenueCardPricingBlock">
                        <div class="price"><?php echo e(@$propertySoldCount); ?> <?php echo e(__('messages.property_list.unit_text')); ?></div>
                        <div class="revenueRatio revenueRatioIcon">
                        	<iconify-icon icon="solar:dollar-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                	<?php if($soldPropertyPercentageChange > 0): ?>
                        <div class="lastView"><strong class="text-success fw-medium mb-0"><i class="ri-arrow-up-line"></i><?php echo e((int)@$soldPropertyPercentageChange); ?>%</strong> <?php echo e(__('messages.property_list.vs_last_month')); ?></div>
					<?php else: ?>
						<div class="lastView"><strong class="text-danger fw-medium mb-0"><i class="ri-arrow-down-line"></i><?php echo e((int)@$soldPropertyPercentageChange); ?>%</strong> <?php echo e(__('messages.property_list.vs_last_month')); ?></div>
					<?php endif; ?>	
                    
                    <a href="<?php echo e(route('properties.index', ['filter' => 'sold'])); ?>"><?php echo e(__('messages.property_list.see_details')); ?></a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
        	<div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle"><?php echo e(__('messages.property_list.unit_rent')); ?></div>
                    <div class="revenueCardPricingBlock">
                        <div class="price"><?php echo e(@$propertyRentCount); ?> <?php echo e(__('messages.property_list.unit_text')); ?></div>
                        <div class="revenueRatio revenueRatioIcon">
                        	<iconify-icon icon="solar:key-minimalistic-square-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                	<?php if($rentPropertyPercentageChange > 0): ?>
                        <div class="lastView"><strong class="text-success fw-medium mb-0"><i class="ri-arrow-up-line"></i><?php echo e((int)@$rentPropertyPercentageChange); ?>%</strong> <?php echo e(__('messages.property_list.vs_last_month')); ?></div>
					<?php else: ?>
						<div class="lastView"><strong class="text-danger fw-medium mb-0"><i class="ri-arrow-down-line"></i><?php echo e((int)@$rentPropertyPercentageChange); ?>%</strong> <?php echo e(__('messages.property_list.vs_last_month')); ?></div>
					<?php endif; ?>	
                    
                    <a href="<?php echo e(route('properties.index', ['filter' => 'rent'])); ?>"><?php echo e(__('messages.property_list.see_details')); ?></a>
                </div>
            </div>


            
        </div>
    </div>
	<?php endif; ?>	
    

     <div class="card p-0 DashCard">
                <div class="card-header">
                	<div class="card-title">
		                <h5 class="mb-0 fs-17"><?php echo e(__('messages.property_list.all_title')); ?> <?php echo e($type_name); ?> <?php echo e(__('messages.property_list.list_title')); ?></h5>
		            </div>
                </div>
                <div class="card-body p-0">
	                <div class="table-responsive">
	                    <table class="table align-middle table-centered mb-0">
	                        <thead class="bg-light-subtle">
	                            <tr>
	                                <th style="width: 20px;">
	                                    <div class="form-check">
	                                        <input type="checkbox" class="form-check-input" id="customCheck1">
	                                        <label class="form-check-label color-dark" for="customCheck1"></label>
	                                    </div>
	                                </th>
	                               <th style="width: 250px;">
									<a class="color-dark" href="<?php echo e(request()->fullUrlWithQuery(['sort_by' => 'title', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'])); ?>">
										<?php echo e(__('messages.property_list.properties_photo_name')); ?>

										<?php if(request('sort_by') == 'title'): ?>
											<?php echo request('sort_order') == 'asc' ? '&#9650;' : '&#9660;'; ?>

										<?php endif; ?>
									</a>
								</th>
	                                <th><?php echo e(__('messages.property_list.rent_sale')); ?></th>
	                                <th><?php echo e(__('messages.property_list.bedrooms')); ?>	</th>
	                                <th><?php echo e(__('messages.property_list.bathrooms')); ?></th>
	                                <th><?php echo e(__('messages.property_list.status')); ?></th>
	                                <th><?php echo e(__('messages.property_list.verifide')); ?></th>
	                               
	                                <!-- <th><?php echo e(__('messages.property_list.listing_status')); ?></th> -->
	                                <th><?php echo e(__('messages.property_list.action')); ?></th>
	                            </tr>
	                        </thead>
	                        <tbody>
							
								<?php if(count($properties)>0): ?>
								<?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<?php 
									if (Auth::guard('customer')->check()) {
											$property_show_url = route('customer.properties.show', $property->id);
											$property_edit_url = route('customer.properties.edit', $property->id);
											$property_delete_url = route('customer.properties.destroy', $property->id);
										}else{
											$property_show_url = route('admin.properties.show', $property->id);
											$property_edit_url = route('listings.edit.step1', $property->id);
											$property_delete_url = route('admin.properties.destroy', $property->id);
																			
										}
									?>
	                            <tr>
	                                <td>
	                                    <div class="form-check">
	                                        <input type="checkbox" class="form-check-input" id="customCheck2">
	                                        <label class="form-check-label" for="customCheck2">&nbsp;</label>
	                                    </div>
	                                </td>
	                                <td style="width: 250px;">
									<div class="d-flex align-items-center gap-2">
										<div>
											<img src="<?php echo e($property->image_url); ?>" alt="property image"
												 class="avatar-md rounded border border-light border-3"
												 style="width: 50px; height: 50px; object-fit: cover;">
										</div>
										<div class="text-truncate" style="max-width: 170px;">
											<a href="#!" class="text-dark fw-medium fs-15 text-truncate d-inline-block" title="<?php echo e($property->title); ?>">
												<?php echo e(Str::limit($property->title, 40)); ?>

											</a>
										</div>
									</div>
								</td>
	                            
	                              <!-- <td><?php echo e(@$property->area ? $property->area . ' ft' : '---'); ?></td> -->
	                                <td><?php echo e(@$property->propertyType->name); ?></td>
	                               
	                                 <td>
	                                    <p class="mb-0"><?php echo e(@$property->bedrooms); ?></p>
	                                    
	                                </td>
	                                 <td><?php echo e(@$property->bathrooms); ?></td>
	                                  <td>Pending</td>
	                                <!-- <td> <span class=
	                                 "badge bg-success-subtle text-success py-1 px-2 fs-13"><?php echo e(@$property->propertyListingType->name); ?></span></td> -->
	                               
	                               
									
									<td>
										<!-- Verification Badge -->
										<?php if($property->is_verified): ?>
											<span class="badge badge-green"><?php echo e(__('messages.property_list.verified')); ?></span>
										<?php else: ?>
											<span class="badge bg-secondary-subtle text-secondary"><?php echo e(__('messages.property_list.unverified')); ?></span>
										<?php endif; ?>

										<!-- Review Status Badge -->
										<?php 
											$status = match($property->review_status) {
												'approved' => 'success',
												'rejected' => 'danger',
												'pending' => 'warning',default    => 'warning'
											};
											
										?>
									
									</td>
	                                
	                                <td>
	                                    <div class="tableActionWrap">
										<?php if(auth()->guard('admin')->check() || auth()->user()->hasPermission('property.publish')): ?>
											<a href="javascript:void(0);" 
											title="Property Review" data-id="<?php echo e($property->id); ?>" 
											data-value="<?php echo e($property->review_status); ?>" class="table-iconBtn review">
											<i class="iconoir-check-circle fs-20"></i>
											</a>
										<?php endif; ?>	
											<?php if($userServices > 0): ?>
												<?php if($property->is_featured == 1): ?>	
													<a href="javascript:void(0);"
													   data-url="<?php echo e(route('property-featured-listing')); ?>"
													   title="Unfeature Listing"
													   data-id="<?php echo e($property->id); ?>"
													   data-value="0"
													   class="featured table-iconBtn">
														<i class="iconoir-star fs-18 text-warning "></i>
													</a>
												<?php else: ?>
													<a href="javascript:void(0);"
													   data-url="<?php echo e(route('property-featured-listing')); ?>"
													   title="Feature Listing"
													   data-id="<?php echo e($property->id); ?>"
													   data-value="1"
													   class="featured table-iconBtn">
														<i class="iconoir-star fs-18 text-warning"></i>
													</a>
												<?php endif; ?>		
											<?php endif; ?>	
										<?php if($urgentTag > 0): ?>
												<?php if($property->is_urgent == 1): ?>	
													<a href="javascript:void(0);"
													   data-url="<?php echo e(route('property-urgent-tag')); ?>"
													   title="Remove Urgent Tag"
													   data-id="<?php echo e($property->id); ?>"
													   data-value="0"
													   class="urgentTag table-iconBtn">
														<i class="iconoir-flash fs-18 text-warning  "></i>
													</a>
												<?php else: ?>
													<a href="javascript:void(0);"
													   data-url="<?php echo e(route('property-urgent-tag')); ?>"
													   title="Add Urgent Tag"
													   data-id="<?php echo e($property->id); ?>"
													   data-value="1"
													   class="urgentTag table-iconBtn">
														<i class="iconoir-flash fs-18 text-warning"></i>
													</a>
												<?php endif; ?>		
											<?php endif; ?>
											<?php if(auth('customer')->user()): ?>
												<?php if($property->review_status != 'approved'): ?>
													 <a href="#" class="requestActiveProperty table-iconBtn" data-id="<?php echo e($property->id); ?>"
												 data-url="<?php echo e(route('request-active-property')); ?>" data-listing="<?php echo e($activeListings); ?>">
														<i class="iconoir-send fs-18"></i>
													</a>
												<?php endif; ?>	
											<?php endif; ?>		
	                                        <a href="<?php echo e($property_show_url); ?>" class="table-iconBtn">
												<i class="icon-eye1"></i>
											</a>

											<a href="<?php echo e($property_edit_url); ?>" class="table-iconBtn">
												<i class="icon-edit fs-18"></i>
											</a>

											<a href="#" data-url="<?php echo e($property_delete_url); ?>" class="delete table-iconBtn">
												<i class="icon-delete fs-18 text-danger"></i>
											</a>
	                                    </div>
	                                </td>

	                            </tr>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								<?php else: ?>
									<tr><td colspan="9" style="text-align:center"><?php echo e(__('messages.property_list.record_not_found')); ?></td></tr>
								<?php endif; ?>	
	                        </tbody>
	                    </table>
	                </div>
                </div>
                <!-- end table-responsive -->
                <div class="card-footer">
                    <div class="listingPaageiWrap">
                        <?php echo e($properties->links('pagination::bootstrap-5')); ?>

                    </div>
                </div>
            </div>
	
<div class="modal fade" id="propertyReviewModal" tabindex="-1">
    <div class="modal-dialog">
       <form action="<?php echo e(route('property-review')); ?>" method="POST" id="reviewForm">
	   <?php echo csrf_field(); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo e(__('messages.property_list.property_review')); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
			
					<div class="form-group mb-0">
						<input type="hidden" name="property_id" id="property_id">
					</div>
					<div class="form-check mb-2">
						<input class="form-check-input" type="radio" name="review_status" id="status_pending" value="pending">
						<label class="form-check-label" for="status_pending"><?php echo e(__('messages.property_list.pending')); ?></label>
					</div>

					<div class="form-check mb-2">
						<input class="form-check-input" type="radio" name="review_status" id="status_approved" value="approved">
						<label class="form-check-label" for="status_approved"><?php echo e(__('messages.property_list.approved')); ?></label>
					</div>

					<div class="form-check mb-2">
						<input class="form-check-input" type="radio" name="review_status" id="status_rejected" value="rejected">
						<label class="form-check-label" for="status_rejected"><?php echo e(__('messages.property_list.rejected')); ?></label>
					</div>
				
                </div>
                <div class="modal-footer justify-content-center">
                	<button type="button" class="btn btn-outline-dark sm mnW-110" data-bs-dismiss="modal"><?php echo e(__('messages.property_list.cancel_btn')); ?></button>
                    <button type="submit" class="btn btn-dark sm mnW-110"><?php echo e(__('messages.property_list.save_btn')); ?></button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('after-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	$('.review').click(function () {
        // Reset form and errors
        $('#reviewForm')[0].reset();
        $('#reviewForm .is-invalid').removeClass("is-invalid");
        $('#reviewForm .invalid-feedback').html("");
        $('#reviewForm .has-danger').removeClass("has-danger");

        // Get property ID and current review status
        var propertyId = $(this).data('id');
        var currentStatus = $(this).data('value'); // Should be: pending, approved, or rejected

        // Set hidden input
        $('#property_id').val(propertyId);

        // Set radio button checked for current value
        $('#reviewForm input[name="review_status"][value="' + currentStatus + '"]').prop('checked', true);

        // Show the modal
        var modal = new bootstrap.Modal(document.getElementById('propertyReviewModal'));
        modal.show();
    });
	$('.delete').on('click', function(e) {
        e.preventDefault();
        let url = $(this).data('url');
		Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
					url: url,  
					type: 'DELETE', 
					data: {
                    _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token here
                },
					success: function(response) {
						if(response.status == 'success'){
						$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
						location.reload();
						}						
					},
					error: function(xhr) {
					   // alert('Error: ' + xhr.responseJSON.message);  // Show error message
					}
				});
            }
        });
    });

	
	$('.featured').on('click', function(e) {
        e.preventDefault();
        let url = $(this).data('url');
        let id = $(this).data('id');
        let value = $(this).data('value');
		
		Swal.fire({
           title: 'Confirm Featured ',
			text: "Are you sure you want to featured this property?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, featured it!'
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
					url: url,  
					type: 'POST', 
					data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),id:id,value:value
                },
					success: function(response) {
						if(response.status == 'success'){
						$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
						location.reload();
						}						
					},
					error: function(xhr) {
					   alert('Error: ' + xhr.responseJSON.message); 
					}
				});
            }
        });
    });
	$('.urgentTag').on('click', function(e) {
        e.preventDefault();
        let url = $(this).data('url');
        let id = $(this).data('id');
        let value = $(this).data('value');
		
		Swal.fire({
           title: 'Confirm urgent tag added',
			text: "Are you sure you want to urgent tag add in this property?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes!'
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
					url: url,  
					type: 'POST', 
					data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),id:id,value:value
                },
					success: function(response) {
						if(response.status == 'success'){
						$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
						location.reload();
						}						
					},
					error: function(xhr) {
					   alert('Error: ' + xhr.responseJSON.message); 
					}
				});
            }
        });
    });
	$('.requestActiveProperty').on('click', function(e) {
        e.preventDefault();
        let url = $(this).data('url');
        let id = $(this).data('id');
        let listing = $(this).data('listing');
		//if(listing == 1){
		//	var text = 'You already have 1 approved property. If this property is approved, the currently approved one will
		//	be set to pending, and this one will become approved. Do you want to continue?';
		//}else{
			var text = 'Are you sure you want to send request for active this property?';
		//}
		Swal.fire({
           title: 'Confirm request send',
			text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes!'
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
					url: url,  
					type: 'POST', 
					data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),id:id
                },
					success: function(response) {
						if(response.status == 'success'){
						$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
						location.reload();
						}						
					},
					error: function(xhr) {
						Swal.fire({
						  icon: "error",
						  title: "",
						  text: xhr.responseJSON.message,
						  footer: ''
						});
					    
					}
				});
            }
        });
    });
	
	$('#reviewForm').on('submit', function (e) {
        e.preventDefault(); 
        var formData = new FormData(this);
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
			cache:false,
            contentType: false,
            processData: false,
            success: function (response) {
				if (response.status === 'success') {
					$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
					location.reload();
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
<?php echo $__env->make('layouts.vertical', [
    'title' => $type_name . '' . __('messages.property_list.title'),
    'subTitle' => 'Real Estate'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/property/list.blade.php ENDPATH**/ ?>