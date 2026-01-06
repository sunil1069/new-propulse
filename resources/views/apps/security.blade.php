@extends('layouts.vertical', ['title' => 'Account Settings', 'subTitle' => 'Notifications'])


@section('title','Notification')

@section('content')
<style>
  button.btn.btn-dark.mnW-110 {
    margin-top: 21px;
}
</style>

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
    <h5>Login & Security</h5>
    <p>Lorem ipsum is placeholder text commonly industries.</p>
  </div>

  <form class="mt-4" method="POST" action="{{ route('account.security.password.update') }}">
    @csrf

    {{-- SET LOGIN PASSWORD --}}
    <div class="seprateTitle">
      <h5>Set Login password</h5>
    </div>

    <div class="row mt-4 grid14">
      <div class="col-lg-6">
        <div class="form-group">
          <label>New Password</label>
          <div class="passwordField">
            <input type="password" name="password" placeholder="Enter password">
            <button type="button" class="viewPass">
              <i class="icon-eye"></i>
            </button>
          </div>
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
        <div class="value">
          {{-- pass something like $currentSessionTime from controller --}}
          {{ $currentSessionTime ?? now()->format('d F Y \\a\\t h : i A') }}
        </div>
      </div>
    </div>


    {{-- SOCIAL ACCOUNT --}}
    

    <!-- <div class="deviceHistoryWrap greenBox mt-3">
      <h5>Social Account</h5>
      <div class="deviceHistoryBlock">
        <div class="label">Google</div>

        <div class="d-flex align-items-center gap-3">
          <span class="value color-dark">Connected</span>

          <div class="switchBtn">
            <input type="checkbox" id="google_connected"
                   name="google_connected"
                   {{ !empty($googleConnected) ? 'checked' : '' }}>
            <label for="google_connected"></label>
          </div>
        </div>
      </div>
    </div> -->

    



    <div class="btnWrap">
      <button class="btn btn-dark mnW-110">Save</button>
    </div>

  </form>

      {{-- ACCOUNT / DEACTIVATE --}}

    <div class="notesBlockWrap mt-3 mb-4">
    <h6>Account</h6>

  <div class="noteBlock">
    <div class="cont">
      <h5>Deactivate your account</h5>
      <p>This action cannot be done</p>
    </div>

    <div class="btnWrap">
      <form method="POST"
            action="{{ route('account.security.deactivate') }}"
            onsubmit="return confirm('Are you sure you want to deactivate your account?');">
        @csrf

        <button type="submit" class="btn btn-dark">
          Deactivate
        </button>
      </form>
    </div>
  </div>
</div>

@endsection

