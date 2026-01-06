<div>
  
  <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-4">
                            <div class="avatar-md bg-primary rounded">
                                <iconify-icon icon="solar:home-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->

                        <div class="col-8 text-end">
                            <p class="text-muted mb-2">No. of Properties</p>
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">{{@$propertyCount}}
                               
								@if ($propertyPercentageChange > 0)
									 <span class="badge text-success bg-success-subtle fs-12"><i class="ri-arrow-up-line"></i>{{$propertyPercentageChange}}%</span></h3>
								@else 
									<span class="badge text-danger bg-danger-subtle fs-12"><i class="ri-arrow-down-line"></i>{{$propertyPercentageChange}}%</span></h3>
								@endif
								
                        </div> <!-- end col -->
                    </div> <!-- end row-->
                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-6">
                            <div class="avatar-md bg-primary rounded">
                                <iconify-icon icon="solar:chart-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-6 text-end">
                            <p class="text-muted mb-2">Regi. Agents</p>
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">{{@$agentsCount}} 
							@if($agentPercentageChange > 0)
							<span class="badge text-success bg-success-subtle fs-12">
							<i class="ri-arrow-up-line"></i>{{$agentPercentageChange}}%</span>
							@else
								<span class="badge text-danger bg-danger-subtle fs-12">
							<i class="ri-arrow-down-line"></i>{{$agentPercentageChange}}%</span>
							@endif	
							</h3>
                        </div> <!-- end col -->
                    </div> <!-- end row-->
                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-5">
                            <div class="avatar-md bg-primary rounded">
                                <iconify-icon icon="solar:shield-user-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-6 text-end">
                            <p class="text-muted mb-2">Customers</p>
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">{{@$customerCount}}
                            @if($customerPercentageChange > 0)
							<span class="badge text-success bg-success-subtle fs-12">
							<i class="ri-arrow-up-line"></i>{{$customerPercentageChange}}%</span>
							@else
								<span class="badge text-danger bg-danger-subtle fs-12">
							<i class="ri-arrow-down-line"></i>{{$customerPercentageChange}}%</span>
							@endif</h3>
                        </div> <!-- end col -->
                    </div> <!-- end row-->
                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-5">
                            <div class="avatar-md bg-primary rounded">
                                <iconify-icon icon="solar:money-bag-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-6 text-end">
                            <p class="text-muted mb-2">Revenue</p>
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">$0
                                <span class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>0%</span></h3>
                        </div> <!-- end col -->
                    </div> <!-- end row-->
                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->
    </div> <!-- end row -->