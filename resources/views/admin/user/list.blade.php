@extends('admin.layout.vertical', ['title' => __('messages.user_management.title')])

@section('content')
<div id="responseMessage"></div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
               <div class="card-header border-0">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">

                        <!-- LEFT: Search + Count -->
                        <div class="d-flex align-items-center gap-3 flex-wrap">

                            <!-- Search -->
                            <form action="{{ route('admin.user.index') }}"
                                class="app-search"
                                id="agentSearchForm">
                                <div class="position-relative">
                                    <input type="text"
                                        name="search"
                                        class="form-control"
                                        placeholder="{{ __('messages.user_management.search_placeholder') }}"
                                        value="{{ request('search') }}">
                                    <iconify-icon icon="solar:magnifer-broken"
                                        class="search-widget-icon"></iconify-icon>
                                </div>
                            </form>

                            <!-- Count -->
                            <h5 class="mb-0 text-dark fw-medium">
                                {{ $agentCount }}
                                <span class="text-muted">{{ __('messages.user_management.agent') }}</span>
                            </h5>
                        </div>

                        <!-- RIGHT: Button -->
                        <div class="text-end">
                            <a href="{{ route('admin.user.create') }}" class="btn btn-success">
                                <i class="ri-add-line"></i>
                                {{ __('messages.user_management.new_agent') }}
                            </a>
                        </div>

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
                        <h4 class="card-title">{{ __('messages.user_management.all_agent_list') }} </h4>
                    </div>
					@if(auth()->user()->type === 'admin')
					<a href="{{route('admin.export-agents')}}" class="btn btn-outline-primary">{{ __('messages.user_management.export') }} </a>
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
                                    <th><a href="{{ request()->fullUrlWithQuery(['sort_by' => 'title', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc']) }}">
								{{ __('messages.user_management.agent_photo_name') }}
										@if(request('sort_by') == 'name')
											{!! request('sort_order') == 'asc' ? '&#9650;' : '&#9660;' !!}
										@endif
									</a></th>
                                    <th>{{ __('messages.user_management.address') }}</th>
                                    <th>{{ __('messages.user_management.email') }}</th>
                                    <th>{{ __('messages.user_management.contact') }}</th>
                                    <th>{{ __('messages.user_management.experience') }}</th>
                                    <th>{{ __('messages.user_management.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
								@if(count($agents)>0)
                                @foreach($agents as $agent)
								<tr>
									<td>
										<div class="d-flex align-items-center gap-2">
											<div>
												

												<img src="{{ $agent->image_url }}" alt="" class="avatar-sm rounded-circle">
											</div>
											<div>
												<a href="#!" class="text-dark fw-medium fs-15">{{ $agent->full_name }}</a>
											</div>
										</div>
									</td>
									<td>{{ $agent->office_address ?? '—' }}</td>
									<td>{{ $agent->email }}</td>
									<td>{{ $agent->phone_number }}</td>
									<td>{{ $agent->years_of_experience ? $agent->years_of_experience .  __('messages.user_management.export') : '—' }}</td>
									<td>
										<div class="d-flex gap-2">
											<a href="#!" class="btn btn-light btn-sm setPassword" data-id="{{$agent->id}}" title="Set Password"><i class="iconoir-historic-shield-alt fs-18"></i></a>
											<a href="{{ route('admin.user.show', $agent->id) }}" class="btn btn-light btn-sm"><i class="iconoir-eye fs-18"></i></a>
											<a href="{{ route('admin.user.edit', $agent->id) }}" class="btn btn-soft-primary btn-sm"><i class="iconoir-edit-pencil fs-18"></i></a>
											
											<a href="#" data-url="{{ route('admin.user.destroy', $agent->id) }}" class="btn btn-soft-danger btn-sm delete" >
												<i class="iconoir-trash fs-18"></i>
											</a>
										</div>
									</td>
								</tr>
							@endforeach 
							@else
								<tr><td colspan="6" style="text-align:center">{{ __('messages.user_management.record_not_found') }}</td></tr>
							@endif	
                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
                <div class="card-footer">
                    <nav aria-label="Page navigation example">
                    <div class="d-flex justify-content-end">
                        {{ $agents->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                    </div>
                </nav>
                </div>
            </div>
        </div>

    </div>
	
<div class="modal fade" id="setPasswordModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form id="setPasswordForm" method="POST" action="{{route('agent-set-password')}}">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
				
					<h5 class="modal-title" id="statusModalLabel">{{ __('messages.user_management.set_password') }}</h5>
					<button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="agent_id" id="agent_id">
					<div class="mb-3">
						<label for="label" class="form-label">{{ __('messages.user_management.password') }}</label>
						<input class="form-control" type="password" name="password" id="password" value="" />
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="key" class="form-label">{{ __('messages.user_management.confirm_password') }}</label>
						<input class="form-control" type="password" name="password_confirmation" id="password_confirmation" value="" />
						<div class="invalid-feedback"></div>
					</div>
					
				</div>
			
				<div class="modal-footer">
					<button type="submit" class="btn btn-outline-primary">{{ __('messages.user_management.save') }}</button>
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ __('messages.user_management.close') }}</button>
					
				</div>
			</div>
		</form>
	</div>
</div>
@endsection
@section('after-scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
		$('#agent_id').val(id);	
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
	
    const searchInput = document.getElementById('agent_search');
    const searchForm = document.getElementById('agentSearchForm');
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