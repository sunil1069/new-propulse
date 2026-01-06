<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use App\Services\ImageService;
use Carbon\Carbon;
use Auth;
use App\Exports\LeadsExport;
use Maatwebsite\Excel\Facades\Excel;
class LeadController extends Controller
{
    public function index(Request $request)
    {
		$user = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$user_type = $user->type ?? 'customer';
		$user_id = $user->id;
		$imageService = new ImageService;
		$search = request('search');

		$query = Lead::with('property.propertyGallery')
			->when($search, function ($query, $search) {
				$query->where(function ($q) use ($search) {
					$q->where('name', 'like', "%{$search}%")
					  ->orWhere('phone_number', 'like', "%{$search}%")
					  ->orWhere('email', 'like', "%{$search}%");
				});
			})
			->when($user->type !== 'admin', function ($query) use ($user_id) {
				$query->whereHas('property', function ($q) use ($user_id) {
					$q->where('user_id', $user_id);
				});
			});

		$leads = $query->latest()->paginate(10);

		
        return view('leads.index', compact('leads','imageService','user_type'));
    }

    public function create()
    {
        return view('leads.create');
    }

    

    public function show(Lead $lead)
    {
		
        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead)
    {
        return view('leads.edit', compact('lead'));
    }

    public function update(Request $request, $id)
    {
		
		
        $validated = $request->validate([
            'status'   => 'required|string',
            'comment'  => 'required|string|max:255',
        ]);
		$lead = Lead::where('id',$id)->first();

        $lead->update($validated);

		if (Auth::guard('customer')->check()) {
			return redirect()->route('customer.leads.index')->with('success', 'Lead updated successfully.');
			
		}else{
			return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
		}
	
        
    }

    public function destroy($id)
    {
        $lead = Lead::where('id',$id)->first();
		$lead->delete();

		return response()->json([
			'status'  => 'success',
			'message' => 'Lead deleted successfully!'
		]);
      
    }
	 public function acceptLeadTransferAgreement(Request $request)
	 {
		 
		$validated = $request->validate([
            'agent_accepted'   => 'required',
            'lead_id'   => 'required',
        ]); 
		$user = auth('customer')->check() ? auth('customer')->user() : auth()->user();
		$lead = Lead::where('id',$request->lead_id)->first();
		    $lead = Lead::find($request->lead_id);

			if ($lead) {
				$lead->user_id           = $user->id; // Set current agent
				$lead->agent_accepted    = 1;
				$lead->agent_ip          = $request->ip();
				$lead->accept_date_time  = date('Y-m-d H:i:s'); 

				$lead->save();

				return response()->json([
					'status'  => 'success',
					'message' => 'Lead transfer agreement accepted successfully.',
				]);
			}

			return response()->json([
				'status'  => false,
				'message' => 'Lead not found.',
			], 404);
	 }
	 public function exportLeads(Request $request){
		
		return Excel::download(new LeadsExport, 'leads.xlsx');
	}
}

