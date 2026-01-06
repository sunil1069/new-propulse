@extends('layouts.vertical', ['title' => 'Account Settings', 'subTitle' => 'Payments'])

@section('title','Payments')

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
        



<div class="profileSettingTitle  br-b-0 pb-0">
    <h5>Payments</h5>
    <p>Lorem ipsum is placeholder text commonly industries.</p>
</div>

{{-- Inner tabs: Payments / Payout / Service Fee --}}
 <div class="lineTabsScroll">
    <div class="lineTabsLink"  id="paymentsInnerTabs" role="tablist">
        <button class="nav-link active" id="payments-tab" data-bs-toggle="tab" data-bs-target="#paymentsTab" type="button" role="tab">Payments</button>
        <button class="nav-link" id="payout-tab" data-bs-toggle="tab" data-bs-target="#payoutTab" type="button" role="tab">Payout</button>
        <button class="nav-link" id="servicefee-tab" data-bs-toggle="tab" data-bs-target="#serviceFeeTab" type="button" role="tab">Service Fee</button>
    </div>
</div>

<div class="tab-content pt-0">

    {{-- ==================== TAB 1: PAYMENTS ==================== --}}
    <div class="tab-pane fade show active" id="paymentsTab" role="tabpanel">

        {{-- Your Payments --}}
        <div class="notesBlockWrap mt-3">
          <h6>Your Payments</h6>
          <div class="noteBlock">
            <div class="cont">
              <h5 class="mb-0">Keep track of all your payments and refunds</h5>
            </div>
            <div class="btnWrap">
              <a href="{{ route('account.payments.manage') }}" class="btn btn-dark btn-sm sm">Manage Payments</a>
            </div>
          </div>
        </div>
        

        {{-- Gift Card & Coupon --}}

        <div class="seprateTitle">
            <h5 class="mb-0">Add gift card and coupon</h5>
        </div>
        

        <form method="POST" action="/account/payments/gift-coupon">
            @csrf

            <div class="row mt-3 grid14">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>Gift Card</label>
                        <div class="giftCardBlock">
                            <input type="text" name="gift_card_pin" placeholder="Enter pin">
                            <button type="submit" name="action" value="gift_card" class="uploadBtn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-group">
                        <label>Coupon</label>
                        <div class="giftCardBlock">
                            <input type="text" name="coupon_code"  placeholder="Enter code">
                            <button type="submit" name="action" value="coupon" class="uploadBtn">Add</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="btnWrap">
                <button type="submit" name="action" value="save" class="btn btn-dark mnW-110">Save</button>
            </div>
        </form>

        <hr class="seprateDivider">

        {{-- Notes --}}
        <div class="notesBlockWrap mb-4">
            <h5>Notes</h5>
            <div class="noteBlock">
                <div class="cont">
                    <h5>Make all payments through Japanbnb</h5>    
                    <p>Always pay and communicate through Japanbnb to ensure you're protected under our <a href="#" class="text-decoration-underline theme-color">Terms of Service</a>, <a href="#" class="theme-color text-decoration-underline">Payments Terms of service</a>,
                    Cancellation, and other safeguards.</p>
                </div>
                
                
            </div>
        </div>

    </div> {{-- /paymentsTab --}}

    {{-- ==================== TAB 2: PAYOUT ==================== --}}
    <div class="tab-pane fade" id="payoutTab" role="tabpanel">

        <form method="POST" action="{{ route('account.payments.payout.update') }}">
            @csrf

            <div class="notesBlockWrap mt-3">
              <h6>How you will get paid</h6>
              <div class="noteBlock">
                <div class="cont">
                  <h5 class="mb-0">Add at least one payout method so we know where to send your money.</h5>
                  <!-- <input type="hidden" name="default_payout_method_id" value="{{ $userDefaultPayoutId ?? '' }}"> -->
                </div>
                 {{-- Usually this will redirect to Stripe / external payout onboarding --}}
                <div class="btnWrap">
                    <a href="{{ route('account.payments.payout.setup') }}" class="btn btn-dark btn-sm sm"> Set up payouts</a>
                </div>
              </div>
            </div>

            <div class="btnWrap mt-3">
                <button type="submit" class="btn btn-dark mnW-110">Save</button>
            </div>

        </form>

        <hr class="seprateDivider">

        {{-- Notes block --}}
        <div class="notesBlockWrap mb-4">
            <h5>Notes</h5>

            <div class="noteBlock">
                <div class="cont">
                    <h5 class="fw-700 mb-2">Need help?</h5>

                    <div class="numberTextWrap">
                        <div class="numberText">
                            <a href="#" class="text-decoration-underline"><span class="circleNumber me-2">1</span> When you'll get your payout</a>
                        </div>
                        <div class="numberText">
                            <a href="#" class="text-decoration-underline"><span class="circleNumber me-2">2</span> How payouts work</a>
                        </div>
                        <div class="numberText">
                            <a href="#" class="text-decoration-underline"><span class="circleNumber me-2">3</span> Go to your transaction history</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div> {{-- /payoutTab --}}

    {{-- ==================== TAB 3: SERVICE FEE ==================== --}}
    <div class="tab-pane fade" id="serviceFeeTab" role="tabpanel">

        <form method="POST" action="{{ route('account.payments.service-fee.update') }}">
            @csrf


            <div class="privacyRow br-b-0 pb-2">
              <div class="cont">
                <h5 class="fs-15">Service fee settings</h5>
                <p>Choose a service fee pricing option for all of your listings.</p>
              </div>
            </div>


            @php
                $mode = $setting->service_fee_mode ?? 'split'; // 'single' or 'split'
            @endphp

            {{-- Single fee card --}}
            <div class="feeOptionBoxWrap">
                <input type="radio" name="service_fee_mode" value="single" {{ $mode === 'single' ? 'checked' : '' }} />
                <label>
                    <span class="title">Single fee <strong class="text-warning">(RECOMMENDED)</strong></span>
                    <span class="text">Japanbnb will deduct 15.5% from each payout. Guests won’t be charged a service fee – the price you set is the price guests get.</span>
                </label>
            </div>

            {{-- Split fee card --}}
            <div class="feeOptionBoxWrap">
                <input type="radio" name="service_fee_mode" value="split" {{ $mode === 'split' ? 'checked' : '' }}>
                <label>
                    <span class="title">Split fee <strong class="text-muted">(CURRENT SETTING)</strong></span>
                    <span class="text">Airbnb deducts 3% from your earnings, and guests pay a 14.1%–16.5% service fee on top of all host charges, including nightly prices, cleaning fees and pet fees.</span>
                </label>
            </div>

            <div class="btnWrap mt-3">
                <button type="submit" class="btn btn-dark mnW-110">Save</button>
            </div>
        </form>

    </div> {{-- /serviceFeeTab --}}
</div>

</div>
</div>
@endsection
