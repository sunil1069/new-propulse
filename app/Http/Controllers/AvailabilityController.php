<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking\Booking;
//use App\Models\Booking\Listing;
use App\Models\Property as Listing;
use Carbon\CarbonPeriod;
use App\Models\CalendarDay;;
use App\Models\BookingNight;
use App\Models\AvailabilityBlock;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use DB;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{

  public function calendar(Request $request, $id){
    
    $from = $request->input('checkin_date', now()->startOfMonth()->toDateString());
    $to   = $request->input('checkout_date', now()->endOfMonth()->toDateString());

    $listing = Listing::findOrFail($id);

    $bookings = Booking::where('property_id', $id)
        ->whereIn('status', ['CONFIRMED'])
        ->where(function ($query) use ($from, $to) {
            $query->whereBetween('checkin_date', [$from, $to])
                  ->orWhereBetween('checkout_date', [$from, $to]);
        })
        ->get();

    $calendar = [];

    foreach (CarbonPeriod::create($from, $to) as $date) {
        $entry = [
            'date' => $date->toDateString(),
            'is_weekend' => $date->isWeekend(),
            'price' => $date->isWeekend() ? $listing->weekendprice : $listing->weekdayprice,
            'status' => 'available',
        ];

        foreach ($bookings as $booking) {
            $checkin  = Carbon::parse($booking->checkin_date);
            $checkout = Carbon::parse($booking->checkout_date)->subDay(); 

            if ($date->between($checkin, $checkout, true)) {
                $entry['status'] = 'booked';
                $entry['booking'] = [
                    'id' => $booking->id,
                    'code' => $booking->code,
                    'checkin_date' => $booking->checkin_date,
                    'checkout_date' => $booking->checkout_date,
                    'status' => $booking->status,
                ];
                break;
            }
        }

        $calendar[] = $entry;
    }

    return response()->json($calendar);
}



public function calendarShow($id = null)
{
    $userId = Auth::id();

    $bookedProperties = Booking::with('property', 'guest')
        ->where('guest_id', $userId)
        ->where('status', 'CONFIRMED')
        ->get()
        ->pluck('property'); 

    $ownedProperties  = Listing::where('user_id', $userId)->get();


    $property = $ownedProperties
        ->merge($bookedProperties->filter())
        ->unique('id')
        ->values();

    if ($id === null) {

        if ($property->count() > 0) {
            return redirect('/calendar/' . $property->first()->id);
        }

        return redirect()->back()->with('error', 'No property available to show.');
    }

    $listing = Listing::find($id);

    if (!$listing) {
        return redirect()->back()->with('error', 'Property not found.');
    }

    return view('calendar.calendar', [
        'id' => $id,
        'listing' => $listing,
        'properties' => $property
    ]);
}





 


    public function index(Request $request, Listing $listing)
    {
 try {
            // 1) Validate manually so we control the JSON error shape
            $validator = Validator::make($request->all(), [
                 'from' => ['required','date'],
                 'to' => ['required','date','after:from'],
                 'guests' => ['nullable','integer','min:1'],
            ]);

            if ($validator->fails()) {
                // Force JSON 422 (works even without Accept: application/json header)
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $data = $validator->validated();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Listing not found.',
                'errors'  => ['listing_id' => ['The selected listing does not exist.']],
            ], 404);
        } catch (ValidationException $e) {
            // In case you ever throw ValidationException elsewhere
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

        
        //echo "<pre/>"; print_r($listing); die;

        $from = Carbon::parse($data['from'])->startOfDay();
        $to = Carbon::parse($data['to'])->startOfDay(); // exclusive end for querying nights
        $dates = CarbonPeriod::create($from, $to->clone()->subDay());


        // Calendar overrides for the window
        $cal = CalendarDay::where('listing_id', $listing->id)
        ->whereBetween('date', [$from->toDateString(), $to->clone()->subDay()->toDateString()])
        ->get()
        ->keyBy(fn ($r) => $r->date);


        // Count of occupied units per date (held or reserved)
        $nightCounts = BookingNight::select('date', DB::raw('COUNT(*) as c'))
        ->where('listing_id', $listing->id)
        ->whereIn('status', ['held','reserved'])
        ->whereBetween('date', [$from->toDateString(), $to->clone()->subDay()->toDateString()])
        ->groupBy('date')
        ->pluck('c', 'date');


        // Block ranges
        $blocks = AvailabilityBlock::where('listing_id', $listing->id)
        ->where(function ($q) use ($from, $to) {
        $q->whereBetween('start_date', [$from->toDateString(), $to->toDateString()])
        ->orWhereBetween('end_date', [$from->toDateString(), $to->toDateString()])
        ->orWhere(function ($qq) use ($from, $to) {
        $qq->where('start_date', '<=', $from->toDateString())
        ->where('end_date', '>=', $to->toDateString());
        });
        })
        ->get();


        // Build blocked date map from blocks
        $blockedMap = [];
        foreach ($blocks as $b) {
        $p = CarbonPeriod::create(Carbon::parse($b->start_date), Carbon::parse($b->end_date)->subDay());
        foreach ($p as $d) { $blockedMap[$d->toDateString()] = $b->reason; }
        }


        $out = [];
        foreach ($dates as $d) {
        $ds = $d->toDateString();
        $row = $cal->get($ds);
        $price = $row?->price_cents ?? $listing->default_price_cents;
        $minN = $row?->min_nights ?? $listing->default_min_nights;


        $blocked_reason = null;
        if (($row?->is_blocked ?? false) === 1) {
        $blocked_reason = $row->blocked_reason ?: 'calendar_block';
        }
        if (isset($blockedMap[$ds])) {
        $blocked_reason = $blocked_reason ?: $blockedMap[$ds];
        }


        $occupied = (int) ($nightCounts[$ds] ?? 0);
        $inventory = (int) ($row?->inventory_override ?? $listing->units_total);
        $is_available = !$blocked_reason && ($occupied < $inventory);


        $out[] = [
        'date' => $ds,
        'is_available' => $is_available,
        'price' => $price,
        'min_nights' => $minN,
        'blocked_reason'=> $blocked_reason,
        ];
        }


        return response()->json($out);
    }


    // public function index(Request $request, Listing $listing)
    // {
   
    //     $data = $request->validate([
    //         'from'   => ['required','date'],
    //         'to'     => ['required','date','after:from'],
    //         'guests' => ['nullable','integer','min:1'],
    //     ]);

    // $from = Carbon::parse($data['from'])->startOfDay();
    // $to   = Carbon::parse($data['to'])->startOfDay();
    // $dates = CarbonPeriod::create($from, $to);

    // $bookings = Booking::where('listing_id', $listing->id)
    //     ->where('booking_status', 'approved')
    //     ->where(function ($q) use ($from, $to) {
    //         $q->whereBetween('from_date', [$from, $to])
    //           ->orWhereBetween('to_date', [$from, $to]);
    //     })->get();

    // $calendar = [];

    // foreach ($dates as $date) {
    //     $entry = [
    //         'date' => $date->toDateString(),
    //         'is_available' => true,
    //         'price' => $listing->weekdayprice, 
    //     ];

    //     foreach ($bookings as $booking) {
    //         if ($date->between(Carbon::parse($booking->from_date), Carbon::parse($booking->to_date), true)) {
    //             $entry['is_available'] = false;
    //             break;
    //         }
    //     }

    //     $calendar[] = $entry;
    // }

    // return response()->json($calendar);

    
    // }



}
