@extends('layouts.vertical', ['title' => 'Settings List', 'subTitle' => 'Setting'])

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
                                    <form class="app-search d-none d-md-block me-auto">
                                        <div class="position-relative">
                                            <input type="search" class="form-control" placeholder="{{ __('messages.settings.search_placeholder') }}"
                                                autocomplete="off" value="">
                                            <iconify-icon icon="solar:magnifer-broken"
                                                class="search-widget-icon"></iconify-icon>
                                        </div>
                                    </form>
                                </div>
                               
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-md-end mt-3 mt-md-0">
                                
                                <a href="#" class="btn btn-success me-1 addModal">
                                    <i class="ri-add-line"></i> {{ __('messages.settings.new_button') }} 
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
                        <h4 class="card-title">{{ __('messages.settings.page_title') }} </h4>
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
                                    <th>{{ __('messages.settings.label') }} </th>
                                    <th>{{ __('messages.settings.key') }} </th>
                                    <th  style="max-width: 250px">{{ __('messages.settings.value') }} </th>
                                   
                                    <th>{{ __('messages.settings.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
								@if(count($settings)>0)
                                @foreach($settings as $setting)
								<tr>
									<td>
										<div class="form-check">
											<input type="checkbox" class="form-check-input" id="customCheck{{ $setting->id }}">
											<label class="form-check-label" for="customCheck{{ $setting->id }}"></label>
										</div>
									</td>
									
									<td>{{ $setting->label }}</td>
									<td>{{ $setting->key }}</td>
									<td><div style="max-width: 250px; white-space: normal; word-wrap: break-word;">{{ $setting->value }}</div></td>
									
															
									<td>
										<div class="d-flex gap-2">
											
											<a href="#" data-url="{{ route('settings.update', $setting->id) }}" 
											class="btn btn-soft-primary btn-sm edit"
											data-label="{{ $setting->label }}" data-key="{{ $setting->key }}" data-value="{{ $setting->value }}"
											>
												<i class="iconoir-edit-pencil fs-18"></i>
											</a>
											<a href="#" data-url="{{ route('settings.destroy', $setting->id) }}" class="btn btn-soft-danger btn-sm delete" >
												<i class="iconoir-trash fs-18"></i>
											</a>
										</div>
									</td>
								</tr>
								@endforeach
								@else
								<tr><td colspan="6" style="text-align:center">{{ __('messages.settings.no_record') }}</td></tr>
								@endif
                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
               <div class="card-footer">
                <nav aria-label="Page navigation example">
                    <div class="d-flex justify-content-end">
                        {{ $settings->links('pagination::bootstrap-5') }}
                    </div>
                </nav>
            </div>
            </div>
        </div>
    </div>

<div class="modal fade" id="settingModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form id="settingForm" method="POST" action="{{route('settings.store')}}">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
				
					<h5 class="modal-title" id="statusModalLabel1">{{ __('messages.add_setting.add_title') }} </h5>
					<button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label for="label" class="form-label">{{ __('messages.add_setting.form.label') }}</label>
						<input type="text" class="form-control" id="label" name="label" >
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="key" class="form-label">{{ __('messages.add_setting.form.key') }}</label>
						<input type="text" class="form-control" id="key" name="key" >
						<div class="invalid-feedback"></div>
					</div>
					<div class="mb-3">
						<label for="value" class="form-label">{{ __('messages.add_setting.form.value') }}</label>
						<input type="text" class="form-control" id="value" name="value" >
						<div class="invalid-feedback"></div>
					</div>
				</div>
			
				<div class="modal-footer">
					<button type="submit" class="btn btn-outline-primary">{{ __('messages.add_setting.form.save') }}</button>
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ __('messages.add_setting.form.close') }}</button>
					
				</div>
			</div>
		</form>
	</div>
</div>

@endsection
@section('after-scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

$('.addModal').click(function () { 
		$('#settingForm')[0].reset();	
		$('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
		$('#settingForm').attr('action', "{{route('settings.store')}}");
		$('#settingForm').attr('method', 'POST');
		// $('#settingModal').show();
		var myModal = new bootstrap.Modal(document.getElementById('settingModal'));
		myModal.show();
		$('#statusModalLabel').text('Add Setting');
	});
	 $(".edit").click(function(){
		var label = $(this).data('label');
		var key = $(this).data('key');
		var value = $(this).data('value');
		var url = $(this).data('url');
		$('#settingForm')[0].reset();
		$('#label').val(label);
		$('#key').val(key);
		$('#value').val(value);
		$('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
		$('#settingForm').attr('action', url);
		$('#settingForm').attr('method', 'PUT');
		$('#statusModalLabel').text('Edit Setting');
		var myModal = new bootstrap.Modal(document.getElementById('settingModal'));
		myModal.show();
		
	});

 $('#settingForm').on('submit', function (e) {
        e.preventDefault(); // Prevent the default form submit
        // Collect form data
        let formData = $('#settingForm').serialize();
		var method = $('#settingForm').attr('method');
        $('.has-danger').next().children().children().css({"border": ""});
		$('.is-invalid').removeClass("is-invalid");
		$('.invalid-feedback').html("");
		$('.has-danger').removeClass("has-danger");
        $.ajax({
            url: $(this).attr('action'),
            type: method,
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
					   // alert('Error: ' + xhr.responseJSON.message); 
					}
				});
            }
        });
    });
	</script>
@endsection