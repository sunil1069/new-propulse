@extends('layouts.vertical', ['title' => 'Orders', 'subTitle' => 'Real Estate'])

@section('content')
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
@endpush


<style>
.card-footer .pagination {
    display: none !important;
}

.card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}


.table thead th {
    background: #f7f7f7 !important;
    font-weight: 600;
    padding: 14px 20px;
    font-size: 14px;
    white-space: nowrap !important;
}


.table tbody tr {
    border-bottom: 1px solid #eee;
    transition: 0.2s;
}


.table tbody tr:hover {
    background: #fafafa;
}


.table td {
    padding: 14px 20px;
    vertical-align: middle;
    font-size: 14px;
}


.badge {
    padding: 6px 10px;
    border-radius: 12px;
    font-size: 12px !important;
}


.table .btn {
    border-radius: 10px;
    padding: 6px 10px;
}


td:first-child, th:first-child {
    text-align: center;
    width: 60px;
}


td:nth-child(4) {
    font-weight: 600;
    color: #333;
}


.fs-15 {
    font-size: 15px;
    font-weight: 600;
}


td:nth-last-child(2) {
    font-weight: 600;
    color: #222;
}


</style>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                  
                    <div>
                        <h4 class="card-title">All Order List</h4>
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
                       <table class="table align-middle table-hover table-centered mb-0 modern-table">
                            <thead class="bg-light-subtle">
                                <tr>
                                     <th>SNo</th>
                                     <th>Name</th>
                                     <th>Guests</th>
                                     <th>Listing</th>
                                     <th>Booked Date</th>
                                     <th>Checked-in</th>
                                     <th>Checked-out</th>
                                     <th>Code</th>
                                     <th>Status</th>   
                                     <th>Payment</th>
                                     <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($bookinglist) >0)
                                @foreach($bookinglist as $bookinglists)
                                <tr>
                                    
                                    <td>{{ $loop->iteration }}</td>    
                                    <td>{{ $bookinglists->guest ? $bookinglists->guest->name : '-' }}</td>
                                    <td>{{ $bookinglists->guests}}</td>
                                    <td>{{ $bookinglists->property ? $bookinglists->property->title : '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bookinglists->created_at)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bookinglists->checkin_date)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bookinglists->checkout_date)->format('d/m/Y') }}</td>
                                    <td><span class="text-dark fw-medium fs-15">{{$bookinglists->code}}</span></td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'DRAFT' => 'secondary',
                                                'QUOTED' => 'info',
                                                'PENDING_APPROVAL' => 'warning',
                                                'ACCEPTED' => 'primary',
                                                'AWAITING_PAYMENT' => 'danger',
                                                'CONFIRMED' => 'success',
                                                'DECLINED' => 'dark',
                                                'EXPIRED' => 'secondary',
                                                'CANCELED_BY_GUEST' => 'warning',
                                                'CANCELED_BY_HOST' => 'warning',
                                                'COMPLETED' => 'success',
                                                'FAILED' => 'danger',
                                            ];
                                            $badgeClass = $statusColors[$bookinglists->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }} text-white fs-11">
                                            {{ $bookinglists->status }}
                                        </span>
                                    </td>
                                    <td>¥ {{number_format($bookinglists->subtotal_cents / 100, 2)}}</td>        
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#!" class="btn btn-light btn-sm"><i
                                                    class="iconoir-eye fs-18"></i></a>
                                            <a href="{{route('booking.edit', $bookinglists->id)}}" class="btn btn-soft-primary btn-sm"><i
                                                    class="iconoir-edit-pencil fs-18"></i></a>
                                            <!-- <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a> -->

                                                @if(!in_array($bookinglists->status, ['CANCELED_BY_GUEST','CANCELED_BY_HOST']))
                                                    <input type="hidden" id="by" value="host">
                                                    <button type="button" class="btn btn-soft-danger btn-sm text-dark cancel" data-url="{{ route('booking.cancel', $bookinglists->id) }}">
                                                        Cancel
                                                    </button>
                                                @endif
                                        </div>
                                    </td>
                                </tr>
                                 
                            @endforeach   
                            @endif
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-3">
                                {{ $bookinglist->links('pagination::bootstrap-5') }}
                         </div>
                    </div> <!-- end table-responsive -->
                </div>

                
            </div>
        </div>

    </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>


    $('.table').DataTable({
       paging: false,
       info: false,
       searching: false
    });

    $(document).on('click', '.cancel', function(e) {
        e.preventDefault();
        let url = $(this).data('url');
        let by = $('#by').val();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Cancel it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,  
                    type: 'POST', 
                    data: {
                        by: by,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire('Canceled!', 'Booking has been canceled.', 'success');
                        location.reload(); 
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);  
                    }
                });
            }
        });
    });

 </script>    
@endsection
