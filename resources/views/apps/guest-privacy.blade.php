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


<div class="profileBannerWrap">
	@if (session('success'))
    <div class="alert alert-success" id="successAlert">
        {{ session('success') }}
    </div>
	@endif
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
</div>


<div class="guest-account-settings-wrap">
    <div class="contentArea-center">
       
        <div class="container">

            <div class="profileCard mt-0">

                {{-- LEFT: menu --}}
                <div class="profileSideBar">
                    <div class="profileSideTabs nav flex-column">
                        <a href="/guest-account" class="nav-link"> <i class="icon-user-profile-o"></i> Personal Information</a>
                        <a href="/guest-security" class="nav-link"> <i class="icon-login-security-o"></i> Login & Security</a>
                        <a href="/guest-uploads" class="nav-link"> <i class="icon-upload-id"></i> Upload ID Proof</a>
                        <a href="/guest-privacy" class="nav-link active"> <i class="icon-privacy-o"></i> Privacy</a>
                        <!-- <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a>
                        <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a> -->
                        <a href="/guest-language " class="nav-link"> <i class="icon-lang-o"></i> Languages & Currency </a>
                        <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a>
                    </div>
                </div>

                {{-- RIGHT: page content --}}
					<div class="profileContentRight">

						<div class="profileSettingTitle">
							<h5>Privacy</h5>
							<p>Lorem ipsum is placeholder text commonly industries.</p>
						</div>

						
						<form id="guestPrivacyFormA" action="{{ route('guest-privacy-save') }}" method="POST">
							@csrf

							<div class="boxBorder mb-1">
								<div class="privacyRow">
									<div class="cont">
										<h5>Read Receipts</h5>
										<p>Show people when I’ve read their messages</p>
									</div>
									<div class="switchBtn">
										<input type="checkbox" name="read_receipts" value="1" {{ $privacy && $privacy->read_receipts ? 'checked' : '' }}>
										<label>Btn</label>
									</div>
								</div>

								<div class="privacyRow">
									<div class="cont">
										<h5>Include my listing(s) in search engine</h5>
										<p>Turning this on means search engines, like Google, will display your listing page(s) in search results.</p>
									</div>
									<div class="switchBtn">
										<input type="checkbox" name="include_listings_in_search" value="1" {{ $privacy && $privacy->include_listings_in_search ? 'checked' : '' }}>
										<label>Btn</label>
									</div>
								</div>
							</div>

							<div class="privacyRow br-b-0 pb-0">
								<div class="cont">
									<h5 class="fs-16">Reviews</h5>
									<p>Choose what’s shared when you write a review.</p>
								</div>
							</div>

							<div class="boxBorder mb-3">
								<div class="privacyRow">
									<div class="cont">
										<h5>Show my home city & country</h5>
										<p>Ex. City & Country</p>
									</div>
									<div class="switchBtn">
										<input type="checkbox" name="show_home_city_country" value="1" {{ $privacy && $privacy->show_home_city_country ? 'checked' : '' }}>
										<label>Btn</label>
									</div>
								</div>

								<div class="privacyRow">
									<div class="cont">
										<h5>Show my trip type</h5>
										<p>Ex. stayed with kids or pets</p>
									</div>
									<div class="switchBtn">
										<input type="checkbox" name="show_trip_type" value="1" {{ $privacy && $privacy->show_trip_type ? 'checked' : '' }}>
										<label>Btn</label>
									</div>
								</div>

								<div class="privacyRow">
									<div class="cont">
										<h5>Show my length of stay</h5>
									</div>
									<div class="switchBtn">
										<input type="checkbox" name="show_length_of_stay" value="1" {{ $privacy && $privacy->show_length_of_stay ? 'checked' : '' }}>
										<label>Btn</label>
									</div>
								</div>

								<div class="privacyRow">
									<div class="cont">
										<h5>Show my booked services</h5>
									</div>
									<div class="switchBtn">
										<input type="checkbox" name="show_booked_services" value="1" {{ $privacy && $privacy->show_booked_services ? 'checked' : '' }}>
										<label>Btn</label>
									</div>
								</div>
							</div>
							<div class="privacyRow br-b-0 pb-0 pt-1">
								<div class="cont"><h5>Privacy</h5></div>
							</div>

							<div class="row grid14 mb-3 mt-1">
								<div class="col-md-6">
									<button type="button" class="btn btn-outline-secondary btnGrey arrowBtn w-100">Request My personal Data</button>
								</div>
								<div class="col-md-6">
									<button type="button" class="btn btn-outline-secondary btnGrey arrowBtn w-100">Delete My Account</button>
								</div>
							</div>
							<div class="btnWrap">
								<button type="submit" class="btn btn-dark mnW-134">Save</button>
							</div>
						</form>
					

						<hr class="seprateDivider">

						<div class="notesBlockWrap mb-3">
							<h5>Notes</h5>
							<div class="noteBlock">
								<div class="cont">
									<p>Japanbnb is committed to keeping your data protected.</p>
								</div>
							</div>
						</div>

					</div>


            </div>

        </div>

    </div>
</div>


@endsection

@section('after-scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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