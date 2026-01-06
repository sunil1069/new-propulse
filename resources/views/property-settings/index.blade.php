@extends('layouts.vertical', ['title' => 'Property Settings', 'subTitle' => 'Property '])

@section('content')
<div id="responseMessage"></div>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
		@php $sectionName = str_replace('_', ' ', $section); 
		$modelName = preg_replace('/(?<!^)([A-Z])/', ' $1', $modelName);
		@endphp 
		
        <h2 class="mb-0 text-capitalize">{{ $sectionName }} List</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add {{ @$modelName }}</button>
    </div>

    
	
    <div class="card shadow-sm">
        <div class="card-body">
            <div id="data-container">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
						@if($modelName == 'Sub Property Type')
                        <th>Property Type</th>
						@endif
                        <th>Name</th>
						@if($modelName == 'District')
                        <th>Country</th>
						@endif
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $key => $item)
                        <tr>
                            <td>{{ $items->firstItem() + $key }}</td>
							@if($modelName == 'Sub Property Type')
								<td>{{ @$item->propertyType->name }}</td>
							@endif	
                            <td>{{ $item->name }}</td>
							@if($modelName == 'District')
						@php  $country = \App\Models\Country::where('id',$item->country_id)->first();
					
						@endphp
							<td>{{ @$country->name }}</td>
							@endif
                            <td>
							<div class="d-flex gap-2">
								
								<a href="#" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}"><i class="iconoir-edit-pencil fs-18"></i></a>
								
								<a href="#" data-url="{{ route('property.data.delete', [$section, $item->id]) }}" class="btn btn-soft-danger btn-sm delete" >
									<i class="iconoir-trash fs-18"></i>
								</a>
							</div>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('property.data.update', [$section, $item->id]) }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit {{ @$modelName }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                            </div>
											@if($modelName == 'Sub Property Type')
											<div class="mb-3">
												 <label for="property_type_id" class="form-label">Property Type  </label>
												<select class="form-control" id="property_type_id"name="property_type_id" required >
												
													@foreach($propertyTypes as $type)
														<option value="{{$type->id}}" {{ $item->country_id === $type->id ? 'selected' : '' }}>{{$type->name}}</option>
													@endforeach
												</select>
											</div>
											
											@endif
											@if($modelName == 'District')
											<div class="mb-3">
												 <label for="country_id" class="form-label">Country </label>
												<select class="form-control" id="country_id"name="country_id" required >
												
													@foreach($countries as $country)
														<option value="{{$country->id}}" {{ $item->country_id === $country->id ? 'selected' : '' }}>{{$country->name}}</option>
													@endforeach
												</select>
											</div>
											<!--- <div class="mb-3">
												<label for="image" class="form-label">Upload Image </label>
												<input type="file" class="form-control" name="image" required >
											</div> --->
											@endif
											@if($modelName == 'Property Type')
										<!--- 	<div class="mb-3">
												<label for="image" class="form-label">Upload Image </label>
												<input type="file" class="form-control" name="image" required accept=".png.jpg">
											</div> --->
											@endif
											@if(($modelName == 'Amenity')||($modelName == 'Utility')||($modelName == 'Additional Feature'))
										<!---	<div class="mb-3">
												<label for="image" class="form-label">Upload Icon </label>
												<input type="file" class="form-control" name="image" required accept=".svg">
											</div> --->
											@endif												
											
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-outline-primary">Update</button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="3" class="text-center">No data found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
          </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('property.data.store', $section) }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add {{ @$modelName }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                    </div>
					@if($modelName == 'Sub Property Type')
						<div class="mb-3">
							 <label for="property_type_id" class="form-label">Property Type  </label>
							<select class="form-control" id="property_type_id"name="property_type_id" required >
							
								@foreach($propertyTypes as $type)
									<option value="{{$type->id}}" >{{$type->name}}</option>
								@endforeach
							</select>
						</div>
						
						@endif
					@if($modelName == 'District')
					<div class="mb-3">
                         <label for="country_id" class="form-label">Country</label>
						<select class="form-control" id="country_id"name="country_id" required>
						
							@foreach($countries as $country)
								<option value="{{$country->id}}" >{{$country->name}}</option>
							@endforeach
						</select>
                    </div>
				<!---	<div class="mb-3">
						<label for="image" class="form-label">Upload Image </label>
						<input type="file" class="form-control" name="image" required >
					</div> --->
					@endif
					@if($modelName == 'Property Type')
					<!--- <div class="mb-3">
						<label for="image" class="form-label">Upload Image </label>
						<input type="file" class="form-control" name="image" required >
					</div> --->
					@endif	
					@if(($modelName == 'Amenity')||($modelName == 'Utility')||($modelName == 'Additional Feature'))
					<!---<div class="mb-3">
						<label for="image" class="form-label">Upload Icon </label>
						<input type="file" class="form-control" name="image" required  accept=".ico,.svg,.png,.jpg,.jpeg">
					</div> --->
					@endif	
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
@section('after-scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
if (window.location.href.indexOf('?') > -1 && window.location.href.indexOf('=') === -1) {
        // Remove the '?' from the URL
        var currentUrl = window.location.href.split('?')[0];
        window.history.replaceState(null, null, currentUrl); // Update the URL without reloading the page
    }

	$('.delete').on('click', function(e) {
        e.preventDefault();
        let url = $(this).data('url');
	
		Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
					url: url,  
					type: 'DELETE', 
					data: {
                    _token: $('meta[name="csrf-token"]').attr('content') 
                },
					success: function(response) {
						if(response.status == 'success'){
						$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
						location.reload();
						}						
					},
					error: function(xhr) {
					   // alert('Error: ' + xhr.responseJSON.message);  // Show error message
					}
				});
            }
        });
    });
</script>
@endsection

