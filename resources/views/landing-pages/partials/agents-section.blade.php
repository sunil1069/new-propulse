<style>
.agent-card {
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    max-width: 250px;
    padding: 16px;
    text-align: center;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
    font-family: Arial, sans-serif;
    background: #fff;
	margin: 10px;
}

.agent-badge {
    background-color: #00b32d;
    color: white;
    padding: 6px 10px;
    border-radius: 8px 8px 0 0;
    font-size: 14px;
    font-weight: bold;
    position: relative;
    margin: -16px -16px 12px -16px;
}

.agent-img-wrapper {
    position: relative;
    display: flex;
    justify-content: center;
    margin-bottom: 10px;
}

.agent-img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
}

.agent-badge-icon {
    position: absolute;
    bottom: 0;
    right: 90px;
    width: 20px;
    height: 20px;
}

.agent-name {
    margin: 8px 0 4px;
    font-size: 18px;
    font-weight: bold;
    color: #333;
}

.agent-title {
    color: #6c757d;
    font-size: 14px;
    margin-bottom: 8px;
}

.agent-location {
    color: #666;
    font-size: 14px;
    margin-bottom: 12px;
}

.agent-location i {
    color: red;
    margin-right: 4px;
}

.see-more-link {
    display: block;
    color: #007bff;
    text-decoration: underline;
    font-size: 14px;
    margin-bottom: 12px;
}

.callback-btn {
    display: inline-block;
    padding: 10px 16px;
    border: 1px solid #000;
    border-radius: 6px;
    text-decoration: none;
    color: #000;
    font-weight: 500;
    transition: background 0.2s;
}

.callback-btn:hover {
    background: #f0f0f0;
}

</style>
<div class="row">
@if(count($agents)>0)
	@foreach($agents as $agent)
	@php 
	$agent->image_url = $agent->image ? $imageService->getImageUrl($agent->image) : asset('images/default.png');
	@endphp
	
	<div class="agent-card pd-4">
    <div class="agent-badge"><span><i class="fa-brands fa-pagelines"></i></span> Super {{@$Agent}}</div>
    <div class="agent-img-wrapper">
        <img class="agent-img" src="{{$agent->image_url}}" alt="agent image">
        <img class="agent-badge-icon" src="{{asset('public-assets/images/user-badge.svg')}}" alt="badge icon">
    </div>
    <div class="agent-info">
        <h4 class="agent-name">{{$agent->name}}</h4>
       
        <p class="agent-title">{{$agent->agency_company}}</p>
        <p class="agent-location"><i class="fa-solid fa-location-dot"></i> {{$agent->office_address}}</p>
        <a href="#" class="see-more-link">See more details</a>
        <a href="#" class="callback-btn">Request a call back</a>
    </div>
</div>

	@endforeach
	@else
<div class="propPulse-archive-results-pagination1 text-center mt-40 mb-0">
	<div class="alert alert-warning text-center mt-4" role="alert">
    <strong>No agent found.</strong> Try adjusting your postcode or search criteria.
</div>
</div>
@endif
	</div>