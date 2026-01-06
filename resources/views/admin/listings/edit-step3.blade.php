@extends('admin.layout.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

 @php $currentStep = 3; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>
        


 <form id="step3Property" action="{{ route('admin.listings.edit.storeStep3', $property->id) }}" method="POST">
     <input type="hidden" name="property_id" value="{{ $property->id }}">
         <!-- Step-3 -->
          <section class="pane" data-step="3">
                <p class="pane-header mb-0">
                   {{ __('messages.property_step3.title') }}
                </h5>
  
              <div class="pane-body">
                <h5 class="labelTitle">{{ __('messages.property_step3.form_input.section_title') }}</h5>
                <hr class="seprateDivider mt-0 mb-3">
                

                <div class="row grid16">
                  <div class="col-xl-25 col-lg-3 col-md-6">
                    <div class="form-group">
                        <label>{{ __('messages.property_step3.form_input.guests_label') }}</label>
                        <div class="numberIcon-fields">
                          <div class="icon"><span class="icon-user-i place-icons"></span></div>
                          <div class="fieldWrap">
                            <input type="number" name="guests" min="0" placeholder="eg 00"  value="{{ old('guests', $property->guests) }}">  
                            <div class="arrowBtnWrap">
                              <button type="button" class="p-0"><span class="icon-arrow-up-sm"></span></button>
                              <button type="button" class="p-0"><span class="icon-arrow-down-sm"></span></button>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>
                  
                  <div class="col-xl-25 col-lg-3 col-md-6">
                    <div class="form-group">
                        <label> {{ __('messages.property_step3.form_input.bedrooms_label') }}</label>
                        <div class="numberIcon-fields">
                          <div class="icon">
                            <span class="icon-bed place-icons"></span>
                          </div>
                          <div class="fieldWrap">
                            <input type="number" min="0" placeholder="eg 00" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}">  
                            <div class="arrowBtnWrap">
                              <button type="button" class="p-0"><span class="icon-arrow-up-sm"></span></button>
                              <button type="button" class="p-0"><span class="icon-arrow-down-sm"></span></button>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>

                  <div class="col-xl-25 col-lg-3 col-md-6">
                    <div class="form-group">
                        <label>{{ __('messages.property_step3.form_input.beds_label') }}</label>
                        <div class="numberIcon-fields">
                          <div class="icon">
                            <span class="icon-sleep place-icons"></span>
                          </div>
                          <div class="fieldWrap">
                            <input type="number" min="0" placeholder="eg 00" name="beds" value="{{ old('beds', $property->beds) }}"/>  
                            <div class="arrowBtnWrap">
                              <button type="button" class="p-0"><span class="icon-arrow-up-sm"></span></button>
                              <button type="button" class="p-0"><span class="icon-arrow-down-sm"></span></button>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>

                  <div class="col-xl-25 col-lg-3 col-md-6">
                    <div class="form-group">
                        <label>{{ __('messages.property_step3.form_input.bathrooms_label') }}</label>

                        <div class="numberIcon-fields">
                          <div class="icon">
                            <span class="icon-bathroom place-icons"></span>
                          </div>
                          <div class="fieldWrap">
                            <input type="number" min="0" placeholder="eg 00" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}"/>  
                            <div class="arrowBtnWrap">
                              <button type="button" class="p-0"><span class="icon-arrow-up-sm"></span></button>
                              <button type="button" class="p-0"><span class="icon-arrow-down-sm"></span></button>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>
                  <div class="col-xl-25 col-lg-3 col-md-6">
                    <div class="form-group">
                        <label>Maximum Guest</label>
                        <div class="numberIcon-fields">
                          <div class="icon">
                            <i class="fa fa-user-group"></i>
                          </div>
                          <div class="fieldWrap">
                           <input type="number" min="0" placeholder="eg 00" name="maximum_guest"  value="{{ old('maximum_guest', $property->maximum_guest) }}" />
                            <div class="arrowBtnWrap">
                              <button type="button" class="p-0"><span class="icon-arrow-up-sm"></span></button>
                              <button type="button" class="p-0"><span class="icon-arrow-down-sm"></span></button>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>
                </div>

                <h5 class="labelTitle mt-2">{{ __('messages.property_step3.amenities.note') }}</h5>
                <hr class="seprateDivider mt-0 mb-3">
                

               <div class="mb-3">
                    <div class="form-group">
                        <label>{{ __('messages.property_step3.amenities.favourites_title') }}</label>
                    </div>
                    
                    <div class="row g-2">
                        @foreach($favourites as $favourite)
                        <div class="col-md-6 col-lg-3">
                            <div class="iconCheckField">
                                <input  type="checkbox"  name="favourite[]"  value="{{ $favourite->id }}"  {{ in_array($favourite->id, $selectedFavourites ?? []) ? 'checked' : '' }}>
                                <div class="check-option position-relative">
                                    <div class="iconBg iconBgH54">
                                        <i class="{{ $favourite->icon }} types-icon"></i>
                                    </div>
                                    <div class="cont">
                                        <h5 class="mb-0">{{ $favourite->name }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    </div>


               <div class="mb-3">
                    <div class="form-group">
                        <label>{{ __('messages.property_step3.amenities.standout_title') }}</label>
                    </div>
                    
                    <div class="row g-2">
                        @foreach($amenities as $amenity)
                        <div class="col-md-6 col-lg-3">

                            <div class="iconCheckField">
                              <input type="checkbox"  name="amenities[]"  value="{{ $amenity->id }}" {{ in_array($amenity->id, $selectedAmenities ?? []) ? 'checked' : '' }}>
                              <div class="check-option position-relative">
                                
                                  <div class="iconBg iconBgH54">
                                    <i class="{{ $amenity->icon }} types-icon"></i>
                                  </div>
                                  <div class="cont">
                                    <h5 class="mb-0">{{ $amenity->name }}</h5>
                                  </div>
                                
                              </div>
                            </div>

                        </div>
                        @endforeach
                    </div>
                    </div>

                   
                       
                    @php
                    $savedSafety = [];

                    if (!empty($property->safety_features)) {
                        if (is_string($property->safety_features)) {
                             $decoded = json_decode($property->safety_features, true);
                            if (is_array($decoded)) {
                                $savedSafety = $decoded;
                            }
                        } elseif (is_array($property->safety_features)) {
                             $savedSafety = $property->safety_features;
                        }
                    }
                @endphp

                <div class="">
                    <div class="form-group">
                      <label>{{ __('messages.property_step3.amenities.safety_title') }}</label>
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-md-6 col-lg-3">
                            <div class="iconCheckField">
                            <input  type="checkbox"  name="safety[]"  value="Smoke Alarm" {{ in_array('Smoke Alarm', $savedSafety) ? 'checked' : '' }}>
                            <div class="check-option position-relative">
                              
                                <div class="iconBg iconBgH54">
                                  <i class="icon-smoke-alarm types-icon"></i>
                                </div>
                                <div class="cont">
                                  <h5 class="mb-0">{{ __('messages.property_step3.amenities.smoke_alarm') }}</h5>
                                </div>
                              
                            </div>
                          </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="iconCheckField">
                                <input type="checkbox" name="safety[]" value="First aid kit" {{ in_array('First aid kit', $savedSafety) ? 'checked' : '' }}>
                                <div class="check-option position-relative">
                                    <div class="iconBg iconBgH54">
                                      <i class="icon-first-aid-kit  types-icon"></i>
                                    </div>
                                    <div class="cont">
                                      <h5 class="mb-0">{{ __('messages.property_step3.amenities.first_aid') }}</h5>
                                    </div>
                                  
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="iconCheckField">
                                <input  type="checkbox"  name="safety[]"  value="Fire Extinguisher" {{ in_array('Fire Extinguisher', $savedSafety) ? 'checked' : '' }}>
                                <div class="check-option position-relative">
                                    <div class="iconBg iconBgH54">
                                      <i class="icon-fire-extinguisher  types-icon"></i>
                                    </div>
                                    <div class="cont">
                                      <h5 class="mb-0">{{ __('messages.property_step3.amenities.fire_extinguisher') }}</h5>
                                    </div>
                                  
                                </div>
                              </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="iconCheckField">
                            <input  type="checkbox"  name="safety[]"  value="Carbon Monoxide Alarm" {{ in_array('Carbon Monoxide Alarm', $savedSafety) ? 'checked' : '' }}>
                            <div class="check-option position-relative">
                                <div class="iconBg iconBgH54">
                                  <i class="icon-carbon-alarm  types-icon"></i>
                                </div>
                                <div class="cont">
                                  <h5 class="mb-0">{{ __('messages.property_step3.amenities.carbon_monoxide') }}</h5>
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
            <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">{{ __('messages.property_step3.button.back') }}</button>
            <button type="submit" id="nextBtn" class="btn btn-dark sm mnW-110">{{ __('messages.property_step3.button.next') }}</button>
            <input name="property_id" type="hidden" value="{{ request()->property_id }}"/>
            @csrf
          </div>
</form>
          @endsection
@section('after-scripts')

<script>

// $(document).ready(function () {
//   $('#step3Property').on('submit', function (e) {
//     e.preventDefault();
   
//     let formData = new FormData(this);
//     alert('step3');
//     $.ajax({
//       url: "{{ route('listings.create.storeStep3') }}",
//       method: "POST",
//       data: formData,
//       processData: false,
//       contentType: false,
//       success: function (response) {
//         console.log("Step 3 saved:", response);

      
   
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
          let url = "{{ route('listings.edit.step2', ['property' => ':id']) }}";
          url = url.replace(':id', propertyId);
          window.location.href = url;
      }
      });

});


$(document).on('click', '.arrowBtnWrap button', function () {

    // find the block this button belongs to
    let block = $(this).closest('.numberIcon-fields');

    // find input inside this block
    let input = block.find('input[type="number"]');

    let current = parseInt(input.val()) || 0;
    let min = parseInt(input.attr('min')) || 0;

    // check if clicked button is UP or DOWN
    if ($(this).find('.icon-arrow-up-sm').length) {
        input.val(current + 1);
    } 
    else if ($(this).find('.icon-arrow-down-sm').length) {
        if (current > min) {
            input.val(current - 1);
        }
    }
});



</script>
      @endsection