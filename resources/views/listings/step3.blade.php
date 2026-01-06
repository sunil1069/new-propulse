@extends('layouts.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 @php $currentStep = 3; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>
        


 <form id="step3Property">
         <!-- Step-3 -->
          <section class="pane" data-step="3">
                <p class="pane-header mb-0">
                  {{ __('messages.property_step3.title') }}
                </p>
  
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
                        <input type="number" name="guests" min="1" value="{{ old('guests', $property->guests ?? 1) }}" />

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
                      <label>{{ __('messages.property_step3.form_input.bedrooms_label') }}</label>

                      <div class="numberIcon-fields">
                        <div class="icon">
                          <span class="icon-bed place-icons"></span>
                        </div>
                        <div class="fieldWrap">
                        <input type="number" name="bedrooms" min="1" value="{{ old('bedrooms', $property->bedrooms ?? 1) }}" />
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
                          <input type="number" name="beds" min="1" value="{{ old('beds', $property->beds ?? 1) }}" />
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
                          <input type="number" name="bathrooms" min="1" value="{{ old('bathrooms', $property->bathrooms ?? 1) }}" />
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
                            <span class="icon-bed place-icons"></span>
                          </div>
                          <div class="fieldWrap">
                            <input type="number" name="maximum_guest" min="1" value="{{ old('maximum_guest', $property->maximum_guest ?? 1) }}" />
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
                  <label >{{ __('messages.property_step3.amenities.favourites_title') }}</label>
                  </div>
                  <div class="row grid14">
                  @foreach($favourites as $favourite)
                  <div class="col-md-6 col-lg-3 col-xl-25">
                    <div class="iconCheckField">
                      <input type="checkbox" name="favourite[]" value="{{ $favourite->id }}" {{ in_array($favourite->id, $selectedFavourites ?? []) ? 'checked' : '' }} >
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
                  <div class="col-md-6 col-lg-3 col-xl-25">

                    <div class="iconCheckField">
                      <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" {{ in_array($amenity->id, $selectedAmenities ?? []) ? 'checked' : '' }}>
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

                <div class="">
                  <div class="form-group">
                  <label>{{ __('messages.property_step3.amenities.safety_title') }}</label>
                  </div>
                  
                  <div class="row g-2">
                    <div class="col-md-6 col-lg-3 col-xl-25">
                       <div class="iconCheckField">
                        <input type="checkbox" name="safety[]" value="Smoke Alarm"  {{ in_array('Smoke Alarm', $selectedSafety ?? []) ? 'checked' : '' }}>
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
                    
                    <div class="col-md-6 col-lg-3 col-xl-25">
                      <div class="iconCheckField">
                        <input type="checkbox" name="safety[]" value="First aid kit" {{ in_array('First aid kit', $selectedSafety ?? []) ? 'checked' : '' }}>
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

                    <div class="col-md-6 col-lg-3 col-xl-25">
                      <div class="iconCheckField">
                        <input type="checkbox" name="safety[]" value="Fire Extinguisher" {{ in_array('Fire Extinguisher', $selectedSafety ?? []) ? 'checked' : '' }}>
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

                    <div class="col-md-6 col-lg-3 col-xl-25">
                      <div class="iconCheckField">
                        <input type="checkbox" name="safety[]" value="Carbon Monoxide Alarm"  {{ in_array('Carbon Monoxide Alarm', $selectedSafety ?? []) ? 'checked' : '' }}>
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
            <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">Back</button>
            
           <button type="submit" id="nextBtn" class="btn btn-dark sm mnW-110">Next</button>
            <input name="property_id" type="hidden" value="{{ request()->property_id }}"/>
            @csrf
          </div>
</form>
          @endsection
@section('after-scripts')

<script>
$(document).ready(function () {
  $('#step3Property').on('submit', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    // Clear previous errors
    $('.text-danger').text('');

    $.ajax({
      url: "{{ route('listings.create.storeStep3') }}",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if(response.status === 'success'){
          window.location.href = "{{ route('listings.create.step4') }}?property_id=" + response.property_id;
        }
      },
      error: function (xhr) {
        if(xhr.status === 422){
          let errors = xhr.responseJSON.errors;
          $.each(errors, function(field, messages){
            // Find the error container for the input field
            $('[name="'+field+'"]').closest('.col-lg-3').find('.text-danger').text(messages[0]);
          });
        } else {
          console.error(xhr.responseText);
        }
      }
    });
  });
});

$('#prevBtn').on('click', function () {
    let propertyId = $("input[name='property_id']").val();
    if (propertyId) {
      
        window.location.href = "{{ route('listings.create.step2') }}?property_id=" + propertyId;
    } 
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