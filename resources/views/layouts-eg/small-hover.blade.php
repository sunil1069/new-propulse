@extends('layouts.vertical', ['title' => 'Hover Sidenav', 'subTitle' => 'Layouts'])

@section('html_attribute')
    data-menu-size="sm-hover"
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-6">
                            <div class="avatar-md bg-primary rounded">
                                <iconify-icon icon="solar:home-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->

                        <div class="col-6 text-end">
                            <p class="text-muted mb-2">No. of Properties</p>
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">3,120
                                <span class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>5.12%</span>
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
                        <div class="col-6">
                            <div class="avatar-md bg-primary rounded">
                                <iconify-icon icon="solar:chart-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-6 text-end">
                            <p class="text-muted mb-2">Regi. Agents</p>
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">950 <span
                                    class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>52.34%</span></h3>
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
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">12,340
                                <span class="badge text-danger bg-danger-subtle fs-12"><i
                                        class="ri-arrow-down-line"></i>10.50%</span>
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
                                <iconify-icon icon="solar:money-bag-broken" class="fs-32 avatar-title"></iconify-icon>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-6 text-end">
                            <p class="text-muted mb-2">Revenue</p>
                            <h3 class="text-dark fw-bold d-flex align-items-center justify-content-end gap-2 mb-0">$12.5M
                                <span class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>12.34%</span>
                            </h3>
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
                        <h4 class="card-title">Sales Analytic</h4>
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
                                class="text-primary fw-bold">$85,934</span></p>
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
                                23,675.00 <span class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>0.08%</span></p>
                        </div>
                        <div class="col-md-4 border-end">
                            <p class="text-muted mb-1">Expenses</p>
                            <p
                                class="text-dark fs-18 fw-medium d-flex align-items-center justify-content-center gap-2 mb-0">
                                11,562.00 <span class="badge text-danger bg-danger-subtle fs-12"><i
                                        class="ri-arrow-down-line"></i>5.38%</span></p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Balance</p>
                            <p
                                class="text-dark fs-18 fw-medium d-flex align-items-center justify-content-center gap-2 mb-0">
                                67,365.00 <span class="badge text-success bg-success-subtle fs-12"><i
                                        class="ri-arrow-up-line"></i>2.89%</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center pb-1">
                    <div>
                        <h4 class="card-title mb-1">Social Source</h4>
                        <p class="fs-13 mb-0">Total Traffic In This Week</p>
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
                    <p class="mb-0 fs-18 fw-medium text-dark"><i class="ri-group-fill"></i> Buyers : <span
                            class="text-primary fw-bold">70</span></p>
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
                        <h4 class="card-title">Most Sales Location</h4>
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
                            <a href="javascript:void(0);" class="dropdown-item">Canada</a>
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
                                style="left: 0% !important; top: -50px !important;">Canada</p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">|</p>
                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">71.1%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-75 position-relative overflow-visible"
                            role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">USA </p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">| </p>
                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">67.0%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-50 position-relative overflow-visible"
                            role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">Brazil</p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">|</p>
                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">53.9%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-25 position-relative overflow-visible"
                            role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">Russia</p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">| </p>

                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">49.2%</p>
                        </div>
                        <div class="progress-bar bg-primary bg-opacity-10 position-relative overflow-visible rounded-end"
                            role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0"
                            aria-valuemax="100">
                            <p class="progress-value text-start text-dark mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -50px !important;">China </p>
                            <p class="progress-value text-start text-light mb-0 mt-1 fs-14 fw-medium"
                                style="left: 0% !important; top: -30px !important;">| </p>

                            <p class="mb-0  text-start ps-1 ps-lg-2 text-white fs-14">38.8%</p>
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
                                <img src="/images/properties/p-9.jpg" class="d-block w-100 rounded" alt="img-6">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/properties/p-7.jpg" class="d-block w-100 rounded" alt="img-7">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/properties/p-8.jpg" class="d-block w-100 rounded" alt="img-5">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/properties/p-6.jpg" class="d-block w-100 rounded" alt="img-">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/properties/p-10.jpg" class="d-block w-100 rounded" alt="img-5">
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
                    <p class="text-muted fw-medium fs-15 mb-0"><span class="text-dark me-1">Total Property Seals :
                        </span>5,746</p>
                    <div>
                        <a href="#!" class="btn btn-primary btn-sm">View More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title">Latest Transaction</h4>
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
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th style="width: 20px;">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck1">
                                            <label class="form-check-label" for="customCheck1"></label>
                                        </div>
                                    </th>
                                    <th>Purchase ID</th>
                                    <th>Buyer Name</th>
                                    <th>Invoice</th>
                                    <th>Purchase Date</th>
                                    <th>Total Amount</th>
                                    <th>Payment Method</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck2">
                                            <label class="form-check-label" for="customCheck2">&nbsp;</label>
                                        </div>
                                    </td>
                                    <td><a href="javascript: void(0);" class="text-dark fw-medium">#XY1234</a> </td>
                                    <td><img src="/images/users/avatar-3.jpg" class="avatar-sm rounded-circle me-2"
                                            alt="..."> Sarah L. Carter</td>
                                    <td>EN-7890</td>
                                    <td> 15 Feb, 2024</td>
                                    <td> $62,000 </td>
                                    <td> Visa </td>
                                    <td> <span class="badge bg-warning-subtle text-warning py-1 px-2 fs-12">Pending</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#!" class="btn btn-light btn-sm"><i
                                                    class="iconoir-eye fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-primary btn-sm"><i
                                                    class="iconoir-edit-pencil  fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck3">
                                            <label class="form-check-label" for="customCheck3">&nbsp;</label>
                                        </div>
                                    </td>
                                    <td><a href="javascript: void(0);" class="text-dark fw-medium">#AB9876</a> </td>
                                    <td><img src="/images/users/avatar-4.jpg" class="avatar-sm rounded-circle me-2"
                                            alt="..."> David T. Williams</td>
                                    <td>UX-1234</td>
                                    <td> 22 Mar, 2023</td>
                                    <td> $58,450 </td>
                                    <td> PayPal </td>
                                    <td> <span class="badge bg-info-subtle text-info py-1 px-2 fs-12">In Progress</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#!" class="btn btn-light btn-sm"><i
                                                    class="iconoir-eye fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-primary btn-sm"><i
                                                    class="iconoir-edit-pencil  fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck4">
                                            <label class="form-check-label" for="customCheck4">&nbsp;</label>
                                        </div>
                                    </td>
                                    <td><a href="javascript: void(0);" class="text-dark fw-medium">#JK2321</a> </td>
                                    <td><img src="/images/users/avatar-5.jpg" class="avatar-sm rounded-circle me-2"
                                            alt="..."> Emma P. Clarkson</td>
                                    <td>RB-5002</td>
                                    <td> 30 Nov, 2023</td>
                                    <td> $12,750 </td>
                                    <td> American Express </td>
                                    <td> <span class="badge bg-danger-subtle text-danger py-1 px-2 fs-12">Failed</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#!" class="btn btn-light btn-sm"><i
                                                    class="iconoir-eye fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-primary btn-sm"><i
                                                    class="iconoir-edit-pencil  fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck5">
                                            <label class="form-check-label" for="customCheck5">&nbsp;</label>
                                        </div>
                                    </td>
                                    <td><a href="javascript: void(0);" class="text-dark fw-medium">#LM5642</a> </td>
                                    <td><img src="/images/users/avatar-6.jpg" class="avatar-sm rounded-circle me-2"
                                            alt="..."> John S. Brooks</td>
                                    <td>LO-7812</td>
                                    <td> 19 Dec, 2023</td>
                                    <td> $22,300 </td>
                                    <td> Stripe </td>
                                    <td> <span
                                            class="badge bg-success-subtle text-success py-1 px-2 fs-12">Completed</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#!" class="btn btn-light btn-sm"><i
                                                    class="iconoir-eye fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-primary btn-sm"><i
                                                    class="iconoir-edit-pencil  fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck6">
                                            <label class="form-check-label" for="customCheck6">&nbsp;</label>
                                        </div>
                                    </td>
                                    <td><a href="javascript: void(0);" class="text-dark fw-medium">#OP2310</a> </td>
                                    <td><img src="/images/users/avatar-7.jpg" class="avatar-sm rounded-circle me-2"
                                            alt="..."> Olivia M. Garcia</td>
                                    <td>FL-2345</td>
                                    <td> 10 Jan, 2024</td>
                                    <td> $88,600 </td>
                                    <td> Visa </td>
                                    <td> <span class="badge bg-warning-subtle text-warning py-1 px-2 fs-12">Pending</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#!" class="btn btn-light btn-sm"><i
                                                    class="iconoir-eye fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-primary btn-sm"><i
                                                    class="iconoir-edit-pencil  fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck7">
                                            <label class="form-check-label" for="customCheck7">&nbsp;</label>
                                        </div>
                                    </td>
                                    <td><a href="javascript: void(0);" class="text-dark fw-medium">#UV5749</a> </td>
                                    <td><img src="/images/users/avatar-8.jpg" class="avatar-sm rounded-circle me-2"
                                            alt="..."> James R. Hill</td>
                                    <td>KT-9873</td>
                                    <td> 05 Jan, 2024</td>
                                    <td> $49,900 </td>
                                    <td> Mastercard </td>
                                    <td> <span
                                            class="badge bg-success-subtle text-success py-1 px-2 fs-12">Completed</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#!" class="btn btn-light btn-sm"><i
                                                    class="iconoir-eye fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-primary btn-sm"><i
                                                    class="iconoir-edit-pencil  fs-18"></i></a>
                                            <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script-bottom')
    @vite(['resources/js/pages/dashboard.js'])
@endsection
