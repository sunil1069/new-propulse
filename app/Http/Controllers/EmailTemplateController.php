<?php

namespace App\Http\Controllers;

use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::latest()->paginate(10);
		//echo"<pre>";print_r($templates);die;
        return view('email-templates.index', compact('templates'));
    }

    public function create()
    {
        return view('email-templates.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'template_name' => 'required|max:191',
            'email_slug' => 'required|max:191|unique:email_templates,email_slug',
            'subject' => 'required|max:191',
            'body' => 'required',
            'variables' => 'required',
        ]);

       $templates= EmailTemplate::create($request->all());
		
        return redirect()->route('email-templates.index')->with('success', 'Email Template created successfully!');
    }

    public function edit(EmailTemplate $emailTemplate)
    {
		
        return view('email-templates.edit', compact('emailTemplate'));
    }

    public function update(Request $request, EmailTemplate $emailTemplate)
    {
		
        $request->validate([
            'template_name' => 'required|max:191',
            'email_slug' => 'required|max:191|unique:email_templates,email_slug,' . $emailTemplate->id,
            'subject' => 'required|max:191',
            'body' => 'required',
            'variables' => 'required',
        ]);

        $emailTemplate->update($request->all());
		return redirect()->route('email-templates.index')->with('success', 'Email Template updated successfully!');
		
        
    }

    public function destroy(EmailTemplate $emailTemplate)
    {
        $emailTemplate->delete();
		return response()->json(['status' =>'success','message' => 'Email Template deleted successfully.']);
       
    }
}
