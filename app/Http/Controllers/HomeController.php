<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Lead;
use App\Models\Transaction;
use App\Models\Booking\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('mongo.permission:dashboard')->only('index');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->type === 'admin') {
            abort(403, 'Admins must use admin dashboard');
        }

        $now = Carbon::now();
        $lastMonth = $now->copy()->subMonth();

        $data = [
            'propertyCount' => 0,
            'propertyPercentageChange' => 0,
            'totalListings' => 0,
            'activeListings' => 0,
            'pendingListings' => 0,
            'totalLeads' => 0,
            'totalRevenue' => 0,
            'totalBookings' => 0,
            'revenueThisMonth' => 0,
            'bookingsThisMonth' => 0,
            'revenueChangePercent' => 0,
            'bookingChangePercent' => 0,
            'revenueChangeAmount' => 0,
            'bookingChangeAmount' => 0,
            'monthlyRevenue' => collect(),
            'monthlyBookings' => collect(),
            'revenueSparkline' => collect(),
            'currencySymbol' => '¥',
            'user_type' => $user->type,

        ];

        $bookingQuery = Booking::query();
        $transactionQuery = Transaction::where('status', 'succeeded')
            ->where('direction', 'inflow');

        /*
         HOST 
         */
        $userId = $user->id;

        $propertyQuery = Property::where('user_id', $userId);

        $data['propertyCount'] = $propertyQuery->count();
        $data['totalListings'] = $propertyQuery->count();
        $data['activeListings'] = (clone $propertyQuery)->where('publish', 1)->count();
        $data['pendingListings'] = (clone $propertyQuery)->where('publish', 0)->count();

        $data['totalLeads'] = Lead::whereHas('property', fn ($q) =>
            $q->where('user_id', $userId)
        )->count();

        $bookingQuery->whereHas('property', fn ($q) =>
            $q->where('user_id', $userId)
        );

        $transactionQuery->whereHas('booking.property', fn ($q) =>
            $q->where('user_id', $userId)
        );

        /*
         * BOOKINGS
         */
        $data['totalBookings'] = (clone $bookingQuery)->count();

        $data['bookingsThisMonth'] = (clone $bookingQuery)
        ->whereYear('created_at', $now->year)
        ->whereMonth('created_at', $now->month)
        ->count();


        $bookingsLastMonth = (clone $bookingQuery)
            ->whereYear('created_at', $lastMonth->year)
            ->whereMonth('created_at', $lastMonth->month)
            ->count();


        $data['bookingChangeAmount'] =
            $data['bookingsThisMonth'] - $bookingsLastMonth;

        $data['bookingChangePercent'] =
            $this->percentageChange($data['bookingsThisMonth'], $bookingsLastMonth);

        $data['monthlyBookings'] = collect(range(1, 12))->map(fn ($m) =>
            (clone $bookingQuery)
                ->whereYear('created_at', $now->year)
                ->whereMonth('created_at', $m)
                ->count()
        );


        /*
         * REVENUE
         */
        $data['totalRevenue'] =
            round(
                (clone $transactionQuery)
                    ->whereYear('created_at', $now->year)
                    ->sum('amount_cents') / 100,
                2
            );


        $data['revenueThisMonth'] =
            round((clone $transactionQuery)
                ->whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->sum('amount_cents') / 100, 2);


        $revenueLastMonth =
            round((clone $transactionQuery)
                ->whereYear('created_at', $lastMonth->year)
                ->whereMonth('created_at', $lastMonth->month)
                ->sum('amount_cents') / 100, 2);


        $data['revenueChangeAmount'] =
            $data['revenueThisMonth'] - $revenueLastMonth;

        $data['revenueChangePercent'] =
            $this->percentageChange($data['revenueThisMonth'], $revenueLastMonth);

        $data['monthlyRevenue'] = collect(range(1, 12))->map(fn ($m) =>
            round(
                (clone $transactionQuery)
                    ->whereYear('created_at', $now->year)
                    ->whereMonth('created_at', $m)
                    ->sum('amount_cents') / 100,
                2
            )
        );


        $data['revenueSparkline'] =
            $data['monthlyRevenue']->slice(-4)->values();

       $transactions = (clone $transactionQuery)
	    ->with(['booking.property.user'])
	    ->latest()
	    ->paginate(5);

	   // dd($transactions);

	    $data['transactions'] = $transactions;

        

        return view('index', $data);
    }

    private function percentageChange($current, $previous)
    {
        return $previous > 0
            ? round((($current - $previous) / $previous) * 100, 2)
            : ($current > 0 ? 100 : 0);
    }

    public function transactionsHome(Request $request)
    {
        $user = Auth::user();
        $range = $request->get('range', 'all'); // default ALL

        $transactionQuery = Transaction::where('status', 'succeeded')
            ->where('direction', 'inflow')
            ->whereHas('booking.property', fn ($q) =>
                $q->where('user_id', $user->id)
            );

        // Date filtering
        if ($range === 'last_month') {
            $transactionQuery->whereBetween('created_at', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth()
            ]);
        }
        // if range === 'all' → NO DATE FILTER (intentional)

        $transactions = $transactionQuery
            ->with(['booking.property.user'])
            ->latest()
            ->paginate(5)
            ->appends(['range' => $range]); // keeps pagination working

        return view('partials.transactions', [
            'transactions' => $transactions,
            'currencySymbol' => '¥',
        ])->render();
    }

}
