<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Property;
use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin'); 
    }

    public function index()
    {

        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            abort(401);
        }

        $now = Carbon::now();
        $lastMonth = $now->copy()->subMonth();

        // Admin stats
        $agentsCount = User::where('type', 'agent')->count();
        $customerCount = Customer::count();
        $propertyCount = Property::count();

        // Current month vs last month stats
        $currentMonthAgentCount = User::where('type', 'agent')
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        $lastMonthAgentCount = User::where('type', 'agent')
            ->whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();

        $agentPercentageChange = $lastMonthAgentCount > 0
            ? round((($currentMonthAgentCount - $lastMonthAgentCount) / $lastMonthAgentCount) * 100, 2)
            : 0;

        $currentMonthCustomerCount = Customer::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        $lastMonthCustomerCount = Customer::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();

        $customerPercentageChange = $lastMonthCustomerCount > 0
            ? round((($currentMonthCustomerCount - $lastMonthCustomerCount) / $lastMonthCustomerCount) * 100, 2)
            : 0;

        // Property stats
        $currentMonthPropertyCount = Property::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        $lastMonthPropertyCount = Property::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();

        $propertyPercentageChange = $lastMonthPropertyCount > 0
            ? round((($currentMonthPropertyCount - $lastMonthPropertyCount) / $lastMonthPropertyCount) * 100, 2)
            : 0;

        $leadsCount = Lead::count();

        return view('admin.dashboard', compact(
            'agentsCount',
            'customerCount',
            'propertyCount',
            'agentPercentageChange',
            'customerPercentageChange',
            'propertyPercentageChange',
            'leadsCount'
        ))->with('user_type', 'admin');
    }
}
