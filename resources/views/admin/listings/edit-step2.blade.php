@extends('admin.layout.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>

 @php $currentStep = 2; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>
        
 <!-- Step 2 -->
 <form id="step2property" action="{{ route('admin.listings.edit.storeStep2', $property->id) }}" method="POST" >
    <input type="hidden" name="property_id" value="{{ $property->id }}">
          <section class="pane" data-step="2">
                <p class="pane-header mb-0">
                  {{ __('messages.property_step2.title') }}
                </p>

              <div class="pane-body">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('messages.property_step2.form.address1_label') }}</label>
                      <textarea rows="3" placeholder="{{ __('messages.property_step2.form.address1_placeholder') }}" name="address1">{{ old('address1', $property->address1) }}</textarea>
                    </div>

                    <div class="form-group">
                      <label>{{ __('messages.property_step2.form.address2_label') }}</label>
                      <input type="text" placeholder="{{ __('messages.property_step2.form.address2_placeholder') }}" name="address2" value="{{ old('address2', $property->address2) }}"/>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                            <label>{{ __('messages.property_step2.form.landmark_label') }}</label>
                            <input type="text" placeholder="{{ __('messages.property_step2.form.landmark_placeholder') }}" name="landmark" value="{{ old('landmark', $property->landmark) }}" />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label>{{ __('messages.property_step2.form.pincode_label') }}</label>
                            <input type="text" placeholder="{{ __('messages.property_step2.form.pincode_placeholder') }}" name="pincode" value="{{ old('pincode', $property->pincode) }}"  />
                        </div>
                      </div>
                    </div>

                    <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('messages.property_step2.form.city_label') }}</label>
                                <div class="customSelect">
                                    <select class="form-select rounded custom-border" name="city">
                                        <option selected disabled>{{ __('messages.property_step2.form.city_placeholder') }}</option>
                                        @foreach(['Udaipur','Jaipur','Chandigarh'] as $city)
                                            <option value="{{ $city }}" {{ $property->city == $city ? 'selected' : '' }}>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                         </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('messages.property_step2.form.district_label') }}</label>
                                <div class="customSelect">
                                    <select class="form-select rounded custom-border" name="district">
                                        <option selected disabled>{{ __('messages.property_step2.form.district_placeholder') }}</option>
                                        @foreach(['South','Central','North'] as $district)
                                            <option value="{{ $district }}" {{ $property->district == $district ? 'selected' : '' }}>{{ $district }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                     <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('messages.property_step2.form.state_label') }}</label>
                                <div class="customSelect">
                                    <select class="form-select rounded custom-border" name="state">
                                        <option selected disabled>{{ __('messages.property_step2.form.state_placeholder') }}</option>
                                        @foreach(['Rajasthan','Maharashtra','Punjab'] as $state)
                                            <option value="{{ $state }}" {{ $property->state == $state ? 'selected' : '' }}>{{ $state }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label>{{ __('messages.property_step2.form.country_label') }}</label>
                            <div class="customSelect">
                                <select class="form-select rounded custom-border" name="country">
                                    @foreach(['India','United States','United Kingdom'] as $country)
                                        <option value="{{ $country }}" {{ $property->country == $country ? 'selected' : '' }}>{{ $country }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>

                  <div class="col-lg-6">
                    
                    <div class="ratio h-100 rounded shadow-sm overflow-hidden">
                      <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3889.3383324345864!2d80.19396167507577!3d12.885584387417744!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a525e9442bde8d9%3A0x7e6e441e4d872a1c!2sMedavakkam%2C%20Chennai!5e0!3m2!1sen!2sin!4v1708688000000!5m2!1sen!2sin"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                      ></iframe>
                    </div>
                    <!-- <p class="f-15 mt-3 color-dark">{{ __('messages.property_step2.form.map_label') }}</p> -->
                  </div>
                </div>
              </div>
          </section>
 <!-- Footer controls -->
          <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
            <button type="button" id="prevBtn" 
              class="btn mnW-110 btn btn-outline-dark sm">{{ __('messages.property_step2.form.button.back') }}</button>
            
            <button type="submit" id="nextBtn" 
              class="btn mnW-110 btn btn-dark sm">{{ __('messages.property_step2.form.button.next') }}
            </button>
            <input name="property_id" type="hidden" value="{{ request()->property_id }}"/>
            @csrf
          </div>
</form>
@endsection
@section('after-scripts')
<script>

// $(document).ready(function () {
//   $('#step2property').on('submit', function (e) {
//     e.preventDefault();
    
//     let formData = new FormData(this);
//     alert('dfd');
//     $.ajax({
//       url: "{{ route('listings.create.storeStep2') }}",
//       method: "POST",
//       data: formData,
//       processData: false,
//       contentType: false,
//       success: function (response) {
//         console.log("Step 2 saved:", response);

      
//        window.location.href =  "{{ route('listings.create.step3') }}?property_id=" + response.property_id;

//       },
//       error: function (xhr) {
//         console.error(xhr.responseText);
//         alert('Error saving Step 2');
//       }
//     });
//   });
// });

$(document).ready(function () {
    $('#backBtn').on('click', function () {
        let propertyId = $("input[name='property_id']").val();

        // Load Step 1 via AJAX
        $.ajax({
            url: "{{ route('listings.create.step1') }}?property_id=" + propertyId,
            method: "GET",
            success: function (html) {
                $('#step2-card').replaceWith(html);

                // Update browser URL (optional)
                window.history.pushState(
                    { step: 1, property_id: propertyId },
                    'Step 1',
                    "{{ route('listings.create.step1') }}?property_id=" + propertyId
                );
            },
            error: function () {
                alert('Error loading Step 1');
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


    // $("#prevBtn, .prevBtn").on("click", function (e) {
    //     e.preventDefault();
    //     let prevStep = currentStep - 1;
    //     if (prevStep < 1) prevStep = 1;
        
    //     window.location.href = stepRoutes[prevStep] + "?property_id=" + propertyId;
    // });

    $('#prevBtn').on('click', function () {
      let propertyId = $("input[name='property_id']").val();

      if (propertyId) {
          let url = "{{ route('listings.edit.step1', ['property' => ':id']) }}";
          url = url.replace(':id', propertyId);
          window.location.href = url;
      }
    });

});




</script>

@endsection