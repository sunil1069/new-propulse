@extends('layouts.vertical', ['title' => 'Permission List', 'subTitle' => 'Permissions'])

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
                                   <form action="{{ route('permissions.index') }}" class="app-search d-none d-md-block me-auto"
								   id="permissionsSearchForm">
                                        <div class="position-relative">
                                            <input type="text" name="search" id="permissions_search"class="form-control" 
											placeholder="Search Permissions"
                                                autocomplete="off" value="{{request()->get('search')}}">
                                            <iconify-icon icon="solar:magnifer-broken"
                                                class="search-widget-icon" id="searchIcon"></iconify-icon>
                                        </div>
                                    </form>
                                </div>
                               
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-md-end mt-3 mt-md-0">
                                
                                 <a href="{{ route('permissions.create') }}" class="btn btn-success">
                            <i class="ri-add-line"></i> New Permission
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
                        <h4 class="card-title">All Permission List</h4>
                    </div>
                    <div class="text-md-end">
                       
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th style="width: 20px;">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="selectAll">
                                            <label class="form-check-label" for="selectAll"></label>
                                        </div>
                                    </th>
                                    <th>Permission Name</th>
                                    <th>Label</th>
                                    <th>Group Name</th>
                                    <th>Guard</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
								@if(count($permissions)>0)
                                @foreach($permissions as $permission)
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="check{{ $permission->id }}">
                                                <label class="form-check-label" for="check{{ $permission->id }}"></label>
                                            </div>
                                        </td>
                                        <td>{{ $permission->name }}</td>
                                        <td>{{ $permission->label }}</td>
                                        <td>{{ $permission->group_name }}</td>
                                        <td>{{ $permission->guard_name }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-soft-primary btn-sm">
                                                    <i class="iconoir-edit-pencil fs-18"></i>
                                                </a>
                                                
												<a href="#" data-url="{{ route('permissions.destroy', $permission->id) }}" class="btn btn-soft-danger btn-sm delete" >
													<i class="iconoir-trash fs-18"></i>
												</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
								@else
								<tr><td colspan="5" style="text-align:center">Record Not Found</td></tr>
								@endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        {{ $permissions->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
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
	
	
	const searchInput = document.getElementById('permissions_search');
    const searchForm = document.getElementById('permissionsSearchForm');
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