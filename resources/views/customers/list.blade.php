@extends('layouts.vertical', ['title' => __('messages.customer.title'), 'subTitle' => __('messages.customer.sub_title')])

@section('content')
<div id="responseMessage"></div>
    
    <div class="card">
                <div class="card-header border-0">
                	<div class="card-title">
		                <h5 class="mb-0 fs-17">{{ __('messages.customer.sub_title') }} <strong class="theme-color">[{{ $customerCount }} ]</strong></h5>
		            </div>

		            <div class="btnWrap">
		            	<form action="{{ route('customers.index') }}" class="app-search d-none d-md-block me-auto" id="customerSearchForm">
	                        <div class="position-relative cardSearch">
	                            <input type="text" name="search" id="customer_search"class="form-control" 
								placeholder="{{ __('messages.customer.search_placeholder') }}"
	                                autocomplete="off" value="{{request()->get('search')}}">
	                            <iconify-icon icon="solar:magnifer-broken"
	                                class="search-widget-icon" id="searchIcon"></iconify-icon>
	                        </div>
	                    </form>
	                    <a href="{{ route('customers.create') }}" class="btn btn-dark sm me-1"><i class="ri-add-line"></i> {{ __('messages.customer.new_customer') }}</a>
	                    <!--<button type="button" class="btn btn-outline-primary me-1"><i
                                        class="ri-settings-2-line me-1"></i>More Setting</button>
                                <button type="button" class="btn btn-outline-primary me-1"><i
                                        class="ri-filter-line me-1"></i> Filters</button>-->
		            </div>

                    
                </div>
          </div>

           


     <div class="card">
     	<div class="card-header">
            <div class="card-title">
                <h5 class="mb-0 fs-17">{{ __('messages.customer.heading') }}</h5>
            </div>
            <div class="btnWrap">
                
            	@if(auth()->user()->type === 'admin')
					<a href="{{route('export-customers')}}" class="btn btn-dark sm">{{ __('messages.customer.export') }} <i class="icon-export ms-2"></i></a>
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
                            <th>{{ __('messages.customer.photo_name') }}</th>
                            <th>{{ __('messages.customer.email') }}</th>
                            <th>{{ __('messages.customer.contact') }}</th>
                            <th>{{ __('messages.customer.national_id') }}</th>
                            <th>{{ __('messages.customer.role') }}</th>
                            <th>{{ __('messages.customer.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
						@if(count($customers)>0)
                        @foreach($customers as $customer)
						<tr>
							<td>
								<div class="form-check">
									<input type="checkbox" class="form-check-input" id="customCheck{{ $customer->id }}">
									<label class="form-check-label" for="customCheck{{ $customer->id }}"></label>
								</div>
							</td>
							<td>	
								<div class="d-flex align-items-center gap-2">
									<div>
										<img src="{{ @$customer->image_url }}" alt="{{ @$customer->full_name }}'s photo" class="avatar-sm rounded-circle">

									</div>
									<div>
										<a href="#!" class="text-dark fw-medium fs-15">{{ @$customer->full_name }}</a>
									</div>
								</div>
							</td>
							<td>{{ @$customer->email_address }}</td>
							<td>{{ @$customer->phone_number }}</td>
							<td>{{ @$customer->national_id }}</td>
							<td>
						   
								<span class="badge bg-primary">{{ @$customer->roles->name }}</span>
						  
							</td>
													
							<td>
								<div class="tableActionWrap">
								<a href="#!" class="table-iconBtn setPassword" data-id="{{$customer->id}}" title="Set Password">
								<i class="iconoir-historic-shield-alt fs-18"></i></a>
									<a href="{{ route('customers.show', $customer->id) }}" class="table-iconBtn">
										<i class="icon-eye1"></i>
									</a>
									<a href="{{ route('customers.edit', $customer->id) }}" class="table-iconBtn">
										<i class="icon-edit fs-18"></i>
									</a>
									<a href="#" data-url="{{ route('customers.destroy', $customer->id) }}" class="table-iconBtn delete" >
										<i class="icon-delete fs-18 text-danger"></i>
									</a>
								</div>
							</td>
						</tr>
						@endforeach
						@else
						<tr><td colspan="6" style="text-align:center">{{ __('messages.customer.record_not_found') }}</td></tr>
						@endif
                    </tbody>
                </table>
            </div>
            <!-- end table-responsive -->
        </div>
       <div class="card-footer">
	        <div class="listingPaageiWrap">
	            {{ $customers->links('pagination::bootstrap-5') }}
	        </div>
    	</div>
        </div>



<div class="modal fade" id="setPasswordModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form id="setPasswordForm" method="POST" action="{{route('customer-set-password')}}">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
				
					<h5 class="modal-title" id="statusModalLabel">{{ __('messages.customer.password_modal.heading') }}</h5>
					<button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="customer_id" id="customer_id">
					<div class="mb-3">
						<label for="label" class="form-label">{{ __('messages.customer.password_modal.password') }}</label>
						<input class="form-control" type="password" name="password" id="password" value="" />
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="key" class="form-label">{{ __('messages.customer.password_modal.confirm_password') }}</label>
						<input class="form-control" type="password" name="password_confirmation" id="password_confirmation" value="" />
						<div class="invalid-feedback"></div>
					</div>
					
				</div>
			
				<div class="modal-footer justify-content-center">
					<button type="button" class="btn btn-outline-dark sm mnW-110" data-bs-dismiss="modal">{{ __('messages.customer.close') }}</button>
					<button type="submit" class="btn btn-dark sm mnW-110">{{ __('messages.customer.save') }}</button>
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
		$('#customer_id').val(id);	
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
	
	const searchInput = document.getElementById('customer_search');
    const searchForm = document.getElementById('customerSearchForm');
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