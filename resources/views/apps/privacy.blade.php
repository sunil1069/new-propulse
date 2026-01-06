@extends('layouts.vertical', ['title' => 'Accounts', 'subTitle' => 'Privacy Settins'])

@section('title','Privacy')

@section('content')


@php
    // $setting is passed from controller, with sensible defaults
    $s = $setting;
@endphp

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
    <h5>Privacy</h5>
    <p>Lorem ipsum is placeholder text commonly industries.</p>
</div>

<form method="POST" action="{{ route('account.privacy.update') }}" >
    @csrf

    {{-- Top toggles --}}
    <div class="boxBorder mb-1">
        {{-- Read receipts --}}
        <div class="privacyRow">
            <div class="cont">
                <h5>Read Receipts</h5>
                <p>Show people when I’ve read their messages</p>
            </div>
            <div class="switchBtn">
                <input type="checkbox" name="read_receipts" value="1"
                       {{ $s->read_receipts ? 'checked' : '' }}>
                <label>Btn</label>
            </div>
        </div>

        

        {{-- Include listing in search engine --}}
        <div class="privacyRow">
            <div class="cont">
                <h5>Include my listing(s) in search engine</h5>
                <p>Turning this on means search engines, like Google, will display your listing page(s) in search results.</p>
            </div>
            <div class="switchBtn">
                <input type="checkbox" name="include_listings_in_search" value="1"
                       {{ $s->include_listings_in_search ? 'checked' : '' }}>
                <label>Btn</label>
            </div>
        </div>
    </div>

    {{-- Reviews heading --}}
    <div class="privacyRow br-b-0 pb-0">
      <div class="cont">
        <h5 class="fs-16">Reviews</h5>
        <p>Choose what’s shared when you write a review. Updating this setting will change what’s displayed for all past reviews.</p>
      </div>
    </div>
  

    <div class="boxBorder mb-3">
        {{-- Home city & country --}}
        <div class="privacyRow">
            <div class="cont">
                <h5>Show my home city &amp; country</h5>
                <p>Ex. City &amp; Country</p>
            </div>
            <div class="switchBtn">
                <input type="checkbox" name="show_home_city_country" value="1"
                       {{ $s->show_home_city_country ? 'checked' : '' }}>
                <label>Btn</label>
            </div>
        </div>

        

        {{-- Trip type --}}
        <div class="privacyRow">
            <div class="cont">
                <h5>Show my trip type</h5>
                <p>Ex. stayed with kids or pets</p>
            </div>
            <div class="switchBtn">
                <input type="checkbox" name="show_trip_type" value="1"
                       {{ $s->show_trip_type ? 'checked' : '' }}>
                <label>Btn</label>
            </div>
        </div>



        {{-- Length of stay --}}
        <div class="privacyRow">
            <div class="cont">
                <h5>Show my length of stay</h5>
                <p>Ex. A few nights, about a week...</p>
            </div>
            <div class="switchBtn">
                <input type="checkbox" name="show_length_of_stay" value="1"
                       {{ $s->show_length_of_stay ? 'checked' : '' }}>
                <label>Btn</label>
            </div>
        </div>

        

        {{-- Booked services --}}
        <div class="privacyRow">
            <div class="cont">
                <h5>Show my booked services</h5>
                <p>Ex. Gourmet brunch or tasting menu</p>
            </div>
            <div class="switchBtn">
                <input type="checkbox" name="show_booked_services" value="1"
                       {{ $s->show_booked_services ? 'checked' : '' }}>
                <label>Btn</label>
            </div>
        </div>
    </div>

    {{-- Bottom privacy actions --}}
    <div class="privacyRow br-b-0 pb-0 pt-1">
        <div class="cont">
          <h5>Privacy</h5>  
        </div>
    </div>

    <div class="row grid14 mb-3 mt-1">
        <div class="col-md-6">
            <button type="button" class="btn btn-outline-secondary btnGrey arrowBtn w-100 privacy-action-btn" data-action="request-data"
                data-url="{{ route('account.request.data') }}"
                data-confirm="Do you want to request your personal data?">Request My personal Data</button>
        </div>
        <div class="col-md-6">
            <button type="button" class="btn btn-outline-secondary btnGrey arrowBtn w-100 privacy-action-btn" data-action="delete-account"
                data-url="{{ route('account.delete.account') }}"
                data-confirm="This will permanently delete your account. Are you sure?">Delete My Account</button>
        </div>
    </div>

    <div class="btnWrap mt-2">
        <button class="btn btn-dark mnW-110" type="submit">Save</button>
    </div>

    <hr class="seprateDivider" />

  <div class="notesBlockWrap mb-4">
    <h5>Notes</h5>

    <div class="noteBlock">
      <div class="cont">
        <h5>Commited to privacy</h5>  
        <p>Japanbnb is commited to keeping your data protected . Read details in our <a class="theme-color" href="">privacy policy</a>. To help us improve your
experience, <a class="theme-color" href="">share your feedback</a> </p>
      </div>
    </div>
  </div>


</form>
    </div>
        </div>
@endsection
@section('after-scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    
$(document).on('click', '.privacy-action-btn', function (e) {

    console.log('JS loaded');
    let btn = $(this);
    let url = btn.data('url');
    let confirmMsg = btn.data('confirm');
    if (!confirm(confirmMsg)) {
        return;
    }

    btn.prop('disabled', true).text('Please wait...');

    $.ajax({
        url: url,
        type: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
             action: btn.data('action')
        },
        success: function (res) {
            alert('Your request has been sent to admin.');
        },
        error: function () {
            alert('Something went wrong. Try again.');
            btn.prop('disabled', false).text(btn.data('action') === 'delete-account'
                ? 'Delete My Account'
                : 'Request My Personal Data'
            );
        }
    });
});
</script>
