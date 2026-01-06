@extends('landing-pages.layouts.app') @section('content')

<style>
.profileImgBlock-top *::after {
    background: none !important;
    box-shadow: none !important;
}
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
.custom-select select.country-code-select, .nmSelect .custom-select select {
    min-width: 84px;
    height: 100%;
    border-width:0 1px 0 0;
    background-color: transparent;
    border-radius: 0px;
    padding-left: 14px;
    -webkit-appearance: none;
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
                                <a href="/guest-account" class="nav-link active"> <i class="icon-user-profile-o"></i> Personal Information</a>
                                <a href="/guest-security" class="nav-link"> <i class="icon-login-security-o"></i> Login & Security</a>
                                <a href="/guest-uploads" class="nav-link "> <i class="icon-upload-id"></i> Upload ID Proof</a>
                                <!-- <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a> -->
                                <!-- <a href="#" class="nav-link"> <i class="icon-notification-o"></i> Notification</a>
                                <a href="#" class="nav-link"> <i class="icon-payments-o"></i> Payments</a> -->
                                <a href="/guest-language" class="nav-link"> <i class="icon-lang-o"></i> Languages & Currency </a>
                                <!-- <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a> -->
                            </div>
                        </div>



                    </div>
                </div>
            </div>

            <div class="col-xl-9 col-lg-8">
                <div class="myProfileWrap mt-4 mt-lg-0">
                    <form action="" id="customer_profile">
                        <div class="myProfileBGBox">

                            {{-- RIGHT: page content --}}
                <div class="pfRightContWrap">


                    <div class="profileSettingTitle">
                        <h5>Personal Information</h5>
                        <p>{{$customerInformation->about_me}}</p>
                    </div>




                    <div class="row mt-4 grid14">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Legal Name</label>
                                <input type="text" name="legal_name" value="{{$customerInformation->full_name}}" placeholder="Enter legal name">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Preferred first name</label>
                                <input type="text" name="preferred_first_name" value="{{$customerInformation->first_name}}" placeholder="Enter Preferred first name">
                            </div>
                        </div>
                    </div>

                    <div class="row grid14">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" value="{{$customerInformation->email}}" placeholder="Enter your mail Address">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <div class="nmSelect">
                                    <div class="custom-select">
                                      <select name="phone_country_code">
                                        <option value="+91" {{ $customerInformation->phone_country_code == '+91' ? 'selected' : '' }}>🇮🇳(+91)</option>
                                        <option value="+1" {{ $customerInformation->phone_country_code == '+1' ? 'selected' : '' }}>🇺🇸(+1)</option>
                                        <option value="+44" {{ $customerInformation->phone_country_code == '+44' ? 'selected' : '' }}>🇬🇧(+44)</option>
                                    </select>
                                    </div>
                                    <input type="text" name="phone_number" value="{{$customerInformation->phone_number}}" placeholder="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="seprateTitle mt-2">
                        <h5>Residential Address</h5>
                    </div>

                    <div class="row mt-4 grid14">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Country</label>
                                <div class="custom-select">
                                   <select class="selectpicker" name="country">
                                        <option disabled value="">- Select Country -</option>

                                        <option value="India"
                                            {{ $customerInformation->country == 'India' ? 'selected' : '' }}>
                                            India
                                        </option>

                                        <option value="United States"
                                            {{ $customerInformation->country == 'Japan' ? 'selected' : '' }}>
                                            Japan
                                        </option>

                                        
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>District</label>
                                <div class="custom-select">
                                   <select class="selectpicker" name="district">
                                    <option disabled value="">- Select District -</option>

                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}"
                                            {{ $customerInformation->district == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row grid14">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>City</label>
                                <div class="custom-select">
                                    <select class=" selectpicker" name="city">
                                        <option disabled value="">- Select City -</option>
                                        <option value="Chandigarh" {{ $customerInformation->city == 'Chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                                        <option value="Delhi" {{ $customerInformation->city == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                        <option value="Tokyo" {{ $customerInformation->city == 'Tokyo' ? 'selected' : '' }}>Tokyo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Zipcode</label>
                                <input type="text" name="zipcode" value="{{$customerInformation->zipcode}}" placeholder="Enter Zipcode">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address_line"  placeholder="Enter your address">{{$customerInformation->address}}</textarea>
                    </div>

                   




                    {{-- IDENTITY VERIFICATION --}}
                    

                        <!-- <div class="seprateTitle">
                            <h5>Identity Verification</h5>
                        </div>

                        <div class="row grid14 mt-4">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Select your government id</label>
                                    <div class="custom-select">
                                        <select class="selectpicker" name="type">
                                            <option disabled value="">- Select -</option>
                                            <option value="passport">Passport</option>
                                            <option value="aadhaar">Aadhaar</option>
                                            <option value="driver_license">Driving License</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Upload an existing photo</label>

                                    <div class="uploadWrap">
                                        <span class="fileName">Id photo</span>
                                        <input id="idUpload" type="file" name="photo">
                                        <label for="idUpload" class="uploadBtn">Upload</label>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        
                    


                    {{-- EMERGENCY CONTACT --}}



                    <div class="seprateTitle mt-1">
                        <h5>Emergency Contact</h5>
                    </div>

                    <div class="row mt-4 grid14">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="emergancy_cont_name" value="{{$customerInformation->emergencyContact->name ?? ''}}" placeholder="Enter Name">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Relationship</label>
                                <input type="text" name="emergancy_cont_relationship" value="{{$customerInformation->emergencyContact->relationship ?? ''}}" placeholder="Enter relationship">
                            </div>
                        </div>
                    </div>

                    <div class="row grid14">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="emergancy_cont_email" value="{{$customerInformation->emergencyContact->email ?? ''}}" placeholder="Enter your mail Address">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <div class="nmSelect">
                                    <div class="custom-select">

                                     <select name="emergancy_country_code" class="form-control country-code-select">
                                        <option value="+91" {{ optional($customerInformation->emergencyContact)->emergancy_country_code == '+91' ? 'selected' : '' }}>
                                            (+91)
                                        </option>
                                        <option value="+1" {{ optional($customerInformation->emergencyContact)->emergancy_country_code == '+1' ? 'selected' : '' }}>
                                             (+1)
                                        </option>
                                        <option value="+44" {{ optional($customerInformation->emergencyContact)->emergancy_country_code == '+44' ? 'selected' : '' }}>
                                             (+44)
                                        </option>
                                    </select>
                                    </div>
                                    <input type="text" name="emergency_phone_number" value="{{$customerInformation->emergencyContact->phone ?? ''}}" placeholder="90000 00000">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Preferred Language</label>
                        <div class="custom-select">
                            <select class="selectpicker" name="emergancy_preferred_language">
                                <option disabled value="">- Select -</option>

                                <option value="English"
                                    {{ optional($customerInformation->emergencyContact)->preferred_language == 'English' ? 'selected' : '' }}>
                                    English
                                </option>

                                 <option value="Japanese"
                                    {{ optional($customerInformation->emergencyContact)->preferred_language == 'Japanese' ? 'selected' : '' }}>
                                    Japanese
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="btnWrap">
                        <button class="btn btn-dark mnW-110" id="customer_btn">Save</button>
                    </div>



                  

                   


                </div>
                        </div>
                    </form>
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
        <div class="profileEditBlock profileImgBlock-top" id="previewImage">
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
        <div class="pageTitle">
        <h4>Account Settings</h4>
        <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
      </div>

        <div class="container">
            <form action="" id="customer_profile">
            <div class="profileCard mt-0">

                {{-- LEFT: menu --}}
                <div class="profileSideBar">
                    <div class="profileSideTabs nav flex-column">
                        <a href="/guest-account" class="nav-link active"> <i class="icon-user-profile-o"></i> Personal Information</a>
                        <a href="/guest-security" class="nav-link"> <i class="icon-login-security-o"></i> Login & Security</a>
                        <a href="/guest-uploads" class="nav-link "> <i class="icon-upload-id"></i> Upload ID Proof</a>
                        <a href="/guest-privacy" class="nav-link"> <i class="icon-privacy-o"></i> Privacy</a>
                       
                        <a href="/guest-language" class="nav-link"> <i class="icon-lang-o"></i> Languages & Currency </a>
                        <a href="/guest-travel" class="nav-link"> <i class="icon-travel-work"></i> Travel for work</a>
                    </div>
                </div>

                

            </div>
            </form>
        </div>

    </div>
</div>
 -->


@endsection

@section('after-scripts')

<script>
   
$(document).ready(function () {	
 setTimeout(() => {
            document.getElementById('successAlert').style.display = 'none';
        }, 3000);
});

$(document).ready( function () {

    	
	    $('.countryPhoneSelect').selectpicker();
         var firstVal = $('.countryPhoneSelect option:first').val();

	    $('.countryPhoneSelect')
	        .siblings('.dropdown-toggle')
	        .find('.filter-option-inner-inner')
	        .text(firstVal);
	});

	$('.countryPhoneSelect').on('changed.bs.select', function () {
	    var selectedCode = $(this).val();
	    var btn = $(this).siblings('.dropdown-toggle');

	    btn.find('.filter-option-inner-inner').text(selectedCode);
	});

$(document).ready(function(){
		$('#customer_btn').on('click', function(e){
			 e.preventDefault();
         //   alert('customerinfo');
		let formData = $("#customer_profile").serializeArray();
		

		$.ajax({
            url: "/guest-customerinfo-save",
            type: "POST",
            data: formData,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            },
            success: function (response) {
               // alert("Profile saved!");
             $('select[name="emergancy_country_code"]').val(response.emergency_country_code).selectpicker('refresh');

                console.log(response);
               location.reload();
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
@endsection