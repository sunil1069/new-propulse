@extends('layouts.vertical', ['title' => 'Edit Booking', 'subTitle' => 'Booking'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

<div class="row">
    <div id="responseMessage"></div>

    <div class="col-xl-12 col-lg-12">
        <div class="card">
            <div class="card-header">
               <div class="card-title">
                        <h5 class="mb-0 fs-17">Edit Booking Order</h5>
                </div>
            </div>

            <form action="{{route('booking.update', $booking->id)}}" method="POST">
                @csrf
                <input type="hidden" name="property_id" value="{{ $booking->property_id }}">
                <input type="hidden" id="booking_id" value="{{ $booking->id }}">

                <div class="card-body">

                    <!-- Row 1 -->
                    <div class="row">
                       <div class="col-lg-4">
                            <div class="form-group">
                                <label>Check-in Date</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="icon-calender"></i>
                                    </span>
                                    <input type="text" id="checkin" name="checkin_date" class="form-control"
                                        value="{{ old('checkin_date', $booking->checkin_date) }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-label">Check-out Date</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="icon-calender"></i>
                                    </span>
                                    <input type="text" id="checkout" name="checkout_date" class="form-control"
                                        value="{{ old('checkout_date', $booking->checkout_date) }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-label">Guests</label>    
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" type="button" id="guest-minus">−</button>
                                    <input type="number" 
                                        name="guests" 
                                        id="guest-input"
                                        class="form-control text-center"
                                        value="{{ old('guests', $booking->guests) }}" 
                                        min="1">
                                        
                                    <button class="btn btn-outline-secondary" type="button" id="guest-plus">+</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <div class="text-dark">Extra Days: <span id="extra_days" name="extra_days" >0</span> </div>
                        <div class="text-dark">Extra Amount: <span id="extra_amount" name="extra_amount">0</span> </div>
                        <input type="hidden" id="input_extra_days" name="extra_days" value="0">
                        <input type="hidden" id="input_extra_amount" name="extension_amount" value="0">
                    </div>

                    <!-- Row 2 -->
                   
                    
                    
                    
                </div>

                <!-- Buttons -->
                <div class="card-footer">
                    <div class="btnWrap justify-content-end">
                        <button type="submit" class="btn btn-dark mnW-134">Update Booking</button>
                        <a href="#!" class="btn btn-outline-dark cancelBtn mnW-134">Cancel</a>
                    </div>
                </div>

            </form>

        </div>
    </div>

</div>


@endsection
@section('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    // flatpickr("#checkin", {
    //     dateFormat: "Y-m-d"
    // });

    flatpickr("#checkout", {
        dateFormat: "Y-m-d"
    });

    document.getElementById('guest-plus').addEventListener('click', function () {
    let input = document.getElementById('guest-input');
    input.value = parseInt(input.value) + 1;
});

document.getElementById('guest-minus').addEventListener('click', function () {
    let input = document.getElementById('guest-input');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
});

$('#checkout').on('change', function(){
    alert('dfd');
    var new_checkoute_date = $(this).val();
    var booking_id = $('#booking_id').val();
     console.log(booking_id);
    $.ajax({
        url : '/calculate-extension-price',
        type : 'POST',
        data : {new_checkoute_date : new_checkoute_date, booking_id:booking_id, _token: "{{ csrf_token() }}" },
        success: function(response){

            $('#extra_days').text(response.extra_days);
            $('#extra_amount').text(response.extra_amount);
            $('#input_extra_days').val(response.extra_days);
            $('#input_extra_amount').val(response.extra_amount);
                console.log(response);
        }

    });
});
</script>
@endsection