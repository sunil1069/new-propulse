<?php

namespace App\Http\Controllers\LandingPage;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\ScheduleTour;
use App\Helpers\LoanHelper;
use Illuminate\Http\Request;

class PublicLeadController extends Controller
{
    

    public function store(Request $request)
    {
		
        $validated = $request->validate([
            'property_id'   => 'nullable|exists:properties,id',
            'name'          => 'required|string|max:255',
            'phone_number'  => 'nullable|regex:/^\d+$/|digits_between:1,12',
            'email'         => 'required|email|max:255',
            'message'       => 'nullable|string',
            'contact_preference'  => 'nullable|string|max:50',
            'type'  => 'required|string|max:50',
        ]);
		$scheduledDate = '';
		if($request->has('year')&&($request->has('scheduled_date'))){
			$monthYear = $request->input('year');        
			$day = $request->input('scheduled_date'); 
			$dateString = $day . ' ' . $monthYear;       
			$scheduledDate = date('Y-m-d', strtotime($dateString));
        }elseif($request->has('scheduled_date2')){
			$scheduledDate = date('Y-m-d', strtotime($request->scheduled_date2));
		} 
		Lead::create([
			'property_id'=>$request->property_id,
			'name'=>$request->name,
			'phone_number'=>@$request->phone_number,
			'email'=>$request->email,
			'message'=>$request->message,
			'contact_preference'=>$request->contact_preference,
			'type'=>$request->type,
			'scheduled_time'=>@$request->scheduled_time,
			'scheduled_date'=>$scheduledDate??null,
			'status'=>'new',
			'mobile_code'=>@$request->mobile_code,
		
		]);
		return response()->json(['status' =>'success', 'message' =>'Lead submitted successfully.']);
       
    }
	public function emiCalculator(Request $request){
		  $request->validate([
				'amount' => 'required|numeric|min:1',
				'loan_tenure' => 'required|numeric|min:1',
				'annual_rate' => 'required|numeric|min:0',
				'down_payment' => 'nullable|numeric|min:0|max:' . $request->amount,
			]);
			$principal = $request->amount - ($request->down_payment ?? 0);
			$annualRate = $request->annual_rate;      
			$loanTenure = $request->loan_tenure;    

			$schedule = LoanHelper::generateMonthlyLoanSchedule($principal, $annualRate, $loanTenure);
		return response()->json(['status'=>'success',
			'html' => view('landing-pages.partials.emi-table-section', compact('schedule'))->render()
		]);
			
	}

    
}

