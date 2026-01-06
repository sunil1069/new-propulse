<li class="realestate-show-sub-filters"> <span>Listing Types</span>
	<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">
			@php
                $selectedMainType = (array) ($main_type ?? []);
            @endphp
		<li>
			<input type="checkbox" name="main_type[]" id="properties" value="properties" {{ in_array('properties', $selectedMainType) ? 'checked' : '' }}>
			<label for="properties">Properties</label>
		</li>
		<li>
			<input type="checkbox" name="main_type[]" id="projects" value="projects" {{ in_array('projects', $selectedMainType) ? 'checked' : '' }}>
			<label for="projects">Projects</label>
		</li>
		
	</ul>
</li>
<li class="realestate-show-sub-filters"> <span>Ownership Types</span>
	<ul class="propPulse-search-filters-main-list realestate-search-filters-sub-list realestate-hide">
			@php
                $selectedownership_type = request()->get('ownership_type');
            @endphp
		@foreach($ownershipTypes as $ownership)	
		<li>
			<input type="radio" name="ownership_type" id="{{$ownership->id}}" value="{{$ownership->id}}" {{ $selectedownership_type === $ownership->id ? 'checked' : '' }}>
			<label for="{{$ownership->id}}">{{$ownership->name}}</label>
		</li>
		@endforeach
	</ul>
</li>
<li class="realestate-show-sub-filters"> <span>Amenities</span>
	<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">
		@foreach($amenities as $amenity)
			
			
			@php
                $selectedAmenities = (array) request()->get('amenities', []); // keeps state
            @endphp				
				<li>
					<input type="checkbox" name="amenities[]" id="{{$amenity->name}}" value="{{$amenity->id}}" {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
					<label for="{{$amenity->name}}">{{$amenity->name}} </label>
				</li>
			
		@endforeach
	</ul>
</li>
<li class="realestate-show-sub-filters"> <span>Utilities</span>
	<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">
		@foreach($utilities as $utility)
		
			
			@php
                $selectedUtilities = (array) request()->get('utilities', []); // keeps state
            @endphp				
				<li>
					<input type="checkbox" name="utilities[]" id="{{$utility->name}}" value="{{$utility->id}}"{{ in_array($utility->id, $selectedUtilities) ? 'checked' : '' }}>
					<label for="{{$utility->name}}">{{$utility->name}} </label>
				</li>
		
		@endforeach
	</ul>
</li>
<li class="realestate-show-sub-filters"> <span>Property Type</span>
	<ul class="propPulse-search-filters-main-list checkbox realestate-search-filters-sub-list realestate-hide">
		@foreach($propertyTypes as $type)
			
			@php
				
				// 1. Convert property_type name to ID if present
				$selectedTypes = (array) request()->get('property_types', []);

				$typeNameFromRequest = request()->get('property_type');
				if ($typeNameFromRequest && !$selectedTypes) {
					// Try to find the ID from the name
					$matchedType = $propertyTypes->firstWhere('name', $typeNameFromRequest);
					if ($matchedType) {
						$selectedTypes[] = $matchedType->id;
					}
				}

            @endphp	
				<li>
					<input type="checkbox" name="property_types[]" id="{{$type->name}}" value="{{$type->id}}" {{ in_array($type->id, $selectedTypes) ? 'checked' : '' }}>
					<label for="{{$type->name}}">{{$type->name}} </label>
				</li>
			
		@endforeach
	</ul>
</li>