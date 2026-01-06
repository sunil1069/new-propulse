<?php

namespace App\Http\Controllers\CustomerPanel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Property;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CustomerDashboardController extends Controller
{
    
    public function index()
    { 	
       
		$customer = auth('customer')->user();
		
		$totalListings = Property::where('user_id', $customer->id)->count();
		//$activeListings = Property::where('user_id', $customer->id)->where('review_status', 'approved')->count();
		//$pendingListings = Property::where('user_id', $customer->id)->where('review_status', 'pending')->count();
        $activeListings = Property::where('user_id', $customer->id)
        ->where('publish', 1)
        ->count();
        $pendingListings = Property::where('user_id', $customer->id)
        ->where('publish', 0)
        ->count();
        return view('customer-panel.dashboard.index',compact('activeListings','totalListings','pendingListings'));
    }
}
