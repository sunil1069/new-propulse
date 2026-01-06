@extends('landing-pages.layouts.app')
@section('content')

    <div class="propPulse-content-container">
            <!-- Start Banner code  -->
            <div class="propPulse-banner-home">
                <div class="container position-relative">
                    
                    <div class="propPulse-home-banner-headings position-relative mt-20">
                        <h1>Find an Agent Near You</h1>
                        <p>Enter your postcode to connect with top local mortgage brokers.</p>
                    </div>
                    <div class="propPulse-home-banner-search style1 position-relative">
                        <form id="propPulse-search-results" >
                            
                            <div class="propPulse-form-content">
                                <div class="propPulse-form">
                                    <div class="propPulse-form-inputs">
                                        <img src="{{asset('public-assets/images/home-new-location.svg')}}" alt="location">
                                        <input type="text" name="post_code" id="post_code" placeholder="Enter an Post Code" value="{{request()->get('post_code')}}">
                                    </div>
                                </div>
                               
                                <div class="propPulse-form search">
                                    <button type="submit" class="form-control propPulse-input-search" id="propPulse-submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                   
                </div> 
                    
                    
            </div>

          
            <!-- End Realestate TRusted Users Counts  -->
            <section class="propPulse-element-section  pt-90 pb-60">
                <div class="container">
                    <div class="home-sale-by-owner">
                        <div class="reaestate-section-headings">
                            <h2>Recently Listed Agents</h2>
                            <!--<p>Latest listings by owners.</p>-->
                        </div>
                        <!--<div class="reaestate-section-headings-link">
                            <a href="#">Show All</a>
                        </div>-->
                    </div>
                </div>
                <div class="propPulse-property-element-tabs tab-style1 container mt-10" id="agents-list">
                  
                @include('landing-pages.partials.agents-section', ['agents' => $agents,'imageService'=>$imageService,'Agent'=>'Agent'])
                </div>
            </section>

          

        </div>


@endsection
@section('after-scripts')

<script>
$(document).ready(function () {
    $('#propPulse-search-results').on('submit', function (e) {
        e.preventDefault();
        fetchFilteredProperties();
    });

    function fetchFilteredProperties() {
        $.ajax({
            url: "{{ route('agents.search') }}",
            method: "GET",
            data: $('#propPulse-search-results').serialize(),
            success: function (response) {
                $('#agents-list').html(response.html);
				
				
            }
        });
    }
});
</script>
@endsection