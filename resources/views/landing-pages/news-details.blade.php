@extends('landing-pages.layouts.app')
@section('content')
        
        <!-- Banner About HTML -->
        <div class="propPulse-contact-hero termsBg pt-60">
            <div class="container position-relative">
                    <div class="titleGroup mb-4 pb-2">
                        <span class="date categoryType">From Shame to Support</span>
                        <h2>{{$article->title}}</h2>
                        <span class="date">News — {{date('d M Y',strtotime($article->published_date))}}</span>
                    </div>
                    
                    <div class="newsList-wrapper pb-80">
						@php 
							$image_url = $article->image ? $imageService->getImageUrl($article->image) : asset('public-assets/images/Russia.png');
						@endphp
						<div class="newsDetails">
							<figure class="img"><img src="{{$image_url}}" alt=""></figure>
							<div class="content">
								{!!$article->content!!}
							</div> 
						</div>
					</div>

                    <div class="pagination-wrap">
                        <nav aria-label="Page navigation example">
                          <ul class="pagination justify-content-between">
                            <li class="page-item">
							@if($previous)
                              <a class="page-link" href="{{url('news')}}/{{$previous->id}}" tabindex="-1">Previous</a>
							@else
								<a href="#"></a>
							@endif
                            </li>
                            <li class="page-item">
							@if($next)
                              <a class="page-link" href="{{url('news')}}/{{$next->id}}">Next</a>
							@else
								<a href="#"></a>
							@endif	
                            </li>
                          </ul>
                        </nav>
                    </div>
            </div>
        </div>

@endsection