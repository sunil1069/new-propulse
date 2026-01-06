<?php $__env->startSection('content'); ?>
<script src="https://js.stripe.com/v3/"></script>

<style>
  .checkGrid{display:flex; gap:46px;}

  @media(max-width:991px){
    .checkGrid{
      gap:32px;
    }
  }

  /* Left panel */
  .checkout-wrap{margin: 0 0 72px 0}
  .panel{background:#fff;}
  .panel h4{font-size:18px;margin:0 0 14px;font-weight:800}
  .payment-box{border:1px solid #e6e6e6;border-radius:12px;padding:14px}
  .stripe-errors{color:#d93025;}
  .next-btn{margin-top:16px;width:120px;height:44px;border:none;border-radius:10px;
    font-weight:700;background:#111;color:#fff;cursor:pointer}
  .secure-note{margin-top:10px;color:#6b6b6b;font-size:13px}

  /* Right summary card */

  
  
  .rowx{display:flex;justify-content:space-between; margin:6px 0; font-size:16px; color:#000; }
  .total{font-weight:800}
  .pill{background:#f5f5f5;border:1px solid #e9e9e9;border-radius:999px;padding:4px 10px;font-size:12px}
  .muted{color:#6b6b6b}

  .form-group {
  margin-bottom: 12px;
}
.form-control {
  width: 100%;
  padding: 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
}


.bookingGrid{
    display:grid; grid-template-columns:1fr 1fr; gap:0;
    border:1px solid #d9d9d9; border-radius:5px; overflow:hidden;
}
.bookingCell{ padding:12px 14px; }
/*.bookingCell:nth-child(1){ border-right:1px solid #eee; }*/
.bookingCell:nth-child(2){ border-left:1px solid #eee; }
.bookingCell--full{ grid-column:1 / -1; border-top:1px solid #eee; }

.bookingLabel{ display:block; font-size:11px; letter-spacing:.04em; font-weight:700; color:#6b6b6b; text-transform:uppercase; margin-bottom:6px; }
.bookingInput, .bookingSelect{
    width:100%; border:none; outline:none; font-size:16px; background:#fff;
}
.bookingSelectWrap{ position:relative; }
.bookingSelectWrap i{ position:absolute; right:0px; top:50%; transform:translateY(-50%); pointer-events:none; color:#666; font-size: 7px;}
</style>
<?php
    $is_extend = $is_extend ?? false;
    $extraNights = $extraNights ?? 0;
    $bookingType = $bookingType ?? ($property->approval_type === 'instant' ? 'instant' : 'request');
    $existingBookingStatus = $booking->status ?? null;
    $requiresPayment = ($bookingType === 'instant') || $is_extend || in_array($existingBookingStatus, ['ACCEPTED','AWAITING_PAYMENT']);
?>
<div class="container">
  <div class="checkout-wrap">
    <div class="checkout-title"><i class="icon icon-arrow-long-right"></i>Confirm and <?php echo e($requiresPayment ? 'pay' : 'request'); ?></div>

    <div class="checkGrid">
      <?php if (! ($requiresPayment)): ?>
        <div class="alert alert-info w-100" style="flex-basis: 100%;">
            This stay requires host approval. We will send your request and notify you once it is accepted so you can complete payment.
        </div>
      <?php endif; ?>
      <!-- LEFT: Payment Element only -->
  

      <!-- RIGHT: Booking summary -->
      <aside class="summary checkOutBoxShape">

        <div class="proCheckBlock mb-2">
            <div class="img">
                <img src="<?php echo e($coverImage ?? asset('images/p-1.jpg')); ?>" alt="Property">
            </div>
            <div class="cont">
              <h5><?php echo e($property->title ?? 'Untitled Property'); ?></h5>
              <div class="rating"><i class="icon-star"></i><?php echo e(number_format($property->rating ?? 4.9, 2)); ?>

                (<?php echo e($property->reviews_count ?? 162); ?>) • Guest favourite</div>
            </div>
        </div>

        <div class="checkoutDetailsBlock">
          <div class="cont">
            <h5>Free cancellation</h5>
            <p>Cancel before <?php echo e($cancelDateMonth); ?> for a full refund.
            <a href="#" class="muted" style="text-decoration:underline;">Full policy</a></p>
          </div>
        </div>

            <div class="checkoutDetailsBlock">
              <div class="cont">
                <h5>Dates</h5>
                <p id="dateDisplay"><?php echo e(\Carbon\Carbon::parse($checkIn)->format('j M')); ?>–<?php echo e(\Carbon\Carbon::parse($checkOut)->format('j M Y')); ?></p>
              </div>
              <div class="actionWrap">
                <button class="btn btn-secondary openModalForDate" data-bs-toggle="modal" data-bs-target="#exampleModal">Change</button>
              </div>
            </div>
           
            <div class="checkoutDetailsBlock">
                <div class="cont">
                    <h5>Guests</h5>
                    <p id="guestCountDisplay"><?php echo e($guests); ?> <?php echo e(Str::plural('adult', $guests)); ?></p>

                    <?php if($extraGuests > 0): ?>
                      <p id="extraGuestRow" style="<?php echo e($extraGuests > 0 ? '' : 'display:none'); ?>"> + <?php echo e($extraGuests); ?> Extra Guest...    </p>
                    <?php else: ?>
                        <p id="extraGuestRow" style="display:none; color:#d9534f; font-weight:600;"></p>
                    <?php endif; ?>
                </div>

                <div class="actionWrap">
                    <!-- <button class="btn btn-secondary openModalForGuest" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Change
                    </button> -->
                </div>
            </div>


            <div class="checkoutDetailsBlock">
              <div class="cont">
                <h5>Price Details</h5>

                <div class="rowx">
                    <span id="nightText"><?php echo e($nights); ?> night<?php echo e($nights>1?'s':''); ?> × ¥<?php echo e(number_format($nightly, 2)); ?></span>
                    <span id="nightAmount">¥<?php echo e(number_format($nights * $nightly, 2)); ?></span>
                </div>

                <div class="rowx" id="extraGuestPriceRow" style="<?php echo e(($extraGuests ?? 0) > 0 ? '' : 'display:none'); ?>">
                    <span id="extraGuestText">Extra Guest Fee (<?php echo e($extraGuests); ?> guest)</span>
                    <span id="extraGuestAmount">¥<?php echo e(number_format($extraGuestsTotal, 2)); ?></span>
                </div>

                <?php if(($fees ?? 0) > 0): ?>
                <div class="rowx">
                    <span>Fees</span>
                    <span>¥<?php echo e(number_format($fees, 2)); ?></span>
                </div>
                <?php endif; ?>

                <div class="rowx">
                    <span>Taxes</span>
                    <span id="taxAmount">¥<?php echo e(number_format($taxes, 2)); ?></span>
                </div>
              </div>
            </div>

            <div class="checkoutDetailsBlock">
              <div class="cont">
                <div class="rowx mt-0 mb-1">
                  <h5 class="fw-500">Total JPY</h5>
                  <h5 id="totalAmount" class="fw-500">¥<?php echo e(number_format($total, 2)); ?></h5>
                </div>
              </div>
            </div>

      </aside>

      <div class="panel checkOutBoxShape">
        <h4>1. <?php echo e($requiresPayment ? 'Add a payment method' : 'Review your details'); ?></h4>

        <div class="form-group">
          <label for="customer_name">Name</label>
          <input type="text" id="customer_name" name="customer_name" class="form-control"
                 value="<?php echo e($admin->name ?? ''); ?>">
        </div>

        <div class="form-group">
          <label for="customer_email">Email</label>
          <input type="email" id="customer_email" name="customer_email" class="form-control"
                 value="<?php echo e($admin->email ?? ''); ?>">
        </div>

        <div class="form-group">
          <label for="customer_phone">Phone</label>
          <input type="text" id="customer_phone" name="customer_phone" class="form-control"
                 value="<?php echo e($admin->phone_number ?? ''); ?>">
        </div>

        <?php if($requiresPayment): ?>
        <div class="payment-box">
          <div id="payment-element"></div>
        </div>
        <?php endif; ?>

        <div class="stripe-errors" id="pe-errors"></div>

        <button id="pe-submit" class="btn btn-dark w-100 mt-4"><?php echo e($requiresPayment ? 'Next' : 'Send booking request'); ?></button>
        <div class="secure-note">
            <?php if($requiresPayment): ?>
                Payments are securely processed by Stripe
            <?php else: ?>
                No payment will be collected until your host approves this request.
            <?php endif; ?>
        </div>
      </div>


    </div>
  </div>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Change Booking Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="bookingGrid">
              <div class="bookingCell">
                  <label class="bookingLabel">Check-in</label>
                  <input class="bookingInput" type="date" placeholder="YYYY/MM/DD" name="check_in" id="bc_check_in"  value="<?php echo e(request('check_in')); ?>" required>
              </div>
              <div class="bookingCell">
                  <label class="bookingLabel">Checkout</label>
                  <input class="bookingInput" type="date" placeholder="YYYY/MM/DD" name="check_out" id="bc_check_out"  value="<?php echo e(request('check_out')); ?>"  required>
              </div>

               <div class="bookingCell bookingCell--full">
                  <label class="bookingLabel">Guests</label>
                  <div class="bookingSelectWrap">
                      <select class="bookingSelect" name="guests" id="bc_guests">
                          <option value="1">1 guest</option>
                          <option value="2">2 guests</option>
                          <option value="3">3 guests</option>
                          <option value="4">4 guests</option>
                          <option value="5">5 guests</option>
                          <option value="6">6 guests</option>
                          <option value="7">7 guests</option>
                          <option value="8">8 guests</option>
                          <option value="9">9 guests</option>
                          <option value="10">10 guests</option>
                      </select>
                      <i class="icon-arrow-down"></i>
                  </div>
              </div> 
          </div>
      </div>
      <div class="modal-footer justfy-content-center">
        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-dark dateUpdate">Confirm Changes</button>
      </div>
    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Server-provided values
  const STRIPE_PK = <?php echo json_encode(config('services.stripe.key'), 15, 512) ?>;
  const CREATE_INTENT_URL = <?php echo json_encode(route('payments.intents.create'), 15, 512) ?>;
  const RETURN_URL = <?php echo json_encode(route('payments.thankyou'), 15, 512) ?>;
  const BOOKING_TYPE = <?php echo json_encode($bookingType, 15, 512) ?>;
  const IS_EXTENSION_MODE = <?php echo json_encode($is_extend ?? false, 15, 512) ?>;
  const BOOKING_STATUS = <?php echo json_encode($booking->status ?? null, 15, 512) ?>;
  const requiresPayment = (BOOKING_TYPE === 'instant') || IS_EXTENSION_MODE || ['ACCEPTED','AWAITING_PAYMENT'].includes(BOOKING_STATUS);

  const AMOUNT = <?php echo e((int) round(($total ?? 0) * 100)); ?>;
  const CURRENCY = 'inr';

  const stripe = requiresPayment ? Stripe(STRIPE_PK) : null;
  let elements = null, clientSecret = null;

  async function createIntent(){
    const r = await fetch(CREATE_INTENT_URL, {
      method: 'POST',
      headers: {'Content-Type':'application/json','X-CSRF-TOKEN': <?php echo json_encode(csrf_token(), 15, 512) ?>},
      body: JSON.stringify({
        amount: AMOUNT,
        currency: CURRENCY,
        property_id: <?php echo e($property->id); ?>,
        check_in: <?php echo json_encode($checkIn, 15, 512) ?>,
        check_out: <?php echo json_encode($checkOut, 15, 512) ?>,
        guests: <?php echo e($guests); ?>,
      })
      
    });
    const j = await r.json();
    console.log('🔵 today RAW createIntent response', j);

    if(!r.ok || !j.clientSecret) throw new Error(j.message || 'Unable to create payment.');
    return j.clientSecret;
  }

   (async function init(){
     if (!requiresPayment) {
        return;
     }
     clientSecret = await createIntent();
     elements = stripe.elements({
       clientSecret,
       appearance: {
         theme: 'flat',
         variables: { fontFamily: 'Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial' }
       }
     });
     elements.create('payment').mount('#payment-element');
   })().catch(e => document.getElementById('pe-errors').textContent = e.message);

const TOTAL_JPY = <?php echo e($total); ?>;
const TOTAL_JPY_CENTS = <?php echo e((int) round($total * 100)); ?>;

  document.getElementById('pe-submit').addEventListener('click', async (e) => {
    e.preventDefault();
    document.getElementById('pe-errors').textContent = '';
    const name = document.getElementById('customer_name').value.trim();
    const email = document.getElementById('customer_email').value.trim();
    const phone = document.getElementById('customer_phone').value.trim();

    if (!name || !email) {
      document.getElementById('pe-errors').textContent = 'Please enter name and email.';
      return;
    }

      let bookingStatus = BOOKING_TYPE === 'request' && !requiresPayment ? 'PENDING_APPROVAL' : 'AWAITING_PAYMENT';
      let paymentStatus = requiresPayment ? 'requires_payment_method' : 'none';
      let paymentIntentId = null;
      let paymentMethodId = null;

    let paymentIntent = null;
    let error = null;

    if (requiresPayment) {
        const response = await stripe.confirmPayment({
          elements,
          confirmParams: {
            return_url: RETURN_URL,
            payment_method_data: {
             billing_details: {
                name: name,
                email: email,
                phone: phone,
                address: {
                  line1: 'Test Street',
                  city: 'New Delhi',
                  country: 'IN',
                },
              },
            }
          },
          redirect: 'if_required',
        });

        error = response.error;
        paymentIntent = response.paymentIntent;

        console.log("🔵new  RAW STRIPE RESPONSE", { error, paymentIntent });

        if (error) {
          document.getElementById('pe-errors').textContent = error.message || 'Payment failed.';
        }

        if (paymentIntent && paymentIntent.status === 'succeeded') {
            bookingStatus = 'CONFIRMED';
            paymentStatus = paymentIntent.status;
            paymentIntentId = paymentIntent.id;
            paymentMethodId = paymentIntent.payment_method;
        }else if (error && error.payment_intent) {
            paymentStatus = error.payment_intent.status || 'requires_payment_method';
            paymentIntentId = error.payment_intent.id;
            paymentMethodId = error.payment_intent.payment_method;
        }else if (error) {
            console.error('Stripe error:', error.message);
        }
    }

    const ADMIN_ID = <?php echo json_encode(auth()->id(), 15, 512) ?>;
    // const storedBookingId = sessionStorage.getItem('booking_id');
   const storedBookingId = <?php echo json_encode($booking->id ?? null, 15, 512) ?>;

if (storedBookingId) {
    sessionStorage.setItem('booking_id', storedBookingId);
}


const bookingIdFromSession = sessionStorage.getItem('booking_id', storedBookingId);
console.log('new existing booking id', storedBookingId);
console.log('IS_EXTENSION_MODE:', IS_EXTENSION_MODE, 'storedBookingId:', bookingIdFromSession);

//let url = "<?php echo e(url('api/bookings')); ?>";  
let url = "<?php echo e(url('/bookings')); ?>";
let body = {
    booking_id: storedBookingId,
    property_id: <?php echo e($property->id); ?>,
    total_amount: TOTAL_JPY,
    total_cents: TOTAL_JPY_CENTS,
    extra_guest_fee_cents: <?php echo e($extraGuestsTotal * 100); ?>,
    $extraGuests:<?php echo e($extraGuests); ?>,
    checkin: <?php echo json_encode($checkIn, 15, 512) ?>,
    checkout: <?php echo json_encode($checkOut, 15, 512) ?>,
    guests: <?php echo e($guests); ?>,
    request_type: BOOKING_TYPE,
    cancel_policy: <?php echo json_encode($property->cancel_policy, 15, 512) ?>,
    //created_by: ADMIN_ID,
    customer: { name, email, phone },
    payment: {
        mode: 'full',
        payment_method_id: paymentMethodId,
        payment_intent_id: paymentIntentId,
        status: paymentStatus
    },
    status: bookingStatus
};
if (IS_EXTENSION_MODE && bookingIdFromSession) {

    url = "/booking/extend-payment";  

    body = {
        booking_id: bookingIdFromSession,
        extension_amount: AMOUNT / 100,   
        extension_nights: <?php echo e($extraNights); ?>,
        payment_method_id: paymentMethodId,
        payment_intent_id: paymentIntentId,
        status: paymentStatus
    };
}

console.log("🔥 Final API URL:", url);

console.log('🔥 Extend Body being sent:', body);
   
   
const res = await fetch(url, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': <?php echo json_encode(csrf_token(), 15, 512) ?>,
    },
    body: JSON.stringify(body),
});

const data = await res.json();
console.log('store booking response DATA WITH GUEST TOAL', data);

if (data.booking_id) {
    existingBookingId = data.booking_id;
    sessionStorage.setItem('booking_id', data.booking_id);
}

if (data.status === 'CONFIRMED') {
     alert('Booking confirmed!');
   sessionStorage.removeItem('booking_id');
    const extAmount = data.extension_amount ?? 0;
    const extraNights = data.extension_nights ?? 1; 

    window.location.href = "<?php echo e(route('payments.thankyou')); ?>?booking_id="
        + data.booking_id
        + "&extension_amount=" + extAmount
        + "&extra_nights=" + extraNights; 
} else if (data.status === 'PENDING_APPROVAL') {
    alert('Your booking request has been sent to the host.');
    sessionStorage.removeItem('booking_id');
    window.location.href = "/guest-bookings";
} else if (data.status === 'AWAITING_PAYMENT') {
    alert('Payment pending. Please complete your payment.');

} else if (data.status === 'EXPIRED') {
    sessionStorage.removeItem('booking_id');

} else if (data && data.error) {
    alert(data.error);

} else {
    alert('Error creating booking.');
}


});

document.addEventListener('DOMContentLoaded', () => {
  checkBookingStatus();
  setInterval(checkBookingStatus, 60000);
});

async function checkBookingStatus() {
  const bookingId = sessionStorage.getItem('booking_id');
  if (!bookingId) return;

  try {
    const res = await fetch("<?php echo e(url('api/bookings')); ?>/" + bookingId + "/status", {
      cache: 'no-store'
    });
    const data = await res.json();

    console.log('Checking booking status:', data.status);

    if (data.status === 'EXPIRED') {
      sessionStorage.removeItem('booking_id');
       alert('Your booking has expired due to inactivity.');
    }
  } catch (err) {
    console.error('Error checking booking status:', err);
  }


}



$(".dateUpdate").click(function () {

    $.ajax({
        url: "<?php echo e(route('booking.updateGuests')); ?>",
        method: "POST",
        data: {
            _token: "<?php echo e(csrf_token()); ?>",
            property_id: "<?php echo e($property->id); ?>",
            check_in: $("#bc_check_in").val(),
            check_out: $("#bc_check_out").val(),
            guests: $("#bc_guests").val(),
        },

        success: async function(response){

            $("#dateDisplay").text(response.formattedDate);
            $("#nightText").text(`${response.nights} night × ¥${Number(response.nightly).toFixed(2)}`);
            $("#nightAmount").text(`¥${response.nightTotal}`);
            $("#taxAmount").text(`¥${response.taxAmount}`);
            $("#totalAmount").text(`¥${response.grandTotal}`);
            $("#guestCountDisplay").text(`${response.guests} guest`);

         
            $("#exampleModal").modal("hide");
        }
    });
});






let modalMode = null;

$(document).on('click', '.openModalForDate', function () {
    modalMode = 'date';

    $("#bc_check_in").val("<?php echo e($checkIn); ?>");
    $("#bc_check_out").val("<?php echo e($checkOut); ?>");
    $("#exampleModal").modal("show");
});

// $(document).on('click', '.openModalForGuest', function () {
//     modalMode = 'guest';

//     $("#bc_guests").val("<?php echo e($guests); ?>");
//     $("#bc_check_in").val("<?php echo e($checkIn); ?>");
//     $("#bc_check_out").val("<?php echo e($checkOut); ?>");
//     $("#exampleModal").modal("show");
// });


  
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/checkout/confirm-and-pay.blade.php ENDPATH**/ ?>