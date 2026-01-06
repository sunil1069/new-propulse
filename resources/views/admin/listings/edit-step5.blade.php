
  @extends('admin.layout.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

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


   <form id="step5Property" action="{{route('admin.listings.edit.storeStep5', $property->id)}}"  method="POST" >
    <input type="hidden" name="property_id" value="{{ $property->id }}">
  <!-- Step 5 -->
          <section class="pane" data-step="5">
            <div class="border rounded bg-white">
                <p class="pane-header mb-0">
                   {{ __('messages.property_step5.title') }}
                </p>
              </div>

              <div class="pane-body">
                <div class="mb-3">
                  <div class="seprateTitle br-b-0 mt-0 pb-2">
                      <h5>{{ __('messages.property_step5.short_title.title') }}</h5>
                      <p class="subText">{{ __('messages.property_step5.short_title.subtitle') }}</p>
                  </div>
                  <div class="form-group">
                    <input type="text" name="short_title" value="{{$property->title}}" placeholder="Enter short title">
                  </div>
                  
                </div>

                @php
                  $selectedHighlights = $property->property_highlights ?? [];
                @endphp

                <div class="mb-3">
                  <div class="seprateTitle br-b-0 mt-0 pb-2">
                      <h5>{{ __('messages.property_step5.highlights.title') }}</h5>
                      <p class="subText">{{ __('messages.property_step5.highlights.subtitle') }}</p>
                  </div>
                  

                  <div class="place-options-grid place-options-grid-full-align">
                    @foreach (['Peacefulsdsd', 'Unique', 'Family-friendly', 'Stylish', 'Central', 'Spacious'] as $highlight)
                       <div class="place-option-wrap">
                        <input type="checkbox" name="highlights[]" value="{{ $highlight }}" {{ in_array($highlight, $selectedHighlights) ? 'checked' : '' }}>
                        <label class="place-option"><span class="check-circle"><i class="icon-tick"></i></span>{{ $highlight }}</label>
                      </div>
                    @endforeach
                  </div>
                </div>

                <div class="mb-3">
                  <div class="form-group">
                    <label>{{ __('messages.property_step5.description.title') }}</label>
                    <textarea  rows="3" name="description" placeholder="Enter">{{$property->description}}</textarea>
                    <!-- <input type="text"  class="form-control custom-border" placeholder=""  style="width:50%"/> -->
                   </div>
                  
                </div>

              @php
               $selectedType = $property->welcome_type ?? '';
              @endphp

                  <div class="mb-3">
                    <div class="form-group mb-1">
                      <label>{{ __('messages.property_step5.welcome_type.title') }}</label>
                    </div>
                    
                    <div class="row grid16">

                      <div class="col-md-6">

                        <div class="iconCheckField">
                        <input type="radio" name="welcome_type" value="any" {{ $selectedType === 'any' ? 'checked' : '' }}>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-user-i add-icons types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">{{ __('messages.property_step5.welcome_type.any.label') }}</h5>
                                <p>{{ __('messages.property_step5.welcome_type.any.desc') }}</p>
                            </div>
                          </div>
                        </div>
                      </div>


                      <div class="col-md-6">
                        <div class="iconCheckField">
                          <input type="radio" name="welcome_type" value="experienced" {{ $selectedType === 'experienced' ? 'checked' : '' }}>
                          <div class="check-option position-relative">
                              <div class="iconBg nmBG">
                                  <i class="icon-user-i add-icons types-icon"></i>
                              </div>
                              <div class="cont">
                                  <h5 class="mb-0">{{ __('messages.property_step5.welcome_type.experienced.label') }}</h5>
                                  <p>{{ __('messages.property_step5.welcome_type.experienced.desc') }} </p>
                              </div>
                            </div>
                        </div>

                      </div>


                    </div>
                  </div>


                <div>
                  <div class="form-group mb-1">
                      <label>{{ __('messages.property_step5.approval_type.title') }}</label>
                  </div>
                  <div class="row grid16">
                    <div class="col-md-6">
                      <div class="iconCheckField">
                        <input type="radio" name="approval_type" value="approve" {{ $property->approval_type == 'approve' ? 'checked' : '' }}>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-calender-lock types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">{{ __('messages.property_step5.approval_type.approve.label') }}</h5>
                                <p>{{ __('messages.property_step5.approval_type.approve.desc') }} </p>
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
                            <p class="f-15 mb-1"></p>
                            <p class="f-13 mb-0">
                             
                            </p>
                          </div>
                        </div>
                      </label> -->
                    </div>

                    <div class="col-md-6">
                      <div class="iconCheckField">
                        <input type="radio" name="approval_type" value="instant"  {{ $property->approval_type == 'instant' ? 'checked' : '' }}>
                        <div class="check-option position-relative">
                            <div class="iconBg nmBG">
                                <i class="icon-lightining types-icon"></i>
                            </div>
                            <div class="cont">
                                <h5 class="mb-0">{{ __('messages.property_step5.approval_type.instant.label') }}</h5>
                                <p>{{ __('messages.property_step5.approval_type.instant.desc') }}</p>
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
            <button type="button" id="prevBtn" class="btn btn-outline-dark sm mnW-110">{{ __('messages.property_step5.button.back') }}</button>
            
            <button type="submit" id="nextBtn"  class="btn btn-dark sm mnW-110">{{ __('messages.property_step5.button.next') }}</button>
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
      if(e.target.tagName !== 'INPUT') input.checked = !input.checked;
      chip.classList.toggle('active', input.checked);

      const checked = document.querySelectorAll('#chips input:checked');
      if(checked.length > 2){
        input.checked = false;
        chip.classList.remove('active');
      }
    });
  });



      $('#prevBtn').on('click', function () {
      let propertyId = $("input[name='property_id']").val();

      if (propertyId) {
          let url = "{{ route('listings.edit.step4', ['property' => ':id']) }}";
          url = url.replace(':id', propertyId);
          window.location.href = url;
      }
      });


</script>
          @endsection