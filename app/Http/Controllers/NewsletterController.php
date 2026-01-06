<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Newsletter;
class NewsletterController extends Controller
{
    
	public function index(Request $request)
	{
		$search = $request->input('search');

		$newsletters = Newsletter::when($search, function ($query, $search) {
			return $query->where('email', 'like', "%{$search}%");
		})
		->latest()
		->paginate(10);

		return view('newsletters.index', compact('newsletters', 'search'));
	}
	public function store(Request $request)
	{
		$request->validate([
			'email' => 'required|email|unique:newsletters,email',
		]);

		Newsletter::create([
			'email' => $request->email,
		]);

		return back()->with('success', 'Thank you for subscribing!');
	}
	public function destroy($id)
    {
        $newsletter = Newsletter::where('id',$id)->first();
		$newsletter->delete();

		return response()->json([
			'status'  => 'success',
			'message' => 'Newsletter deleted successfully!'
		]);
      
    }
}
