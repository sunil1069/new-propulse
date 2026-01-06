@extends('layouts.vertical', ['title' => 'Developers List', 'subTitle' => 'Developers'])

@section('content')
<div id="responseMessage"></div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-0">
                    <div class="row justify-content-between">
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                     <form action="{{ route('developers.index') }}" class="app-search d-none d-md-block me-auto" id="developerSearchForm">
                                        <div class="position-relative">
                                            <input type="text" name="search" id="developer_search"class="form-control" 
											placeholder="Search Developer"
                                                autocomplete="off" value="{{request()->get('search')}}">
                                            <iconify-icon icon="solar:magnifer-broken"
                                                class="search-widget-icon" id="searchIcon"></iconify-icon>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-lg-4">
                                    <h5 class="text-dark fw-medium mb-0">{{ $developerCount }} <span class="text-muted"> Developers</span></h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-md-end mt-3 mt-md-0">
                                <!--<button type="button" class="btn btn-outline-primary me-1"><i
                                        class="ri-settings-2-line me-1"></i>More Setting</button>
                                <button type="button" class="btn btn-outline-primary me-1"><i
                                        class="ri-filter-line me-1"></i> Filters</button>-->
                                <a href="{{ route('developers.create') }}" class="btn btn-success me-1">
                                    <i class="ri-add-line"></i> New Developer
                                </a>
                            </div>
                        </div><!-- end col-->
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Developers List</h4>
                    </div>
                    @if(auth()->user()->type === 'admin')
					<a href="{{route('export-developers')}}" class="btn btn-outline-primary">Export</a>
                    <!--<div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            This Month
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            
                            <a href="#!" class="dropdown-item">Download</a>
                            
                            <a href="#!" class="dropdown-item">Export</a>
                            
                            <a href="#!" class="dropdown-item">Import</a>
                        </div>
                    </div>-->
					@endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th style="width: 20px;">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck1">
                                            <label class="form-check-label" for="customCheck1"></label>
                                        </div>
                                    </th>
                                    <th>Developer Photo & Company Name</th>
                                   
                                    
                                    <th>Contact Person</th>
                                    <th>Phone Number</th>
                                    <th>Email</th>
                                   <!--  <th>Registration Number</th>
								   <th>National ID</th>
									<th>Office Location</th>
                                    <th>Website</th>
                                    <th>Properties To List</th>
                                    <th>Ongoing Projects</th>-->
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
								@if(count($developers)>0)
                                @foreach($developers as $developer)
								<tr>
									<td>
										<div class="form-check">
											<input type="checkbox" class="form-check-input" id="customCheck{{ $developer->id }}">
											<label class="form-check-label" for="customCheck{{ $developer->id }}"></label>
										</div>
									</td>
									<td>
									<div class="d-flex align-items-center gap-2">
											<div>
												<img src="{{ @$developer->image_url }}" alt="" class="avatar-sm rounded-circle">
											</div>
											<div>
												<a href="#!" class="text-dark fw-medium fs-15">{{ $developer->agency_company }}</a>
											</div>
										</div>
									</td>
									
									
									<td>{{ $developer->contact_person }}</td>
									<td>{{ $developer->phone_number }}</td>
									<td>{{ $developer->email }}</td>
									@php /* @endphp
									<!--<td>{{ $developer->company_reg_no }}</td>
									<td>{{ $developer->national_id }}</td>
									<td>{{ $developer->office_address }}</td>
									<td>{{ $developer->website }}</td>
									<td>{{ $developer->properties_to_list }}</td>
									<td>{{ $developer->ongoing_projects }}</td>
									-->
									@php */@endphp
									
															
									<td>
										<div class="d-flex gap-2">
										<a href="#!" class="btn btn-light btn-sm setPassword" data-id="{{$developer->id}}" title="Set Password">
										<i class="iconoir-historic-shield-alt fs-18"></i></a>
											<a href="#" class="btn btn-light btn-sm">
												<i class="iconoir-eye fs-18"></i>
											</a>
											<a href="{{ route('developers.edit', $developer->id) }}" class="btn btn-soft-primary btn-sm">
												<i class="iconoir-edit-pencil fs-18"></i>
											</a>
											<a href="#" data-url="{{ route('developers.destroy', $developer->id) }}" class="btn btn-soft-danger btn-sm delete" >
												<i class="iconoir-trash fs-18"></i>
											</a>
										</div>
									</td>
								</tr>
								@endforeach
								@else
								<tr><td colspan="11" style="text-align: center">Record Not Found</td></tr>
								@endif
                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
               <div class="card-footer">
                <nav aria-label="Page navigation example">
                    <div class="d-flex justify-content-end">
                        {{ $developers->links('pagination::bootstrap-5') }}
                    </div>
                </nav>
            </div>
            </div>
        </div>

    </div>


<div class="modal fade" id="setPasswordModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form id="setPasswordForm" method="POST" action="{{route('developer-set-password')}}">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
				
					<h5 class="modal-title" id="statusModalLabel">Set Password</h5>
					<button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="developer_id" id="developer_id">
					<div class="mb-3">
						<label for="label" class="form-label">Password</label>
						<input class="form-control" type="password" name="password" id="password" value="" />
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="key" class="form-label">Confirm Password</label>
						<input class="form-control" type="password" name="password_confirmation" id="password_confirmation" value="" />
						<div class="invalid-feedback"></div>
					</div>
					
				</div>
			
				<div class="modal-footer">
					<button type="submit" class="btn btn-outline-primary">Save</button>
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
					
				</div>
			</div>
		</form>
	</div>
</div>
@endsection
@section('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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
                    _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token here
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
	$('.setPassword').click(function () { 
		$('#setPasswordForm')[0].reset();
		var id = $(this).data('id');
		$('#developer_id').val(id);	
		$('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
		var myModal = new bootstrap.Modal(document.getElementById('setPasswordModal'));
		myModal.show();
	
	});
	 $('#setPasswordForm').on('submit', function (e) {
        e.preventDefault(); 
        let formData = $('#setPasswordForm').serialize();
		
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function (response) {
                if(response.status == 'success'){
					$('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
					location.reload();
				}
            },
            error: function (data) {
				if (data.status === 422) {			
					var errors = [];
					errors = data.responseJSON.errors
					$.each(errors, function(key, value) {				   
						$('#' + key).parent().addClass('has-danger');
						$('#' + key).addClass('is-invalid');
						$('#' + key).parent('.has-danger').find('.invalid-feedback').html(value);
						$('#' + key).next().children().children().css({
							"border": "1px solid #f86c6b"
						});
					})
				}
			}
        });
    });
	
	const searchInput = document.getElementById('developer_search');
    const searchForm = document.getElementById('developerSearchForm');
    const searchIcon = document.getElementById('searchIcon');

    // Submit on keyup with delay (debounce)
    /*let timeout = null;
    searchInput.addEventListener('keyup', function () {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
			if (searchInput.value.trim() !== '') {
            searchForm.submit();
			}
        }, 500); // Adjust delay as needed
    });
	*/
    // Submit on change
    searchInput.addEventListener('change', function () {
        if (searchInput.value.trim() !== '') {
            searchForm.submit();
			}
    });
	
    // Submit on icon click
    searchIcon.addEventListener('click', function () {
        if (searchInput.value.trim() !== '') {
            searchForm.submit();
			}
    });
	</script>
@endsection