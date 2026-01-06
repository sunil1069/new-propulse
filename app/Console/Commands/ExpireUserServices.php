<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserService;
use Carbon\Carbon;

class ExpireUserServices extends Command
{
    
	protected $signature = 'services:user-expire-service';

    protected $description = 'Expire user services where end_date is past and status is active';

    public function handle()
    {
        $expiredCount = UserService::where('status', 'active')
            ->where('end_date', '<', Carbon::now())
            ->update(['status' => 'expired']);

        $this->info("{$expiredCount} user service(s) expired.");
    }
	
}
