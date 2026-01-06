@extends('landing-pages.layouts.app')
@section('content')
        
        <!-- Banner About HTML -->
        <div class="propPulse-contact-hero termsBg pt-60">
            <div class="container position-relative">
                <h1 class="pb-2">News and Articles</h1>
                <p class="mb-4 pb-3">Stay Informed with Our Latest Insights</p>
                 <div class="row">
					@foreach($articles as $article)
						@php 
							$image_url = $article->image ? $imageService->getImageUrl($article->image) : asset('public-assets/images/Russia.png');
						@endphp
                        <div class="col-md-4 mt-10">
                            <div class="propPulse-blog-post-loop-style1">
                                <div class="re-blog-post-img">
                                    <a href="{{url('news')}}/{{$article->id}}"> <img src="{{$image_url}}" alt="Russia"></a>
                                    <div class="re-blog-post-date">
                                        <p>@if($article->published_date){{date('M',strtotime($article->published_date))}}@endif</p>
                                        <span>@if($article->published_date){{date('d',strtotime($article->published_date))}}@endif</span>
                                    </div>
                                </div>
                                <div class="re-blog-post-content">
                                    <p>{{$article->propertyType->name}}</p>
                                    <a href="{{url('news')}}/{{$article->id}}">
                                        <h2>{{$article->title}}</h2>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach    
                    </div>

                    <div class="pagination-wrap">
                       <nav aria-label="Page navigation example">
							<div class="d-flex justify-content-center">
							{{ $articles->links('pagination::bootstrap-5') }}
							</div>
						</nav>
                    </div>
            </div>
        </div>
    
@endsection