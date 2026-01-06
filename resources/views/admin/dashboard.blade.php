
@extends('admin.layout.vertical')

@section('content')

@if($user_type ==='admin')

<style>
.page-title-box{
    display: none;
}
</style>

    <div class="page-title-box d-flex">
        <div class="pageTitle">
            <h4>Dashboard</h4>
            <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
        </div>
        <div class="btnWrap">
            <div class="dateSelect">
                <select>
                    <option>Last Month</option>
                    <option>1 Month</option>
                    <option>2 Month</option>
                </select>
            </div>
            <button class="btn btn-dark sm"><i class="icon-export me-2 "></i>Export </button>
        </div>
    </div>
    <div class="row grid20">
        <div class="col-md-6 col-xl-3">
            <div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle">Total Revenue</div>
                    <div class="revenueCardPricingBlock">
                        <div class="price"><span class="currencySymbol">¥</span> 1,59,507</div>
                        <div class="revenueRatio">2.05<span class="icon-arrow-long-up"></span> <div class="rationGraph"><div id="trChart"></div></div></div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                    <div class="lastView"><strong>+1k</strong> From last month</div>
                    <a href="#">View More</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle">Total Bookings</div>
                    <div class="revenueCardPricingBlock">
                        <div class="price">192</div>
                        <div class="revenueRatio">2.05<span class="icon-arrow-long-up"></span> <div class="rationGraph"><div id="TotalBookingChart"></div></div></div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                    <div class="lastView"><strong>+1k</strong> From last month</div>
                    <a href="#">View More</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle">Total Property</div>
                    <div class="revenueCardPricingBlock">
                        <div class="price">06</div>
                        <div class="revenueRatio">2.05<span class="icon-arrow-long-up"></span> <div class="rationGraph"><div id="TotalPropertyChart"></div></div> </div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                    <div class="lastView"><strong>+1k</strong> From last month</div>
                    <a href="#">View More</a>
                </div>
            </div>
        </div>
    </div>

    <div class="upComingVisitorBlock">
        <div class="upComingVisitorWrap">
            <div class="img"><img src="{{asset('/images/properties/p-9.jpg')}}" class="d-block w-100 rounded" alt="img-6"></div>
            <div class="cont">
                <h5>12 Visitors has been recently booked. Please check it out!</h5>
                <p>View, Review it and approve</p>
            </div>
        </div>
        <div class="btnWrap">
            <a class="btn btn-white" href="#">Upcoming Visitors</a>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-6">
            <div class="card mt-4 DashCard">
                <div class="card-header br-b-0 ">
                    <div class="dateTitle">
                        <h5>Year-to-date-summary</h5>
                        <p>Jan 1 - Dec 25, 2025</p>
                    </div>
                    <div class="btnWrap">
                        <div class="dateSelect">
                            <select>
                                <option>Last Month</option>
                                <option>1 Month</option>
                                <option>2 Month</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="yearChartWrap">
                        <div id="yearChart"></div>
                         <div class="chartLabelWrap">
                            <span class="labelText labelRed">Gross earnings ¥ 23,800</span>
                            <span class="labelText labelYellow">Adjustments ¥ 58</span>
                            <span class="labelText labelBlue">Cleaning Fee ¥ 100</span>
                            <span class="labelText labelBlue">Platform Service Fees ¥ 12,500</span>
                            <span class="labelText labelGreen">Tax with held ¥ 0</span>
                            <span class="labelText labelPink">Discounted Rates ¥ 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mt-4 DashCard">
                <div class="card-header br-b-0 ">
                    <div class="dateTitle">
                        <h5 class="theme-color fw-700">Total Earnings in month </h5>
                        <div class="teText">
                            <div class="price">¥ 3,400</div>
                            <div class="priceScale"><i class="icon-chart"></i>10%</div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="yearChartWrap">
                        <div id="EarningChart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="card p-0 mt-4 DashCard">
        <div class="card-header">
            <div class="card-title">
                <h5 class="mb-0 fs-17">All Transaction <span class="theme-color">[12]</span></h5>
            </div>
            <div class="btnWrap">
                <div class="dateSelect">
                <select>
                    <option>Last Month</option>
                    <option>1 Month</option>
                    <option>2 Month</option>
                </select>
            </div>
            <div class="dropdown">
              <button class="btn btn-dark sm dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-export me-2 "></i>Export </button>
              <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                <li><a class="dropdown-item" href="#">Action</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
              </ul>
            </div>
            
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle table-centered mb-0">
                    <thead class="bg-light-subtle">
                        <tr>
                            <th>SNo</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Paid Out</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>01</td>
                            <td>Albert Robin</td>
                            <td>19/10/2025</td>
                            <td><strong>¥ 2,800</strong></td>
                            <td>Lorem Ipsum</td>
                            <td>
                                <span class="badge badge-green">Sent</span>
                            </td>
                            <td>
                                <div class="tableActionWrap">
                                    <button class="table-iconBtn"><i class="icon-eye1"></i></button>

                                    <div class="dropdown">
                                      <button class="table-iconBtn dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-v-dots"></i></button>
                                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                      </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>01</td>
                            <td>Albert Robin</td>
                            <td>19/10/2025</td>
                            <td><strong>¥ 2,800</strong></td>
                            <td>Lorem Ipsum</td>
                            <td>
                                <span class="badge badge-green">Sent</span>
                            </td>
                            <td>
                                <div class="tableActionWrap">
                                    <button class="table-iconBtn"><i class="icon-eye1"></i></button>

                                    <div class="dropdown">
                                      <button class="table-iconBtn dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-v-dots"></i></button>
                                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                      </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>01</td>
                            <td>Albert Robin</td>
                            <td>19/10/2025</td>
                            <td><strong>¥ 2,800</strong></td>
                            <td>Lorem Ipsum</td>
                            <td>
                                <span class="badge badge-green">Sent</span>
                            </td>
                            <td>
                                <div class="tableActionWrap">
                                    <button class="table-iconBtn"><i class="icon-eye1"></i></button>

                                    <div class="dropdown">
                                      <button class="table-iconBtn dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-v-dots"></i></button>
                                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                      </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>01</td>
                            <td>Albert Robin</td>
                            <td>19/10/2025</td>
                            <td><strong>¥ 2,800</strong></td>
                            <td>Lorem Ipsum</td>
                            <td>
                                <span class="badge badge-green">Sent</span>
                            </td>
                            <td>
                                <div class="tableActionWrap">
                                    <button class="table-iconBtn"><i class="icon-eye1"></i></button>

                                    <div class="dropdown">
                                      <button class="table-iconBtn dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-v-dots"></i></button>
                                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                      </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>01</td>
                            <td>Albert Robin</td>
                            <td>19/10/2025</td>
                            <td><strong>¥ 2,800</strong></td>
                            <td>Lorem Ipsum</td>
                            <td>
                                <span class="badge badge-green">Sent</span>
                            </td>
                            <td>
                                <div class="tableActionWrap">
                                    <button class="table-iconBtn"><i class="icon-eye1"></i></button>

                                    <div class="dropdown">
                                      <button class="table-iconBtn dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-v-dots"></i></button>
                                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                      </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <div class="listingPaageiWrap">
                <div class="totlaPages">Showing 1 to 4 of 12 entries</div>
                <ul class="pagination">
                    <li class="page-item disabled" aria-disabled="true" aria-label="« Previous"><span class="page-link" aria-hidden="true">Previous</span></li>
                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="https://japanbnb.galaxychamps.in/customers?page=2">2</a></li>
                    <li class="page-item"><a class="page-link" href="https://japanbnb.galaxychamps.in/customers?page=2" rel="next" aria-label="Next »">Next</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6 col-xl-3">
            <div class="card ">
                <div class="card-body">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-4">
                            <div class="avatar-md bg-primary rounded">
                                <iconify-icon icon="solar:home-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->

                        <div class="col-8 text-end">
                            <p class="text-muted mb-2">Active Listings</p>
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
                            <p class="text-muted mb-2">Active Hosts </p>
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
                            <p class="text-muted mb-2">Active Guests</p>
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

    <div class="row">
        <div class="col-xl-8">
            <div class="card overflow-hidden">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title">Bookings & Revenue</h4>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            This Month
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Week</a>
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Months</a>
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Years</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-end">
                        <p class="mb-0 fs-18 fw-medium text-dark"><i class="ri-wallet-3-fill"></i> Earnings : <span
                                class="text-primary fw-bold">$0</span></p>
                    </div>
                    <div class="row align-items-top text-center">
                        <div class="col-lg-12">
                            <div class="apex-charts mt-2" id="sales_analytic"></div>
                        </div>

                    </div>
                </div>
                <div class="card-footer p-2 bg-light-subtle text-center">
                    <div class="row g-3">
                        <div class="col-md-4 border-end">
                            <p class="text-muted mb-1">Income</p>
                            <p
                                class="text-dark fs-18 fw-medium d-flex align-items-center justify-content-center gap-2 mb-0">
                               0 <span class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>0%</span></p>
                        </div>
                        <div class="col-md-4 border-end">
                            <p class="text-muted mb-1">Expenses</p>
                            <p
                                class="text-dark fs-18 fw-medium d-flex align-items-center justify-content-center gap-2 mb-0">
                                0 <span class="badge text-danger bg-danger-subtle fs-12"><i
                                        class="ri-arrow-down-line"></i>0%</span></p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Balance</p>
                            <p
                                class="text-dark fs-18 fw-medium d-flex align-items-center justify-content-center gap-2 mb-0">
                                0 <span class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>0%</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center pb-1">
                    <div>
                        <h4 class="card-title mb-1">Total Guests</h4>
                        <p class="fs-13 mb-0">Total Guests In This Week</p>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            This Month
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Week</a>
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Months</a>
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Years</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="own-property" class="apex-charts"></div>
                    <p class="mb-0 fs-18 fw-medium text-dark"><i class="ri-group-fill"></i> Guests : <span
                            class="text-primary fw-bold">0</span></p>
                </div>
                <div class="card-footer border-top d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">See More Statistic</h5>
                    <div>
                        <a href="#!" class="btn btn-primary btn-sm">See Details</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-8 col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center pb-1">
                    <div>
                        <h4 class="card-title">Top Booking Origins</h4>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Asia
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">U.S.A</a>
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">Russia</a>
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">China</a>
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">Uganda</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-12">
                            <div id="most-sales-location" class="mt-3" style="height: 420px">
                            </div>
                        </div>
                    </div>
                    <div class="progress mt-5 overflow-visible" style="height: 25px;">
                        <div class="progress-bar bg-primary  position-relative overflow-visible rounded-start"
                            role="progressbar" style="width: 20%" aria-valuenow="15" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">Uganda</p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">|</p>
                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">0%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-75 position-relative overflow-visible"
                            role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">USA </p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">| </p>
                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">0%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-50 position-relative overflow-visible"
                            role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">Brazil</p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">|</p>
                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">0%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-25 position-relative overflow-visible"
                            role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">Russia</p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">| </p>

                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">0%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-10 position-relative overflow-visible rounded-end"
                            role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">China </p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">| </p>

                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">0%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Weekly Sales</h4>
                </div>
                <div class="card-body">
                    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{asset('/images/properties/p-9.jpg')}}" class="d-block w-100 rounded" alt="img-6">
                            </div>
                            <div class="carousel-item">
                                <img src="{{asset('/images/properties/p-7.jpg')}}" class="d-block w-100 rounded" alt="img-7">
                            </div>
                            <div class="carousel-item">
                                <img src="{{asset('/images/properties/p-8.jpg')}}" class="d-block w-100 rounded" alt="img-5">
                            </div>
                            <div class="carousel-item">
                                <img src="{{asset('/images/properties/p-6.jpg')}}" class="d-block w-100 rounded" alt="img-">
                            </div>
                            <div class="carousel-item">
                                <img src="{{asset('/images/properties/p-10.jpg')}}" class="d-block w-100 rounded" alt="img-5">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <div id="sales_funnel" class="apex-charts mt-4"></div>
                </div>
                <div class="card-footer border-top d-flex align-items-center justify-content-between">
                    <p class="text-muted fw-medium fs-15 mb-0"><span class="text-dark me-1">Total Property Sales :
                        </span>0</p>
                    <div>
                        <a href="#!" class="btn btn-primary btn-sm">View More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif

@endsection

@section('script-bottom')
    @vite(['resources/js/pages/dashboard.js'])

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
      <script>

// Total Booking Chart

var options = {
  chart: {
    type: 'radialBar',
    height: 32,
    width: 32,
    sparkline: { enabled: true },
    toolbar: { show: false }
  },

  // % of the magenta arc (adjust as needed)
  series: [70],

  plotOptions: {
    radialBar: {
      hollow: {
        size: '70%'   // inner hole size
      },
      track: {
        background: '#E036EC', // gray portion
        strokeWidth: '100%'
      },
      dataLabels: {
        show: false
      }
      
      
    }
  },

  colors: ['#E036EC'] // magenta arc
};

var chart = new ApexCharts(document.querySelector("#TotalBookingChart"), options);
chart.render();

// Total Property Chart

var options = {
  chart: {
    type: 'radialBar',
    height: 32,
    width: 32,
    sparkline: { enabled: true },
    toolbar: { show: false }
  },

  // % of the magenta arc (adjust as needed)
  series: [70],

  plotOptions: {
    radialBar: {
      hollow: {
        size: '70%'   // inner hole size
      },
      track: {
        background: '#ECB536', // gray portion
        strokeWidth: '100%'
      },
      dataLabels: {
        show: false
      }
      
      
    }
  },

  colors: ['#ECB536'] // magenta arc
};

var chart = new ApexCharts(document.querySelector("#TotalPropertyChart"), options);
chart.render();



// Date Summary


var options = {
  chart: {
    type: 'line',
    height: 260,
    toolbar: { show: false },
    background: 'transparent'
  },

  series: [
    { name: 'Pink',   data: [0,300,500,450,1100,1600,1000,1300,1500,1600,5000,6000], color: '#ff29ff' },
    { name: 'Orange', data: [0,200,350,600,900,1100,1000,1200,1300,1400,1500,2000], color: '#ff9800' },
    { name: 'Blue',   data: [0,250,300,500,800,1100,700,900,1200,1500,1800,2200], color: '#3a7bff' },
    { name: 'Green',  data: [0,150,300,400,700,900,600,500,1000,1400,3000,6500], color: '#3ce63c' }
  ],

  stroke: { width: 2, curve: 'straight' },
  markers: { size: 0 },

  grid: {
    borderColor: '#cccccc',   // ← change Y-axis line color here
    strokeDashArray: 4,
    yaxis: { lines: { show: true } },
    xaxis: { lines: { show: false } }
  },

  xaxis: {
    categories: ['Jan','Feb','Mar','Apr','May','Jun','July','Aug','Sep','Oct','Nov','Dec'],
    labels: { style: { colors: '#fff' } },
    axisBorder: { show: false },
    axisTicks: { show: false }
  },

  yaxis: {
    labels: {
      style: { colors: '#fff' },
      formatter: val => '¥ ' + val
    }
  },

  legend: { show: false }
};

var chart = new ApexCharts(document.querySelector("#yearChart"), options);
chart.render();



// Total Revenue


var options = {
  chart: {
    type: 'bar',
    height: 40,
    width: 32,
    sparkline: { enabled: true },   // ← very important!
    toolbar: { show: false }
  },
    grid: {
    padding: { left: 0, right: 0 }
  },
  series: [{ data: [26, 30, 40, 24] }],
  plotOptions: {
    bar: {
         // ← pixel value works
      barHeight: '100%',
       barWidth: '10%',
      borderRadius: 2,
      horizontal: false,
      barPadding: 0,
      barMargin: 0,
      
      distributed: true
    }
  },
  colors: ['#f5c7bb', '#f5c7bb', '#e96e4c', '#f5c7bb']
};

var chart = new ApexCharts(document.querySelector("#trChart"), options);
chart.render();



// Total Earning Chart


var options = {
  chart: {
    type: 'bar',
    height: 260,
    background: 'transparent',
    toolbar: { show: false }
  },

  series: [
    {
      name: 'Revenue',
      data: [ 400, 1500, 1000, 700, 3000, 1300, 1000, 800, 1600, 2000, 4000, 2000 ],
      color: 'rgba(233,109,77,0.26)'
    }
  ],

  dataLabels: {
    enabled: false   // ← hides values inside bars
  },

  plotOptions: {
    bar: {
      barHeight: '100%',
      barWidth: '100%',
      columnWidth: '22px',
      borderRadius:5,
      horizontal: false,
      barPadding: 0,
      barMargin: 0,
      
      
    }
  },

  colors: ['rgba(233,109,77,0.26)', '#E96D4D'],

  grid: {
    borderColor: 'rgba(255,255,255,0.35)',
    padding: { left: 0, right: 0 },
    strokeDashArray: 4
  },

  xaxis: {
    categories: [
      'Jan','Feb','Mar','Apr','May','Jun',
      'July','Aug','Sep','Oct','Nov','Dec'
    ],
    labels: { style: { colors: '#ffffff' } },
    axisTicks: { show: false },
    axisBorder: { show: false }
  },

  yaxis: {
    labels: {
      style: { colors: '#ffffff' },
      formatter: (val) => '¥ ' + val
    }
  },

  legend: { show: false }
};

var chart = new ApexCharts(document.querySelector("#EarningChart"), options);
chart.render();




</script>
@endsection
