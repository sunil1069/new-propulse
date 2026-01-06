<?php
  // app/Http/Controllers/CheckoutController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Customer;
use App\Models\Booking\Booking;
use App\Services\ImageService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Dompdf\Dompdf;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function show(Property $property, Request $req)
{
   // echo '<pre>';print_r($req->all());die;
    $checkIn  = $req->input('check_in');
    $checkOut = $req->input('check_out');

    $selectedGuests = (int) $req->input('guests');
    $guests = $selectedGuests; 

    $nights = max(1, \Carbon\Carbon::parse($checkIn)->diffInDays(\Carbon\Carbon::parse($checkOut)));

    $checkInDate = Carbon::parse($checkIn);
    if ($checkInDate->isWeekend()) { 
        $nightly = (float) ($property->weekendprice ?? 0);
    } else {
        $nightly = (float) ($property->weekdayprice ?? 0);
    }

    $fees = (float) 0;

    $baseGuests = $property->guests ?? 1;
    $extraGuestFee = $property->extra_guest_fee ?? 0;
    
    $extraGuests = max(0, $selectedGuests - $baseGuests);
    
    $extraGuestsTotal = $extraGuests * $extraGuestFee * $nights;
       
   // $taxes = round((($nights * $nightly) + $fees + $extraGuestsTotal) * 0.045, 2);
    $taxes = round(($nights * $nightly) * 0.045, 2);

    $total = ($nights * $nightly) + $fees + $extraGuestsTotal + $taxes;

    $ImgService = new ImageService;
    $coverImage = optional($property->propertyGallery->first())->images
        ? $ImgService->getImageUrl($property->propertyGallery->first()->images)
        : asset('images/p-1.jpg');

    $admin = auth()->user();
    $bookingType = $property->approval_type === 'instant' ? 'instant' : 'request';
    
    $canceldate = Carbon::parse($checkIn)->subdays(5)->format('Y-m-d');
    $cancelDateMonth = Carbon::parse($canceldate)->format('j F');   
    
    return view('checkout.confirm-and-pay', compact(
        'property','checkIn','checkOut','guests','nights','nightly','fees',
        'taxes','total','coverImage','admin','cancelDateMonth','extraGuests','extraGuestsTotal','bookingType'
    ));
}


public function updateGuestPricing(Request $request)
{
   //echo '<pre>';print_r($request->all());die;
    $property = Property::find($request->property_id);

    $checkIn  = Carbon::parse($request->check_in);
    $checkOut = Carbon::parse($request->check_out);
    $nights = max(1, $checkOut->diffInDays($checkIn));

    $totalNightPrice = 0;
    $current = $checkIn->copy();

    while ($current < $checkOut) {
        if ($current->isWeekend()) {
            $totalNightPrice += $property->weekendprice;
        } else {
            $totalNightPrice += $property->weekdayprice;
        }
        $current->addDay();
    }

    // Extra guest
   // $selectedGuests = $request->guests ?? 1;
    //$baseGuests = $property->guests ?? 1;
   /// $extraGuestFee = $property->extra_guest_fee ?? 0;
   // $extraGuests = max(0, $selectedGuests - $baseGuests);
   // $extraGuestsTotal = $extraGuests * $extraGuestFee * $nights;

    $fees = 0;


   // $taxAmount = round(($totalNightPrice + $extraGuestsTotal + $fees) * 0.045, 2);
    $taxAmount = round(($property->weekdayprice + $fees) * 0.045, 2);
    //$grandTotal = $totalNightPrice + $extraGuestsTotal + $fees + $taxAmount;
    $grandTotal = $totalNightPrice + $fees + $taxAmount;


    session([
        'temp_check_in' => $checkIn->toDateString(),
        'temp_check_out' => $checkOut->toDateString(),
        'temp_price' => $grandTotal,
        'temp_tax'   => $taxAmount,
        'temp_nights' => $nights
    ]);

    return response()->json([
        'formattedDate' => $checkIn->format('j M') ."–". $checkOut->format('j M Y'),
        'nights'        => $nights,
        'nightly'       => $property->weekdayprice,
        'nightTotal'    => number_format($totalNightPrice, 2),
        //'extraGuestsTotal' => number_format($extraGuestsTotal, 2),
        'taxAmount'     => number_format($taxAmount, 2),
        'grandTotal'    => number_format($grandTotal, 2),
        'rawCheckIn' => $checkIn,
        'rawCheckOut' => $checkOut,
        'guests' => $request->guests,
    ]);
}



    public function createIntent(Request $request)
    {
     //dd($request->all());
     Log::info('Stripe createIntent called: ' . json_encode($request->all()));
     $validator = Validator::make($request->all(), [
        'amount'   => ['required', 'integer', 'min:100'],
        'currency' => ['required', 'string', 'size:3'],
        'property_id' => ['required', 'integer'],
        'check_in' => ['required', 'date'],
        'check_out' => ['required', 'date', 'after:check_in'],
        'guests' => ['required', 'integer', 'min:1'],
    ]);

     if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422);
    }
      // $request->amount = 2000;
        // $request->currency = 'USD';
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $pi = \Stripe\PaymentIntent::create([
            'amount' => (int) $request->amount,    
            'description' =>'Booking',
            'currency' => strtolower($request->currency),
            'automatic_payment_methods' => ['enabled' => true],
            'metadata' => [
                'property_id' => (string) $request->input('property_id'),
                'check_in'    => (string) $request->input('check_in'),
                'check_out'   => (string) $request->input('check_out'),
                'guests'      => (string) $request->input('guests'),
            ],  
        ]);
 
       return response()->json([
            'clientSecret' => $pi->client_secret,
           
           
        ]);
    }

public function thankyou(Request $request)
{
    $bookingId = $request->booking_id;
    $booking = Booking::with(['property','propertyGallery','guest'])
                      ->findOrFail($bookingId);

    $check_in_date = $booking->checkin_date;
    $canceldate = Carbon::parse($check_in_date)->subDays(5)->format('Y-m-d');
    $cancelDateMonth = Carbon::parse($canceldate)->format('j F');


    $subtotal = $booking->subtotal_cents / 100;
    $extraGuestFee = $booking->extra_guest_fee_cents / 100;
    $taxes = $booking->tax_cents / 100;
    $total = $booking->total_cents / 100;

    $extensionAmount = floatval($request->query('extension_amount', 0)); 
    $extraNights = intval($request->query('extra_nights', 0));
    $isExtend = $extensionAmount > 0;

    $extensionTaxes = null;
    $extensionTotal = null;

    if ($isExtend) {
        $nightly = $booking->nightly;              

        // Base price for extension (nightly only)
        $basePrice = $extraNights * $nightly;

        // Tax only on base nightly price (NOT extra guest fee)
        $extensionTaxes = round($basePrice * 0.045, 2);

        // Total = (nightly + extra guest fee) + tax
        $extensionTotal = $extensionAmount + $extensionTaxes;
    }

    return view('checkout.thankyou', [
        'booking'         => $booking,
        'cancelDateMonth' => $cancelDateMonth,

        // Normal booking values from DB
        'subtotal'        => $subtotal,
        'extraGuestFee'   => $extraGuestFee,
        'taxes'           => $taxes,
        'total'           => $total,

        // Extension values
        'is_extend'       => $isExtend,
        'extensionAmount' => $extensionAmount,
        'extensionTaxes'  => $extensionTaxes,
        'extensionTotal'  => $extensionTotal,
        'extraNights'     => $extraNights,
    ]);
}



public function downloadInvoice(Request $request, $bookingId)
{
    require_once app_path('Libraries/dompdf/autoload.inc.php');
    $dompdf = new Dompdf();

    $booking = Booking::with(['property', 'propertyGallery', 'guest'])
                     ->findOrFail($bookingId);

    $extensionAmount = $request->query('extension_amount', null);
    $extensionNights = $request->query('extension_nights', null);

    // Convert cents to yen values
    $basePrice = $booking->subtotal_cents / 100;
    $extraFee  = $booking->extra_guest_fee_cents / 100;
    $totalPaid = $booking->total_cents / 100;

    // Taxes (4.5%)
    $taxes = round($basePrice * 0.045, 2);

    $isExtend = !empty($extensionAmount) && $extensionAmount > 0;

    $html = view('invoice.invoice', [
        'booking' => $booking,
        'is_extend' => $isExtend,
        'extensionAmount' => $extensionAmount ?? 0,
        'extensionNights' => $extensionNights ?? 1,
        'base_price' => $basePrice,
        'extra_fee' => $extraFee,
        'total_paid' => $totalPaid,
        'taxes' => $taxes,
    ])->render();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    return $dompdf->stream("invoice-$bookingId.pdf");
}


public function extendShow(Request $request, Booking $booking)
{
  
    $property = $booking->property;
    $extraAmount = $request->extra;
    $extraNights  = $request->extraNights ?? 0;
  
    $checkIn  = $booking->checkin_date;
    $checkOut = $booking->checkout_date;

     $nights = \Carbon\Carbon::parse($checkIn)
                ->diffInDays(\Carbon\Carbon::parse($checkOut));

    $checkInDate = Carbon::parse($checkIn);
    if ($checkInDate->isWeekend()) {
        $nightly = $property->weekendprice ?? 0;
    } else {
        $nightly = $property->weekdayprice ?? 0;
    }

    $guests = $booking->guests ?? 1;

   $baseGuests = $property->guests ?? 1;
    $extraGuestFee = $property->extra_guest_fee ?? 0;

    $extraGuests = max(0, $guests - $baseGuests);
    $extraGuestsTotal = $extraGuests * $extraGuestFee * $nights;

    $taxes = round((($nights * $nightly) + $extraGuestsTotal) * 0.045, 2);

    $extensionTaxes = round($extraAmount * 0.045, 2);
    $extensionTotal = $extraAmount + $extensionTaxes;

    $fees = 0;

    $ImgService = new ImageService;
    $coverImage = optional($property->propertyGallery->first())->images
        ? $ImgService->getImageUrl($property->propertyGallery->first()->images)
        : asset('images/p-1.jpg');

    $cancelDateMonth = Carbon::parse($checkIn)->subDays(5)->format('j F');
    $bookingType = $property->approval_type === 'instant' ? 'instant' : 'request';

    // $oldCheckOut = Carbon::parse($booking->check_out);   
    // $newCheckOut = Carbon::parse($request->new_check_out); 

    // $extraNights = $oldCheckOut->diffInDays($newCheckOut);
     session()->flash('booking_id', $booking->id);
    $admin = auth()->user();
    return view('checkout.confirm-and-pay', [
        'property'         => $property,
        'booking'          => $booking,
        'total'            => $extraAmount,
        'is_extend'        => true,
        'checkIn'          => $checkIn,
        'checkOut'         => $checkOut,
        'cancelDateMonth'  => $cancelDateMonth,
        'guests'           => $guests,
        'nights'           => $nights,
        'nightly'          => $nightly,
        'fees'             => $fees,
        'extraGuests'      => $extraGuests,
        'extraGuestsTotal' => $extraGuestsTotal,
        'taxes'            => $taxes,
        'coverImage'       => $coverImage,
        'admin'            => $admin, 
        'extraNights'      => $extraNights,
        'extensionTaxes' => $extensionTaxes,
        'extensionTotal' => $extensionTotal,
        'bookingType'    => $bookingType
    ]);
}



public function generateInvoicePdf(Booking $booking, $extensionAmount = null, $extensionNights = null)
{
    require_once app_path('Libraries/dompdf/autoload.inc.php');
    $dompdf = new \Dompdf\Dompdf();

    $basePrice = floatval($booking->subtotal_cents);
    $extraFee  = floatval($booking->extra_guest_fee_cents);
    $taxes = round(($basePrice + $extraFee) * 0.045, 2);

    $isExtend = !empty($extensionAmount) && $extensionAmount > 0;

    $html = view('invoice.invoice', [
        'booking' => $booking,
        'is_extend' => $isExtend,
        'extensionAmount' => $extensionAmount ?? 0,
        'extensionNights' => $extensionNights ?? 1,
        'taxes' => $taxes,
    ])->render();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    return $dompdf->output();   
}


}
