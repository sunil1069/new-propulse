@extends('admin.layout.vertical', ['title' => 'Role List', 'subTitle' => 'Roles'])

@section('content')
 
<div id="responseMessage"></div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Role List</h4>
                    </div>
                    <div class="text-md-end">
                        <a href="{{ route('admin.roles.create') }}" class="btn btn-success">
                            <i class="ri-add-line"></i> New Role
                        </a>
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
                                   
                                    <th>Role Name</th>
                                    <th>Guard</th>
                                    <th style="max-width: 400px">Permissions</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
								@if(count($roles)>0)
                                @foreach($roles as $role)
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="check{{ $role->id }}">
                                                <label class="form-check-label" for="check{{ $role->id }}"></label>
                                            </div>
                                        </td>
                                       
                                        <td>{{ $role->name }}</td>
                                        <td>{{ $role->guard_name }}</td>
                                        <td><div style="max-width: 400px; white-space: normal; word-wrap: break-word;">
											@if(count($role->permissions)>0)	
												@foreach($role->permissions as $permission)
													<span class="badge bg-info text-dark mb-1 me-1">{{ $permission->name}}</span>
												@endforeach
											@endif
											</div>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-soft-primary btn-sm">
                                                    <i class="iconoir-edit-pencil fs-18"></i>
                                                </a>
												<a href="#" data-url="{{ route('admin.roles.destroy', $role->id) }}" class="btn btn-soft-danger btn-sm delete" >
													<i class="iconoir-trash fs-18"></i>
												</a>
                                                
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
								@else
								<tr><td colspan="5">Record Not Found</td></tr>
								@endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        {{ $roles->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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
	</script>
@endsection