<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Http\Requests\SettingRequest;
class SettingController extends Controller
{
    
    public function index()
    {
		$settings = Setting::paginate(10);
		
        return view('settings.index',compact('settings'));
    }

    
    public function store(SettingRequest $request)
	{
		
		$validated = $request->validated();
		$setting = Setting::create($request->validated());
        return response()->json(['status' => 'success', 'message' => 'Setting add successfully!']);
	
    }

    public function update(Request $request, string $id)
    {
		
		$setting = Setting::find($id);
		$validated = $request->validate([
            'label' => 'required|string|max:255',
			'key'   => 'required|string|max:255|unique:settings,key,' . $id,
			'value' => 'required|string',
        ]);
		
        $setting->label = $validated['label'];
        $setting->key = $validated['key'];
        $setting->value = $validated['value'];
		$setting->save();
        return response()->json(['status' => 'success', 'message' => 'Setting update successfully!']);
    }

    public function destroy(string $id)
    {
        $Setting = Setting::where('id',$id)->delete();
			
        return response()->json(['status' =>'success', 'message' =>'Setting deleted successfully!']);
    }
	
}
