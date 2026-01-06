@extends('layouts.vertical', ['title' => 'Email Templates List', 'subTitle' => 'List'])

@section('content')

   
<div id="responseMessage"></div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">Email Template</h4>
                    </div>
                    <div class="text-md-end">
                        <a href="{{url('email-templates/create')}}"  class="btn btn-success">
                            <i class="ri-add-line"></i> Add New 
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>Template Name</th>
									<th>Email Slug</th>
									<th>Subject</th>
									<th>Variables</th>
									<th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
						
								@if(count($templates)>0)
                                @foreach($templates as $template)
                                    <tr>
                                        <td>{{$template->template_name}}</td>
										<td>{{$template->email_slug}}</td>
										<td>{{$template->subject}}</td>
										<td>{{$template->variables}}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('email-templates.edit', $template->id) }}" class="btn btn-soft-primary btn-sm">
                                                    <i class="iconoir-edit-pencil fs-18"></i>
                                                </a>
												<a href="#" data-id="{{ $template->id }}" class="btn btn-soft-danger btn-sm delete" >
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
                        {{ $templates->links('pagination::bootstrap-4') }} 
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">



$('.delete').on('click', function(e) {
        e.preventDefault();
        let id = $(this).data('id');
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
					url: "{{url('/email-templates')}}/" + id,  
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