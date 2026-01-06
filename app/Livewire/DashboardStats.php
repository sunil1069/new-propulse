<?php

namespace App\Livewire;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Property;
use App\Models\User;
use App\Models\Customer;
use App\Models\Lead;

class DashboardStats extends Component
{
    public $agentsCount = 0;
    public $customerCount = 0;
    public $propertyCount = 0;
    public $propertyPercentageChange = 0;
    public $customerPercentageChange = 0;
    public $agentPercentageChange = 0;
    public $leadsCount = 0;
    public $userType;

    public function mount()
    {
        $user = Auth::user();
        $this->userType = $user->type;

        $now = Carbon::now();
        $lastMonth = $now->copy()->subMonth();

        if ($user->type === 'admin') {
            $this->agentsCount = User::where('type', 'agent')->count();
            $this->customerCount = Customer::count();
            $this->propertyCount = Property::count();

            $currentMonthAgentCount = User::where('type', 'agent')
                ->whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)->count();

            $lastMonthAgentCount = User::where('type', 'agent')
                ->whereMonth('created_at', $lastMonth->month)
                ->whereYear('created_at', $lastMonth->year)->count();

            $this->agentPercentageChange = $lastMonthAgentCount > 0
                ? round((($currentMonthAgentCount - $lastMonthAgentCount) / $lastMonthAgentCount) * 100, 2)
                : 0;

            $currentMonthCustomerCount = Customer::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)->count();

            $lastMonthCustomerCount = Customer::whereMonth('created_at', $lastMonth->month)
                ->whereYear('created_at', $lastMonth->year)->count();

            $this->customerPercentageChange = $lastMonthCustomerCount > 0
                ? round((($currentMonthCustomerCount - $lastMonthCustomerCount) / $lastMonthCustomerCount) * 100, 2)
                : 0;

        } elseif (in_array($user->type, ['agent', 'developer'])) {
            $this->agentsCount = User::where('parent_id', $user->id)->where('type', 'agent')->count();
            $this->propertyCount = Property::where('user_id', $user->id)->count();
			$this->leadsCount = Lead::whereHas('property', function ($q) use ($user) {
				$q->where('user_id', $user->id);
				})->count();

			
        }

        // Shared property stats
        $currentMonthCount = Property::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        $lastMonthCount = Property::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();

        $this->propertyPercentageChange = $lastMonthCount > 0
            ? round((($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 2)
            : 0;
    }

    public function render()
    {
        return view('livewire.dashboard-stats');
    }
}