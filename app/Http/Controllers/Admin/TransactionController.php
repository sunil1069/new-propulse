<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonPeriod;
use App\Models\Property as Listing;
use App\Models\Booking\Booking;
use App\Models\Transaction as Tx;

class TransactionController extends Controller
{
    public function transaction()
    {
        $transactions = Tx::with(['booking.guest'])
            ->paginate(10);

        return view('admin.transaction.transactions', compact('transactions'));
    }



}