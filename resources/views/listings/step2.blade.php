@extends('layouts.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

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
 <form id="step2property">
  <section class="pane" data-step="2">
    <p class="pane-header mb-0">{{ __('messages.property_step2.title') }}</p>

    <div class="pane-body">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="form-group">
            <label>{{ __('messages.property_step2.form.address1_label') }}</label>
            <textarea  rows="3" placeholder="Enter" name="address1">{{ old('address1', $property->address1 ?? '') }}</textarea>
          </div>

          <div class="form-group">
            <label>{{ __('messages.property_step2.form.address2_label') }}</label>
            <input type="text" placeholder="Enter" name="address2" value="{{ old('address2', $property->address2 ?? '') }}" />
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>{{ __('messages.property_step2.form.landmark_label') }}</label>
                <input type="text" placeholder="Enter" name="landmark" value="{{ old('landmark', $property->landmark ?? '') }}"/>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>{{ __('messages.property_step2.form.pincode_label') }}</label>
                <input type="text" placeholder="Enter" name="pincode" value="{{ old('pincode', $property->pincode ?? '') }}" />
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>{{ __('messages.property_step2.form.city_label') }}</label>
                <input type="text" placeholder="Enter" name="city" value="{{ old('city', $property->city ?? '') }}" />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>{{ __('messages.property_step2.form.district_label') }}</label>
                <input type="text" placeholder="Enter" name="district" value="{{ old('district', $property->district ?? '') }}" />
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>{{ __('messages.property_step2.form.state_label') }}</label>
                <input type="text" placeholder="Enter" name="state" value="{{ old('state', $property->state ?? '') }}" />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>{{ __('messages.property_step2.form.country_label') }}</label>
                <div class="customSelect">
                  <select class="form-select rounded custom-border" name="country">
                    <option value="Japan" {{ (old('country', $property->country ?? '') == 'Japan') ? 'selected' : '' }}>Japan</option>
                    <option value="United States" {{ (old('country', $property->country ?? '') == 'United States') ? 'selected' : '' }}>United States</option>
                    <option value="United Kingdom" {{ (old('country', $property->country ?? '') == 'United Kingdom') ? 'selected' : '' }}>United Kingdom</option>
                    <option value="India" {{ (old('country', $property->country ?? '') == 'India') ? 'selected' : '' }}>India</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
    <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">{{ __('messages.property_step2.form.button.back') }}</button>
    <button type="submit" id="nextBtn" class="btn btn-dark sm mnW-110">{{ __('messages.property_step2.form.button.next') }}</button>
    <input name="property_id" type="hidden" value="{{ $property->id ?? request()->property_id }}"/>
    @csrf
  </div>
</form>

@endsection
@section('after-scripts')
<script>

$(document).ready(function () {
  $('#step2property').on('submit', function (e) {
    e.preventDefault();
    
    let formData = new FormData(this);
   
    $.ajax({
      url: "{{ route('listings.create.storeStep2') }}",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        console.log("Step 2 saved:", response);

      
       window.location.href =  "{{ route('listings.create.step3') }}?property_id=" + response.property_id;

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
      
        window.location.href = "{{ route('listings.create.step1') }}?property_id=" + propertyId;
    } 
});




</script>

@endsection