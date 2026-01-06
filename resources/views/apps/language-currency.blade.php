@extends('layouts.vertical', ['title' => 'Messages', 'subTitle' => 'Language & Currency'])
@section('title','Languages & Currency')

@section('content')


<!-- <div class="pageTitle">
  <h4>Account Settings</h4>
  <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
</div> -->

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
    <h5>Languages & Currency</h5>
    <p>Choose your preferred language, currency and time zone.</p>
  </div>

  <form class="mt-4" method="POST"
        action="{{ route('account.localization.update') }}">
    @csrf

    <div class="row grid14">
      <div class="col-xl-4 col-lg-6">
        <div class="form-group">
          <label>Preferred Language</label>
          <div class="custom-select customSelect">
            <select name="preferred_language" class="form-select">
              @php $lang = $settings->preferred_language ?? 'en'; @endphp
              <option value="en" {{ $lang=='en'?'selected':'' }}>English</option>
              <option value="hi" {{ $lang=='hi'?'selected':'' }}>Hindi</option>
              <option value="ja" {{ $lang=='ja'?'selected':'' }}>Japanese</option>
            </select>
          </div>
        </div>
      </div>

      <div class="col-xl-4 col-lg-6">
        <div class="form-group">
          <label>Preferred Currency</label>
          <div class="custom-select customSelect">
            <select name="preferred_currency" class="form-select">
              @php $cur = $settings->preferred_currency ?? 'INR'; @endphp
              <option value="INR" {{ $cur=='INR'?'selected':'' }}>INR</option>
              <option value="USD" {{ $cur=='USD'?'selected':'' }}>USD</option>
              <option value="JPY" {{ $cur=='JPY'?'selected':'' }}>JPY</option>
            </select>
          </div>
        </div>
      </div>

      <div class="col-xl-4 col-lg-6">
        <div class="form-group">
          <label>Time Zone</label>
          <div class="custom-select customSelect">
            <select name="time_zone" class="form-select">
              @php $tz = $settings->time_zone ?? 'Asia/Kolkata'; @endphp
              <option value="Asia/Kolkata" {{ $tz=='Asia/Kolkata'?'selected':'' }}>Asia/Kolkata</option>
              <option value="Asia/Tokyo" {{ $tz=='Asia/Tokyo'?'selected':'' }}>Asia/Tokyo</option>
              <option value="UTC" {{ $tz=='UTC'?'selected':'' }}>UTC</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="btnWrap mt-1">
      <button class="btn btn-dark mnW-110">Save</button>
    </div>
  </form>

  </div>
</div>
@endsection
