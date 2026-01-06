@extends('layouts.vertical', ['title' => 'Messages', 'subTitle' => 'Notifications'])


@section('title','Notification')

@section('content')

@php
    // $categories is a Collection of NotificationCategory
    // with columns: id, key, name
    // we key it by "key" so we can map to specific rows.
    $byKey = $categories->keyBy('key');

    function notifCatPref($byKey, $preferences, $key) {
        $cat  = $byKey[$key] ?? null;
        $pref = $cat ? ($preferences[$cat->id] ?? null) : null;
        return [$cat, $pref];
    }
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
        


<div class="profileSettingTitle br-b-0 pb-0">
    <h5>Notification</h5>
    <p>Lorem ipsum is placeholder text commonly industries.</p>
</div>

<form method="POST" action="{{ route('account.notifications.update') }}">
    @csrf

    {{-- Top tab nav (inside Notification page) --}}
    <div class="lineTabsScroll">
      <div class="lineTabsLink" role="tablist">
        
                <button class="nav-link active" id="offers-tab" data-bs-toggle="tab"
                        data-bs-target="#offersTab" type="button" role="tab">
                    Offers and Updates
                </button>
        
                <button class="nav-link" id="account-tab" data-bs-toggle="tab"
                        data-bs-target="#accountTab" type="button" role="tab">
                    Account activities and Policies
                </button>
            
      </div>
    </div>

    <div class="tab-content pt-0">

        {{-- ===================== TAB 1: OFFERS & UPDATES ===================== --}}
        <div class="tab-pane fade show active" id="offersTab" role="tabpanel" aria-labelledby="offers-tab">

            {{-- Offers and Updates --}}
            <div class="seprateTitle br-b-0">
                <h5>Offers and Updates</h5>
                <p class="subText">
                    Learn about best hosting practices and get access to exclusive hosting perks.
                </p>
            </div>

            <div class="notifAccordion">

                {{-- Recognition and achievements (open card with description & switches) --}}
                @php
                    [$cat, $pref] = notifCatPref($byKey, $preferences, 'recognition_achievements');
                @endphp
                @if($cat)
                <div class="notifItem is-open">
                    <div class="notifItemHead" data-bs-toggle="collapse" data-bs-target="#recogBody" aria-expanded="true">
                        <div class="title">Recognition and achievements</div>
                        <div class="icon"><i class="icon-arrow-down-sm"></i></div>
                    </div>
                    <div id="recogBody" class="notifItemBody collapse show">
                        <div class="recogBodyCont">
                        <div class="fs-14 color-paragraph-grey">Get recognised for reaching hosting milestones and superhost status.</div>

                        <div class="channelRow">
                            <div class="channel">
                                <span class="labelText">Email</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $cat->id }}][email]"
                                           value="1" {{ $pref?->email ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                            <div class="channel">
                                <span class="labelText">Sms</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $cat->id }}][sms]"
                                           value="1" {{ $pref?->sms ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                            <div class="channel">
                                <span class="labelText">Phone Calls</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $cat->id }}][phone_call]"
                                           value="1" {{ $pref?->phone_call ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Helper partial for simple rows --}}
                @php
                    $simpleRowsOffers = [
                        'insights_tips'           => 'Insights and Tips',
                        'pricing_suggestions'     => 'Pricing trends and suggestions',
                        'hosting_perks'           => 'Hosting Perks',
                    ];
                @endphp

                @foreach($simpleRowsOffers as $key => $label)
                    @php
                        [$cat, $pref] = notifCatPref($byKey, $preferences, $key);
                    @endphp
                    @if($cat)
                    <div class="notifItem">
                        <div class="notifItemHead collapsed" data-bs-toggle="collapse" data-bs-target="#{{ $key }}Body">
                            <div class="title">{{ $label }}</div>
                            <div class="icon"><i class="icon-arrow-down-sm"></i></div>
                        </div>
                        <div id="{{ $key }}Body" class="notifItemBody collapse">
                          <div class="recogBodyCont">
                            <div class="channelRow">
                                <div class="channel">
                                    <span>Email</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][email]"
                                               value="1" {{ $pref?->email ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                                <div class="channel">
                                    <span>Sms</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][sms]"
                                               value="1" {{ $pref?->sms ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                                <div class="channel">
                                    <span>Phone Calls</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][phone_call]"
                                               value="1" {{ $pref?->phone_call ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    @endif
                @endforeach

            </div> {{-- /notifAccordion --}}

            <hr class="seprateDivider" />

            {{-- Hosting Updates --}}
            <div class="seprateTitle br-b-0 pb-1">
                <h5>Hosting Updates</h5>
                <p class="subText">
                    Get updates about programmes, features, and regulations.
                </p>
            </div>

            @php
                $hostingRows = [
                    'news_updates'   => 'News and updates',
                    'local_laws'     => 'Local laws and regulations',
                    'travel_tips'    => 'Travel tips and offers',
                ];
            @endphp

            <div class="notifAccordion mt-2">
                @foreach($hostingRows as $key => $label)
                    @php
                        [$cat, $pref] = notifCatPref($byKey, $preferences, $key);
                    @endphp
                    @if($cat)
                    <div class="notifItem">
                        <div class="notifItemHead collapsed" data-bs-toggle="collapse" data-bs-target="#{{ $key }}Body">
                            <div class="title">{{ $label }}</div>
                            <div class="icon"><i class="icon-arrow-down-sm"></i></div>
                        </div>
                        <div id="{{ $key }}Body" class="notifItemBody collapse">
                          <div class="recogBodyCont">
                            <div class="channelRow">
                                <div class="channel">
                                    <span>Email</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][email]"
                                               value="1" {{ $pref?->email ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                                <div class="channel">
                                    <span>Sms</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][sms]"
                                               value="1" {{ $pref?->sms ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                                <div class="channel">
                                    <span>Phone Calls</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][phone_call]"
                                               value="1" {{ $pref?->phone_call ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>

            <div class="notesBlockWrap mt-3 mb-4">
                  <h6>Account</h6>
                  <div class="noteBlock">
                    <div class="cont">
                      <h5 class="mb-0">Unsubscribe from all marketing emails </h5>
                    </div>
                    <div class="btnWrap">
                      <button type="button" class="btn btn-dark">Unsubscribe</button>
                    </div>
                  </div>
                </div>

        </div> {{-- end offersTab --}}

        {{-- ================= TAB 2: ACCOUNT ACTIVITIES & POLICIES ============== --}}
        <div class="tab-pane fade" id="accountTab" role="tabpanel" aria-labelledby="account-tab">

            {{-- Account activities and Policies --}}
            <div class="seprateTitle br-b-0 pb-0">
                <h5>Account activities and Policies</h5>
                <p>Confirm your booking and account activity, and learn about platform policies.</p>
            </div>

            @php
                $accountRows = [
                    'account_activity' => 'Account activity',
                    'listing_activity' => 'Listing activity',
                    'guest_policies'   => 'Guest policies',
                    'host_policies'    => 'Host policies',
                ];
            @endphp

            <div class="notifAccordion mt-2">
                @foreach($accountRows as $key => $label)
                    @php
                        [$cat, $pref] = notifCatPref($byKey, $preferences, $key);
                    @endphp
                    @if($cat)
                    <div class="notifItem">
                        <div class="notifItemHead collapsed" data-bs-toggle="collapse" data-bs-target="#{{ $key }}Body">
                            <div class="title">{{ $label }}</div>
                            <div class="icon"><i class="icon-arrow-down-sm"></i></div>
                        </div>
                        <div id="{{ $key }}Body" class="notifItemBody collapse">
                          <div class="recogBodyCont">
                            <div class="channelRow">
                                <div class="channel">
                                    <span>Email</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][email]"
                                               value="1" {{ $pref?->email ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                                <div class="channel">
                                    <span>Sms</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][sms]"
                                               value="1" {{ $pref?->sms ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                                <div class="channel">
                                    <span>Phone Calls</span>
                                    <div class="switchBtn">
                                        <input type="checkbox"
                                               name="category[{{ $cat->id }}][phone_call]"
                                               value="1" {{ $pref?->phone_call ? 'checked' : '' }}>
                                        <label>Btn</label>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>

            <hr class="seprateDivider">

            {{-- Reminders --}}
            <div class="seprateTitle br-b-0 pb-0">
                <h5>Reminders</h5>
                <p class="subText">
                    Get important reminders about your reservations, listings, and account activity.
                </p>
            </div>

            @php
                [$catReminder, $prefReminder] = notifCatPref($byKey, $preferences, 'reminders');
            @endphp
            @if($catReminder)
            <div class="notifAccordion mt-2">
                <div class="notifItem">
                    <div class="notifItemHead collapsed" data-bs-toggle="collapse" data-bs-target="#remindersBody">
                        <div class="title">Reminders</div>
                        <div class="icon"><i class="icon-arrow-down-sm"></i></div>
                    </div>
                    <div id="remindersBody" class="notifItemBody collapse">
                      <div class="recogBodyCont">
                        <div class="channelRow">
                            <div class="channel">
                                <span>Email</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $catReminder->id }}][email]"
                                           value="1" {{ $prefReminder?->email ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                            <div class="channel">
                                <span>Sms</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $catReminder->id }}][sms]"
                                           value="1" {{ $prefReminder?->sms ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                            <div class="channel">
                                <span>Phone Calls</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $catReminder->id }}][phone_call]"
                                           value="1" {{ $prefReminder?->phone_call ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
            @endif

            <hr class="seprateDivider">

            {{-- Guest & Host Messages --}}
            <div class="seprateTitle br-b-0 pb-0">
                <h5>Guest and Host Messages</h5>
                <p class="subText">
                    Keep in touch with hosts and guests before, during and after your reservation.
                </p>
            </div>

            @php
                [$catMsg, $prefMsg] = notifCatPref($byKey, $preferences, 'messages');
            @endphp
            @if($catMsg)
            <div class="notifAccordion mt-2">
                <div class="notifItem">
                    <div class="notifItemHead collapsed" data-bs-toggle="collapse" data-bs-target="#messagesBody">
                        <div class="title">Messages</div>
                        <div class="icon"><i class="icon-arrow-down-sm"></i></div>
                    </div>
                    <div id="messagesBody" class="notifItemBody collapse">
                      <div class="recogBodyCont">
                        <div class="channelRow">
                            <div class="channel">
                                <span>Email</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $catMsg->id }}][email]"
                                           value="1" {{ $prefMsg?->email ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                            <div class="channel">
                                <span>Sms</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $catMsg->id }}][sms]"
                                           value="1" {{ $prefMsg?->sms ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                            <div class="channel">
                                <span>Phone Calls</span>
                                <div class="switchBtn">
                                    <input type="checkbox"
                                           name="category[{{ $catMsg->id }}][phone_call]"
                                           value="1" {{ $prefMsg?->phone_call ? 'checked' : '' }}>
                                    <label>Btn</label>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
            </div>
            @endif

            

            

        </div> {{-- end accountTab --}}
    </div>{{-- tab-content --}}
    <div class="btnWrap mt-4">
                <button class="btn btn-dark mnW-110">Save</button>
            </div>
</form>
 </div> 
</div>

<!-- <script>
jQuery(document).ready(function () {
  function centerActiveTab() {
    const $container = $('.lineTabsScroll');
    const $activeTab = $container.find('.nav-link.active');

    if ($activeTab.length) {
      const containerWidth = $container.outerWidth();
      const scrollLeft = $activeTab.offset().left - $container.offset().left;
      const tabCenter = scrollLeft - (containerWidth / 2) + ($activeTab.outerWidth() / 2);

      $container.animate({
        scrollLeft: $container.scrollLeft() + tabCenter
      }, 300);
    }
  }

  centerActiveTab();

  // Drag to scroll
  let isDown = false;
  let startX;
  let scrollLeft;

  jQuery('.lineTabsScroll').on('mousedown', function (e) {
    isDown = true;
    startX = e.pageX;
    scrollLeft = this.scrollLeft;
    $(this).addClass('dragging');
  });

  jQuery(document).on('mouseup', function () {
    isDown = false;
    jQuery('.lineTabsScroll').removeClass('dragging');
  });

  jQuery('.lineTabsScroll').on('mousemove', function (e) {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX;
    const walk = (x - startX) * 1.5; // scroll speed
    this.scrollLeft = scrollLeft - walk;
  });

  // Optional: Make tab clickable and recenters
  jQuery('.nav-link').on('click', function () {
    // $('.nav-link').removeClass('active');
    // $(this).addClass('active');
    centerActiveTab();
  });




});
</script> -->
@endsection
