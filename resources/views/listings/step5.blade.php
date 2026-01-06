
  @extends('layouts.vertical', ['title' => 'Manage Listing', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
  
 <!-- Section: Stepper -->
             @php $currentStep = 5; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>


   <form id="step5Property"   method="POST" >
  <!-- Step 5 -->
          <section class="pane" data-step="5">
            <div class="border rounded bg-white">
                <p class="pane-header mb-0">Additional Information</p>
              </div>

              <div class="pane-body">
                <div class="mb-3">
                  <div class="seprateTitle br-b-0 mt-0 pb-2">
                      <h5>Give your flat/apartment a title</h5>
                      <p class="subText">Short title gives best. Have fun with it – you can always change it later</p>
                  </div>

                  <div class="form-group">
                    <input type="text" name="short_title" placeholder="Enter short title" value="{{ old('short_title', $property->title ?? '') }}">
                  </div>
                  
                 
                </div>

                <div class="mb-3">
                  <div class="seprateTitle br-b-0 mt-0 pb-2">
                      <h5>Describe your flat/apartment</h5>
                      <p class="subText">Choose up to 2 highlights. We'll use these to get your description started</p>
                  </div>

                    <div class="place-options-grid place-options-grid-full-align">

                      <div class="place-option-wrap">
                          <input type="checkbox" name="highlights[]" value="Peaceful" {{ in_array('Peaceful', $selectedHighlights ?? []) ? 'checked' : '' }}>
                          <label class="place-option"><span class="check-circle"><i class="icon-tick"></i></span>Peaceful</label>
                      </div>

                      <div class="place-option-wrap">
                          <input type="checkbox" name="highlights[]" value="Unique" {{ in_array('Unique', $selectedHighlights ?? []) ? 'checked' : '' }}>
                          <label class="place-option"><span class="check-circle"><i class="icon-tick"></i></span>Unique</label>
                      </div>


                      <div class="place-option-wrap">
                          <input type="checkbox" name="highlights[]" value="Family-friendly" {{ in_array('Family-friendly', $selectedHighlights ?? []) ? 'checked' : '' }}>
                          <label class="place-option"><span class="check-circle"><i class="icon-tick"></i></span>Family-friendly</label>
                      </div>

                      <div class="place-option-wrap">
                          <input type="checkbox" name="highlights[]" value="Stylish" {{ in_array('Stylish', $selectedHighlights ?? []) ? 'checked' : '' }}>
                          <label class="place-option"><span class="check-circle"><i class="icon-tick"></i></span>Stylish</label>
                      </div>


                      <div class="place-option-wrap">
                          <input type="checkbox" name="highlights[]" value="Central" {{ in_array('Central', $selectedHighlights ?? []) ? 'checked' : '' }}>
                          <label class="place-option"><span class="check-circle"><i class="icon-tick"></i></span>Central</label>
                      </div>

                      <div class="place-option-wrap">
                          <input type="checkbox" name="highlights[]" value="Spacious" {{ in_array('Spacious', $selectedHighlights ?? []) ? 'checked' : '' }}>
                          <label class="place-option"><span class="check-circle"><i class="icon-tick"></i></span>Spacious</label>
                      </div>


                    </div>
                  </div>


                <div class="mb-3">
                  <div class="form-group">
                    <label>Create your description</label>
                    <textarea value="{{ old('description', $property->description ?? '') }}" name="description"  placeholder="Enter Description" rows="3"></textarea>
                    <!-- <input type="text"  class="form-control custom-border" placeholder=""  style="width:50%"/> -->
                   </div>
                
                </div>

                <div class="mb-3">
                  <div class="form-group mb-1">
                    <label>Choose who to welcome for your First Generation</label>
                  </div>
                  
                  <div class="row grid16">
                    <div class="col-md-6">

                      <div class="iconCheckField">
                        <input type="checkbox" name="guestType" value="any"  {{ ($property->  welcome_type ?? '') == 'any' ? 'checked' : '' }}>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-user-i add-icons types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Any Japanbnb guest</h5>
                                <p>Get reservations faster when you welcome anyone from the japanbnb community</p>
                            </div>
                          </div>
                      </div>

                      
                    </div>

                    <div class="col-md-6">
                      <div class="iconCheckField">
                        <input type="checkbox" name="guestType" value="experienced"   {{ ($property-> welcome_type ?? '') == 'experienced' ? 'checked' : '' }}>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-user-i add-icons types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">An experienced guest</h5>
                                <p>For your first guest, welcome someone with a good track record on Japanbnb who can offer tips for how to be a great Host.</p>
                            </div>
                          </div>
                      </div>

                    </div>
                  </div>
                </div>

                <div class="block">

                  <div class="form-group mb-1">
                    <label>Pick your booking settings</label>
                  </div>
                  
                  <div class="row grid16">
                    <div class="col-md-6">
                      <div class="iconCheckField">
                        <input type="checkbox" name="booking_setting" value="approve" {{ ($property->approval_type ?? '') == 'approve' ? 'checked' : '' }}>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-calender-lock types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Approve your first 5 booking</h5>
                                <p>Start by reviewing reservation requests, then switch to instant book so guests can book automatically .</p>
                            </div>
                          </div>
                      </div>

                      <!-- <label class="check-option d-block p-2 rounded w-100 h-100 position-relative">
                        
                        <span class="check-circle position-absolute d-flex align-items-center">
                          <i class="icon-tick text-white"></i>
                        </span>

                        <div class="d-flex align-items-center gap-2">
                          <div class="icon-bg d-flex align-items-center justify-content-center">
                            <span class="add-icons"><img src="{{ asset('assets/calendar-date-schedule-svgrepo-com.svg') }}" alt="Calendar" width="30" height="30"></span>
                          </div>
                          <div>
                            <p class="f-15 mb-1">Approve your first 5 bookings</p>
                            <p class="f-13 mb-0">
                              Start by reviewing reservation requests, then switch to instant book so guests can book automatically.
                            </p>
                          </div>
                        </div>
                      </label> -->
                    </div>

                    <div class="col-md-6">

                      <div class="iconCheckField">
                        <input type="checkbox" name="booking_setting" value="instant" {{ ($property->approval_type ?? '') == 'instant' ? 'checked' : '' }}>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-lightining types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">Use Instant Book</h5>
                                <p>Let guests book automatically.</p>
                            </div>
                          </div>
                      </div>

                      <!-- <label class="check-option d-block p-2 rounded w-100 h-100 position-relative">
                        
                        <span class="check-circle position-absolute d-flex align-items-center">
                          <i class="icon-tick text-white"></i>
                        </span>
                        <div class="d-flex align-items-center gap-2">
                          <div class="icon-bg d-flex align-items-center justify-content-center">
                             <span class="add-icons"><img src="{{ asset('assets/lighting.svg') }}" alt="Calendar" width="30" height="30"></span>
                          </div>
                          <div>
                            <p class="f-15 mb-1">Use Instant Book</p>
                            <p class="f-13 mb-0">Let guests book automatically.</p>
                          </div>
                        </div>
                      </label> -->

                    </div>
                  </div>
                </div>
              </div>
          </section>

           <!-- Footer controls -->
          <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
            <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">Back</button>
            <button type="submit" id="nextBtn"class="btn btn-dark sm mnW-110">Next</button>
               <input name="property_id" type="hidden" value="{{ request()->property_id }}"/>
            @csrf
          </div>
          </form>

              @endsection
@section('after-scripts')
<script>

 const chipEls = document.querySelectorAll('#chips .chip');
  chipEls.forEach(chip=>{
    chip.addEventListener('click', e=>{
      const input = chip.querySelector('input');
      // prevent label default double toggle
      if(e.target.tagName !== 'INPUT') input.checked = !input.checked;
      chip.classList.toggle('active', input.checked);

      const checked = document.querySelectorAll('#chips input:checked');
      if(checked.length > 2){
        // uncheck the most recently toggled on
        input.checked = false;
        chip.classList.remove('active');
      }
    });
  });



$(document).ready(function () {
  $('#step5Property').on('submit', function (e) {
    e.preventDefault();
    
    let formData = new FormData(this);
     $.ajax({
      url: "{{ route('listings.create.storeStep5') }}",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        console.log("Step 5 saved:", response);
         window.location.href= "{{ route('listings.create.step6') }}?property_id=" + response.property_id;
      
      
      },
      error: function (xhr) {
        console.error(xhr.responseText);
       // alert('Error saving Step 2');
      }
    });
  });
});


$('#prevBtn').on('click', function () {
    let propertyId = $("input[name='property_id']").val();
    if (propertyId) {
      
        window.location.href = "{{ route('listings.create.step4') }}?property_id=" + propertyId;
    } 
});

</script>
@endsection