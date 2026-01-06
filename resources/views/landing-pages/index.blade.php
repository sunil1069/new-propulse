@extends('landing-pages.layouts.app')
@section('content')

@php
    use Illuminate\Support\Str;

    $hero = $sections['hero'] ?? [];
    $highlights = $sections['highlights'] ?? [];
    $signature = $sections['signature_villas'] ?? [];
    $beyond = $sections['beyond'] ?? [];
    $spotlight = $sections['spotlight'] ?? [];
    $localStays = $sections['local_stays'] ?? [];
    $testimonials = $sections['testimonials'] ?? [];

    $imagePath = function (?string $path) {
        if (blank($path)) {
            return '';
        }

        return Str::startsWith($path, ['http://', 'https://']) ? $path : asset($path);
    };
@endphp

<!-- Banner Section Wrap -->
<div class="homeBannerSec">
    <div class="container">
        <div class="homeBannerContWrap">
            <div class="homeBannerCont">
                <h1>{{ data_get($hero, 'title') }}</h1>
                <p>{{ data_get($hero, 'subtitle') }}</p>
            </div>
            <div class="homeBannerForm">
                <h5>Search Your Stay</h5>

                <div class="form-group">
                    <label>Where</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="{{ data_get($hero, 'search.where_placeholder') }}">
                        <i class="icon icon-destination"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Check In</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="{{ data_get($hero, 'search.check_in_placeholder') }}">
                        <i class="icon icon-date"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Check out</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="{{ data_get($hero, 'search.check_out_placeholder') }}">
                        <i class="icon icon-date"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Who</label>
                    <div class="iconField">
                        <input type="text" name="" placeholder="{{ data_get($hero, 'search.guests_placeholder') }}">
                        <i class="icon icon-guest"></i>
                    </div>
                </div>
                <div class="btnWrap">
                    <a href="{{ data_get($hero, 'search.action', '#') }}" class="btn btn-search w-100">
                        {{ data_get($hero, 'search.submit_label') }} <i class="icon icon-search"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Banner Section Wrap End -->

<!-- Property Section Start -->

<div class="position-relative pt-60 pb-60">
    <div class="container">
        <div class="sectionTitleWrap m-auto mx-w928 text-center mb-4">
            <h2>{{ data_get($highlights, 'title') }}</h2>
            <p>{{ data_get($highlights, 'subtitle') }}</p>
        </div>

        <div class="row grid30">
            @forelse(data_get($highlights, 'items', []) as $item)
                <div class="col-lg-4">
                    <div class="propImgRWrap">
                        <div class="img">
                            <img src="{{ $imagePath(data_get($item, 'image')) }}" alt="{{ data_get($item, 'title') }}" />
                            <div class="locBgWrap">
                                <div class="loc"><i class="icon icon-map"></i>{{ data_get($item, 'location') }}</div>
                                @if(data_get($item, 'rating'))
                                    <div class="rating"><i class="icon icon-star"></i> ({{ data_get($item, 'rating') }})</div>
                                @endif
                            </div>
                        </div>
                        <div class="cont">
                            <h5><a href="{{ data_get($item, 'link', '#') }}">{{ data_get($item, 'title') }}</a></h5>
                            <p>{{ data_get($item, 'description') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">No highlights configured yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Property Section End -->

<!-- Private Stay Property Slider Section Start -->

<div class="position-relative pt-60 pb-60">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2>{{ data_get($signature, 'title') }}</h2>
            <p>{{ data_get($signature, 'subtitle') }}</p>
        </div>

        <div class="row signVillaGrid">
            @foreach(data_get($signature, 'items', []) as $index => $item)
                <div class="col-lg-{{ $index === 0 ? '8' : '4' }}">
                    <div class="signVillWrap {{ $index === 1 ? 'centerCont' : '' }}">
                        <div class="img"><img src="{{ $imagePath(data_get($item, 'image')) }}" alt="{{ data_get($item, 'title') }}" /></div>
                        <div class="cont">
                            <h4>{{ data_get($item, 'title') }}</h4>
                            <p>{{ data_get($item, 'location') }}</p>
                            <p>{{ data_get($item, 'description') }}</p>
                            <div class="price"><strong>{{ data_get($item, 'price') }}</strong> / night</div>
                            <a class="btn btn-primary" href="{{ data_get($item, 'link', '#') }}">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach

            @if(data_get($signature, 'cta.label'))
                <div class="col-lg-4 offset-lg-8">
                    <div class="btnWrap ">
                        <a class="btn btn-outline-primary arrowBtn w-100 justify-content-between mt-4 mt-lg-0" href="{{ data_get($signature, 'cta.link', '#') }}">{{ data_get($signature, 'cta.label') }}</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Private Stay Property Slider Section End -->

<!-- Beyond Renting Villas Section Start -->

<div class="position-relative pt-60 pb-100">
    <div class="container">
        <div class="beyondSecWrap">
            <div class="img"><img src="{{ $imagePath(data_get($beyond, 'image')) }}" alt="{{ data_get($beyond, 'title') }}"></div>
            <div class="cont">
                <h3>{{ data_get($beyond, 'title') }}</h3>
                <p>{{ data_get($beyond, 'subtitle') }}</p>
                <div class="starList">
                    <ul>
                        @foreach(data_get($beyond, 'features', []) as $feature)
                            <li>
                                <h6>{{ data_get($feature, 'title') }}</h6>
                                <p>{{ data_get($feature, 'description') }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="d-lg-flex justify-content-between pt-4">
            <div class="sectionTitleWrap">
                <h2>{{ data_get($beyond, 'subheading_title') }}</h2>
                <p>{{ data_get($beyond, 'subheading_text') }}</p>
            </div>
            @if(data_get($beyond, 'cta.label'))
                <div class="btnWrap mt-4 justify-content-start justify-content-lg-end">
                    <a class="btn btn-outline-primary arrowBtn" href="{{ data_get($beyond, 'cta.link', '#') }}">{{ data_get($beyond, 'cta.label') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Beyond Renting Villas Section End -->

<!-- Seasonal Spotlight Section Start -->

<div class="spotlightsec position-relative pt-100 pb-100">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2>{{ data_get($spotlight, 'title') }}</h2>
            <p>{{ data_get($spotlight, 'subtitle') }}</p>
        </div>

        <div class="row spotlightGrid grid28">
            @foreach(data_get($spotlight, 'items', []) as $item)
                <div class="col-lg-6">
                    <div class="spotlightWrap">
                        <div class="img"><img src="{{ $imagePath(data_get($item, 'image')) }}" alt="{{ data_get($item, 'title') }}" /></div>
                        <div class="cont">
                            <h4>{{ data_get($item, 'title') }}</h4>
                            <h6>{{ data_get($item, 'location') }}</h6>
                            <p>{{ data_get($item, 'description') }}</p>
                            <div class="price"><strong>{{ data_get($item, 'price') }} </strong> / night</div>
                            <a class="btn btn-primary" href="{{ data_get($item, 'link', '#') }}">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Seasonal Spotlight Section End -->


<!-- Stay With Locals Section Start -->

<div class="position-relative pt-100 pb-100">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2>{{ data_get($localStays, 'title') }}</h2>
            <p>{{ data_get($localStays, 'subtitle') }}</p>
        </div>

        <div class="row grid30">
            @foreach(data_get($localStays, 'items', []) as $item)
                <div class="col-lg-4">
                    <div class="staylocalWrap">
                        <div class="img">
                            <img src="{{ $imagePath(data_get($item, 'image')) }}" alt="{{ data_get($item, 'title') }}" />
                            <div class="price">
                                <strong>{{ data_get($item, 'price') }} </strong>/ night
                            </div>
                        </div>
                        <div class="cont">
                            <h5><a href="{{ data_get($item, 'link', '#') }}">{{ data_get($item, 'title') }}</a></h5>
                            <p>{{ data_get($item, 'description') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Stay With Locals Section End -->    

<!-- Feedback Section Start -->

<div class="feedback-sec position-relative pt-100 pb-100">
    <div class="container">
        <div class="sectionTitleWrap mx-w928 mb-3">
            <h2>{{ data_get($testimonials, 'title') }}</h2>
        </div>

        <div class="row grid30">
            @foreach(data_get($testimonials, 'items', []) as $item)
                <div class="col-lg-4">
                    <div class="feedbackWrap">
                        <h5>{{ data_get($item, 'headline') }}</h5>
                        <div class="rate">
                            <div class="stars">
                                @for($i = 0; $i < data_get($item, 'rating'); $i++)
                                    <i class="icon icon-star"></i>
                                @endfor
                            </div>
                            <p>({{ data_get($item, 'rating') }}/5 Rating)</p>
                        </div>
                        <p>{{ data_get($item, 'quote') }}</p>
                        <div class="d-flex feedback-user">
                            <img src="{{ $imagePath(data_get($item, 'avatar')) }}" alt="{{ data_get($item, 'guest_name') }}">
                            <p><i>- {{ data_get($item, 'guest_name') }}</i></p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Feedback Section End -->


@endsection
