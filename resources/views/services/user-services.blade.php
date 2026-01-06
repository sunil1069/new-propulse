@extends('layouts.vertical', ['title' => 'Purchased Services List', 'subTitle' => 'Services'])

@section('content')
    
<div id="responseMessage"></div>
<!--<div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-0">
                    <div class="row justify-content-between">
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                   <form action="{{ route('purchased-services') }}" class="app-search d-none d-md-block me-auto"
								   id="permissionsSearchForm">
                                        <div class="position-relative">
                                            <input type="text" name="search" id="permissions_search"class="form-control" 
											placeholder="Search purchased services"
                                                autocomplete="off" value="{{request()->get('search')}}">
                                            <iconify-icon icon="solar:magnifer-broken"
                                                class="search-widget-icon" id="searchIcon"></iconify-icon>
                                        </div>
                                    </form>
                                </div>
                               
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-md-end mt-3 mt-md-0">
                                
                                 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>-->
    <div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                <div>
                    <h4 class="card-title">All Purchased Services</h4>
                </div>
                <div class="text-md-end">
                    {{-- Optional Action Buttons Here --}}
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>#</th>
                                <th>Service Name</th>
                                <th>Duration</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <!--<th>Action</th>-->
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($userServices) > 0)
                                @foreach($userServices as $index => $service)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $service->service->name ?? 'N/A' }}</td>
                                        <td>
                                            {{ $service->service->duration_value ?? '-' }}
                                            {{ ucfirst($service->service->duration_unit ?? '') }}
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($service->start_date)->format('d M Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($service->end_date)->format('d M Y') }}</td>
                                        <td>{{ number_format($service->amount_paid_usd, 2) }} UGX</td>
                                        <td>
                                            <span class="badge bg-{{ $service->status === 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($service->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $service->payment_status === 'succeeded' ? 'success' : 'danger' }}">
                                                {{ ucfirst($service->payment_status) }}
                                            </span>
                                        </td>
                                        <!--<td>
                                            <div class="d-flex gap-2">
                                                <a href="{{route('purchased-service-details')}}?id={{$service->id}}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="View Details">
                                                    <i class="iconoir-eye"></i>
                                                </a>
                                            </div>
                                        </td>-->
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="text-center text-muted">No services purchased yet.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            @if(method_exists($userServices, 'links'))
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        {{ $userServices->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
