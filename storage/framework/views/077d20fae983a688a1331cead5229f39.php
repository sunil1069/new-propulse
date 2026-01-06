<?php if(session('success')): ?>
				<div class="alert alert-success alert-dismissible fade show" role="alert" id="success-message">
					<?php echo e(session('success')); ?>

					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
				
				<script>
					setTimeout(function () {
						var alert = document.getElementById('success-message');
						if (alert) {
							// Bootstrap 5 dismiss
							var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
							bsAlert.close();
						}
					}, 3000); 
				</script>
			<?php endif; ?>
<?php if(session('error')): ?>
		<div class="alert alert-danger alert-dismissible fade show" role="alert" id="error-message">
		<?php echo e(session('error')); ?>

		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		<script>
					setTimeout(function () {
						var alert = document.getElementById('success-message');
						if (alert) {
							// Bootstrap 5 dismiss
							var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
							bsAlert.close();
						}
					}, 3000); 
				</script>
<?php endif; ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/layouts/partials/message.blade.php ENDPATH**/ ?>