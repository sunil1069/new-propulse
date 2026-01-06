@extends('layouts.vertical', ['title' => 'Plan & Services', 'subTitle' => 'Real Estate'])

@section('content')
   <div class="row justify-content-center">
    <div class="col-xxl-11">
        <div class="text-center my-4">
            <h3>Our Offerings</h3>
            <p class="text-muted text-center">
                Get the power and control you need to manage your properties
            </p>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs justify-content-center" id="serviceTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="services-tab" data-bs-toggle="tab" data-bs-target="#services" type="button" role="tab">Services</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="packages-tab" data-bs-toggle="tab" data-bs-target="#packages" type="button" role="tab">Service Packages</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="ads-tab" data-bs-toggle="tab" data-bs-target="#ads" type="button" role="tab">Advertisements</button>
            </li>
        </ul>

        <div class="tab-content pt-4" id="serviceTabsContent">
            <!-- Services Tab -->
            <div class="tab-pane fade show active" id="services" role="tabpanel">
                <div class="row justify-content-center">
                   @foreach($services as $service)
                <div class="col-lg-3">
                    <div class="card card-pricing">
                        <div class="card-body rounded-top text-center bg-gradient bg-primary">
                            <h5 class="mt-0 mb-3 fs-14 text-uppercase fw-semibold text-white">{{$service->name}}</h5>
                            <h3 class="mt-0 mb-0 fw-bold text-white">{{number_format($service->price_ugx)}} (UGX)<span
                                    class="fs-14 fw-medium text-white text-opacity-50">/ {{$service->billing_cycle}}</span></h3>
                        </div>
                        <div class="card-body pt-0">
                            <ul class="card-pricing-features text-muted ps-0 list-unstyled">
                                <li class="text-dark"><i class="iconoir-check-circle text-primary fs-20 me-2"></i>{{$service->description}}</li>
                               
                            </ul>
					
                            <div class="mt-4 text-center">
							@if($service->is_active_for_user)
								<button class="btn btn-success px-sm-4 w-100">Active</button>
							@else
								 <form action="{{ route('services.checkout') }}" method="POST">
                            @csrf
                            <input type="hidden" name="service_id" value="{{ $service->id }}">
                            <button class="btn btn-primary w-100" type="submit">Buy Now</button>
                        </form>
                               
							@endif
                            </div>
                        </div> 
                    </div>
                </div> 
              @endforeach
               
                </div>
            </div>

            <!-- Packages Tab -->
            <div class="tab-pane fade" id="packages" role="tabpanel">
                <div class="row justify-content-center">
                    @foreach($servicePackages as $package)
                <div class="col-lg-3">
                    <div class="card card-pricing">
                        <div class="card-body rounded-top text-center bg-gradient bg-primary">
                            <h5 class="mt-0 mb-3 fs-14 text-uppercase fw-semibold text-white">{{$package->name}}</h5>
                            <h3 class="mt-0 mb-0 fw-bold text-white">{{number_format($package->price_ugx)}} (UGX)<span
                                    class="fs-14 fw-medium text-white text-opacity-50"></span></h3>
                        </div>
                        <div class="card-body pt-0">
                            <ul class="card-pricing-features text-muted ps-0 list-unstyled">
                                <li class="text-dark"><i class="iconoir-check-circle text-primary fs-20 me-2"></i>{{$package->inclusions}}</li>
                               
                            </ul>
					
                            <div class="mt-4 text-center">
							@if($package->is_active_for_user)
								<button class="btn btn-success px-sm-4 w-100">Active</button>
							@else
								<form action="{{ route('services.checkout') }}" method="POST">
								@csrf
								<input type="hidden" name="package_id" value="{{ $package->id }}">
								<button class="btn btn-primary w-100" type="submit">Buy Now</button>
								</form>
                               
							@endif
                            </div>
                        </div> 
                    </div>
                </div> 
              @endforeach
               
                </div>
            </div>

            <!-- Advertisements Tab -->
            <div class="tab-pane fade" id="ads" role="tabpanel">
                <div class="row justify-content-center">
                    @foreach($serviceAdvertisements as $advertisement)
                <div class="col-lg-3">
                    <div class="card card-pricing">
                        <div class="card-body rounded-top text-center bg-gradient bg-primary">
                            <h5 class="mt-0 mb-3 fs-14 text-uppercase fw-semibold text-white">{{$advertisement->type}}</h5>
                            <h3 class="mt-0 mb-0 fw-bold text-white">{{number_format($advertisement->price_usd)}} (UGX)<span
                                    class="fs-14 fw-medium text-white text-opacity-50"></span></h3>
                        </div>
                        <div class="card-body pt-0">
                            <ul class="card-pricing-features text-muted ps-0 list-unstyled">
                                <li class="text-dark"><i class="iconoir-check-circle text-primary fs-20 me-2"></i>{{$advertisement->device}}</li>
                                <li class="text-dark"><i class="iconoir-check-circle text-primary fs-20 me-2"></i>{{$advertisement->size}}</li>
                               
                            </ul>
					
                            <div class="mt-4 text-center">
							@if($advertisement->is_active_for_user)
								<button class="btn btn-success px-sm-4 w-100">Active</button>
							@else
								 <form action="{{ route('services.checkout') }}" method="POST">
									@csrf
									<input type="hidden" name="advertisement_id" value="{{ $advertisement->id }}">
									<button class="btn btn-primary w-100" type="submit">Buy Now</button>
								</form>
                               
							@endif
                            </div>
                        </div> 
                    </div>
                </div> 
              @endforeach
               
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('after-scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

</script>
@endsection

