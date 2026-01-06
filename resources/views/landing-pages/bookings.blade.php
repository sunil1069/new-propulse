@extends('landing-pages.layouts.app')
@section('content')


<div class="contarea-main">
	<div class="container">
		<div class="pageTitleHeader">
			<div class="pageTitle">
				<h4>Manage Bookings</h4>
				<p>Lorem ipsum is placeholder text commonly used in the graphic</p>
			</div>
		</div>

		<div class="lineTabsScroll">
			<div class="lineTabsLink" role="tablist">
				<button class="nav-link active" id="offers-tab" data-bs-toggle="tab" data-bs-target="#pastBooking" type="button" role="tab" aria-selected="true">Past Bookings [{{$boooking_count}}]</button>
				<button class="nav-link" id="offers-tab" data-bs-toggle="tab" data-bs-target="#CancelledBooking" type="button" role="tab" aria-selected="true">Cancelled Bookings [{{$cancel_boooking_count}}]</button>
			</div>
		</div>

		<div class="tab-content pb-5 mt-3" id="pills-tabContent">
			<div class="tab-pane fade show active" id="pastBooking" role="tabpanel">
				<div class="bookinglIstWrap">
				@foreach($bookings as $booking)
					@php
						$coverImage = optional($booking->property->propertyGallery->first())->images 
									? asset('storage/' . $booking->property->propertyGallery->first()->images) 
									: asset('images/p-1.jpg');
						$review = $booking->reviews->first();   // <— user’s review for this booking (if any)
					@endphp
					<div class="bookingWrap">
						<div class="bookingImgBlock">
							<div class="img">
								<img src="{{ $coverImage }}" alt="{{ $booking->property->title ?? '' }}">
							</div>
							<div class="cont labelContWrap">
								<h5>{{ $booking->property->title ?? 'Property Name' }}</h5>
								<p>{{ \Carbon\Carbon::parse($booking->checkin_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->checkout_date)->format('d M Y') }}</p>
							</div>
						</div>
						<div class="bookingGuestBlock">
							<div class="labelContWrap">
								<h5>{{ $booking->guests }}</h5>
								<p>Guests</p>
							</div>
							<div class="labelContWrap">
								
								<h5>¥{{ number_format($booking->total_cents / 100, 2) }}</h5>
								<p>Total Price</p>
							</div>

							 @if($review)
                <div class="bookingReviewBlock mt-2">
                    <div class="ratingStarWrap">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="icon-star {{ $i <= $review->rating ? 'fill' : '' }}"></span>
                        @endfor
                    </div>
                    <p class="mb-0 small text-muted">
                        {{ \Illuminate\Support\Str::limit($review->review_text,10) }}
                    </p>
                </div>

				@else 
				   <div class="bookingReviewBlock mt-2">      <div class="ratingStarWrap" style="min-width:150px">
	<button class="btn sm btnLinkOrg" data-bs-toggle="modal" 
		data-property-id="{{ $booking->property_id }}"
         data-booking-id="{{ $booking->id }}" 
							data-bs-target="#ratingPopup">Ratings</button>
							 </div> </div>
            @endif


						
						</div>
						<div class="bookingActionBlock">
							
							<form action="{{ route('export-booking', $booking->id) }}" method="GET">
							<button class="btn btn-dark sm icDownloadBtn"><i class="icon-export"></i></button>
							</form>
						</div>
					</div>
					@endforeach

					
					
				</div>
			</div>
			<div class="tab-pane fade" id="CancelledBooking" role="tabpanel" aria-labelledby="payout-tab">
				<div class="bookinglIstWrap">
					@foreach($cancelledBookings as $booking)
					 @php
                    $coverImage = optional($booking->property->propertyGallery->first())->images 
                                    ? asset('storage/' . $booking->property->propertyGallery->first()->images) 
                                    : asset('images/p-1.jpg');

					

                	@endphp
					@json($review)
					<div class="bookingWrap">
						<div class="bookingImgBlock">
							<div class="img"> <img src="{{ $coverImage }}" alt="{{ $booking->property->title ?? '' }}"></div>
							<div class="cont labelContWrap">
								 <h5>{{ $booking->property->title ?? 'Property Name' }}</h5>
                            <p>{{ \Carbon\Carbon::parse($booking->checkin_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->checkout_date)->format('d M Y') }}</p>
							</div>
						</div>
						<div class="bookingGuestBlock">
							<div class=" labelContWrap">
								  <h5>{{ $booking->guests }}</h5>
								<p>Guests</p>
							</div>
							<div class="labelContWrap">
								 <h5>¥{{ number_format($booking->total_cents / 100, 2) }}</h5>
								<p>Total Price</p>
							</div>

							 {{-- SHOW RATING + COMMENT IF GIVEN --}}
            @if($review)
                <div class="bookingReviewBlock mt-2">
                    <div class="ratingStarWrap">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="icon-star {{ $i <= $review->rating ? 'fill' : '' }}"></span>
                        @endfor
                    </div>
                    <p class="mb-0 small text-muted">
                        {{ \Illuminate\Support\Str::limit($review->review_text, 80) }}
                    </p>
                </div>

				@else 
	<button class="btn sm btnLinkOrg" data-bs-toggle="modal" data-bs-target="#ratingPopup">Ratings</button>
            @endif

						
						</div>
						<div class="bookingActionBlock">
							<button class="btn btn-dark sm">Export <i class="icon-export ms-2 "></i></button>
						</div>
					</div>
					 @endforeach
				</div>

			</div>
			
		</div>

	</div>
</div>


<!-- Rating Popup -->

<div class="modal fade" id="ratingPopup" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-678 ratingPopup">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
        <i class="icon-cross"></i>
      </button>

      <form  action="{{ route('reviews.store') }}"
            method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Hidden ids --}}
     {{-- Hidden ids (keep old on error) --}}
    <input type="hidden" name="property_id" id="review_property_id"
           value="{{ old('property_id') }}">
    <input type="hidden" name="booking_id" id="review_booking_id"
           value="{{ old('booking_id') }}">
    <input type="hidden" name="rating" id="ratingInput"
           value="{{ old('rating', 5) }}">

        <div class="modal-body">

		{{-- Global error list (optional) --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

          <div class="feedbackBlockWrap">
            <div class="icon-center"><i class="icon-feedback"></i></div>
            <div class="feedbackBlockHead">
              <h4>Give Feedback</h4>
              <p>Your feedback helps hosts improve and travelers like you choose with confidence</p>
            </div>

            <div class="feedbackBlock">
              {{-- Rating --}}
              <div class="form-group">
                <label>How would you rate us today?</label>
                <div class="ratingStarWrap" id="ratingStars">
                  @for($i = 1; $i <= 5; $i++)
                    <span class="icon-star star-item" data-value="{{ $i }}"></span>
                  @endfor
                </div>
              </div>

              {{-- Text --}}
              <div class="form-group">
                <label>Tell future guests what you loved?</label>
                <textarea name="review_text" placeholder="Enter something...." required></textarea>
              </div>

              {{-- Tags / likes --}}
              <div class="form-group">
                <label>Select what you liked?</label>
                <div class="interestTagsWrap">
                  @php
                    $aspects = ['Cleanliness','Accuracy','Communication','Location','Check-in','Value'];
                  @endphp
                  @foreach($aspects as $aspect)
                    <label class="interestTag">
                      <input type="checkbox" name="liked_aspects[]" value="{{ $aspect }}" class="d-none">
                      <span>{{ $aspect }}</span>
                    </label>
                  @endforeach
                </div>
              </div>

              {{-- Images --}}
              <div class="form-group">
                <label class="mb-0">Upload Experience</label>
                <div class="smallText">Add photos from your stay (Max 2)</div>
                <div class="row grid14">
                  <div class="col-md-6">
                    <div class="upload-pane file-drop position-relative">
                      <input type="file" name="images[]" class="upload-input" accept="image/*">
                      <div class="cont text-center">
                        <span class="icon-img icon"></span>
                        <div class="upload-text">
                          Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
                        </div>
                        <p class="upload-format">Supported Format: JPEG &amp; PNG</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="upload-pane file-drop position-relative mt-4 mt-md-0">
                      <input type="file" name="images[]" class="upload-input" accept="image/*">
                      <div class="cont text-center">
                        <span class="icon-img icon"></span>
                        <div class="upload-text">
                          Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
                        </div>
                        <p class="upload-format">Supported Format: JPEG &amp; PNG</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              {{-- Privacy --}}
              <div class="form-group mb-2">
                <label>Privacy</label>
                <div class="deviceHistoryWrap">
                  <div class="deviceHistoryBlock">
                    <div class="label">
                      Your name will appear publicly, but your contact info stays private
                    </div>
                    <div class="switchBtn">
                      <input type="hidden" name="is_name_public" value="0">

{{-- then the actual checkbox for "true" --}}
<input type="checkbox"
       id="is_name_public"
       name="is_name_public"
       value="1"
       {{ old('is_name_public', 1) ? 'checked' : '' }}>
                      <label for="is_name_public" class="mb-0"></label>
                    </div>
                  </div>
                </div>
              </div>

            </div> {{-- feedbackBlock --}}
          </div> {{-- feedbackBlockWrap --}}
        </div> {{-- modal-body --}}

        <div class="modal-footer justify-content-center mb-4 br-t-0 pt-4">
          <div class="btnWrap">
            <button type="submit" class="btn btn-dark mnW-110">Submit</button>
            <button type="button" class="btn btn-outline-dark mnW-110" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>



<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-678 ratingPopup">
    <div class="modal-content">
      <!-- <div class="modal-header">
        <h5 class="modal-title">Success</h5>
        
      </div> -->
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="icon-cross"></i></button>

      <div class="modal-body pb-lg-5">
        <div class="thankyouBlock">
        		<div class="success-tick-img">
        			<img src="assets/images/success-tick.svg" />
        		</div>
        		<div class="cont">
              <h5>Thank you!</h5>
              <p>Your review has been submitted successfully. Your review will appear shortly</p>
             </div>
        </div>
        <div class="btnWrap">
        	<button type="button" class="btn btn-dark mnW-110"  data-bs-dismiss="modal">Ok</button>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('after-scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {
    // Rating stars
    const stars = document.querySelectorAll('#ratingStars .star-item');
    const ratingInput = document.getElementById('ratingInput');
    const currentRating = parseInt(ratingInput.value || 5);

    function paintStars(val) {
        stars.forEach(s => {
            s.classList.toggle('fill', parseInt(s.dataset.value) <= val);
        });
    }
    paintStars(currentRating);

    stars.forEach(star => {
        star.addEventListener('click', function () {
            const val = this.dataset.value;
            ratingInput.value = val;
            paintStars(val);
        });
    });

    // Toggle tag 'active' when checkbox changes
    document.querySelectorAll('.interestTag input[type="checkbox"]').forEach(chk => {
        chk.addEventListener('change', function () {
            this.closest('.interestTag').classList.toggle('active', this.checked);
        });
    });

    // Re-open modal if there were validation errors
    @if ($errors->any())
        var ratingModal = new bootstrap.Modal(document.getElementById('ratingPopup'));
        ratingModal.show();
    @endif
});

document.addEventListener('DOMContentLoaded', function () {
    const ratingModal = document.getElementById('ratingPopup');

    ratingModal.addEventListener('show.bs.modal', function (event) {
        // Button/link that opened the modal
        const trigger = event.relatedTarget;

        const propertyId = trigger.getAttribute('data-property-id');
        const bookingId  = trigger.getAttribute('data-booking-id');

        document.getElementById('review_property_id').value = propertyId;
        document.getElementById('review_booking_id').value  = bookingId;
    });

    const stars = document.querySelectorAll('#ratingStars .star-item');
    const ratingInput = document.getElementById('ratingInput');

    stars.forEach(star => {
        star.addEventListener('click', function () {
            const val = this.dataset.value;
            ratingInput.value = val;

            stars.forEach(s => {
                s.classList.toggle('fill', s.dataset.value <= val);
            });
        });
    });

    // Toggle tag active class when checkbox changes
    document.querySelectorAll('.interestTag input[type="checkbox"]').forEach(chk => {
        chk.addEventListener('change', function () {
            this.closest('.interestTag').classList.toggle('active', this.checked);
        });
    });
});
</script>

<script>
jQuery(document).ready(function () {
  function centerActiveTab() {
    const $container = $('.lineTabsScroll');
    const $activeTab = $container.find('.nav-link.active');

    if ($activeTab.length) {
      const containerWidth = $container.outerWidth();
      const scrollLeft = $activeTab.offset().left - $container.offset().left;
      const tabCenter = scrollLeft - (containerWidth / 2) + ($activeTab.outerWidth() / 2);

      $container.animate({
        scrollLeft: $container.scrollLeft() + tabCenter
      }, 300);
    }
  }

  centerActiveTab();

  // Drag to scroll
  let isDown = false;
  let startX;
  let scrollLeft;

  jQuery('.lineTabsScroll').on('mousedown', function (e) {
    isDown = true;
    startX = e.pageX;
    scrollLeft = this.scrollLeft;
    $(this).addClass('dragging');
  });

  jQuery(document).on('mouseup', function () {
    isDown = false;
    jQuery('.lineTabsScroll').removeClass('dragging');
  });

  jQuery('.lineTabsScroll').on('mousemove', function (e) {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX;
    const walk = (x - startX) * 1.5; // scroll speed
    this.scrollLeft = scrollLeft - walk;
  });

  // Optional: Make tab clickable and recenters
  jQuery('.nav-link').on('click', function () {
    // $('.nav-link').removeClass('active');
    // $(this).addClass('active');
    centerActiveTab();
  });


  $('.feedbackBlock .interestTagsWrap span').on('click', function(){
  	$(this).toggleClass('checked');
  });

});
</script>
@endsection