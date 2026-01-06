

  @extends('layouts.vertical', ['title' => __('messages.property_step6.main_title'), 'subTitle' => 'Customers'])

@section('content')
<style>
.form-group label {
    margin-top: 36px;
}

</style>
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

 <form id="step6Property123"  action="{{route('listings.edit.storeStep6', $property->id)}}"method="POST" >
     @csrf
    <input type="hidden" name="property_id" value="{{ $property->id }}">
 <!-- Step 6 -->
          <section class="pane" data-step="6">
            @php
            $selectedSafetyDetails = is_array($property->safety_details) ? $property->safety_details : json_decode($property->safety_details ?? '[]', true);
            @endphp

            <div class="d-block">
              <p class="pane-header mb-0">
               
                {{ __('messages.property_step6.section_title') }}
              </p>

              <div class="pane-body">
                <h5 class="labelTitle">{{ __('messages.property_step6.safety_details_title') }}</h5>
                <hr class="seprateDivider mt-3">

                <div class="form-group">
                  <label>{{ __('messages.property_step6.safety_details_subtitle') }}</label>
                </div>
                

                <div class="d-flex flex-wrap gap-5 mb-4">

                  <!-- Exterior camera -->
                  <div class="form-check d-flex align-items-center gap-2 me-3">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      name="safety_details[]"
                      value="Exterior camera"
                      id="cameraCheck"
                      {{ in_array('Exterior camera', $selectedSafetyDetails ?? []) ? 'checked' : '' }}
                    />
                    <label class="form-check-label medium pt-1 color-dark" for="cameraCheck">
                     {{ __('messages.property_step6.safety_options.exterior_camera') }} 
                    </label>
                  </div>

                  <!-- Noise monitor -->
                  <div class="form-check d-flex align-items-center gap-2 me-3">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      name="safety_details[]"
                      value="Noise monitor"
                      id="noiseCheck"
                      {{ in_array('Noise monitor', $selectedSafetyDetails ?? []) ? 'checked' : '' }}
                    />
                    <label class="form-check-label medium pt-1 color-dark" for="noiseCheck">
                     {{ __('messages.property_step6.safety_options.noise_monitor') }} 
                    </label>
                  </div>

                  <!-- No Weapon -->
                  <div class="form-check d-flex align-items-center gap-2 me-3">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      name="safety_details[]"
                      value="No Weapon"
                      id="weaponCheck"
                      {{ in_array('No Weapon', $selectedSafetyDetails ?? []) ? 'checked' : '' }}
                    />
                    <label class="form-check-label medium pt-1 color-dark" for="weaponCheck">
                     {{ __('messages.property_step6.safety_options.no_weapon') }}  
                    </label>
                  </div>
                </div>

                   <!-- Accessibility Features -->
                      <div class="form-group">
                        <label>Accessibility Features</label>
                       
                    </div>

                    <div class="row g-2">

                        <!-- Self check-in -->
                        <div class="col-md-6 col-lg-3 col-xl-25">
                            <div class="iconCheckField">
                                <input type="checkbox"
                                      name="accessibility_features[]"
                                      value="self_check_in"
                                      {{ $property->self_check_in ? 'checked' : '' }}>

                                <div class="check-option position-relative">
                                    <div class="iconBg iconBgH54">
                                        <i class="icon-key types-icon"></i>
                                    </div>
                                    <div class="cont">
                                        <h5 class="mb-0">Self check-in</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Allow Pets -->
                        <div class="col-md-6 col-lg-3 col-xl-25">
                            <div class="iconCheckField">
                                <input type="checkbox"
                                      name="accessibility_features[]"
                                      value="allow_pets"
                                      {{ $property->allow_pets ? 'checked' : '' }}>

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

                        <!-- Swimming Pool -->
                        <div class="col-md-6 col-lg-3 col-xl-25">
                            <div class="iconCheckField">
                                <input type="checkbox"
                                      name="accessibility_features[]"
                                      value="swimming_pool"
                                      {{ $property->swimming_pool ? 'checked' : '' }}>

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

                <!-- end Accessibility Features -->

                <div class="bgLightGrey rounded notes medium">
                  <p class="theme-color mb-1 f-15"> {{ __('messages.property_step6.notes_title') }}  </p>
                  <p class="mb-0 color-dark">{{ __('messages.property_step6.notes_description') }}  <span class="theme-color">   {{ __('messages.property_step6.Japanbnblink') }}  </span>    {{ __('messages.property_step6.anti_discrimination') }}
                    <span class="fw-semibold">   {{ __('messages.property_step6.gest_host_fee') }}</span>.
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
              <h4 class="success-text fw-bold mb-2"> {{ __('messages.property_step6.success_title') }} </h4>
              <p class="f-15 mx-auto" style="max-width: 500px;">
               {{ __('messages.property_step6.success_message') }} 
              </p>
            </div>
          </div>


          <!-- Footer controls -->
          <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
            <button type="button" id="prevBtn" 
              class="btn btn-outline-dark sm mnW-110"> {{ __('messages.property_step6.button_back') }}   </button>
            
            <button type="submit" id="nextBtn" 
              class="btn btn-dark sm mnW-110"> {{ __('messages.property_step6.button_next') }}   
            </button>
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
    alert('step6');
    $.ajax({
      url: "{{ route('listings.create.storeStep6') }}",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        console.log("Step 6 saved:", response);
          alert('step 6 done');
        
           window.location.href = response.redirect_url;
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

    
        $("#stepBtn" + i).on("click", function () {
            window.location.href = stepRoutes[i] + "?property_id=" + propertyId;
        });
    }

  

      $('#prevBtn').on('click', function () {
      let propertyId = $("input[name='property_id']").val();

      if (propertyId) {
          let url = "{{ route('listings.edit.step5', ['property' => ':id']) }}";
          url = url.replace(':id', propertyId);
          window.location.href = url;
      }
      });
});

</script>



  @endsection