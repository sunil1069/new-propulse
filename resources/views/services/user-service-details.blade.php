@extends('layouts.vertical', ['title' => 'Show Purchase Service Details', 'subTitle' => 'Service'])

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between">
                    <div class="col-lg-6">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <h4 class="card-title mb-0">Service Purchase Details</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="text-md-end mt-3 mt-md-0">
                            <a href="{{ route('purchased-services') }}" class="card-title mb-0">
                                <i class="ri-arrow-left-line"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h5 class="mb-4">Service Info</h5>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <strong>Service Name:</strong>
                        <span class="text-muted">{{ $userService->service->name ?? 'N/A' }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Category:</strong>
                        <span class="text-muted">{{ $userService->service->category ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <strong>Duration:</strong>
                        <span class="text-muted">
                            {{ $userService->service->duration_value ?? '-' }} 
                            {{ ucfirst($userService->service->duration_unit ?? '-') }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>Billing Cycle:</strong>
                        <span class="text-muted">{{ ucfirst($userService->service->billing_cycle) }}</span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <strong>Start Date:</strong>
                        <span class="text-muted">{{ \Carbon\Carbon::parse($userService->start_date)->format('d M Y') }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>End Date:</strong>
                        <span class="text-muted">{{ \Carbon\Carbon::parse($userService->end_date)->format('d M Y') }}</span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <strong>Amount Paid:</strong>
                        <span class="text-muted">${{ number_format($userService->amount_paid_usd, 2) }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Currency:</strong>
                        <span class="text-muted">{{ strtoupper($userService->currency ?? 'usd') }}</span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <strong>Payment Status:</strong>
                        <span class="text-muted text-capitalize">{{ $userService->payment_status }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        <span class="text-muted text-capitalize">{{ $userService->status }}</span>
                    </div>
                </div>

                @if(!empty($userService->service->description))
                <div class="row mb-2">
                    <div class="col-12">
                        <strong>Description:</strong>
                        <p class="text-muted">{{ $userService->service->description }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
