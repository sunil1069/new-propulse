<?php

namespace App\Job;

use App\Models\Booking\Booking;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ExpireBookings
{
    protected $signature = 'bookings:expire';
    protected $description = 'Expire bookings that were awaiting payment and whose hold time has expired';

    public static function handle()
    {
        $expired = Booking::where('status', 'AWAITING_PAYMENT')
            ->where('hold_expires_at', '<', Carbon::now())
            ->update([
                'status' => 'EXPIRED',
                'updated_at' => Carbon::now(),
            ]);
            
         
        Log::info('ExpireBookings job ran', [
            'time' => now(),
            'expired_count' => $expired,
        ]);

        session()->forget('booking_id');
        
       return $expired;
    }
}
