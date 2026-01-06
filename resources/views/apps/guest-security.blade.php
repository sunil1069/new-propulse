@extends('landing-pages.layouts.app')
@section('content')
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


        @if (session('success'))
			<div class="alert alert-success" id="successAlert">
				{{ session('success') }}
			</div>
		@endif


		    {{-- SUCCESS MESSAGE --}}
			@if (session('success'))
			    <div class="alert alert-success alert-dismissible fade show" role="alert">
			        {{ session('success') }}
			        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			    </div>
			@endif

		<div class="row mb-5 grid14">
            <div class="col-xl-3 col-lg-4">
            	<div class="myProfileSide">
                    <div class="myProfileBGBox">
                        @php
							$img = $customerInformation->profile_image 
							? asset('storage/customer/'.$customerInformation->profile_image)
							: asset('images/customer/default.png');
						@endphp
                        <div class="profileEditBlock">
                            <div class="img">
                                 <img id="previewImage" src="{{ $img }}" class="img-fluid rounded-circle mb-3" alt="Customer Image">
                                <button class="profileUploadBtn" id="profileUpload"><i class="icon-camera"></i></button>
                                 <form id="uploadForm" action="{{ route('customer.profileupdateImage') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="file" id="profileInput" name="profile_image" accept="image/*" style="display:none;">
                                </form>
                            </div>

                            <div class="cont">
                                <h5>{{$customerInformation->full_name}}</h5>
                                <p>{{$customerInformation->email}}</p>
                            </div>
                        </div>


                         {{-- LEFT: menu --}}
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
					<form method="POST" action="{{ route('customer.update.password') }}">
						@csrf
                    <div class="profileSettingTitle">
                        <h5>Login & Security</h5>
                        <p>{{$customerInformation->about_me}}</p>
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
						   @error('password')
								<span class="text-danger">{{ $message }}</span>
							@enderror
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


				    {{-- DEVICE HISTORY --}}

				    <div class="deviceHistoryWrap mt-3">
				      <h5>Device History</h5>
				      <div class="deviceHistoryBlock">
				        <div class="label">Current Session</div>
				        <div class="value">20 November 2024 at 12 :10 PM</div>
				      </div>
				    </div>


				     {{-- SOCIAL ACCOUNT --}}
    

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


				     {{-- ACCOUNT / DEACTIVATE --}}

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

		 @php
			$img = $customerInformation->profile_image 
			? asset('storage/customer/'.$customerInformation->profile_image)
			: asset('images/customer/default.png');
		@endphp
        <div class="profileEditBlock profileImgBlock-top">
            <div class="img">
                <img id="previewImage" src="{{ $img }}" alt="Customer Image">
                 <button class="profileUploadBtn" id="profileUpload"><i class="icon-camera"></i></button>
				  <form id="uploadForm" action="{{ route('customer.profileupdateImage') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<input type="file" id="profileInput" name="profile_image" accept="image/*" style="display:none;">
				  </form>
            </div>
            <div class="cont">
                <h5>{{$customerInformation->full_name}}</h5>
                <p>{{$customerInformation->email}}</p>
            </div>
        </div>
    </div>
</div> -->


<!-- <div class="guest-account-settings-wrap">
    <div class="contentArea-center">
       {{-- SUCCESS MESSAGE --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
        <div class="container">

            <div class="profileCard mt-0">

                {{-- LEFT: menu --}}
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

                {{-- RIGHT: page content --}}
                <div class="profileContentRight">
					<form method="POST" action="{{ route('customer.update.password') }}">
						@csrf
                    <div class="profileSettingTitle">
                        <h5>Login & Security</h5>
                        <p>{{$customerInformation->about_me}}</p>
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
						   @error('password')
								<span class="text-danger">{{ $message }}</span>
							@enderror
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


				    {{-- DEVICE HISTORY --}}

				    <div class="deviceHistoryWrap mt-3">
				      <h5>Device History</h5>
				      <div class="deviceHistoryBlock">
				        <div class="label">Current Session</div>
				        <div class="value">20 November 2024 at 12 :10 PM</div>
				      </div>
				    </div>


				     {{-- SOCIAL ACCOUNT --}}
    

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


				     {{-- ACCOUNT / DEACTIVATE --}}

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

@endsection