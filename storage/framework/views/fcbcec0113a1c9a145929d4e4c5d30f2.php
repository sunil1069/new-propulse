<header>
    <div class="topbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <div class="d-flex align-items-center gap-2">
                    <!-- Menu Toggle Button -->
                    <div class="topbar-item">
                        <button type="button" class="button-toggle-menu topbar-button">
                            <i class="iconoir-menu fs-24"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <!-- App Search-->
                    <form class="app-search d-none d-md-block me-auto">
                        <div class="position-relative">
                            <input type="search" class="form-control rounded-pill border-0" placeholder="Search..."
                                autocomplete="off" value="">
                            <i class="iconoir-search search-widget-icon"></i>
                        </div>
                    </form>

                    <!-- Language Switcher -->
                    <div class="topbar-item dropdown">
                        <button class="topbar-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php if(app()->getLocale() == 'ja'): ?>
                                <span class="ms-1">🇯🇵 JA</span>
                            <?php else: ?>
                                <span class="ms-1">🇬🇧 EN</span>
                            <?php endif; ?>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo e(route('change.language', 'en')); ?>">
                                    🇬🇧 English
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo e(route('change.language', 'ja')); ?>">
                                    🇯🇵 日本語
                                </a>
                            </li>
                        </ul>
                    </div>




                    <!-- Theme Color (Light/Dark) -->
                    <div class="topbar-item">
                        <button type="button" class="topbar-button" id="light-dark-mode">
                            <i class="iconoir-half-moon fs-24 light-mode"></i>
                            <i class="iconoir-sun-light fs-24 dark-mode"></i>
                        </button>
                    </div>


                    <!-- Notification -->
                    <div class="dropdown topbar-item">
                        <button type="button" class="topbar-button" id="page-header-notifications-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="iconoir-bell-notification fs-24"></i>
                        </button>
                        <div class="dropdown-menu py-0 dropdown-lg dropdown-menu-end"
                            aria-labelledby="page-header-notifications-dropdown">
                            <div class="p-3 border-top-0 border-start-0 border-end-0 border-dashed border">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="m-0 fs-16 fw-semibold"> Notifications</h6>
                                    </div>
                                    <div class="col-auto">
                                        <a href="javascript: void(0);" class="text-dark text-decoration-underline">
                                            <small>Clear All</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div data-simplebar style="max-height: 280px;">
                                <!-- Item -->
                                <!--<a href="javascript:void(0);" class="dropdown-item py-3 border-bottom text-wrap">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <img src="<?php echo e(asset('/images/users/avatar-1.jpg')); ?>"
                                                class="img-fluid me-2 avatar-sm rounded-circle" alt="avatar-1" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0"><span class="fw-medium">Josephine Thompson
                                                </span>commented on admin panel <span>" Wow 😍! this admin looks good
                                                    and awesome design"</span></p>
                                        </div>
                                    </div>
                                </a>
                               
                                <a href="javascript:void(0);" class="dropdown-item py-3 border-bottom">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm me-2">
                                                <span class="avatar-title bg-soft-info text-info fs-20 rounded-circle">
                                                    D
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 fw-semibold">Donoghue Susan</p>
                                            <p class="mb-0 text-wrap">
                                                Hi, How are you? What about our next meeting
                                            </p>
                                        </div>
                                    </div>
                                </a>
                               
                                <a href="javascript:void(0);" class="dropdown-item py-3 border-bottom">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <img src="<?php echo e(asset('/images/users/avatar-3.jpg')); ?>"
                                                class="img-fluid me-2 avatar-sm rounded-circle" alt="avatar-3" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 fw-semibold">Jacob Gines</p>
                                            <p class="mb-0 text-wrap">
                                                Answered to your comment on the cash flow forecast's graph 🔔.
                                            </p>
                                        </div>
                                    </div>
                                </a>
                               
                                <a href="javascript:void(0);" class="dropdown-item py-3 border-bottom">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm me-2">
                                                <span
                                                    class="avatar-title bg-soft-warning text-warning fs-20 rounded-circle">
                                                    <iconify-icon icon="solar:leaf-broken"></iconify-icon>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 fw-semibold text-wrap">You have received <b>20</b> new
                                                messages in the
                                                conversation</p>
                                        </div>
                                    </div>
                                </a>
                                
                                <a href="javascript:void(0);" class="dropdown-item py-3 border-bottom">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <img src="<?php echo e(asset('/images/users/avatar-5.jpg')); ?>"
                                                class="img-fluid me-2 avatar-sm rounded-circle" alt="avatar-5" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 fw-semibold">Shawn Bunch</p>
                                            <p class="mb-0 text-wrap">
                                                Commented on Admin
                                            </p>
                                        </div>
                                    </div>
                                </a>-->
                            </div>
                            <div class="text-center py-3">
                               <!-- <a href="javascript:void(0);" class="btn btn-primary btn-sm">View All Notification <i
                                        class="iconoir-arrow-right ms-1"></i></a>-->
                            </div>
                        </div>
                    </div>

                
					 <?php
                     
					if (Auth::guard('customer')->check()) {
						$name = auth('customer')->user()->full_name;
						$change_password_url = url('customer/change-password');
						$profile_url = url('guest-profile');
						$logout_url = route('customer.logout');
					} elseif (Auth::check()) {
						$name = auth()->user()->name;
						$change_password_url = url('change-password');
						$profile_url = url('profile');
						$logout_url = route('logout');
					} else {
						$name = 'Guest';
						$change_password_url = '#';
						$profile_url = '#';
						$logout_url = '#';
					}
				?> 
               


				<!-- User -->
				<div class="dropdown topbar-item">
					<a type="button" class="topbar-button" id="page-header-user-dropdown"
						data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<span class="d-flex align-items-center">
							<img class="rounded-circle" width="32" src="<?php echo e(asset('/images/users/avatar-1.jpg')); ?>"
								alt="avatar-3">
						</span>
					</a>
					<div class="dropdown-menu dropdown-menu-end">
						<h6 class="dropdown-header">Welcome <?php echo e($name); ?>!</h6>

						<a class="dropdown-item" href="<?php echo e($change_password_url); ?>">
							<iconify-icon icon="solar:lock-keyhole-broken"
								class="align-middle me-2 fs-18"></iconify-icon>
							<span class="align-middle">Change Password</span>
						</a>
					
                        <?php if(Auth::guard('web')->check()): ?>
                            <?php if(auth('web')->user()->hasPermission('settings')): ?>
                                <a class="dropdown-item" href="<?php echo e(url('/settings')); ?>">
                                    <iconify-icon icon="solar:settings-outline"
                                        class="align-middle me-2 fs-18"></iconify-icon>
                                    <span class="align-middle">Setting</span>
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>


						<a class="dropdown-item" href="<?php echo e($profile_url); ?>">
							<iconify-icon icon="solar:user-linear"
								class="align-middle me-2 fs-18"></iconify-icon>
							<span class="align-middle">Profile</span>
						</a>

						<div class="dropdown-divider my-1"></div>

						<a class="dropdown-item text-danger" href="javascript:void(0);"
							onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
							<iconify-icon icon="solar:logout-3-broken"
								class="align-middle me-2 fs-18"></iconify-icon>
							<span class="align-middle">Logout</span>
						</a>

						<form id="logout-form" action="<?php echo e($logout_url); ?>" method="POST" class="d-none">
							<?php echo csrf_field(); ?>
						</form>
					</div>
				</div>

                </div>
            </div>
        </div>
    </div>
</header>
<?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/layouts/partials/topbar.blade.php ENDPATH**/ ?>