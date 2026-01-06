<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\CarbonImmutable as Carbon;
use Carbon\CarbonPeriod;
use App\Models\Property as Listing;
use App\Models\CalendarDay;
use App\Models\Customer;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Booking\Booking;
use App\Models\BookingNight;
use App\Models\Transaction as Tx;
use App\Models\User;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingInvoiceMail;
use App\Models\PropertyFavorite;
use App\Exports\BookingExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;
use App\Notifications\BookingStatusNotification;

class BookingController extends Controller
{

    public function quote(Request $request)
    {
       try {
          
            $validator = Validator::make($request->all(), [
                'property_id' => ['required','integer','exists:properties,id'],
                'checkin'    => ['required','date_format:Y-m-d'],
                'checkout'   => ['required','date_format:Y-m-d','after:checkin'],
                'guests'     => ['required','integer','min:1'],
                'coupon'     => ['nullable','string'],
            ]);

            if ($validator->fails()) {
             
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $v = $validator->validated();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Listing not found.',
                'errors'  => ['property_id' => ['The selected listing does not exist.']],
            ], 404);
        } catch (ValidationException $e) {
           
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'message' => 'Unexpected server error.',
                'code'    => 'server_error',
            ], 500);
        }
            

        $listing = Listing::findOrFail($v['property_id']);
        $checkin  = Carbon::parse($v['checkin']);
        $checkout = Carbon::parse($v['checkout']);
        $nights = $checkin->diffInDays($checkout);
        $period = CarbonPeriod::create($checkin, $checkout->clone()->subDay());

  
        $cal = CalendarDay::where('property_id', $listing->id)
            ->whereBetween('date', [$checkin->toDateString(), $checkout->clone()->subDay()->toDateString()])
            ->get()
            ->keyBy(fn($r) => $r->date);

        
        
        $reasons = [];
        $nightly = [];
        foreach ($period as $d) {
            $ds = $d->toDateString();
            $row = $cal->get($ds);
           if ($row && $row->price_cents !== null) {
                $price = $row->price_cents;
            } else {
                $dayOfWeek = \Carbon\Carbon::parse($ds)->dayOfWeek;
                $isWeekend = in_array($dayOfWeek, [5, 6]); 
                $price = $isWeekend
                    ? ($listing->weekendprice * 100)
                    : ($listing->weekdayprice * 100);
            }
            $minN  = $row?->min_nights ?? $listing->default_min_nights;

          
            $occupied = BookingNight::where('property_id', $listing->id)
                ->where('date', $ds)
                ->whereIn('status', ['held','reserved'])
                ->count();
            $inventory = (int) ($row?->inventory_override ?? $listing->units_total);
            if (($row?->is_blocked ?? 0) === 1) {
                $reasons[] = "blocked:{$ds}";
            }
            if ($occupied >= $inventory) {
                $reasons[] = "no_inventory:{$ds}";
            }

            $nightly[] = [ 'date' => $ds, 'price_cents' => $price ];
        }

        
        $requiredMin = max(array_map(fn($d) => $cal->get($d['date'])->min_nights ?? $listing->default_min_nights, $nightly));
        $minNightsOk = $nights >= $requiredMin;
        if (!$minNightsOk) $reasons[] = 'min_nights_not_met';

        $subtotal = array_sum(array_column($nightly, 'price_cents'));

        $cleaning = (int) ($listing->cleaning_fee_cents ?? 0);

        $taxes = (int) round(($subtotal + $cleaning) * 0.045);

        $discount = 0;

        $total = $subtotal + $cleaning + $taxes - $discount;

        $depositPercent = (int) config('bookings.deposit_percent', 50);
        $depositDue = (int) floor($total * $depositPercent / 100);

        return response()->json([
            'nights'                 => $nights,
            'nightly'                => $nightly,
            'subtotal_cents'         => $subtotal,
            'cleaning_fee_cents'     => $cleaning,
            'tax_cents'              => $taxes,
            'deposit_due_cents'      => $depositDue,
            'total_cents'            => $total,
            'min_nights_ok'          => $minNightsOk,
            'reasons_if_unavailable' => array_values(array_unique($reasons)),
        ]);
   
    }

    // ----- 
    //  (create) -----
    public function store(Request $request){
       // echo '<pre>';print_r($request->all());die;
   
    $v = $request->validate([
        'property_id'  => ['required','integer','exists:properties,id'],
        'checkin'     => ['required','date'],
        'checkout'    => ['required','date','after:checkin'],
        'guests'      => ['required','integer','min:1'],
        'request_type'=> ['required','in:instant,request'],
        'cancel_policy'      => ['required','in:flexible,moderate,firm'],
        'customer.name'  => ['required','string','max:120'],
        'customer.email' => ['required','email','max:190'],
        'customer.phone' => ['nullable','string','max:40'],
        'payment'        => ['nullable','array'],
        'payment.mode'   => [Rule::requiredIf($request->input('request_type') === 'instant'),'in:deposit,full'],
        'payment.status' => ['nullable', 'string'],
        //'created_by'  => ['required','integer'],
        'payment.payment_method_id' => ['nullable','string','max:100'],
        'payment.payment_intent_id' => ['nullable','string','max:100'],
        'extra_guest_fee_cents' => ['nullable', 'integer'],
        'total_cents' => ['nullable', 'integer'],
        'extra_guest_fee_cents' => ['nullable', 'integer'],
    ]);

 
   // echo $createdBy;die;

    $listing = Listing::findOrFail($v['property_id']);
    $checkin  = Carbon::parse($v['checkin']);
    $checkout = Carbon::parse($v['checkout']);
    $period   = CarbonPeriod::create($checkin, $checkout->clone()->subDay());
    $currency = $listing->currency ?? 'JPY';

       $alreadyBooked = Booking::where('property_id', $v['property_id'])
        ->where('status', 'CONFIRMED')
        ->where(function ($q) use ($checkin, $checkout) {
        $q->where('checkin_date', '<', $checkout)  
          ->where('checkout_date', '>', $checkin); 
        })
        ->exists();

    if ($alreadyBooked) {
        return response()->json([
            'error' => 'This property is already booked for the selected dates.'
        ], 409);
    }


    $quoteReq = new Request(array_merge($v, [
       'property_id' => $listing->id,
    ]));
    $quote = $this->quote($quoteReq)->getData(true);
           
    $depositDue = (int) $quote['deposit_due_cents'];
    $total      = (int) $quote['total_cents'];
    $paymentMode = $v['payment']['mode'] ?? 'full';
    $paymentData = $v['payment'] ?? [];
    $balance    = max(0, $total - ($paymentMode === 'full' ? $total : $depositDue));
    $amount     = $paymentMode === 'full' ? $total : $depositDue;

    $existingBookingId = $request->input('booking_id');

  
    if ($existingBookingId) {
        $booking = Booking::find($existingBookingId);

        if ($booking) {
            $requestType = $v['request_type'] ?? $booking->request_type ?? 'instant';
            $status = $paymentData['status'] ?? 'requires_payment_method';

            if ($status === 'succeeded') {
                $booking->status = 'CONFIRMED';
                $booking->payment_status = 'paid';
            } elseif ($status === 'requires_action') {
                $booking->status = 'AWAITING_PAYMENT';
                $booking->payment_status = 'authorized';
            } else {
                $booking->status = $requestType === 'request' ? 'ACCEPTED' : 'AWAITING_PAYMENT';
                $booking->payment_status = 'none';
            }
            $booking->save();
            $pi = (object) [
                'id' => $paymentData['payment_intent_id'] ?? null,
                'status' => $paymentData['status'] ?? 'requires_payment_method',
                'raw' => $paymentData,
            ];
            $mappedStatus = match($pi->status) {
                'succeeded' => 'succeeded',
                'requires_action' => 'pending',
                'requires_payment_method' => 'failed',
                default => 'failed',
            };

            if (!empty($pi->id) || $requestType === 'instant') {
                $tx = Tx::where('booking_id', $booking->id)
                        ->latest('id')
                        ->first(); 

                if (!$tx) {
                    $tx = new Tx();
                    $tx->booking_id = $booking->id;
                }

                $tx->provider = 'stripe';
                $tx->type = $paymentMode === 'full' ? 'capture' : 'deposit';
                $tx->direction = 'inflow';
                $tx->amount_cents = $amount;
                $tx->currency = $currency;
                $tx->status = $mappedStatus;
                $tx->stripe_payment_intent_id = $pi->id;
                $tx->stripe_payment_method_id = $v['payment']['payment_method_id'] ?? null;
                $tx->raw_response = $pi->raw;
                $tx->save();
            }

            if ($v['payment']['status'] === 'succeeded') {
                    
                Mail::to('admin@admin.com')->send(new BookingInvoiceMail($booking));
                  //Mail::to($booking->guest->email)->send(new BookingInvoiceMail($booking));
                //    if ($booking->guest) {
          
                //     Mail::to($booking->guest->email)->send(new BookingInvoiceMail($booking));
                // } else {
                
                //     Mail::to($booking->admin->email)->send(new BookingInvoiceMail($booking));
                // }
                $this->notifyParties($booking, 'confirmed', 'Booking confirmed and payment captured.');
                return response()->json([
                    'booking_id' => $booking->id,
                    'status' => 'CONFIRMED',
                ], 201);
            }

            if ($v['payment']['status'] === 'requires_action') {
                $this->notifyParties($booking, 'pending_payment', 'Additional payment action required.');
                return response()->json([
                    'booking_id' => $booking->id,
                    'status' => 'AWAITING_PAYMENT',
                    'client_secret' => $v['payment']['client_secret'],
                ], 201);
            }

            $this->notifyParties($booking, 'pending_payment', 'Payment not completed. Try another method.');
            return response()->json([
                'booking_id' => $booking->id,
                'status' => 'AWAITING_PAYMENT',
                'message' => 'Payment not completed. Try another method.',
            ], 202);
        }
    }

    $customerId = auth('customer')->check() ? auth('customer')->id() : null;
    $adminId    = auth('web')->check() ? auth('web')->id() : null;
    $createdBy = $customerId ?? $adminId;

       $booking = DB::transaction(function () use ($v, $listing, $checkin, $checkout, $period, $currency, $quote, $depositDue, $balance, $createdBy) {
       $b = new Booking();
        $b->code = strtoupper(Str::random(8));
        $b->property_id = $listing->id;
       // $b->guest_id = auth()->id() ?: null; 
        $b->guest_id = $createdBy;
        $b->request_type = $v['request_type'];
        $status = $v['payment']['status'] ?? 'requires_payment_method';

        if ($v['request_type'] === 'request') {
            $b->status = 'PENDING_APPROVAL';
            $b->payment_status = 'none';
        } elseif ($status === 'succeeded') {
            $b->status = 'CONFIRMED';
            $b->payment_status = 'paid';
        } elseif ($status === 'requires_action') {
            $b->status = 'AWAITING_PAYMENT';
            $b->payment_status = 'authorized';
        } else {
            $b->status = 'AWAITING_PAYMENT';
            $b->payment_status = 'none';
        }
      
        $b->cancel_policy = $v['cancel_policy'];
        $b->checkin_date = $checkin->toDateString();
        $b->checkout_date = $checkout->toDateString();
        $b->nights = $checkin->diffInDays($checkout);
        $b->guests = $v['guests'];
        $b->currency = $currency;
        $subtotal = $b->nights * ($listing->weekdayprice ?? 0);
        $extraGuests = max(0, $v['guests'] - ($listing->guests ?? 1));
        $extraGuestFee = $listing->extra_guest_fee ?? 0;
        $extraGuestsTotal = $extraGuests * $extraGuestFee * $b->nights;
        $tax = round($subtotal * 0.045, 2);
        $total = $subtotal + $extraGuestsTotal + $tax;
        $b->subtotal_cents = $subtotal * 100;
        $b->extra_guest_fee_cents = $extraGuestsTotal * 100;
        $b->tax_cents = $tax * 100;
        $b->total_cents = $total * 100;
        $b->cleaning_fee_cents = (int)$quote['cleaning_fee_cents'];
        $b->deposit_due_cents = $quote['deposit_due_cents'];
        $b->balance_due_cents = $v['request_type'] === 'request' ? $total : (int)$balance;
        $b->balance_due_at = $checkin->clone()->subDays((int) config('bookings.balance_due_days', 7));
        $b->hold_expires_at = $v['request_type'] === 'request'
            ? now()->addDay()
            : now()->addMinutes(2); 
        $b->save();
        session(['booking_id' => $b->id]);

        \Log::info('Period for booking', ['period' => $period]);
        foreach ($period as $d) {
            $this->reserveNightOrThrow($listing, $b, $d->toDateString());
        }

        return $b;
    });

    if (auth('customer')->check()) {
        $createdBy = 1; // default admin ID
    } else {
        $createdBy = auth('web')->id();
    }
        // $conversation = Conversation::create([
        //     'booking_id' => $booking->id,
        //     'listing_id' => $booking->property_id,
        //     'created_by' => $booking->guest_id,
        //     'type' => 'post_booking',
        // ]);
        $conversation = Conversation::create([
            'booking_id' => $booking->id,
            'created_by' => $createdBy,
            'type'       => 'post_booking',
        ]);

        // ADD GUEST
        // ConversationParticipant::create([
        //     'conversation_id' => $conversation->id,
        //     //'user_id' => $booking->guest_id,
        //     'role' => 'guest'
        // ]);

        // ADD HOST (ADMIN)
        ConversationParticipant::create([
            'conversation_id' => $conversation->id,
            'user_id' => 1, // Admin ID
            'role' => 'host'
        ]);

    $paymentData = $v['payment'] ?? [];
    $pi = (object) [
        'id' => $paymentData['payment_intent_id'] ?? null,
        'status' => $paymentData['status'] ?? 'requires_payment_method',
        'raw' => $paymentData,
    ];

    $mappedStatus = match($pi->status) {
        'succeeded' => 'succeeded',
        'requires_action' => 'pending',
        'requires_payment_method' => 'failed',
        default => 'failed',
    };

    if ($v['request_type'] === 'instant' || !empty($pi->id)) {
        $tx = new Tx();
        $tx->booking_id = $booking->id;
        $tx->provider = 'stripe';
        $tx->type = $paymentMode === 'full' ? 'capture' : 'deposit';
        $tx->direction = 'inflow';
        $tx->amount_cents = $amount;
        $tx->currency = $currency;
        $tx->status = $mappedStatus;
        $tx->stripe_payment_intent_id = $pi->id;
        $tx->stripe_payment_method_id = $paymentData['payment_method_id'] ?? null;
        $tx->raw_response =  $pi->raw;
        $tx->save();
    }

    $customer = new Customer();
    $inputEmail = $v['customer']['email'];
    $inputName  = $v['customer']['name'];
    $inputPhone = $v['customer']['phone'];

    $existingUser = Customer::where('email_address', $inputEmail)->first();

    if (!$existingUser) {
        $customer = new Customer();

        $customer->full_name     = $inputName;
        $customer->email_address = $inputEmail;
        $customer->phone_number  = $inputPhone;

        $customer->role_id           = 6;
        $customer->national_id       = '9999';
        $customer->area_of_residency = 'Tokyo - Test Area';
        $customer->preferred_contact = 'Phone';
        $customer->image             = 'customers/default.jpg';
        $customer->password = null;

        $customer->save();
    }


    $paymentStatus = $paymentData['status'] ?? null;

    if ($paymentStatus === 'succeeded') {
      
            Mail::to('admin@admin.com')->send(new BookingInvoiceMail($booking));
        //Mail::to($booking->guest->email)->send(new BookingInvoiceMail($booking));
        // if ($booking->guest) {
          
        //     Mail::to($booking->guest->email)->send(new BookingInvoiceMail($booking));
        // } else {
          
        //     Mail::to($booking->admin->email)->send(new BookingInvoiceMail($booking));
        // }
        $this->notifyParties($booking, 'confirmed', 'Booking confirmed and payment captured.');
        return response()->json([
            'booking_id' => $booking->id,
            'status' => 'CONFIRMED',
        ], 201);
    }

    if ($paymentStatus === 'requires_action') {
        $this->notifyParties($booking, 'pending_payment', 'Additional payment action required.');
        return response()->json([
            'booking_id' => $booking->id,
            'status' => 'AWAITING_PAYMENT',
            'client_secret' => $paymentData['client_secret'] ?? null,
        ], 201);
    }

    if ($v['request_type'] === 'request') {
        $this->notifyParties($booking, 'request', 'Booking request sent to host for approval.');
        return response()->json([
            'booking_id' => $booking->id,
            'status' => 'PENDING_APPROVAL',
            'message' => 'Request sent to host for approval.',
        ], 201);
    }

    $this->notifyParties($booking, 'pending_payment', 'Payment not completed. Try another method.');
    return response()->json([
        'booking_id' => $booking->id,
        'status' => 'AWAITING_PAYMENT',
        'message' => 'Payment not completed. Try another method.',
    ], 202);
}



    // ----- ACCEPT -----
    public function accept(Request $request, Booking $booking)
    {
    
        $this->ensureStatus($booking, ['PENDING_APPROVAL']);
        if ($booking->request_type === 'request') {
            $booking->status = 'ACCEPTED';
            $booking->payment_status = $booking->payment_status ?? 'none';
            $booking->save();
            BookingNight::where('booking_id', $booking->id)->update(['status' => 'reserved']);

            $this->notifyParties($booking, 'accepted', 'Booking request accepted by host.');
            return response()->json(['status' => 'ACCEPTED']);
        }

        $v = $request->validate([
            'payment_method_id' => ['nullable','string'],
            'mode' => ['nullable','in:deposit,full'],
        ]);

        $mode = $v['mode'] ?? ($booking->balance_due_cents > 0 ? 'deposit' : 'full');
        $amount = $mode === 'full' ? $booking->total_cents : $booking->deposit_due_cents;
        $currency = $booking->currency;

        $stripe = new StripeClient(config('services.stripe.secret'));
        $customer = $stripe->customers->create([
            'name'  => 'Guest '.$booking->id,
            'email' => 'guest-'.$booking->id.'@example.com', 
            'metadata' => ['booking_id' => (string)$booking->id],
        ]);

        $intentParams = [
            'amount' => $amount,
            'currency' => $currency,
            'customer' => $customer->id,
            'confirmation_method' => 'automatic',
            'confirm' => true,
            'setup_future_usage' => 'off_session',
            'metadata' => [ 'booking_id' => (string)$booking->id ],
        ];
        if (!empty($v['payment_method_id'])) {
            $intentParams['payment_method'] = $v['payment_method_id'];
        }

        $pi = $stripe->paymentIntents->create($intentParams, [
           // 'idempotency_key' => 'booking_'.$booking->id.'_accept'
        ]);

        // upsert transaction
        $tx = new Tx();
        $tx->booking_id = $booking->id;
        $tx->provider = 'stripe';
        $tx->type = $mode === 'full' ? 'capture' : 'deposit';
        $tx->direction = 'inflow';
        $tx->amount_cents = $amount;
        $tx->currency = $currency;
        $tx->status = $pi->status;
        $tx->stripe_payment_intent_id = $pi->id;
        $tx->raw_response = $pi->toArray();
        $tx->save();

        if ($pi->status === 'succeeded') {
            $booking->status = 'CONFIRMED';
            $booking->payment_status = $mode === 'full' ? 'paid' : 'partially_paid';
            $booking->save();
          
            BookingNight::where('booking_id', $booking->id)->update(['status' => 'reserved']);

            return response()->json(['status' => 'CONFIRMED']);
        }

        if ($pi->status === 'requires_action') {
            return response()->json([
                'status' => 'AWAITING_PAYMENT',
                'client_secret' => $pi->client_secret
            ], 202);
        }

        return response()->json(['status' => 'AWAITING_PAYMENT','message' => 'Payment not completed.'], 202);
    }

    // ----- DECLINE -----
    public function decline(Request $request, Booking $booking)
    {
      
        $this->ensureStatus($booking, ['PENDING_APPROVAL']);
        DB::transaction(function () use ($booking) {
            $booking->status = 'DECLINED';
            $booking->save();
            $this->releaseHeldNights($booking->id);
        });
        $this->notifyParties($booking, 'declined', 'Booking request declined.');
        return response()->json(['status' => 'DECLINED']);
    }

    // ----- CANCEL -----
    public function cancel(Request $request, Booking $booking)
    {

        $v = $request->validate([
            'by' => ['required','in:guest,host'],
            'reason' => ['nullable','string','max:200'],
            'waive_penalty' => ['nullable','boolean'],
        ]);

        if (!in_array($booking->status, ['CONFIRMED'])) {
            return response()->json(['message' => 'Only confirmed bookings can be canceled.'], 422);
        }

        $refund = $this->computeRefundCents($booking, $v['by'], (bool)($v['waive_penalty'] ?? false));

     
        $tx = Tx::where('booking_id', $booking->id)
            ->where('provider', 'stripe')
            ->whereIn('status', ['succeeded'])
            ->latest()->first();

        if ($refund > 0 && $tx && $tx->stripe_payment_intent_id) {
            $stripe = new StripeClient(config('services.stripe.secret'));
            $stripe->refunds->create([
                'payment_intent' => $tx->stripe_payment_intent_id,
                'amount' => $refund,
                'metadata' => ['booking_id' => (string)$booking->id, 'reason' => $v['reason'] ?? null],
            ]);

            $rtx = new Tx();
            $rtx->booking_id = $booking->id;
            $rtx->provider = 'stripe';
            $rtx->type = 'refund';
            $rtx->direction = 'outflow';
            $rtx->amount_cents = $refund;
            $rtx->currency = $booking->currency;
            $rtx->status = 'succeeded';
            $rtx->raw_response = ['note' => 'refund initiated'];
            $rtx->save();
        }

        $booking->status = $v['by'] === 'guest' ? 'CANCELED_BY_GUEST' : 'CANCELED_BY_HOST';
        $booking->payment_status = $refund >= ($booking->total_cents) ? 'refunded' : 'partial_refund';
        $booking->save();

        // Free nights
        $this->releaseHeldNights($booking->id);

        $refundMessage = $refund > 0
            ? 'Booking cancelled. Refund initiated: '.number_format($refund / 100, 2).' '.$booking->currency
            : 'Booking cancelled.';
        $this->notifyParties($booking, 'canceled', $refundMessage);

        return response()->json([
            'status' => $booking->status,
            'refund_cents' => $refund,
        ]);
    }

    // ----- PAY BALANCE -----
    public function payBalance(Request $request, Booking $booking)
    {
        
        if ($booking->payment_status === 'paid' || $booking->balance_due_cents <= 0) {
            return response()->json(['message' => 'No balance due.']);
        }
        
        $idempotencyKey = 'booking_'.$booking->id.'_balance';

        $stripe = new StripeClient(config('services.stripe.secret'));
        $pi = $stripe->paymentIntents->create([
            'amount' => $booking->balance_due_cents,
            'currency' => $booking->currency,
            'confirmation_method' => 'automatic',
            'confirm' => true,
            'off_session' => true,
            'metadata' => [ 'booking_id' => (string)$booking->id ],
        ], [ 'idempotency_key' => 'booking_'.$booking->id.'_balance' ]);

        $tx = new Tx();
        $tx->booking_id = $booking->id;
        $tx->provider = 'stripe';
        $tx->type = 'balance';
        $tx->direction = 'inflow';
        $tx->amount_cents = $booking->balance_due_cents;
        $tx->currency = $booking->currency;
        $tx->status = $pi->status;
        $tx->stripe_payment_intent_id = $pi->id;
        $tx->raw_response = $pi->toArray();
        $tx->idempotency_key =$idempotencyKey; 
        $tx->save();

        if ($pi->status === 'succeeded') {
            $booking->payment_status = 'paid';
            $booking->balance_due_cents = 0;
            $booking->status = 'CONFIRMED';
            $booking->save();
            $this->notifyParties($booking, 'payment_received', 'Balance payment received.');
            return response()->json(['status' => 'paid']);
        }

        if ($pi->status === 'requires_action') {
            $this->notifyParties($booking, 'pending_payment', 'Additional action required to complete payment.');
            return response()->json(['status' => 'requires_action', 'client_secret' => $pi->client_secret], 202);
        }

        return response()->json(['status' => $pi->status], 202);
    }


     

    // ----- SHOW / INDEX -----
    public function show(Booking $booking)
    {
        return response()->json($booking->load('listing'));
    }

    public function index(Request $request)
    {
     
        $q = Booking::query();
        if ($request->filled('status')) { $q->where('status', $request->string('status')); }
        if ($request->filled('listing_id')) { $q->where('listing_id', (int)$request->listing_id); }
        if ($request->filled('checkin_date')) { $q->whereDate('checkin_date', '>=', $request->date('checkin_date')); }
        if ($request->filled('checkout_date'))   { $q->whereDate('checkout_date', '<=', $request->date('checkout_date')); }
        if ($request->filled('customer')) { $q->whereJsonContains('notes->customer_email', $request->string('customer')); }
        return response()->json($q->latest()->paginate(20));
    }

    // ===== Helpers =====
    private function reserveNightOrThrow(Listing $listing, Booking $booking, string $date)
    {
        \Log::info('Trying to reserve night', ['date' => $date]);
        // Try units 1..N; first free wins
        for ($unit = 1; $unit <= (int)$listing->units_total; $unit++) {
            try {
                BookingNight::create([
                    'booking_id' => $booking->id,
                    'property_id' => $listing->id,
                    'date' => $date,
                    'unit_no' => $unit,
                    'price_cents' => $this->priceFor($listing, $date),
                    'status' => 'held',
                ]);
                return; // success
            } catch (\Illuminate\Database\QueryException $e) {
                if (($e->errorInfo[1] ?? null) !== 1062) { // not duplicate key
                    throw $e;
                }
            }
        }
        throw new ConflictHttpException('No availability for '.$date);
    }

    private function releaseHeldNights(int $bookingId): void
    {
        BookingNight::where('booking_id', $bookingId)->delete();
    }

    private function markBookingPaidAndConfirm(int $bookingId, bool $paidInFull = false): void
    {
        DB::transaction(function () use ($bookingId, $paidInFull) {
            $b = Booking::lockForUpdate()->findOrFail($bookingId);
            $b->status = 'CONFIRMED';
            $b->payment_status = $paidInFull ? 'paid' : 'partially_paid';
            if ($paidInFull) { $b->balance_due_cents = 0; }
            $b->save();
            BookingNight::where('booking_id', $b->id)->update(['status' => 'reserved']);
        });
    }

    private function priceFor(Listing $listing, string $date): int
{
    $cal = CalendarDay::where('property_id', $listing->id)
        ->where('date', $date)
        ->first();

    if ($cal && $cal->price_cents !== null) {
        return (int) $cal->price_cents;
    }

    $dayOfWeek = \Carbon\Carbon::parse($date)->dayOfWeek;
    $isWeekend = in_array($dayOfWeek, [5, 6]); 

    $price = $isWeekend
        ? ($listing->weekendprice ?? 0)
        : ($listing->weekdayprice ?? 0);

    return (int) ($price * 100); 
}

    private function ensureStatus(Booking $booking, array $allowed)
    {
        if (!in_array($booking->status, $allowed, true)) {
            abort(422, 'Invalid status transition from '.$booking->status);
        }
    }

    protected function notifyParties(Booking $booking, string $event, ?string $message = null): void
    {
        $booking->loadMissing('property.user', 'guest');
        $notification = new BookingStatusNotification($booking, $event, $message);

        if ($booking->property?->user) {
            $booking->property->user->notify($notification);
        }

        if ($booking->guest) {
            $booking->guest->notify($notification);
        }
    }

    private function computeRefundCents(Booking $b, string $by, bool $waive): int
    {
        if ($waive) { return (int) $b->total_cents; }

        $policy = $b->cancel_policy;
        $now = now();
        $daysBefore = $now->diffInDays(Carbon::parse($b->checkin_date), false);

        $refundable = 0;
        switch ($policy) {
            case 'flexible':
                $refundable = $daysBefore >= 1 ? $b->total_cents : max(0, $b->total_cents - $this->priceFor($b->listing, $b->checkin_date));
                break;
            case 'moderate':
                $refundable = $daysBefore >= 5 ? $b->total_cents : (int) floor($b->total_cents * 0.5);
                break;
            case 'strict':
                $refundable = $daysBefore >= 7 ? (int) floor($b->total_cents * 0.5) : 0;
                break;
        }
        return max(0, (int)$refundable);
    }

    public function getStatus($id){
   $booking = Booking::find($id);
    if (!$booking) {
        return response()->json(['error' => 'Booking not found'], 404);
    }

    return response()->json([
        'booking_id' => $booking->id,
        'status' => $booking->status,
    ]);
}

public function bookingList(Request $request)
{
    $userId    = Auth::id();
    $activeTab = $request->get('tab', 'all');  // all | upcoming | completed | cancelled
    $today     = Carbon::today()->toDateString();

    // Base query
    $baseQuery = Booking::with(['property', 'guest']);
               // ->where('guest_id', $userId);

    // ---- Tab wise query ----
    $bookingQuery = clone $baseQuery;

        switch ($activeTab) {
            case 'upcoming':
                // Future stays which are confirmed/accepted
            $bookingQuery->whereIn('status', ['CONFIRMED', 'ACCEPTED', 'AWAITING_PAYMENT','PENDING_APPROVAL'])
                         ->whereDate('checkin_date', '>', $today);
            break;

        case 'completed':
            // Stays that have already checked out and were successful
            $bookingQuery->whereIn('status', ['CONFIRMED', 'COMPLETED'])
                         ->whereDate('checkout_date', '<', $today);
            break;

        case 'cancelled':
            // Any cancelled/declined type
            $bookingQuery->whereIn('status', [
                'CANCELED_BY_GUEST',
                'CANCELED_BY_HOST',
                'DECLINED',
                'EXPIRED',
                'FAILED',
            ]);
            break;

        case 'all':
        default:
            // no extra where
            break;
    }

    $bookinglist = $bookingQuery
        ->orderBy('checkin_date', 'desc')
        ->paginate(8)
        ->appends(['tab' => $activeTab]); // keep tab in pagination links

    // ---- Counts for tabs ----
    $counts = [
        'all'       => (clone $baseQuery)->count(),
        'upcoming'  => (clone $baseQuery)->whereIn('status', ['CONFIRMED', 'ACCEPTED', 'AWAITING_PAYMENT','PENDING_APPROVAL'])
                                         ->whereDate('checkin_date', '>', $today)
                                         ->count(),
        'completed' => (clone $baseQuery)->whereIn('status', ['CONFIRMED', 'COMPLETED'])
                                         ->whereDate('checkout_date', '<', $today)
                                         ->count(),
        'cancelled' => (clone $baseQuery)->whereIn('status', [
                                                'CANCELED_BY_GUEST',
                                                'CANCELED_BY_HOST',
                                                'DECLINED',
                                                'EXPIRED',
                                                'FAILED',
                                            ])->count(),
    ];

    return view('apps.orders', compact('bookinglist', 'counts', 'activeTab'));
}
/*
    public function bookingList(){
        $userId = Auth::id();
        $bookinglist = Booking::with(['property', 'guest'])
       // ->where('guest_id', $userId)
        ->paginate(8);
     return view('apps.orders', compact('bookinglist'));
    }
*/
    public function bookingedit($id){
      
       $booking = Booking::find($id);
       return view('apps.edit_orders', compact('booking'));
    }
    

public function update(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    $request->validate([
        'property_id'   => 'required|integer',
        'checkout_date' => 'required|date|after:checkin_date',
        'guests'        => 'required|integer|min:1',
    ]);

    // Check date conflict
    $exists = Booking::where('property_id', $request->property_id)
        ->where('id', '!=', $booking->id)
        ->where(function ($q) use ($request) {
            $q->where('checkin_date', '<', $request->checkout_date)
              ->where('checkout_date', '>', $request->checkin_date);
        })
        ->exists();

    if ($exists) {
        return back()->with('error', 'These dates are not available!');
    }

    // --- CALCULATE EXTRA DAYS ----
    $oldNights = \Carbon\Carbon::parse($booking->checkin_date)
                    ->diffInDays(\Carbon\Carbon::parse($booking->checkout_date));

    $newNights = \Carbon\Carbon::parse($request->checkin_date)
                    ->diffInDays(\Carbon\Carbon::parse($request->checkout_date));

    $extraNights = $newNights - $oldNights;

    if ($extraNights <= 0) {
        return back()->with('error', 'You cannot reduce booking nights!');
    }

    $pricePerDay = $booking->property->weekdayprice;
    $extraAmount = $extraNights * $pricePerDay;
   
    // Update only dates
    $booking->update([
        'checkin_date'  => $request->checkin_date,
        //'checkout_date' => $request->checkout_date,
        'guests'        => $request->guests,
    ]);

    // Redirect to confirm-pay (extend)
    return redirect()->route('checkout.extend', [
        'booking' => $booking->id,
        'extra'   => $extraAmount,
        'extraNights' => $extraNights,
    ]);
}



public function calculateExtensionPrice(Request $request, Listing $listing){

    $booking = Booking::find($request->booking_id);
    //$new_checkoute_date = $request->new_checkoute_date;
    $property = $booking->property;
      
    $oldCheckout = Carbon::parse($booking->checkout_date);
    $newCheckout = Carbon::parse($request->new_checkoute_date);

    $extraDays = $oldCheckout->diffInDays($newCheckout);
    

    if ($extraDays <= 0) {
        return response()->json([
            'extra_days' => 0,
            'extra_amount' => 0
        ]);
    }

    
    $perDayPrice = $property->weekdayprice; 
    
    $extraAmount = $extraDays * $perDayPrice;
    
    return response()->json([
        'extra_days' => $extraDays,
        'extra_amount' => $extraAmount
    ]);
}

public function extensionConfirm(Request $request)
{
    $booking = Booking::findOrFail($request->booking_id);

    $newCheckout = Carbon::parse($booking->checkout_date)
                    ->addDays($request->extension_nights);

   
    $oldCheckin = Carbon::parse($booking->checkin_date);
    $totalNights = $oldCheckin->diffInDays($newCheckout);


    $booking->extension_amount = $request->extension_amount;
    $booking->checkout_date = $newCheckout;
    $booking->nights = $totalNights;
    $booking->save();

    
    \DB::table('transactions')->insert([
        'booking_id' => $booking->id,
        'provider' => 'stripe',
        'type' => 'capture',         
        'direction' => 'inflow',
        'amount_cents' => $request->extension_amount * 100, 
        'currency' => 'usd',
        'status' => $request->status,
        'stripe_payment_intent_id' => $request->payment_intent_id,
        'stripe_payment_method_id' => $request->payment_method_id,
        'raw_response' => json_encode($request->all()),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

  if ($request->status === 'succeeded') {
    Mail::to($booking->guest->email)
        ->send(new BookingInvoiceMail(
            $booking,
            $request->extension_amount,
            $request->extension_nights
        ));
}
    return response()->json([
        'status' => 'CONFIRMED',
        'booking_id' => $booking->id,
        'extension_amount' => $booking->extension_amount,
        'extension_nights' => $request->extension_nights,
        'total_nights' => $booking->nights,
    ]);
}

	public function bookings(){     
         $customerId = auth('customer')->id();
            $bookings = Booking::with('property.propertyGallery')
                        ->where('guest_id', $customerId)
                        ->whereNotIn('status', ['CANCELED_BY_GUEST', 'CANCELED_BY_HOST'])
                        ->orderBy('checkin_date', 'desc')
                        ->get();
             $cancelledBookings = Booking::with('property.propertyGallery')
                                ->where('guest_id', $customerId)
                                ->whereIn('status', ['CANCELED_BY_GUEST','CANCELED_BY_HOST'])
                                ->orderBy('checkin_date', 'desc')
                                ->get();             
     
		return view('landing-pages.bookings', compact('bookings', 'cancelledBookings'));
	}

	public function wishlist(){     
       
         $customerId = auth('customer')->id();
         $savedPropertyIds = PropertyFavorite::where('user_id', $customerId)
                        ->pluck('property_id');
         $count = $savedPropertyIds->count();
         //  echo $count;die;
         $properties = Listing::with('propertyGallery')
                        ->whereIn('id', $savedPropertyIds)
                        ->get();
        // echo '<pre>';print_r( $properties );die;

		return view('landing-pages.wishlist', compact('properties', 'count'));
	}

	public function exportbooking(Request $request, $bookingId){
		
           
		 return Excel::download(new BookingExport($bookingId), 'booking.xlsx');
	}



}
