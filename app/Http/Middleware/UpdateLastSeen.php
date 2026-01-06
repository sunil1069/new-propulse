<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;

class UpdateLastSeen
{
     public function handle(Request $request, Closure $next)
    {
        if (auth('web')->check()) {
            User::where('id', auth('web')->id())
                ->update(['last_seen' => now()]);
        }

        if (auth('customer')->check()) {
            Customer::where('id', auth('customer')->id())
                ->update(['last_seen' => now()]);
        }

        return $next($request);
    }
}




?>