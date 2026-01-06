@extends('landing-pages.layouts.app')
@section('content')


<div class="profileBannerWrap">
    <div class="container">
        <div class="profileEditBlock profileImgBlock-top">
            <div class="img">
                <img id="previewImage" src="assets/images/profile-thumb.png" alt="Customer Image">
                <button class="profileUploadBtn" id="profileUpload"><i class="icon-camera"></i></button>
            </div>
            <div class="cont">
                <h5>Kaddin Vaccaro</h5>
                <p>kadin829@gmail.com</p>
            </div>
        </div>
    </div>
</div>


<div class="guest-account-settings-wrap">
    <div class="contentArea-center">
       
        <div class="container">

            <div class="profileCard mt-0">

                {{-- LEFT: menu --}}
                <div class="profileSideBar">
                    <div class="profileSideTabs nav flex-column">
                        <a href="/guest-account" class="nav-link "> <i class="icon-user-profile-o"></i> Personal Information</a>
                        <a href="/guest-security" class="nav-link"> <i class="icon-login-security-o"></i> Login & Security</a>
                        <a href="/guest-uploads" class="nav-link "> <i class="icon-upload-id"></i> Upload ID Proof</a>
                        <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a>
                        <!-- <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a>
                        <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a> -->
                        <a href="/guest-language " class="nav-link"> <i class="icon-lang-o"></i> Languages & Currency </a>
                        <a href="/guest-travel" class="nav-link active"> <i class="icon-travel-work"></i> Travel for work</a>
                    </div>
                </div>

                {{-- RIGHT: page content --}}
                <div class="profileContentRight">

                    <div class="profileSettingTitle">
                        <h5>Travel for work</h5>
                        <p>Lorem ipsum is placeholder text commonly industries.</p>
                    </div>

                    
	              	<div class="form-group mt-4">
		                <label class="mb-0">Join Japanbnb for work</label>
		                <div class="smallText">Add your work email to get seamless expensing and exclusive offers on work trips.</div>

		                <input type="text" placeholder="Enter email address" value="" name="">
	              	</div>

	              	<div class="btnWrap">
				      <button class="btn btn-dark mnW-134">Save</button>
				    </div>

				    <hr class="seprateDivider">

	              	<div class="notesBlockWrap mb-4">
			            <h5>Notes</h5>
			            <div class="noteBlock">
			                <div class="cont">
			                	<h5>Simplified Expensing</h5>
			                    <p>We'll send work trip receipts to your work inbox for easy expensing.</p>
			                </div>
			            </div>
			            <div class="noteBlock">
			                <div class="cont">
			                	<h5>Trip Description</h5>
			                    <p>Add an expense code and business purpose to work trips.</p>
			                </div>
			            </div>
			        </div>

                   

                </div>

            </div>

        </div>

    </div>
</div>


@endsection