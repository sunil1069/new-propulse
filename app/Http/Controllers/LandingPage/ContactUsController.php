<?php

namespace App\Http\Controllers\LandingPage;
use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
	public function index(Request $request)
    {
		$search = request('search');
		$contactUs = ContactUs::latest()
		->when($search, function ($query, $search) {
			$query->where(function ($q) use ($search) {
				$q->where('first_name', 'like', "%{$search}%")
				  ->orWhere('last_name', 'like', "%{$search}%")
				  ->orWhere('email_name', 'like', "%{$search}%");
			});
		})->paginate(10);
		return view('contact-us.index',compact('contactUs'));
	}
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|digits_between:10,15',
            'message'    => 'required|string',
        ]);

        ContactUs::create($validated);
		$name = $request->first_name.' '.$request->last_name;
		$email = $request->email;
		$replaceData = [
				'{name}' => $name,
				'{email}' => $email,
				'{message}' => $request->message,
				
			];
		$name2 = 'PropPulse Team';	
		$email2 = 'support@proppulse.com';	
		$email_slug = 'contact_us';
		$this->sendmail($email_slug, $replaceData, $email2, $name2);
		return redirect('contact-us')->with('success', 'Message sent successfully!');
    }
}
