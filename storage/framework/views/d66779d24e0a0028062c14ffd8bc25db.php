<!DOCTYPE html>
<html lang="en">
<head>
    <title>Japan BNB</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <link rel="shortcut icon" href="<?php echo e(asset('assets/images/touch/favIcon.png')); ?>">

    <!-- CSS Files -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/stylesheet/bootstrap.css')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/stylesheet/icon.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/stylesheet/slick.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/stylesheet/custom-style.css')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
</head>
<style>
.profileMenuSide {
    position: fixed;
    top: 0;
    right: 0;
    width: 300px; 
    height: 100%;
    background: #fff;
    transform: translateX(100%); 
    transition: transform 0.3s ease;
    z-index: 9999;
}

.profileMenuSide.open {
    transform: translateX(0); 
}


</style>
<body>
<div class="mainWrapper">
                <?php
					if (Auth::guard('customer')->check()) {
						
						$logout_url = route('customer.logout');
					} elseif (Auth::check()) {
						
						$logout_url = route('logout');
					} else {
					
						$logout_url = '#';
					}
				?>
<header id="header" class="topNav">
    <div class="container">
        <div class="menuMainwrap">
            <div class="navBrand">
                <a href="<?php echo e(url('/')); ?>"><img src="<?php echo e(asset('assets/images/Japan-BNB-logo.png')); ?>" alt=""></a>
            </div>

            <div class="headMenuWrap">
                <div class="headMenuSideLink">
                    <ul>
                        <li><a href="<?php echo e(route('search')); ?>">Browse Stays</a></li>
                        <li><a href="#">JConcierge</a></li>
                        <li><a href="#">Become a Host</a></li>
                        <li><a href="#">How It Works</a></li>
                    </ul>
                </div>
                <div class="sideSocialIcon">
                                <div class="langSelect">
                                    <span class="icon icon-world"></span>
                                    <select class="selectpicker" data-width="fit"  data-live-search="false" id="langSelect" onchange="changeLanguage(this)">
                                        <option value="en" data-content='English <span>EN</span>' <?php echo e(app()->getLocale() == 'en' ? 'selected' : ''); ?>>EN </option>
                                        <option value="ja" data-content='Japanese <span>JA</span>' <?php echo e(app()->getLocale() == 'ja' ? 'selected' : ''); ?>>JA</option>
                                    </select>
                                </div>
                        <div class="headNotificationBlock">
                            <button class="dropdown-toggle" type="button" id="notificationDropdown" data-bs-toggle="dropdown">
                                <i class="icon-notification"></i>
                            </button>
                        </div>

                        <div class="headProfileBlock">
                    
                            <form id="user-logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                <?php echo csrf_field(); ?>
                            </form>

                      
                       
                            <!-- <button class="dropdown-toggle" type="button" data-bs-toggle="modal" data-bs-target="#propPulse-login-modal">
                                <img src="<?php echo e(asset('assets/images/profile-img.png')); ?>" class="rounded-circle" width="40" height="40" />
                            </button>  -->
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#propPulse-login-modal">Login</a></li>
                            </ul>
                        
                </div>

                <div class="propPulse-navigation-quick propPulse-user-menu-container mr-2">
                    <?php if(Auth::guard('customer')->check() || Auth::check()): ?>
                        
                        <a href="<?php echo e(url('/customer/dashboard')); ?>" class="propPulse-filled-btn propPulse-submission-btn">
                            <i class="fa-solid fa-user"></i> Dashboard
                        </a>
                    <?php else: ?>
                        
                        <a href="<?php echo e(route('login')); ?>" class="propPulse-filled-btn propPulse-submission-btn">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    <?php endif; ?>
                </div>



                   <button class="responsive-button">
                        <span></span>
                    </button>   <!---->
                </div>
            </div>
        </div>
    </div>

    <div class="profileMenuSide">
        <div class="d-flex align-items-center justify-content-end">
            <button class="menu-close-button"><span class="icon-cross"></span></button> 
        </div>
        <div class="menuTitle">Main Menu</div>
        <div class="profileMenuSideList">
            <ul>
                <li><a href="/guest-profile"><i class="icon-my-profile"></i>My Profile</a></li>
                <li><a href="/guest-bookings"><i class="icon-booking"></i>Booking History</a></li>
                <li><a href="/guest-wishlist"><i class="icon-wishlist"><svg xmlns="http://www.w3.org/2000/svg" width="17.43" height="15.875" viewBox="0 0 17.43 15.875"><path id="Vector_-_2025-12-03T162530.015" data-name="Vector - 2025-12-03T162530.015" d="M9.115,3.705,8.43,2.8A4.251,4.251,0,0,0,5.058,1,4.052,4.052,0,0,0,1,5.058a4.009,4.009,0,0,0,.685,2.254c.73,1.091,7.43,8.115,7.43,8.115m0-11.722L9.8,2.8A4.251,4.251,0,0,1,13.173,1,4.052,4.052,0,0,1,17.23,5.058a4.009,4.009,0,0,1-.685,2.254c-.73,1.091-7.43,8.115-7.43,8.115" transform="translate(-0.4 -0.4)" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2"/> </svg></i>Wishlist / Saved Properties</a></li>
                <li><a href="/guest-messages"><i class="icon-messages"></i>Messages</a></li>
                <li><a href="#"><i class="icon-transaction"></i>Our Transactions</a></li>
                <li><a href="/guest-account"><i class="icon-accounts"></i>Account Settings</a></li>
                <li><a href="#"><i class="icon-review-rating"></i>Reviews & Ratings</a></li>
                
               <li>
                <a href="javascript:void(0);"
							onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
							<i class="icon-logout"></i>
							<span class="align-middle">Logout</span>
						</a>
                        	<form id="logout-form" action="<?php echo e($logout_url); ?>" method="POST" class="d-none">
							<?php echo csrf_field(); ?>
						</form>


                </li>
            </ul>
        </div>
    </div>
</header>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
  
<script>
document.addEventListener("DOMContentLoaded", () => {
  const btn  = document.querySelector(".responsive-button");
  const menu = document.querySelector(".profileMenuSide");
  const close = document.querySelector(".menu-close-button");
  if (!btn || !menu || !close) return;

  btn.addEventListener("click", (e) => {
    e.stopPropagation();
    menu.classList.toggle("open");
  });
  close.addEventListener("click", (e) => {
    e.stopPropagation();
    menu.classList.remove("open");
  });
  document.addEventListener("click", (e) => {
    if (menu.classList.contains("open") && !menu.contains(e.target) && !btn.contains(e.target)) {
      menu.classList.remove("open");
    }
  });
});

function changeLanguage(select) {
        const lang = select.value;
        const url = "<?php echo e(route('change.language', ':lang')); ?>".replace(':lang', lang);
        window.location.href = url;
}
 

</script>
<?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/landing-pages/layouts/header.blade.php ENDPATH**/ ?>