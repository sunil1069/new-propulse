@extends('layouts.vertical', ['title' => 'Manage Listing', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>

  .cancel-policy {
    margin-top: 16px;
}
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

 <form id="step4Property"  method="POST" >
     @csrf
    
<input type="hidden" name="property_id" value="{{ request('property_id') }}">

    <!-- Step 4 -->
          <section class="pane" data-step="4">
                <p class="pane-header mb-0">
                  Price & Discounts
                </p>

              <div class="pane-body">
                <div class="mb-4">
                  <div class="form-group mb-0">
                      <label>Set a weekday & weekend price</label>
                  </div>
                  <div class="row grid16">
                    <div class="col-md-6 col-lg-4">
                      <div class="discount-pane">
                        <div class="discount-pane-title mb-2">Weekday Price</div>
                        
                        <div class="week-price">
                          <span class="smybol">¥</span>
                          <input type="number" min="0" class="form-control form-control-lg"  name="weekdayprice" value="{{ old('weekdayprice', $property->weekdayprice ?? '') }}" aria-label="Weekday price">
                          <span class="time">/night</span>
                        </div>
                       <!---   <hr/>
                      
                        <div class="d-flex justify-content-between flex-wrap gap-2 small">
                          <div>
                            <p class="guest mb-1">
                              Guest Base Fee <span class="edit-icon"><img src="assets/edit.svg" alt="" /></span>
                            </p>
                            <p class="fw-bold fs-4 mb-0"><span class="fw-light">₹</span>1388</p>
                          </div>
                          <div>
                            <p class="guest mb-1">
                              Guest Service Fee <span class="edit-icon"><img src="assets/edit.svg" alt=""></span>
                            </p>
                            <p class="guest-price mb-0"><span class="fw-light">₹</span>112</p>
                          </div>
                        </div>--->
                      </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                      <div class="discount-pane">
                        <div class="discount-pane-title mb-2">Weekend Price</div>
                        
                         <div class="week-price">
                          <span class="smybol">¥</span>
                          <input type="number" min="0" class="form-control form-control-lg" name="weekendprice"   value="{{ old('weekendprice', $property->weekendprice ?? '') }}" value="" aria-label="Weekend price">
                          <span class="time">/night</span>
                        </div>
                    
                      </div>
                    </div>
                  </div>
                </div>

                <div class="block">
                  <div class="form-group mb-2">
                      <label>Add Discounts</label>
                  </div>
                  <div class="row grid16">
                    <div class="col-md-4">
                      <div class="iconCheckField">
                        <input type="checkbox" name="discount">
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <span class="percent">20%</span>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">New listing promotions</h5>
                                <p class="f-14">Offer <span class="theme-color">20%</span> off your first 3 bookings</p>
                            </div>
                          </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="iconCheckField">
                        <input type="checkbox" name="discount">
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <span class="percent">5%</span>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Last-minute discount</h5>
                                <p class="f-14">For stays booked 14 days</p>
                            </div>
                          </div>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="iconCheckField">
                        <input type="checkbox" name="discount">
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <span class="percent">10%</span>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Weekly discount</h5>
                                <p class="f-14">For stays of 7 nights or more</p>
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
                        <input type="radio" name="cancellation_policy" value="flexible" checked>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="fa-leaf fa-solid types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Weekly discount</h5>
                                <p class="f-14">For stays of 7 nights or more</p>
                            </div>
                          </div>
                      </div>
                    </div>

                    <div class="col-md-4">

                      <div class="iconCheckField">
                        <input type="radio" name="cancellation_policy" value="moderate">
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
                        <input type="radio" name="cancellation_policy" value="firm">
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
            <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">Back</button>
            <button type="submit" id="nextBtn" class="btn btn-dark sm mnW-110">Next</button>
          </div>
</form>
               @endsection
@section('after-scripts')

<script>
$(document).ready(function () {
  $('#step4Property').on('submit', function (e) {
    e.preventDefault();
    
    let formData = new FormData(this);
   
    $.ajax({
      url: "{{ route('listings.create.storeStep4') }}",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        console.log("Step 4 saved:", response);

     window.location.href= "{{ route('listings.create.step5') }}?property_id=" + response.property_id;
     
      },
      error: function (xhr) {
        console.error(xhr.responseText);
        alert('Error saving Step 2');
      }
    });
  });
});

$('#prevBtn').on('click', function () {
    let propertyId = $("input[name='property_id']").val();
    if (propertyId) {
      
        window.location.href = "{{ route('listings.create.step3') }}?property_id=" + propertyId;
    } 
});



</script>


    @endsection