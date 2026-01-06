@extends('layouts.vertical', ['title' => 'Calendar', 'subTitle' => 'JapanBNB'])


@section('title', 'Fullcalendar - Apps')

@section('css')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/fullcalendar/fullcalendar.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/editor.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />

<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-calendar.css')}}" />

<link rel="stylesheet" href="{{asset('assets/stylesheet/icon.css')}}" />
<link rel="stylesheet" href="{{asset('assets/stylesheet/custom-style.css')}}" />
@endsection


@section('after-scripts')
<script src="{{asset('assets/vendor/libs/fullcalendar/fullcalendar.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>

<script src="{{asset('assets/js/app-calendar-events.js')}}"></script>
<script src="{{asset('assets/js/app-calendar.js')}}"></script>
<script>
    $('#priceSettingBtn').on('click', function(){
      $('#priceSettingBlock').toggleClass('active');
    });
    $('.app-calendar-block-overlay .backBtn').on('click', function(){
      $('.app-calendar-block-overlay').removeClass('active');
    });
  $('#availabilitySettingBtn').on('click', function(){
    $('#availabilitySettingBlock').toggleClass('active');
  });
</script>
@endsection

@section('content')
<div class="app-calendar-wrapper mb-4">
    <!-- Calendar Sidebar -->
    

    <!-- Calendar & Modal -->
    <div class=" app-calendar-content">
      <div class="shadow-none border-0">
        <div class="card-body p-0">
          <!-- FullCalendar -->
          <div id="calendar"></div>
        </div>
      </div>
      <div class="app-overlay"></div>
      <!-- FullCalendar Offcanvas -->
      <div class="offcanvas offcanvas-end event-sidebar" tabindex="-1" id="addEventSidebar" aria-labelledby="addEventSidebarLabel">
        <div class="offcanvas-header my-1">
          <h5 class="offcanvas-title" id="addEventSidebarLabel">Add Event</h5>
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body pt-0">
          <form class="event-form pt-0" id="eventForm" onsubmit="return false">
            <div class="mb-3">
              <label class="form-label" for="eventTitle">Title</label>
              <input type="text" class="form-control" id="eventTitle" name="eventTitle" placeholder="Event Title" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventLabel">Label</label>
              <select class="select2 select-event-label form-select" id="eventLabel" name="eventLabel">
                <option data-label="primary" value="Business" selected>Business</option>
                <option data-label="danger" value="Personal">Personal</option>
                <option data-label="warning" value="Family">Family</option>
                <option data-label="success" value="Holiday">Holiday</option>
                <option data-label="info" value="ETC">ETC</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventStartDate">Start Date</label>
              <input type="text" class="form-control" id="eventStartDate" name="eventStartDate" placeholder="Start Date" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventEndDate">End Date</label>
              <input type="text" class="form-control" id="eventEndDate" name="eventEndDate" placeholder="End Date" />
            </div>
            <div class="mb-3">
              <label class="switch">
                <input type="checkbox" class="switch-input allDay-switch" />
                <span class="switch-toggle-slider">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
                <span class="switch-label">All Day</span>
              </label>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventURL">Event URL</label>
              <input type="url" class="form-control" id="eventURL" name="eventURL" placeholder="https://www.google.com" />
            </div>
            <div class="mb-3 select2-primary">
              <label class="form-label" for="eventGuests">Add Guests</label>
              <select class="select2 select-event-guests form-select" id="eventGuests" name="eventGuests" multiple>
                <option data-avatar="1.png" value="Jane Foster">Jane Foster</option>
                <option data-avatar="3.png" value="Donna Frank">Donna Frank</option>
                <option data-avatar="5.png" value="Gabrielle Robertson">Gabrielle Robertson</option>
                <option data-avatar="7.png" value="Lori Spears">Lori Spears</option>
                <option data-avatar="9.png" value="Sandy Vega">Sandy Vega</option>
                <option data-avatar="11.png" value="Cheryl May">Cheryl May</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventLocation">Location</label>
              <input type="text" class="form-control" id="eventLocation" name="eventLocation" placeholder="Enter Location" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventDescription">Description</label>
              <textarea class="form-control" name="eventDescription" id="eventDescription"></textarea>
            </div>
            <div class="mb-3 d-flex justify-content-sm-between justify-content-start my-4">
              <div>
                <button type="submit" class="btn btn-primary btn-add-event me-sm-3 me-1">Add</button>
                <button type="reset" class="btn btn-label-secondary btn-cancel me-sm-0 me-1" data-bs-dismiss="offcanvas">Cancel</button>
              </div>
              <div><button class="btn btn-label-danger btn-delete-event d-none">Delete</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- /Calendar & Modal -->


    <!-- /Calendar Sidebar -->

    <div class=" app-calendar-sidebar" id="app-calendar-sidebar">
      <div class="app-calendar-block">
        <div class="sideCalBlock">
          <div class="sideCalBlockTitle">
            <h5>Settings</h5>
          </div>
        </div>

        <div class="sideCalBlock">
          <div class="settingBlockWrap">
            <div class="title">Price Settings</div>
            <div class="valueBlockList">
              <div class="valueBlock">
                <h5>Basic price</h5>
                <h5>¥2,800 <small>/night</small></h5>
              </div>
              <div class="valueBlock">
                <h5>Weekend Price</h5>
                <h5>¥5,200 <small>/night</small></h5>
              </div>
              <div class="valueBlock">
                <h5>Weekly Discount</h5>
                <h5 class="color-yellow fw-700">10%</h5>
              </div>
            </div>
            <button id="priceSettingBtn" class="btn priceBtn mt-2">Go to price settings <i class="icon icon-arrow-down"></i></button>
          </div>
        </div>

        <div class="sideCalBlock">
          <div class="settingBlockWrap">
            <div class="title">Additional Settings </div>
            <div class="valueBlockList">
              <div class="valueBlock">
                <h5>Night Stays</h5>
                <h5>2 to 365</h5>
              </div>
              <div class="valueBlock">
                <h5>Weekend Price</h5>
                <h5 class="color-green">Same day</h5>
              </div>
            </div>
            <button id="availabilitySettingBtn"class="btn priceBtn mt-2">Go to availability settings <i class="icon icon-arrow-down"></i></button>
          </div>
        </div>

      </div>


      <div id="priceSettingBlock" class="app-calendar-block-overlay">
          <div class="sideCalBlock">
            <div class="sideCalBlockTitle">
              <button class="backBtn"><i class="icon-arrow-long-right"></i> Price Settings</button>
            </div>

            <div class="priceSettingsWrap">
              <div class="priceSettingTitle">
                <h5>Base Price</h5>
                <p>These apply to all nights, unless you customise them by date.</p>
              </div>
              <div class="priceSettingsBlock">
                <h5>Weekly Price <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="" value="¥ 3,400" /> 
              </div>
              <div class="priceSettingsBlock">
                <h5>Weekend Price <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="" value="¥ 5,200" /> 
              </div>

              <div class="priceSettingTitle">
                <h5>Discount</h5>
                <p>Adjust your pricing to attract more guests.</p>
              </div>
              <div class="priceSettingsBlock">
                <h5>Weekly (For 7 nights) <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="" value="10%" /> 
              </div>
              <div class="priceSettingsBlock">
                <h5>Monthly (For 28 nights) <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="" value="18%" /> 
              </div>
              <div class="priceSettingTitle">
                <h5>Promotions</h5>
                <p>Set short-term discounts to get new bookings.</p>
              </div>

              <div class="promotionsBlock">
                <h5>New Listing Promotions</h5>
                <h3>20% Off</h3>
                <span>for next 3 bookings</span>
                <button>Apply Now</button>
              </div>

              <div class="priceSettingTitle mt-3">
                <h5>Additional Charges</h5>
                <p>Cleaning, Pets, Extra Guests</p>
              </div>

              <div class="priceSettingsBlock">
                <h5>Cleaning Fee <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="" value="¥ 0,0" /> 
              </div>

              <div class="priceSettingsBlock">
                <h5>Pets Fee <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="" value="¥ 0,0" /> 
              </div>

              <div class="priceSettingsBlock">
                <h5>Extra Guests Fee <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="" value="¥ 0,0" /> 
              </div>

            </div>
          </div>
      </div>


      <!-- Price Settings -->

      <div id="availabilitySettingBlock" class="app-calendar-block-overlay">
          <div class="sideCalBlock">
            <div class="sideCalBlockTitle">
              <button class="backBtn"><i class="icon-arrow-long-right"></i> Availability Settings</button>
            </div>

            <div class="priceSettingsWrap">
              <div class="priceSettingTitle">
                <h5>Trip Length</h5>
                <p>These apply to all nights, unless you customise them by date.</p>
              </div>
              <div class="priceSettingsBlock">
                <h5>Minimum Nights <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="00" value="" /> 
              </div>
              <div class="priceSettingsBlock">
                <h5>Maximum Nights <span><svg xmlns="http://www.w3.org/2000/svg" width="13.364" height="13.364" viewBox="0 0 13.364 13.364"> <path id="Union_1" data-name="Union 1" d="M11842.049,857.365a.5.5,0,0,1,0-1h12.365a.5.5,0,1,1,0,1Zm2.746-2.749a.5.5,0,0,1-.5-.5v-2.746a.5.5,0,0,1,.148-.354l6.867-6.87a.5.5,0,0,1,.708,0l2.746,2.749a.5.5,0,0,1,0,.705l-2.034,2.035-.025.027a.349.349,0,0,1-.026.025l-4.781,4.783a.5.5,0,0,1-.354.146Zm.5-3.041v2.041h2.038l4.311-4.308-2.041-2.039Zm7.056-2.974,1.353-1.352-2.041-2.041-1.353,1.352Z" transform="translate(-11841.55 -844.001)" fill="#303030"/>
</svg></span></h5>
                <input placeholder="00" value="" /> 
              </div>

              <div class="priceSettingTitle brBtm">
                <h5>Availability</h5>
              </div>
              
              <div class="form-group">
                <label>Advance Notice</label>
                <div class="custom-select">
                  <select>
                    <option>- Select -</option>
                    <option>Notice 1</option>
                    <option>Notice 2</option>
                    <option>Notice 3</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label>Same day Advance Notice</label>
                <div class="custom-select">
                  <select>
                    <option>- Select -</option>
                    <option>Notice 1</option>
                    <option>Notice 2</option>
                    <option>Notice 3</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label>Preparation Time</label>
                <div class="custom-select">
                  <select>
                    <option>- Select -</option>
                    <option>Notice 1</option>
                    <option>Notice 2</option>
                    <option>Notice 3</option>
                  </select>
                </div>
              </div>


              <div class="form-group">
                <label>Availability window</label>
                <div class="custom-select">
                  <select>
                    <option>- Select -</option>
                    <option>Notice 1</option>
                    <option>Notice 2</option>
                    <option>Notice 3</option>
                  </select>
                </div>
              </div>
              
              <div class="mt-2 d-flex">
                <a class="iconLinkOrg" href="">More Availability Settings <i class="icon-arrow-long-right"></i></a>  
              </div>
              
            </div>
          </div>
      </div>

      <!-- <div class="border-bottom my-sm-0 mb-3">
        <div class="d-grid">
          <button class="btn btn-primary btn-toggle-sidebar" data-bs-toggle="offcanvas" data-bs-target="#addEventSidebar" aria-controls="addEventSidebar">
            <i class="ti ti-plus me-1"></i>
            <span class="align-middle">Add Events</span>
          </button>
        </div>
      </div> 
      
      <div class="pt-3 pb-3">
        
        <div class="inline-calendar sideCustom-calendar"></div>

        <hr class="container-m-nx mb-4 mt-3">

        
        <div class="mb-3 ms-0">
          <small class="text-small text-muted text-uppercase align-middle">Filter</small>
        </div>

        <div class="form-check mb-2 ms-0">
          <input class="form-check-input select-all" type="checkbox" id="selectAll" data-value="all" checked>
          <label class="form-check-label" for="selectAll">View All</label>
        </div>

        <div class="app-calendar-events-filter ms-0">
          <div class="form-check form-check-danger mb-2">
            <input class="form-check-input input-filter" type="checkbox" id="select-personal" data-value="personal" checked>
            <label class="form-check-label" for="select-personal">Personal</label>
          </div>
          <div class="form-check mb-2">
            <input class="form-check-input input-filter" type="checkbox" id="select-business" data-value="business" checked>
            <label class="form-check-label" for="select-business">Business</label>
          </div>
          <div class="form-check form-check-warning mb-2">
            <input class="form-check-input input-filter" type="checkbox" id="select-family" data-value="family" checked>
            <label class="form-check-label" for="select-family">Family</label>
          </div>
          <div class="form-check form-check-success mb-2">
            <input class="form-check-input input-filter" type="checkbox" id="select-holiday" data-value="holiday" checked>
            <label class="form-check-label" for="select-holiday">Holiday</label>
          </div>
          <div class="form-check form-check-info">
            <input class="form-check-input input-filter" type="checkbox" id="select-etc" data-value="etc" checked>
            <label class="form-check-label" for="select-etc">ETC</label>
          </div>
        </div>
      </div> -->
    </div>
    <!-- /Calendar Sidebar -->

</div>

@endsection
