@extends('landing-pages.layouts.app')

@section('content')

    <!--Meta-->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/images/touch/favIcon.png">
   
    <link media="all" type="text/css" rel="stylesheet" href="assets/stylesheet/bootstrap.css">
    <!-- Bootstrap Select CSS -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css"> -->
    <link media="all" type="text/css" rel="stylesheet" href="assets/stylesheet/icon.css">
    <link media="all" type="text/css" rel="stylesheet" href="assets/stylesheet/slick.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link media="all" type="text/css" rel="stylesheet" href="assets/stylesheet/custom-style.css">
    <!--/Style-->
<style>
.btn-Wrap .btn {
    background: #F6B8B83D;
    border: solid 1px #F14D4D69;
    border-radius: 4px;
    color: #D21F1F;
    font-weight: 600;
    font-size: 17px;
    width: 100%;
    text-align: left;
}

.btn-Wrap .btn label {
    color: #000;
    font-weight: 400;
    font-size: 17px;
}


</style>
@php
    $selectedGuests = $booking->guests;
    $baseGuests = $booking->property->guests;
    $extraGuests = max(0, $selectedGuests - $baseGuests);
@endphp
<div class="mainWrapper">    
<!-- Success page  starts here -->
<div class="SucessWrap pt-60 pb-60">
    <div class="container px-4">
        <div class="bookingSucess">
            <div class="SuccessCard">
                <img src="assets/images/tick.png" class="suceess-tick" >
                
                <div class="cont">
                    <h5>Booking Confirmed</h5>
                    <p>You've secured your stay at Small House in Japan!</p>
                </div>
            </div>
            <div class="BookingDetails">
                <h5>Booking Details</h5>
                <div class="BookingCard">
                    <div class="d-flex">
                       @php
                        $coverImage = $booking->propertyGallery->where('type', 'cover')->first();
                        @endphp
                        <div class="img">
                            <img src="{{ asset('storage/' . $coverImage->images) }}" alt="Cover Image">
                        </div>
                        <div class="cont">
                            <label>Small House interior</label>
                            <h5>{{$booking->property->title}}</h5>
                            <div class="rate">
                                <i class="icon-star"></i>
                                <p>4.90 (162)</p>
                                <p>Guest Favourite</p>
                            </div>
                            <p>{{$booking->property->city}}, {{$booking->property->country}} </p>
                        </div>
                    </div>
                    <div class="checkDetails">
                        <div class="check-wraps">
                            <p>Chech-in</p>
                            <h5>{{ \Carbon\Carbon::parse($booking->checkin_date)->format('d M Y') }} </h5>
                        </div>
                        <div class="check-wraps">
                            <p>Chech-out</p>
                            <h5>{{ \Carbon\Carbon::parse($booking->checkout_date)->format('d M Y') }} </h5>
                        </div>
                       <div class="check-wraps">
                        <p>Guests</p>

                        <h5 class="Guest-count">
                            {{ $baseGuests }} adults
                        </h5>

                        @if($extraGuests > 0)
                            <h5 class="Guest-count" style="margin-top: -10px; font-weight: 600;">
                                + {{ $extraGuests }} Extra Guest{{ $extraGuests > 1 ? 's' : '' }}...
                            </h5>
                        @endif
                    </div>
                    </div>
                    <div class="btn-Wrap">
                        <button class="btn">Cancellation : <label>Free before {{ $cancelDateMonth }}. <a href="#">Full Policy</a></label></button>
                    </div>
                </div>
                <h5>Payment Summary</h5>
                <div class="BookingCard">
                    
                       @if($is_extend)
                             <div class="check-wraps">
    <p>Extend Day Price ({{ $extraNights }} day)</p>
    <h5>¥ {{ number_format($extensionAmount / 100, 2) }}</h5>
  </div>

  <div class="check-wraps">
    <p>Taxes</p>
    <h5>¥ {{ number_format($extensionTaxes / 100, 2) }}</h5>
  </div>

  <div class="check-wraps total-pay">
    <p>Total Paid</p>
    <h5>¥ {{ number_format($extensionTotal / 100, 2) }}</h5>
  </div>
                        @else
                            <div class="check-wraps">
                                <p>Best Price ({{ $booking->nights}} day)</p>
                                <h5>¥ {{ number_format($booking->subtotal_cents / 100, 2) }}</h5>
                            </div>
                             @if($booking->extra_guest_fee_cents > 0)
                                <div class="check-wraps">
                                    <p>Extra Guest Fee</p>
                                    <h5>¥ {{ number_format($booking->extra_guest_fee_cents / 100, 2) }}</h5>
                                </div>
                            @endif

                            <div class="check-wraps">
                                <p>Taxes</p>
                               <h5>¥ {{ number_format($booking->tax_cents / 100, 2) }}</h5>
                            </div>
                            <div class="check-wraps total-pay">
                                <p>Total Paid</p>
                               <h5>¥ {{ number_format($booking->total_cents / 100, 2) }}</h5>
                            </div>
                        @endif


                    <div class="btn-Wrap">
                        @if($is_extend ?? false) 
                            <!-- Agar extend payment hai -->
                            <a href="{{ route('download.invoice', $booking->id) }}?extension_amount={{ $extensionAmount }}&extension_nights={{ $extraNights }}" class="btn-conform">
                                Download Extend Payment Invoice
                                <span>Invoice <img src="{{ asset('assets/images/download.svg') }}" alt="download" width="25" height="25"></span>
                            </a>
                        @else
                            <!-- Normal booking -->
                           <a href="{{ route('download.invoice', $booking->id) }}" class="btn-conform">
                            Download Receipt
                            <span>Invoice <img src="{{ asset('assets/images/download.svg') }}" alt="download" width="25" height="25"></span>
                        </a>
                        @endif
                    </div>

                </div>
            </div>

            <div class="BookingCard mt-3">
                <h4>What's Next?</h4>
                <div class="row">
                    <div class="col-lg-6">
                         <img src="assets/images/point-tick.svg">
                        <a>Check your email for confirmation & host contact</a>
                    </div>
                    <div class="col-lg-6">
                         <img src="assets/images/point-tick.svg">
                        <a>Add to Google Calendar</a>
                    </div>
                    <div class="col-lg-6">
                         <img src="assets/images/point-tick.svg">
                        <a>Message your Host</a>
                    </div>
                    <div class="col-lg-6">
                         <img src="assets/images/point-tick.svg">
                        <a>Explore Kyoto Guide</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- Success page ends here -->

@endsection
@section('after-scripts')
    <script src="assets/javascript/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script> -->
    <script src="assets/javascript/slick.js"></script>
    <script src="assets/javascript/custom.js"></script>
@endsection

