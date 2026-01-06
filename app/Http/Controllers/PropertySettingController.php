<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Amenity;
use App\Models\AdditionalFeature;
use App\Models\AvailabilityStatus;
use App\Models\Country;
use App\Models\PropertyType;
use App\Models\Zoning;
use App\Models\Utility;
use App\Models\District;
use App\Models\OwnershipType;
use App\Services\ImageService;
class PropertySettingController extends Controller
{
    protected $models = [
        'additional_features' => AdditionalFeature::class,
        'amenities' => Amenity::class,
        'availability_statuses' => AvailabilityStatus::class,
        'countries' => Country::class,
        'property_types' => PropertyType::class,
        'utilities' => Utility::class,
        'districts' => District::class,
        'ownership_types' => OwnershipType::class,
      
    ];

    public function index(Request $request, $section = null)
   {
        $section = strtolower($section);
        $data = [];

        if ($section && isset($this->models[$section])) {
            $model = $this->models[$section];
            $query = $model::query();

            // Search
            //if ($request->filled('search')) {
               // $query->where('name', 'like', '%' . $request->search . '%');
           // }
			
            // Pagination
            $data['items'] = $query->paginate(10)->withQueryString();
            $data['section'] = $section;
            $data['modelName'] = class_basename($model);

            // AJAX Response
            if ($request->ajax()) {
                return response()->view('master-data.index', $data)->header('Vary', 'X-Requested-With');
            }
        } else {
            foreach ($this->models as $key => $model) {
                $data[$key] = $model::all();
            }
        }
		$countries = Country::get();
		$propertyTypes = PropertyType::get();
		$data['countries'] = $countries;
		$data['propertyTypes'] = $propertyTypes;
		//echo"<pre>";print_r($data['items']->toarray());die;
        return view('property-settings.index', $data);
    }



    public function store(Request $request, $section)
    {
        if (!isset($this->models[$section])) {
            abort(404);
        }
		$request->validate([
            'name' => 'required|string|max:255',
        ]);
		$model = $this->models[$section];
		if ($request->hasFile('image')) {
			$request->validate([
				'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
			]);
			
			$imageService = new ImageService;
			$imagePath = $imageService->uploadImage($request->file('image'), $section);
			$imageName = $imagePath;
		}
        
		if($section == 'districts'){
			$model::create(['name' => $request->name,'country_id'=>$request->country_id,'image'=>$imageName]);
		}elseif($section == 'property_types'){
			$model::create(['name' => $request->name]);
		}elseif(($section == 'amenities')||($section == 'utilities')||($section == 'additional_features')){
            //,'icon'=>$imageName
			$model::create(['name' => $request->name]);
		}else{
			$model::create(['name' => $request->name]);
		}
		$modalname = class_basename($model);
        return back()->with('success', "$modalname added successfully!");
    }

   

    public function update(Request $request, $section, $id)
	{
        if (!isset($this->models[$section])) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $model = $this->models[$section];
		if ($request->hasFile('image')) {
			$request->validate([
				'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
			]);
			$modalname = $model::where('id', $id)->first();
			$imageService = new ImageService;
			if ($modalname->image) {
				$imageService->deleteImage($modalname->image);
			}
			$imagePath = $imageService->uploadImage($request->file('image'), $section);
			$imageName = $imagePath;
		}
		
		if($section == 'districts'){
			$model::where('id', $id)->update(['name' => $request->name,'country_id'=>$request->country_id,'image'=>$imageName]);
		}elseif($section == 'property_types'){
			$model::where('id', $id)->update(['name' => $request->name,'image'=>$imageName]);
		}elseif(($section == 'amenities')||($section == 'utilities')||($section == 'additional_features')){
			$model::where('id', $id)->update(['name' => $request->name]);
            //,'icon'=>$imageName
		}else{
			$model::where('id', $id)->update(['name' => $request->name]);
		}
		$modalname = class_basename($model);
        return back()->with('success',"$modalname updated successfully!");
    } 
	public function destroy($section, $id)
    {
        if (!isset($this->models[$section])) {
            abort(404);
        }

        $model = $this->models[$section];
        $model::destroy($id);
		$modalname = class_basename($model);
		return response()->json(['status' =>'success','message' => "$modalname deleted successfully!"]);
     
    }

}
