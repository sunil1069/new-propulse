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

							<button class="profileUploadBtn" id="profileUpload">
								<i class="icon-camera"></i>
							</button>

						
					<form id="uploadForm" action="{{ route('customer.profileupdateImage') }}" method="POST" enctype="multipart/form-data" style="display:none;">
						@csrf
						<input type="file" id="profileInput" name="profile_image" accept="image/*">
					</form>
						</div>

						<div class="cont">
							<h5>{{ $customerInformation->full_name }}</h5>
							<p>{{ $customerInformation->email }}</p>
						</div>
					</div>


                         {{-- LEFT: menu --}}
                        <div class="profileSideBar">
                            <div class="profileSideBarTitle">Settings</div>
                            <div class="profileSideTabs nav flex-column">
                                <a href="/guest-account" class="nav-link"> <i class="icon-user-profile-o"></i> Personal Information</a>
                                <a href="/guest-security" class="nav-link "> <i class="icon-login-security-o"></i> Login & Security</a>
                                <a href="/guest-uploads" class="nav-link "> <i class="icon-upload-id"></i> Upload ID Proof</a>
                                 <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a> 
                                <!-- <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a> -->
                                <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a>
                                <a href="/guest-language" class="nav-link  active"> <i class="icon-lang-o"></i> Languages & Currency </a>
                                <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a> 
                            </div>
                        </div>



                    </div>
                </div>
            </div>
            <div class="col-xl-9 col-lg-8">
            	<div class="myProfileWrap mt-4 mt-lg-0 h-100">
            		<div class="myProfileBGBox h-100">
            			<div class="pfRightContWrap">
            				

                    <div class="profileSettingTitle">
                        <h5>Languages & Currency</h5>
                        <p>Choose your preferred language, currency and time zone.</p>
                    </div>
					<form id="guestLanguageForm" action="{{ route('guest-language-save') }}" method="POST">
					@csrf
                    
	              	<div class="row grid14 mt-4">
				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Preferred Language</label>
				          <div class="custom-select customSelect">
				           <select name="preferred_language" class="selectpicker" title="- Select Language -">
								<option value="en" {{ ($language && $language->preferred_language == 'en') ? 'selected' : '' }}>English</option>
								<option value="hi" {{ ($language && $language->preferred_language == 'hi') ? 'selected' : '' }}>Hindi</option>
								<option value="ja" {{ ($language && $language->preferred_language == 'ja') ? 'selected' : '' }}>Japanese</option>
							</select>
				          </div>
				        </div>
				      </div>

				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Preferred Currency</label>
				          <div class="custom-select customSelect">
				            <select name="preferred_currency" class="selectpicker" title="- Select Currency -">
								<option value="INR" {{ ($language && $language->preferred_currency == 'INR') ? 'selected' : '' }}>INR</option>
								<option value="USD" {{ ($language && $language->preferred_currency == 'USD') ? 'selected' : '' }}>USD</option>
								<option value="JPY" {{ ($language && $language->preferred_currency == 'JPY') ? 'selected' : '' }}>JPY</option>
							</select>
				          </div>
				        </div>
				      </div>

				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Time Zone</label>
				          <div class="custom-select customSelect">
				            <select name="time_zone" class="selectpicker" title="- Select Time Zone -">
								<option value="Asia/Kolkata" {{ ($language && $language->time_zone == 'Asia/Kolkata') ? 'selected' : '' }}>Asia/Kolkata</option>
								<option value="Asia/Tokyo" {{ ($language && $language->time_zone == 'Asia/Tokyo') ? 'selected' : '' }}>Asia/Tokyo</option>
								<option value="UTC" {{ ($language && $language->time_zone == 'UTC') ? 'selected' : '' }}>UTC</option>
							</select>
				          </div>
				        </div>
				      </div>
				    </div>

	              	<div class="btnWrap">
                        <button  type="submit" class="btn btn-dark mnW-134">Save </button>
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
</div> -->

<!-- <div class="guest-account-settings-wrap">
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
                        <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a>
                        <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a> 
                        <a href="/guest-language " class="nav-link active"> <i class="icon-lang-o"></i> Languages & Currency </a>
                        <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a>
                    </div>
                </div>

                {{-- RIGHT: page content --}}
                <div class="profileContentRight">

                    <div class="profileSettingTitle">
                        <h5>Languages & Currency</h5>
                        <p>Choose your preferred language, currency and time zone.</p>
                    </div>

                    
	              	<div class="row grid14 mt-4">
				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Preferred Language</label>
				          <div class="custom-select customSelect">
				            <select name="preferred_language" class="selectpicker" title="- Select Language -">
				              <option value="en">English</option>
				              <option value="hi">Hindi</option>
				              <option value="ja">Japanese</option>
				            </select>
				          </div>
				        </div>
				      </div>

				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Preferred Currency</label>
				          <div class="custom-select customSelect">
				            <select name="preferred_currency" class="selectpicker" title="- Select Currency -">
				              <option value="INR">INR</option>
				              <option value="USD">USD</option>
				              <option value="JPY">JPY</option>
				            </select>
				          </div>
				        </div>
				      </div>

				      <div class="col-lg-6">
				        <div class="form-group">
				          <label>Time Zone</label>
				          <div class="custom-select customSelect">
				            <select name="time_zone" class="selectpicker" title="- Select Time Zone -">
				              <option value="Asia/Kolkata">Asia/Kolkata</option>
				              <option value="Asia/Tokyo">Asia/Tokyo</option>
				              <option value="UTC">UTC</option>
				            </select>
				          </div>
				        </div>
				      </div>
				    </div>

	              	<div class="btnWrap">
                        <button class="btn btn-dark mnW-134">Save </button>
                    </div>

                   

                </div>

            </div>

        </div>

    </div>
</div> -->
@endsection
@section('after-scripts')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


<!-- bootstrap-select (LAST) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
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

$('#guestPrivacyForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: "{{ route('guest-privacy-save') }}",
        type: "POST",
        data: $(this).serialize(),
        success: function (res) {
			console.log(res);
            alert(res.message);
        },
        error: function () {
            alert('Something went wrong');
        }
    });
});


</script>