@extends('layouts.vertical', ['title' => 'Account Settings', 'subTitle' => 'Personal Information'])


@section('content')


 

  <!-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> -->
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">


  
 
</head>

<body>

  <div class="mainWrap">
    <div class="contentArea-center">
      <!-- <div class="pageTitle">
        <h4>Account Settings</h4>
        <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
      </div> -->

      {{-- Flash / Errors --}}
      @if (session('status'))
          <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
          <div class="alert alert-danger">
              <ul class="mb-0">
                  @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif

      <div class="profileCard mt-0">

        {{-- LEFT: menu --}}
        <div class="profileSideBar">
          <div class="profileSideTitle mb-2">Menu</div>

          <div class="profileSideTabs nav flex-column">
             <a href="{{ route('account.personal.edit') }}"
              class="nav-link {{ request()->routeIs('account.personal.*') ? 'active' : '' }}">
              <i class="icon-user-profile-o"></i> Personal Information
            </a>

            <a href="{{ route('account.security.edit') }}"
              class="nav-link {{ request()->routeIs('account.security.*') ? 'active' : '' }}">
              <i class="icon-login-security-o"></i> Login & Security
            </a>

            <a href="{{ route('account.privacy.edit') }}"
              class="nav-link {{ request()->routeIs('account.privacy.*') ? 'active' : '' }}">
              <i class="icon-privacy-o"></i> Privacy
            </a>

            <a href="{{ route('account.notifications.edit') }}"
              class="nav-link {{ request()->routeIs('account.notifications.*') ? 'active' : '' }}">
              <i class="icon-notification-o"></i> Notification
            </a>

            <a href="{{ route('account.payments.edit') }}"
              class="nav-link {{ request()->routeIs('account.payments.*') ? 'active' : '' }}">
              <i class="icon-payments-o"></i> Payments
            </a>

            <a href="{{ route('account.localization.edit') }}"
              class="nav-link {{ request()->routeIs('account.localization.*') ? 'active' : '' }}">
              <i class="icon-lang-o"></i> Languages & Currency
            </a>


            {{-- Travel for work – when you add it --}}
            {{-- <a href=""
               class="nav-link {{ request()->routeIs('account.work-travel.*') ? 'active' : '' }}">
               <i class="icon-travel-work"></i> Travel for work
            </a> --}}
          </div>
        </div>

        {{-- RIGHT: page content --}}
        <div class="profileContentRight">
          

  <div class="profileSettingTitle">
    <h5>Personal Information</h5>
    <p>Lorem ipsum is placeholder text commonly industries.</p>
  </div>

  {{-- PROFILE + ADDRESS --}}
  <form class="mt-3" method="POST"
        action="{{ route('account.personal.profile.update') }}"
        enctype="multipart/form-data">
    @csrf

    <div class="profileImgUploadBlock mt-3">
      <div class="img">
        <img src="{{ @$profile->avatar_path
                    ? asset('storage/'.@$profile->avatar_path)
                    : asset('assets/images/profile-thumb.png') }}" />
      </div>
      <div class="cont">
        <label class="btn btn-dark mb-1">
          Upload New Photo
          <input type="file" name="avatar" class="d-none">
        </label>
        <div class="text">Allowed JPG, PNG or GIF. Max size of 800k</div>
      </div>
    </div>

    <div class="row mt-4 grid14">
      <div class="col-lg-6">
        <div class="form-group">
          <label>Legal Name</label>
          <input type="text" name="legal_name"
                 value="{{ old('legal_name',@$profile->legal_name) }}"
                 placeholder="Enter legal name">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label>Preferred first name</label>
          <input type="text" name="preferred_first_name"
                 value="{{ old('preferred_first_name',@$profile->preferred_first_name) }}"
                 placeholder="Enter Preferred first name">
        </div>
      </div>
    </div>

    <div class="row grid14">
      <div class="col-lg-6">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email"
                 value="{{ old('email',@$profile->email ?? auth()->user()->email) }}"
                 placeholder="Enter your mail Address">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label>Phone Number</label>
          <div class="nmSelect">
            <div class="customSelect">
              <select name="phone_country_code"
                      class="form-select selectpicker countryPhoneSelect">
                @php
                    $code = old('phone_country_code',@$profile->phone_country_code ?? '+91');
                @endphp
                <option value="+91" data-flag="🇮🇳" data-code="+91"
                    {{ $code === '+91' ? 'selected' : '' }}>India</option>
                <option value="+1" data-flag="🇺🇸" data-code="+1"
                    {{ $code === '+1' ? 'selected' : '' }}>United States</option>
                <option value="+44" data-flag="🇬🇧" data-code="+44"
                    {{ $code === '+44' ? 'selected' : '' }}>United Kingdom</option>
              </select>
            </div>
            <input type="text" name="phone_number"
                   value="{{ old('phone_number',@$profile->phone_number) }}"
                   placeholder="90000 00000">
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
          <div class="customSelect">
            <select class="select-picker selectpicker" name="country">
              <option disabled value="">- Select Country -</option>
              <option value="India" {{ old('country',@$profile->country)=='India'?'selected':'' }}>India</option>
              <option value="United States" {{ old('country',@$profile->country)=='United States'?'selected':'' }}>United States</option>
              <option value="United Kingdom" {{ old('country',@$profile->country)=='United Kingdom'?'selected':'' }}>United Kingdom</option>
            </select>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label>District</label>
          <div class="customSelect">
            <select class="select-picker selectpicker" name="district">
              <option disabled value="">- Select State -</option>
              <option value="Punjab" {{ old('district',@$profile->district)=='Punjab'?'selected':'' }}>Punjab</option>
              <option value="UP" {{ old('district',@$profile->district)=='UP'?'selected':'' }}>UP</option>
              <option value="UK" {{ old('district',@$profile->district)=='UK'?'selected':'' }}>UK</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="row grid14">
      <div class="col-lg-6">
        <div class="form-group">
          <label>City</label>
          <div class="customSelect">
            <select class="select-picker selectpicker" name="city">
              <option disabled value="">- Select City -</option>
              <option value="Chandigarh" {{ old('city',@$profile->city)=='Chandigarh'?'selected':'' }}>Chandigarh</option>
              <option value="Delhi" {{ old('city',@$profile->city)=='Delhi'?'selected':'' }}>Delhi</option>
              <option value="Tokyo" {{ old('city',@$profile->city)=='Tokyo'?'selected':'' }}>Tokyo</option>
            </select>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label>Zipcode</label>
          <input type="text" name="zipcode"
                 value="{{ old('zipcode',@$profile->zipcode) }}"
                 placeholder="Enter Zipcode">
        </div>
      </div>
    </div>

    <div class="form-group">
      <label>Address</label>
      <textarea name="address_line"
                placeholder="Enter your address">{{ old('address_line',@$profile->address_line) }}</textarea>
    </div>

    <div class="btnWrap">
      <button class="btn btn-dark mnW-110">Save</button>
    </div>
  </form>

  

  {{-- IDENTITY VERIFICATION --}}
  <form class="mt-4" method="POST"
        action="{{ route('account.personal.identity.update') }}"
        enctype="multipart/form-data">
    @csrf

    <div class="seprateTitle">
      <h5>Identity Verification</h5>
    </div>

    <div class="row grid14 mt-4">
      <div class="col-lg-6">
        <div class="form-group">
          <label>Select your government id</label>
          <div class="customSelect">
            <select class="select-picker" name="type">
              <option disabled value="">- Select -</option>
              <option value="passport" {{ old('type',@$identity->type)=='passport'?'selected':'' }}>Passport</option>
              <option value="aadhaar" {{ old('type',@$identity->type)=='aadhaar'?'selected':'' }}>Aadhaar</option>
              <option value="driver_license" {{ old('type',@$identity->type)=='driver_license'?'selected':'' }}>Driving License</option>
            </select>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label>Upload an existing photo</label>

          <div class="uploadWrap">
            <span class="fileName">
              {{ @$identity->photo_path ? basename(@$identity->photo_path) : 'Id photo' }}
            </span>
            <input id="idUpload" type="file" name="photo">
            <label for="idUpload" class="uploadBtn">Upload</label>
          </div>
        </div>
      </div>
    </div>

    <div class="btnWrap">
      <button class="btn btn-dark mnW-110">Save Identity</button>
    </div>
  </form>


  {{-- EMERGENCY CONTACT --}}
  <form class="mt-3" method="POST"
        action="{{ route('account.personal.emergency.update') }}">
    @csrf

    <div class="seprateTitle">
      <h5>Emergency Contact</h5>
    </div>

    <div class="row mt-4 grid14">
      <div class="col-lg-6">
        <div class="form-group">
          <label>Name</label>
          <input type="text" name="name"
                 value="{{ old('name',@$emergency->name) }}"
                 placeholder="Enter Name">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label>Relationship</label>
          <input type="text" name="relationship"
                 value="{{ old('relationship',@$emergency->relationship) }}"
                 placeholder="Enter relationship">
        </div>
      </div>
    </div>

    <div class="row grid14">
      <div class="col-lg-6">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email"
                 value="{{ old('email',@$emergency->email) }}"
                 placeholder="Enter your mail Address">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label>Phone Number</label>
          <div class="nmSelect">
            <div class="customSelect">
              @php
                $ecode = old('phone_country_code',$emergency->phone_country_code ?? '+91');
              @endphp
              <select class="form-select selectpicker  countryPhoneSelect" name="phone_country_code">
                <option value="+91" data-flag="🇮🇳" data-code="+91"
                    {{ $ecode === '+91' ? 'selected' : '' }}>India</option>
                <option value="+1" data-flag="🇺🇸" data-code="+1"
                    {{ $ecode === '+1' ? 'selected' : '' }}>United States</option>
                <option value="+44" data-flag="🇬🇧" data-code="+44"
                    {{ $ecode === '+44' ? 'selected' : '' }}>United Kingdom</option>
              </select>
            </div>
            <input type="text" name="phone_number"
                   value="{{ old('phone_number',@$emergency->phone_number) }}"
                   placeholder="90000 00000">
          </div>
        </div>
      </div>
    </div>

    <div class="form-group">
      <label>Preferred Language</label>
      <div class="customSelect">
        <select class="select-picker" name="preferred_language">
          <option disabled value="">- Select -</option>
          <option value="en" {{ old('preferred_language',@$emergency->preferred_language)=='en'?'selected':'' }}>English</option>
          <option value="hi" {{ old('preferred_language',@$emergency->preferred_language)=='hi'?'selected':'' }}>Hindi</option>
          <option value="ja" {{ old('preferred_language',@$emergency->preferred_language)=='ja'?'selected':'' }}>Japanese</option>
        </select>
      </div>
    </div>

    <div class="btnWrap">
      <button class="btn btn-dark mnW-110">Save</button>
    </div>

  </form>

  <hr class="seprateDivider" />

  <div class="notesBlockWrap mb-4">
    <h5>Notes</h5>

    <div class="noteBlock">
      <div class="cont">
        <h5>Why isn't my info shown here?</h5>  
        <p>We're hiding some account details to protect your identity</p>
      </div>
      
      
    </div>
    <div class="noteBlock">
      <div class="cont">
        <h5>What info is shared with others?</h5>
        <p>If your guest cancels their reservation, we’ll notify you and automatically unblock
        the dates on your calendar so you can host other guests.</p>
      </div>
    </div>
  </div>


        </div>

      </div>

    </div>
  </div>
<!---
  <script>
    $(document).ready(function () {
      $(".countryPhoneSelect").select2({
        templateResult: function (state) {
          if (!state.id) return state.text;
          let flag = $(state.element).data("flag");
          let code = $(state.element).data("code");
          let name = state.text;
          return $("<span>" + flag + " " + name + " (" + code + ")</span>");
        },
        templateSelection: function (state) {
          if (!state.id) return state.text;
          let code = $(state.element).data("code");
          return code;
        },
        minimumResultsForSearch: -1
      });

      $(".select-picker").select2();
    });
  </script>--->
</body>
</html>
@endsection
