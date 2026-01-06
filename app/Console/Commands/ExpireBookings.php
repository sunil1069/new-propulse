<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking\Booking;
use Carbon\Carbon;

class ExpireBookings extends Command
{
    protected $signature = 'bookings:expire';
    protected $description = 'Expire bookings that were awaiting payment and whose hold time has expired';

    public function handle()
    {
        $expired = Booking::where('status', 'AWAITING_PAYMENT')
            ->where('hold_expires_at', '<', Carbon::now())
            ->update([
                'status' => 'EXPIRED',
                'updated_at' => Carbon::now(),
            ]);
            
         \Log::info('ExpireBookings command ran', ['time' => now()]);   
        $this->info("Expired {$expired} bookings.");
        return Command::SUCCESS;
    }
}
