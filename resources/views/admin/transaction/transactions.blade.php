@extends('admin.layout.vertical', ['title' => 'Transaction', 'subTitle' => 'Real Estate'])

@section('content')
<style>
.card-footer .pagination {
    display: none !important;
}
</style>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Transactions List</h4>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            This Month
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Download</a>
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Export</a>
                            <!-- item-->
                            <a href="#!" class="dropdown-item">Import</a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="transactionsTable" class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <!-- <th style="width: 20px;">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck1">
                                            <label class="form-check-label" for="customCheck1"></label>
                                        </div>
                                    </th> -->
                                    <th>Transactions ID</th>
                                    <th>Customer Photo & Name</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Agent Name</th>
                                    <th>Invested Property</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                              @if(count($transactions)>0)
                               @foreach ($transactions as $transaction)
                                <tr>
                                    <td>
                                        <a href="#!">TXN-{{ $transaction->id }}</a>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                           
                                            <span>{{ $transaction->booking->guest->full_name ?? 'Unknown Guest' }}</span>
                                        </div>
                                    </td>

                                    <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') }}</td>

                                    <td>${{ number_format($transaction->amount_cents / 100, 2) }}</td>

                                    <td>
                                        <span class="d-flex align-items-center gap-1">
                                            
                                           <img src="{{ asset('assets/card/visa.png') }}" width="30">
                                            {{ strtoupper($transaction->provider) }} Card
                                        </span>
                                    </td>

                                    <td>{{ $transaction->agent_name ?? '—' }}</td>

                                    <td>{{ $transaction->property_name ?? $transaction->property_address ?? '—' }}</td>

                                    <td>
                                        <span class="badge 
                                            @if($transaction->status === 'succeeded') bg-success
                                            @elseif($transaction->status === 'pending') bg-warning
                                            @else bg-danger
                                            @endif">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#" class="btn btn-light btn-sm"><i class="iconoir-eye fs-18"></i></a>
                                            <a href="#" class="btn btn-soft-primary btn-sm"><i class="iconoir-edit-pencil fs-18"></i></a>
                                            <a href="#" class="btn btn-soft-danger btn-sm"><i class="iconoir-trash fs-18"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach

                              @endif

                            </tbody>
                        </table>
                                <div class="d-flex justify-content-center mt-3">
                                {{ $transactions->links('pagination::bootstrap-5') }}
                                </div>
                    </div>
                   
                </div>

                <div class="card-footer">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-end mb-0">
                            <li class="page-item"><a class="page-link" href="javascript:void(0);">Previous</a></li>
                            <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
                            <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                            <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                            <li class="page-item"><a class="page-link" href="javascript:void(0);">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="TransactionsViewModal" tabindex="-1" aria-labelledby="TransactionsViewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="card border-0 mb-0 shadow-none">
                        <div class="card-body p-0 pb-3">
                            <div class="d-flex align-items-center gap-3">
                                <a href="#!" class="rounded-circle">
                                    <div class="position-relative">
                                        <img src="/images/users/avatar-2.jpg" alt=""
                                            class="avatar-md rounded-circle flex-shrink-0 img-thumbnail">
                                        <span class="position-absolute bottom-0 end-0  rounded-circle">
                                            <span class=""><i
                                                    class="ri-verified-badge-fill fs-18 align-bottom text-primary bg-light rounded-circle"></i></span>
                                        </span>
                                    </div>
                                </a>
                                <div>
                                    <a href="#!" class="text-dark fw-semibold fs-18">Ray C. Nichols</a>
                                    <p class="mb-0">raycnichols@teleworm.us</p>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge bg-primary-subtle text-primary py-1 px-2 fs-12">Premium</span>
                                </div>
                            </div>
                            <div class="p-3 bg-primary bg-gradient rounded-4 mt-4 border border-light border-2 shadow-sm">
                                <div class="d-flex align-items-center">
                                    <img src="/images/chip.png" alt="" class="avatar">
                                    <div class="ms-auto">
                                        <img src="/images/card/mastercard.svg" alt="" class="avatar">
                                    </div>
                                </div>
                                <div class="mt-5">

                                    <h4 class="text-white d-flex gap-2"><span class="text-white-50">XXXX</span> <span
                                            class="text-white-50">XXXX</span> <span class="text-white-50">XXXX</span> 3467
                                    </h4>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-4">
                                    <div>
                                        <p class="text-white-50 mb-2">Holder Name</p>
                                        <h4 class="mb-0 text-white">Ray C. Nichols</h4>
                                    </div>
                                    <div>
                                        <p class="text-white-50 mb-2">Valid</p>
                                        <h4 class="mb-0 text-white">05/26</h4>
                                    </div>
                                    <img src="/images/contactless-payment.png" alt="" class="img-fluid">
                                </div>
                            </div>
                            <div class="mt-4">
                                <h4 class="text-dark fw-medium">Transactions History (2)</h4>
                                <div class="d-flex align-items-center gap-3 mt-3 border p-2 rounded">
                                    <div class="avatar bg-primary bg-opacity-10 rounded">
                                        <iconify-icon icon="solar:square-transfer-horizontal-bold"
                                            class="fs-28 text-primary avatar-title"></iconify-icon>
                                    </div>
                                    <div>
                                        <p class="mb-1 text-dark fw-medium fs-15">Michael A. Miner</p>
                                        <p class="text-muted mb-0">michaelminer@dayrep.com</p>
                                    </div>
                                    <div class="ms-auto">
                                        <p class="mb-1 fs-16 text-dark fw-medium">$13,987 <span><i
                                                    class="ri-checkbox-circle-line text-success ms-1"></i></span></p>
                                        <p class="mb-0 fs-13">TXN-341220</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-3 mt-3 border p-2 rounded">
                                    <div class="avatar bg-primary bg-opacity-10 rounded">
                                        <iconify-icon icon="solar:square-transfer-horizontal-bold"
                                            class="fs-28 text-primary avatar-title"></iconify-icon>
                                    </div>
                                    <div>
                                        <p class="mb-1 text-dark fw-medium fs-15">Theresa T. Brose</p>
                                        <p class="text-muted mb-0">theresbrosea@dayrep.com</p>
                                    </div>
                                    <div class="ms-auto">
                                        <p class="mb-1 fs-16 text-dark fw-medium">$2,710 <span><i
                                                    class="ri-checkbox-circle-line text-success ms-1"></i></span></p>
                                        <p class="mb-0 fs-13">TXN-836451</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card-footer border-top px-1">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="mb-0 fs-15">Total Amount</p>
                                </div>
                                <div>
                                    <p class="mb-0 text-primary fw-semibold fs-16">$16,697</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('.table').DataTable({
   paging: false,
   info: false,
   searching: false
});

 </script>   
@endsection
