

  @extends('layouts.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
      @php $currentStep = 6; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>

 <form id="step6Property"  method="POST" >
     @csrf
    
<input type="hidden" name="property_id" value="{{ request('property_id') }}">

 <!-- Step 6 -->
          <section class="pane" data-step="6">
            <div class="d-block">
              <p class="pane-header mb-0">
                Finish & Publish
              </p>

              <div class="pane-body">
                <h5 class="labelTitle">Your safety details</h5>
                <hr class="seprateDivider mt-3">
                
                <div class="form-group">
                  <label>Does your place have any of these?</label>
                </div>


                <div class="d-flex flex-wrap gap-5 mb-4">
                  <div class="form-check d-flex align-items-center gap-2 me-3">
                    <input class="form-check-input" type="checkbox" name="safety_details[]" value="Exterior camera" id="cameraCheck" />
                    <label class="form-check-label medium pt-1 color-dark" for="cameraCheck">
                      Exterior security camera present
                    </label>
                  </div>
                  <div class="form-check d-flex align-items-center gap-2 me-3">
                    <input class="form-check-input" type="checkbox" name="safety_details[]" value="Noise monitor" id="noiseCheck" />
                    <label class="form-check-label medium pt-1 color-dark" for="noiseCheck">
                      Noise decibel monitor presents
                    </label>
                  </div>
                  <div class="form-check d-flex align-items-center gap-2 me-3">
                    <input class="form-check-input" type="checkbox" name="safety_details[]" value="No Weapon" id="weaponCheck" />
                    <label class="form-check-label medium pt-1 color-dark" for="weaponCheck">
                      Weapon(s) on the monitor
                    </label>
                  </div>
                </div>

                <!-- Accessibility Features -->
                  <div class="">
                  <div class="form-group">
                  <label>Accessibility Features</label>
                  
                  </div>
                  
                  <div class="row g-2">
                    <div class="col-md-6 col-lg-3 col-xl-25">
                       <div class="iconCheckField">
                        <input type="checkbox" name="accessibility_features[]" value="self_check_in" >
                        <div class="check-option position-relative">
                          
                            <div class="iconBg iconBgH54">
                               <i class="icon-key types-icon"></i>
                            </div>
                            <div class="cont">
                              <h5 class="mb-0">Self check in</h5>
                            </div>
                          
                        </div>
                      </div>

                      
                    </div>
                    
                    <div class="col-md-6 col-lg-3 col-xl-25">
                      <div class="iconCheckField">
                        <input type="checkbox" name="accessibility_features[]" value="allow_pets">
                        <div class="check-option position-relative">
                            <div class="iconBg iconBgH54">
                            <i class="icon-pets types-icon"></i>
                            </div>
                            <div class="cont">
                              <h5 class="mb-0">Allow Pets</h5>
                            </div>
                          
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-3 col-xl-25">
                      <div class="iconCheckField">
                        <input type="checkbox" name="accessibility_features[]" value="swimming_pool"  >
                        <div class="check-option position-relative">
                            <div class="iconBg iconBgH54">
                              <i class="icon-swimming-pool types-icon"></i>
                            </div>
                            <div class="cont">
                              <h5 class="mb-0">Swimming Pool</h5>
                            </div>
                          
                        </div>
                      </div>

                    </div>
                  </div>
                </div>
                <!-- end Accessibility Features -->

                <div class="bgLightGrey rounded notes medium">
                  <p class="theme-color mb-1 f-15">Notes:</p>
                  <p class="mb-0 color-dark">Security cameras that monitor indoor spaces are not allowed even if they’re turned off.
                    All exterior security cameras must be disclosed. Be sure to comply with your local laws and review
                    <span class="theme-color">Japanbnb</span> anti-discrimination policy and
                    <span class="fw-semibold">guest and host fees</span>.
                  </p>
                </div>
              </div>
            </div>
            
          </section>
          <!-- Success Pane (Hidden initially) -->
          <div id="successPane" class="pane d-none text-center py-5">
            <div class="d-flex flex-column align-items-center justify-content-center">
              <div class="success-tick rounded-circle d-flex align-items-center justify-content-center mb-3" >
                <i class="icon-tick text-white fs-3"></i>
              </div>
              <h4 class="success-text fw-bold mb-2">Success!</h4>
              <p class="f-15 mx-auto" style="max-width: 500px;">
                Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                Lorem Ipsum has been the industry's standard dummy text ever.
              </p>
            </div>
          </div>


          <!-- Footer controls -->
          <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
            <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">Back</button>
            
            <button type="submit" id="nextBtn"  class="btn btn-dark sm mnW-110">Next</button>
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
  $('#step6Property').on('submit', function (e) {
    e.preventDefault();
    
    let formData = new FormData(this);
     $.ajax({
      url: "{{ route('listings.create.storeStep6') }}",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        console.log("Step 6 saved:", response);
          
        
           if (response.redirect_url) {
                window.location.href = response.redirect_url;
            } else {
                console.error("Redirect URL not found in response");
            }
        // $.ajax({
        //   url: "{{ route('listings.create.step6') }}?property_id=" + response.property_id,
        //   method: "GET",
        //   success: function (html) {
        //     console.log(html);
        //     $('#step5-card').replaceWith(html);

           
        //     // window.history.pushState(
        //     //   { step: 6, property_id: response.property_id },
        //     //   'Step 6',
        //     //   '/listings/create/step-6?property_id=' + response.property_id
        //     // );
          
        //       window.history.pushState(
        //         { step: 6, property_id: response.property_id },
        //         'Step 6',
        //         "{{ route('listings.create.step6') }}?property_id=" + response.property_id
        //       );
              
        //   },
        //   error: function () {
        //     alert('Error loading Step 3');
        //   }
        // });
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
      
        window.location.href = "{{ route('listings.create.step5') }}?property_id=" + propertyId;
    } 
});
</script>



  @endsection