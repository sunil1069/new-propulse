@extends('layouts.vertical', ['title' => 'Listing Grid', 'subTitle' => 'Property List'])

@section('css')
    @vite(['node_modules/nouislider/dist/nouislider.min.css', 'node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
@if(count($properties))
    <div class="row">
        <div class="col-xl-3 col-lg-12">
            <div class="card">
                <div class="card-header border-bottom d-block">
                    <div class="profileSettingTitle br-b-0 pb-0">
                        <h5 class="mb-0 fs-17">Properties</h5>
                        <p class="mb-0">Show {{$propertyCount}} Properties</p>
                    </div>
                </div>
                <form id="filter-form"> 
                <div class="card-body border-light">
                    
					@csrf				
                        <div class="form-group">
                            <label for="choices-single-groups" class="form-label">Properties Location</label>
                            <div class="custom-select">
                                <select class="form-control" id="choices-single-groups" data-choices 
                                     name="location">
                                   <option value="">Select City</option>
                                    @foreach($districts as $districts1)
        								@if (!empty($districts1))
        									<optgroup label="{{ $districts1[0]['country']['name'] }}">
        										@foreach ($districts1 as $district)
        											<option value="{{ $district['id'] }}">{{ $district['name'] }}</option>
        										@endforeach
        									</optgroup>
        								@endif
        							@endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="typeplace" class="form-label">Type Of Place</label>
                            <input type="text" id="title" name="title" class="form-control">
                        </div>
                  
                        <div class="form-group">
                        <label>Custom Price Range :</label>
                        <div id="product-price-range" [data-slider-size="md" ] class=""></div>
                        <div class="formCost d-flex gap-2 align-items-center mt-3">
                            <input class="form-control form-control-sm text-center" type="text" name="min_price" id="minCost"
                                value="0">
                            <span class="fw-semibold text-muted">to</span>
                            <input class="form-control form-control-sm text-center" type="text" name="max_price" id="maxCost"
                                value="120000">
                        </div>
                    </div>
                    <h5 class="text-dark fw-medium mt-4 mb-2 fs-18">Accessibility Features :</h5>
                    <hr class="resrvBr" />

                    <div class="form-group">
                        <label class="mb-3 mt-3">Properties Type :</label>
                        <div class="customCheckbox-inline">
                            <div class="customCheckbox">
                                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck" checked>
                                    <label class="form-check-label" for="defaultCheck">All Properties</label>
                            </div>
    						@foreach($propertyTypes as $val)
                            <div class="customCheckbox">
                                    <input class="form-check-input" type="checkbox" value="{{$val->id}}" name="property_type[]" id="defaultCheck{{$val->id}}">
                                    <label class="form-check-label" for="defaultCheck{{$val->id}}">{{$val->name}}</label>
                            </div>
    						@endforeach
                           
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="my-3">Bedrooms :</label>
                        <div class="checkboxBtnInlineWrap" role="group" aria-label="Basic checkbox toggle button group">
                            <input type="checkbox" class="btn-check" id="btncheck1" name="bedrooms[]" value="1">
                            <label class="btn btn-outline-primary" for="btncheck1">1 BHK</label>

                            <input type="checkbox" class="btn-check" id="btncheck2" name="bedrooms[]" value="2">
                            <label class="btn btn-outline-primary" for="btncheck2">2 BHK</label>

                            <input type="checkbox" class="btn-check" id="btncheck3" name="bedrooms[]" value="3">
                            <label class="btn btn-outline-primary" for="btncheck3">3 BHK</label>

                            <input type="checkbox" class="btn-check" id="btncheck4" name="bedrooms[]" value="4">
                            <label class="btn btn-outline-primary" for="btncheck4">4 & 5 BHK</label>

                        </div>
                    </div>
                    <div class="form-group">
                        <label class="mb-3 mt-3">Accessibility Features :</label>
                        <div class="customCheckbox-inline">
    						@foreach($amenities as $amenity)
                            <div class="customCheckbox">
                                    <input class="form-check-input" type="checkbox" value="{{$amenity->id}}" name="amenities[]" id="defaultCheck{{$amenity->id}}">
                                    <label class="form-check-label ms-1" for="defaultCheck{{$amenity->id}}">
    								{{$amenity->name}}
                                    </label>
                            </div>
    						@endforeach
                           
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary w-100">Apply</button>
                </div>
            </form>
            </div>
        </div>

        <div class="col-xl-9 col-lg-12" id="property-list">

			 @include('property.partials.grid', ['properties' => $properties])
        </div>
    </div>
	@else
		<div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <div class="text-center py-5">
    
						<h4 class="mt-4 text-muted">No properties found</h4>
						<p class="text-secondary">You haven't added any properties yet. Start by creating your first property listing.</p>
						<a href="{{ route('properties.create') }}" class="btn btn-primary mt-3">
							<i class="ri-add-line me-1"></i> Add Property
						</a>
					</div>
				</div>
		</div>
		</div>
	</div>
	@endif
@endsection

@section('script-bottom')
    @vite(['resources/js/pages/property-grid.js'])
@endsection
@section('after-scripts')
<script>
$(document).ready(function () {
    $('#filter-form').on('submit', function (e) {
        e.preventDefault();
        fetchFilteredProperties();
    });

    function fetchFilteredProperties() {
        $.ajax({
            url: "{{ route('properties.filter') }}",
            method: "POST",
            data: $('#filter-form').serialize(),
            success: function (response) {
                $('#property-list').html(response.html);
            }
        });
    }$('#minCost').val(1000);
    $('#maxCost').val(120000);
});

</script>
@endsection