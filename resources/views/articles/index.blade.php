@extends('layouts.vertical', ['title' => 'News & Article List', 'subTitle' => 'Real Estate'])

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
                                    <form action="{{ route('articles.index') }}" class="app-search d-none d-md-block me-auto" id="agentSearchForm">
                                        <div class="position-relative">
                                            <input type="text" name="search" id="agent_search"class="form-control"
											placeholder="Search Article"
                                                autocomplete="off" value="{{request()->get('search')}}">
                                            <iconify-icon icon="solar:magnifer-broken"
                                                class="search-widget-icon" id="searchIcon"></iconify-icon>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-lg-4">
                                    <h5 class="text-dark fw-medium mb-0">{{ $articlesCount }} <span class="text-muted"> Articles</span></h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-md-end mt-3 mt-md-0">
                                <!--<button type="button" class="btn btn-outline-primary me-1"><i
                                        class="ri-settings-2-line me-1"></i>More Setting</button>
                                <button type="button" class="btn btn-outline-primary me-1"><i
                                        class="ri-filter-line me-1"></i> Filters</button>-->
                                <a href="{{ route('articles.create') }}" class="btn btn-success me-1">
                                    <i class="ri-add-line"></i> New Article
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
                        <h4 class="card-title">All Article List</h4>
                    </div>
                   
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>Article Photo</th>
                                    <th>Title</th>
                                    <th>Published Date</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
								@if(count($articles)>0)
                                @foreach($articles as $article)
								@php $image_url = $article->image ? $imageService->getImageUrl($article->image) : asset('public-assets/images/Russia.png');
								@endphp
								<tr>
									<td>
										<div class="d-flex align-items-center gap-2">
										<img src="{{ $image_url }}" alt="" class="avatar-sm rounded-circle">
										</div>
									</td>
									<td>{{$article->title}}</td>
									@if(!empty($article->published_date))
									<td>{{date('d M Y',strtotime($article->published_date)) }}</td>
									@else <td>-</td>
									@endif	
									<td>{{$article->propertyType->name}}</td>
									<td>{{ucfirst($article->status)}}</td>
									<td>
										<div class="d-flex gap-2">
											@if($article->status == 'draft')
											<a href="javascript:void(0);"data-url="{{ route('article-publish')}}" title="Publish Article" data-id="{{$article->id}}" 
										data-value="published" class="btn btn-light btn-sm publish"><i
                                                class="iconoir-send   fs-18"></i></a>
											@else
											<a href="javascript:void(0);"data-url="{{ route('article-publish')}}" data-id="{{$article->id}}" 
										title="Unpublish Article" data-value="draft" class="btn btn-light btn-sm publish"><i
													class="iconoir-send   fs-18"></i></a>
											@endif	
											
											
											<a href="{{ route('articles.edit', $article->id) }}" class="btn btn-soft-primary btn-sm"><i class="iconoir-edit-pencil fs-18"></i></a>
											
											<a href="#" data-url="{{ route('articles.destroy', $article->id) }}" class="btn btn-soft-danger btn-sm delete" >
												<i class="iconoir-trash fs-18"></i>
											</a>
										</div>
									</td>
								</tr>
							@endforeach 
							@else
								<tr><td colspan="6" style="text-align:center">Record Not Found</td></tr>
							@endif	
                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
                <div class="card-footer">
                    <nav aria-label="Page navigation example">
                    <div class="d-flex justify-content-end">
                        {{ $articles->links('pagination::bootstrap-5') }}
                    </div>
                </nav>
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
$('.publish').on('click', function(e) {
        e.preventDefault();
        let url = $(this).data('url');
        let id = $(this).data('id');
        let value = $(this).data('value');
		
		Swal.fire({
           title: 'Confirm Publish',
			text: "Are you sure you want to publish this Article?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, publish it!'
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
					url: url,  
					type: 'POST', 
					data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),id:id,value:value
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