@extends('admin.layout.vertical', ['title' => 'Manage Listing', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
  .cancel-policy { margin-top: 16px;}
</style>
 <!-- Section: Stepper -->
         @php $currentStep = 4; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>

 <form id="step4Property" action="{{route('admin.listings.edit.storeStep4', $property->id)}}"  method="POST" >
     @csrf
    
<input type="hidden" name="property_id" value="{{ $property->id }}">
    <!-- Step 4 -->
          <section class="pane" data-step="4">
                <p class="pane-header mb-0">
                 {{ __('messages.property_step4.title') }}
                </p>

              <div class="pane-body">
                <div class="mb-4">
                  <div class="form-group mb-0">
                      <label>{{ __('messages.property_step4.pricing.section_title') }}</label>
                  </div>
                  
                  <div class="row grid16">
                    <div class="col-md-6 col-lg-4">
                      <div class="discount-pane">
                        <div class="discount-pane-title mb-2">{{ __('messages.property_step4.pricing.weekday_label') }}</div>
                        <div class="week-price">
                          <span class="smybol">{{ __('messages.property_step4.pricing.currency_symbol') }}</span>
                          <input type="number" min="0" class="form-control form-control-lg"  name="weekdayprice" value="{{$property->weekdayprice}}" aria-label="Weekday price">
                          <span class="time">{{ __('messages.property_step4.pricing.per_night') }}</span>
                        </div>
                          
                        <hr class="mt-3 mb-3" />
                        <div class="d-flex justify-content-between flex-wrap gap-2 small">
                          <div class="guestBasePrice">
                            <div class="label">{{ __('messages.property_step4.pricing.guest_base_fee') }}  <span class="icon-edit"></span></div>
                            <h5 class="value"><span class="fw-light">{{ __('messages.property_step4.pricing.currency_symbol') }}</span>1388</h5>
                          </div>
                          <div class="guestBasePrice">
                            <div class="label">{{ __('messages.property_step4.pricing.guest_service_fee') }}   <span class="icon-edit"></span></div>
                            <h5 class="value"><span class="fw-light">{{ __('messages.property_step4.pricing.currency_symbol') }}</span>112</h5>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                      <div class="discount-pane">
                        <div class="discount-pane-title mb-2">{{ __('messages.property_step4.pricing.weekend_label') }}</div>
                        <div class="week-price">
                          <span class="smybol">{{ __('messages.property_step4.pricing.currency_symbol') }}</span>
                          <input type="number" min="0" class="form-control form-control-lg" name="weekendprice"  value="{{$property->weekendprice}}" aria-label="Weekend price">
                          <span class="time">{{ __('messages.property_step4.pricing.per_night') }}</span>
                        </div>
                        
                        <hr class="mt-3 mb-3" />
                        <div class="d-flex justify-content-between small flex-wrap gap-2">

                          <div class="guestBasePrice">
                            <div class="label">{{ __('messages.property_step4.pricing.guest_base_fee') }} <span class="icon-edit"></span></div>
                            <h5 class="value"><span class="fw-light">{{ __('messages.property_step4.pricing.currency_symbol') }}</span>1388</h5>
                          </div>
                          <div class="guestBasePrice">
                            <div class="label">{{ __('messages.property_step4.pricing.guest_service_fee') }}  <span class="icon-edit"></span></div>
                            <h5 class="value"><span class="fw-light">{{ __('messages.property_step4.pricing.currency_symbol') }}</span>112</h5>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="block">
                   <div class="form-group mb-2">
                      <label>{{ __('messages.property_step4.discounts.section_title') }}</label>
                  </div>
                  
                  <div class="row grid16">
                    <div class="col-md-4">

                      <div class="iconCheckField">
                        <input type="checkbox" name="discount" class="form-check-input ">
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <span class="percent">20%</span>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">{{ __('messages.property_step4.discounts.new_listing_title') }}</h5>
                                <p class="f-14">{{ __('messages.property_step4.discounts.offer_booking') }} <span class="theme-color">20%</span> {{ __('messages.property_step4.discounts.new_listing_description') }}</p>
                            </div>
                          </div>
                      </div>
                      
                    </div>

                    <div class="col-md-4">
                       <div class="iconCheckField">
                        <input type="checkbox" name="discount" class="form-check-input">
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <span class="percent">5%</span>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">{{ __('messages.property_step4.discounts.last_minute_title') }}</h5>
                                <p class="f-14">{{ __('messages.property_step4.discounts.last_minute_description') }}</p>
                            </div>
                          </div>
                      </div>
                      
                    </div>

                    <div class="col-md-4">
                      <div class="iconCheckField">
                        <input type="checkbox" name="discount" class="form-check-input">
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <span class="percent">10%</span>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">{{ __('messages.property_step4.discounts.weekly_title') }}</h5>
                                <p class="f-14">{{ __('messages.property_step4.discounts.weekly_description') }}</p>
                            </div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>


               <div class="cancel-policy">

                  <div class="form-group mb-2">
                      <label>Cancellation Policy</label>
                  </div>
                  
                  <div class="row grid16">
                    <div class="col-md-4">
                      <div class="iconCheckField">
                        <input type="radio" name="cancellation_policy" value="flexible" class="form-check-input" @if($property->cancel_policy == 'flexible') checked @endif >
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="fa-leaf fa-solid types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Flexible</h5>
                                <p class="f-14">Full refund up to 1 day before arrival</p>
                            </div>
                          </div>
                      </div>
                      
                    </div>

                    <div class="col-md-4">
                      <div class="iconCheckField">
                        <input type="radio" name="cancellation_policy" value="moderate" class="form-check-input "
                        @if($property->cancel_policy == 'moderate') checked @endif >
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="fa-solid fa-scale-balanced types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Moderate</h5>
                                <p class="f-14">Full refund up to 5 days before arrival</p>
                            </div>
                          </div>
                      </div>
                    </div>

                    <div class="col-md-4">

                      <div class="iconCheckField">
                        <input type="radio" name="cancellation_policy" value="firm" class="form-check-input"
                        @if($property->cancel_policy == 'firm') checked @endif >
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-privacy-o types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Firm</h5>
                                <p class="f-14">50% refund up to 7 days before arrival</p>
                            </div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
          </section>
          

           <!-- Footer controls -->
          <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
            <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">{{ __('messages.property_step4.button.back') }}</button>
            
            <button type="submit" id="nextBtn" class="btn btn-dark sm mnW-110">{{ __('messages.property_step4.button.next') }} </button>
          </div>
</form>
               @endsection
@section('after-scripts')

<script>
// $(document).ready(function () {
//   $('#step4Property').on('submit', function (e) {
//     e.preventDefault();
    
//     let formData = new FormData(this);
//     alert('step4');
//     $.ajax({
//       url: "{{ route('listings.create.storeStep4') }}",
//       method: "POST",
//       data: formData,
//       processData: false,
//       contentType: false,
//       success: function (response) {
//         console.log("Step 4 saved:", response);

//      window.location.href= "{{ route('listings.create.step5') }}?property_id=" + response.property_id;
     
//       },
//       error: function (xhr) {
//         console.error(xhr.responseText);
//         alert('Error saving Step 2');
//       }
//     });
//   });
// });


$(document).ready(function () {
    const currentStep = parseInt($("#current_step").val());
    const propertyId = $("input[name='property_id']").val();

   const stepRoutes = {
        1: "{{ route('listings.create.step1') }}",
        2: "{{ route('listings.create.step2') }}",
        3: "{{ route('listings.create.step3') }}",
        4: "{{ route('listings.create.step4') }}",
        5: "{{ route('listings.create.step5') }}",
        6: "{{ route('listings.create.step6') }}"
    };

    for (let i = 1; i <= 6; i++) {
        if (i === currentStep) {
            $("#stepBtn" + i + " .badge").removeClass("bg-secondary").addClass("bg-primary");
        } else if(i < currentStep) {
            $("#stepBtn" + i + " .badge").removeClass("bg-secondary").addClass("bg-success");
        } else {
            $("#stepBtn" + i + " .badge").removeClass("bg-primary bg-success").addClass("bg-secondary");
        }

        // Add click navigation
        $("#stepBtn" + i).on("click", function () {
            window.location.href = stepRoutes[i] + "?property_id=" + propertyId;
        });
    }

    // Previous button

      $('#prevBtn').on('click', function () {
      let propertyId = $("input[name='property_id']").val();

      if (propertyId) {
          let url = "{{ route('listings.edit.step3', ['property' => ':id']) }}";
          url = url.replace(':id', propertyId);
          window.location.href = url;
      }
      });



});



</script>


    @endsection