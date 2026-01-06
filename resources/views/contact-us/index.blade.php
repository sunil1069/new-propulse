@extends('layouts.vertical', ['title' =>  __('messages.contact_us.title'), 'subTitle' =>  __('messages.contact_us.sub_title') ])

@section('content')
    <style>
    td {
        word-wrap: break-word;
        white-space: normal;
    }
</style>
<div id="responseMessage"></div>
    
    <div class="card">
        <div class="card-header border-0">
            <div class="card-title">
                <h5 class="mb-0 fs-17">Total Contact <strong class="theme-color">[9 ]</strong></h5>
            </div>
            <div class="btnWrap">
                <form action="{{ route('contact-us-listing') }}" class="app-search d-none d-md-block me-auto" id="permissionsSearchForm">
                    <div class="position-relative cardSearch">
                        <input type="text" name="search" id="permissions_search"class="form-control"  placeholder="{{ __('messages.contact_us.search_placeholder') }}" autocomplete="off" value="{{request()->get('search')}}">
                        <iconify-icon icon="solar:magnifer-broken" class="search-widget-icon" id="searchIcon"></iconify-icon>
                    </div>
                </form>
                
                <!--<button type="button" class="btn btn-outline-primary me-1"><i
                                class="ri-settings-2-line me-1"></i>More Setting</button>
                        <button type="button" class="btn btn-outline-primary me-1"><i
                                class="ri-filter-line me-1"></i> Filters</button>-->
            </div>
            
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">{{ __('messages.contact_us.table.title') }} </h4>
                    </div>
                    <div class="text-md-end">
                       
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0" style="table-layout: fixed; width: 100%;">
    <thead class="bg-light-subtle">
        <tr>
            <th style="width: 20px;">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="selectAll">
                    <label class="form-check-label" for="selectAll"></label>
                </div>
            </th>
            <th>{{ __('messages.contact_us.table.name') }}</th>
            <th>{{ __('messages.contact_us.table.email') }}</th>
            <th>{{ __('messages.contact_us.table.phone') }}</th>
            <th style="width: 400px;">{{ __('messages.contact_us.table.message') }}</th>
        </tr>
    </thead>
    <tbody>
        @if(count($contactUs) > 0)
            @foreach($contactUs as $contact)
                <tr>
                    <td>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="check{{ $contact->id }}">
                            <label class="form-check-label" for="check{{ $contact->id }}"></label>
                        </div>
                    </td>
                    <td>{{ $contact->first_name }} {{ $contact->last_name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->phone }}</td>
                    <td style="width: 400px;">{{ $contact->message }}</td>
                </tr>
            @endforeach
        @else
            <tr><td colspan="5" style="text-align:center">{{ __('messages.contact_us.table.record_not_found')}}</td></tr>
        @endif
    </tbody>
</table>

                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        {{ $contactUs->links('pagination::bootstrap-5') }}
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