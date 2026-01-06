@extends('admin.layout.vertical', ['title' => 'Orders', 'subTitle' => 'Real Estate'])

@section('content')
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

@endpush


  <style>
    .page-heading{
        font-size: 19px;
        font-weight: bold;
        margin: 0px;
    }
    .sub-hedaing{
        font-size: 15px;
        opacity: 0.79;
    }
    .nav-tabs{
      gap: 20px;
    }
    .nav-tabs .nav-link{
      border: none;
      color: #565656;
      font-size: 15px;
      font-weight: 400;
      padding: 10px;
    }
    .nav-tabs .nav-link.active{
      color: #7F2900;
      border: none;
      border-bottom: 2px solid #7F2900 !important;
      font-weight: 600;
    }
    

  
  
    .text-guest{
      color: #D62222 !important;
      font-weight: 600 !important;
    }
    a.table-link{
      color: #365EBB;
      font-size: 15px;
      font-weight: 500;
      text-decoration: none;
    }
    a.table-link:hover{ text-decoration: underline; }
    .badge{
      padding: 7px 16px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 400;
      line-height: 1;
    }
    .badge.completed{
        background: #17A52D1C;
        border: 0.5px solid #15A52D;
        color: #17A52D;
    }
    .badge.upcoming{
        background: #FDAD3542;
        border: 0.5px solid #E29049;
        color: #E29049;
    }
    .badge.cancelled{
        background: #E71B1B1A ;
        border: 0.5px solid #E71B1B;
        color: #E71B1B;
    }
    .card-footer p{
      margin: 0;
      font-size: 14px;
      opacity: 0.5;
    }
    .action-btn{
        background: inherit;
        border: none;
        font-size: 15px;
    }
    .pagination .page-link{
      background: #00000012;
      border: none;
      color: #4A4A4A;
      font-size: 14px;
      font-weight: 400;
      border-radius: 3px;
      min-width: 38px;
      text-align: center;
    }
    .pagination .page-item.active .page-link{
      background: #A95006;
      color: #fff;
    }
    .pagination .page-item.disabled .page-link{
       background: #00000008;
       border-radius: 3px;
       opacity: 0.54;
    }

    .modal-header{
      background: #1A0B07;
    border-radius: 5px 5px 0px 0px;
    color: #ffffff;
    padding: 28px 27px 28px 38px;
    }
    .modal-header h5{
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }
    .modal-header p{
        margin: 0;
        font-size: 14px;
        opacity: 0.79;
    }
    .modal-header button{
      position: absolute;
    background: #EFEFEF;
    border-radius: 5px;
    color: #000;
    font-size: 20px;
    border: none;
    padding: 0px 8px 2px;
    top: 27px;
    right: 27px;
    }
    .modal-body{
      padding: 33px 30px 10px 38px;
      min-width: 930px;
    }
    .reason-part{
      background: #F6B8B83D ;
      border: 1px solid #F14D4D69;
      border-radius: 4px;
      color: #D21F1F;
      font-size: 17px;
      font-weight: 600;
      padding: 10px 15px;
    }
    .note-part{
      background: #DBDBDB3D;
      border: 1px solid #70707052;
      border-radius: 4px;
      padding: 12px 20px;
      color: #000;
      font-size: 16px;
    }
    .note-part strong{
      font-weight: 600;
      font-size: 17px;
      color: #D6A70D;
    }
    .sec-title{
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 20px 0 10px 0;
    }
    .sec-title h5{
      margin: 0;
      font-size: 18px;
      font-weight: 700;
    }
    .sec-title button{
      background: #170A04;
      border-radius: 5px;
      color: #FFFFFF;
      padding: 8px 15px;
      border: none;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .modal-table thead tr th{
      background: #7F2900 0% 0% no-repeat padding-box;
      border-radius: 4px 4px 0px 0px;
      color: #FFFFFF;
      font-size: 16px;
      font-weight: 600;
      padding: 16px 0 12px 20px;
      }
      .modal-table tbody tr td{
        font-size: 16px;
        min-width: 220px;
      }.date-color{
        color: #EC1E1E;
      }
      .guest-part{
        color: #D6A70D;
        font-weight: 600;
      }
      .btnWrap-row{
        display: flex;
        gap: 10px;
        margin: 10px 0 0 0;
      }
      .btnWrap-row button{
            background: #170A04;
    border-radius: 5px;
    color: #FFFFFF;
    padding: 14px 16px;
    border: none;
    font-size: 15px;
    /* align-items: stretch; */
    width: 33%;
    margin: 0 0 30px;
      }
      .table-row .tableWrap{
        display: flex;
        gap: 30px;
      }


      .common-question {
        border-top: 1px solid #CBCBCBCC;
      }
      .cq-title {
        font-size: 22px;
        font-weight: 700;
        color: #7F2900;
        margin-bottom: 20px;
        padding: 13px 0;
      }
      .cq-box {
        background: #FAF7F3;
        border: 1px dashed #C88951;
        border-radius: 6px;
        padding: 18px 20px;
        margin-bottom: 15px;
      }

      .cq-box h5 {
        font-size: 18px;
        font-weight: 600;
        color: #000;
        margin-bottom: 6px;
      }

      .cq-box p {
        font-size: 15px;
        margin: 0;
        color: #333;
      }

      .read-more {
        color: #D26A00;
        font-weight: 600;
        cursor: pointer;
      }


.booking-date {
    padding-right: 36px;
    cursor: pointer;
}

.booking-date::-webkit-calendar-picker-indicator {
    position: absolute;
    right: 10px;
    cursor: pointer;
    opacity: 1;
}
  </style>



<div class="secBlock">
  
   <ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $activeTab == 'all' ? 'active' : '' }}"
           href="{{ route('admin.booking.list', ['tab' => 'all']) }}">
            All [{{ $counts['all'] ?? 0 }}]
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ $activeTab == 'upcoming' ? 'active' : '' }}"
           href="{{ route('admin.booking.list', ['tab' => 'upcoming']) }}">
            Upcoming [{{ $counts['upcoming'] ?? 0 }}]
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ $activeTab == 'completed' ? 'active' : '' }}"
           href="{{ route('admin.booking.list', ['tab' => 'completed']) }}">
            Completed [{{ $counts['completed'] ?? 0 }}]
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ $activeTab == 'cancelled' ? 'active' : '' }}"
           href="{{ route('admin.booking.list', ['tab' => 'cancelled']) }}">
            Cancelled [{{ $counts['cancelled'] ?? 0 }}]
        </a>
    </li>
</ul>


    <div class="card">
      <div class="card-header">
       @php
        $titles = [
            'all'       => 'All Reservations',
            'upcoming'  => 'Upcoming Reservations',
            'completed' => 'Completed Reservations',
            'cancelled' => 'Cancelled Reservations',
          ];
      @endphp

        <div class="card-title">
            <h5 class="mb-0 fs-17">{{ $titles[$activeTab] ?? 'All Reservations' }} <span class="theme-color"> [{{ $counts[$activeTab] ?? 0 }}]</span></h5>
        </div>

        <div class="btnWrap">
          <div class="dropdown">
    <button class="btn btn-outline-dark sm dropdown-toggle"
            data-bs-toggle="dropdown"
            aria-expanded="false">
        <i class="icon-calender me-2"></i> Date
    </button>

    <div class="dropdown-menu dropdown-menu-end p-3"
         style="min-width:260px;"
         onclick="event.stopPropagation();">

        <!-- FROM DATE -->
        <div class="mb-2">
            <label class="form-label small">From</label>
            <div class="position-relative">
                <input type="date"
                       class="form-control form-control-sm booking-date"
                       id="from_date">
            </div>
        </div>

        <!-- TO DATE -->
        <div class="mb-2">
            <label class="form-label small">To</label>
            <div class="position-relative">
                <input type="date"
                       class="form-control form-control-sm booking-date"
                       id="to_date">
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="d-flex gap-2 mt-2">
            <button type="button"
                    class="btn btn-sm btn-dark flex-grow-1"
                    id="applyDateFilter">
                Apply
            </button>

            <button type="button"
                    class="btn btn-sm btn-outline-secondary flex-grow-1"
                    id="resetDateFilter">
                Reset
            </button>
        </div>

    </div>
</div>



          <div class="dropdown">
              <button class="btn btn-outline-dark sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="icon-calender me-2"></i> Filter
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="{{ url('admin/orders?tab=all') }}">All</a></li>
                  <li><a class="dropdown-item" href="{{ url('admin/orders?tab=upcoming') }}">Upcoming</a></li>
                  <li><a class="dropdown-item" href="{{ url('admin/orders?tab=completed') }}">Completed</a></li>
                  <li><a class="dropdown-item" href="{{ url('admin/orders?tab=cancelled') }}">Cancelled</a></li>
              </ul>
          </div>


          <div class="dropdown">
              <button class="btn btn-dark sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="icon-export me-2"></i> Export
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
               <li> <a class="dropdown-item"
                    href="{{ route('admin.orders.export.csv', [
                          'tab' => request('tab', 'all'),
                          'from_date' => request('from_date'),
                          'to_date' => request('to_date'),
                    ]) }}">
                    CSV
                  </a></li>
                <li>
                  <a class="dropdown-item" href="{{ route('admin.orders.export.excel', [
                      'tab' => request('tab','all'),
                      'from_date' => request('from_date'),
                      'to_date' => request('to_date')
                  ]) }}">
                      Excel
                  </a>
              </li>
                <li> <a class="dropdown-item" href="{{ route('admin.orders.export.pdf', request()->query()) }}">
                  PDF
              </a></li>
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
              <th>Guests</th>
              <th>Listing</th>
              <th>Booked Date</th>
              <th>Checked-In</th>
              <th>Checked-Out</th>
              <th>Code</th>
              <th>Status</th>
              <th class="px-0">Payment</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
          @if(count($bookinglist) >0)
                @foreach($bookinglist as $bookinglists)
                <tr>
        
        <td>{{ $loop->iteration }}</td>    
                                    <td>{{ $bookinglists->guest ? $bookinglists->guest->full_name : '-' }}</td>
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
                                        <span class="badge bg-{{ $badgeClass }}  fs-11">
                                            {{ $bookinglists->status }}
                                        </span>
                               </td>
                             <td>¥ {{number_format($bookinglists->subtotal_cents / 100, 2)}}</td>      
        
                                                <td>
                                                  <div class="tableActionWrap">
                                                    <a href="#!" class="table-iconBtn"><i class="icon-eye1"></i></a>
                                                    <a href="{{route('booking.edit', $bookinglists->id)}}" class="table-iconBtn"><i class="icon-edit fs-18"></i></a>
                                                    <!-- <a href="#!" class="btn btn-soft-danger btn-sm"><i
                                                    class="iconoir-trash fs-18"></i></a> -->
                                                    @if(!in_array($bookinglists->status, ['CANCELED_BY_GUEST','CANCELED_BY_HOST']))
                                                    <input type="hidden" id="by" value="host">
                                                    <button type="button" class="table-iconBtn cancel" data-url="{{ route('booking.cancel', $bookinglists->id) }}"><i class="icon-delete fs-18"></i></button>
                                                @endif
                                                  </div>
                                        <div class="d-flex gap-2">
                                        </div>
                                    </td>
                         </tr>

            @endforeach   
            @endif
          </tbody>
        </table>
      </div>
      </div>

      

      <div class="card-footer">
        <div class="listingPaageiWrap">
          <div class="totlaPages">Showing 1 to 6 of 28 entries</div>
          {{ $bookinglist->links('pagination::bootstrap-5') }}
        </div>
        
      </div>
    </div>
  </div>
  <div class="modal fade" id="reservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header" >
          <div>
            <h5>Reservations Details</h5>
            <p>Lorem ipsum is placeholder text commonly used in the graphic
            </p>
          </div>
          <button>&times;</button>
        </div>

        <div class="modal-body">
          <div class="reason-part" >
            <i class="bi bi-x-circle me-2"></i>
            Cancelled by Guest
          </div>

          <div class="">

            <div class="sec-title">
              <h5>Reservations Details</h5>
              <button><i class="bi bi-download"></i> Export</button>
            </div>

            <table class="table table-bordered modal-table">
              <thead>
                <tr>
                  <th colspan="2">Guest Details</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Name</td>
                  <td>Hyungyin</td>
                </tr>
                <tr>
                  <td>Location</td>
                  <td>Private 1 DK Apartment - Impares Imazato 403 Evolve (4 minutes walk from Imazato Subway)</td>
                </tr>
                <tr>
                  <td>Date</td>
                  <td class="date-color">20/11/2025 - 25/11/2025</td>
                </tr>
                <tr>
                  <td>Days</td>
                  <td>6 Days</td>
                </tr>
                <tr>
                  <td>Guest</td>
                  <td class="guest-part">2 Adult</td>
                </tr>
                <tr>
                  <td>Total Pay</td>
                  <td><strong>¥ 2,800</strong></td>
                </tr>
              </tbody>
            </table>

            <div class="note-part" >
              <strong>Note -</strong> These dates are open for other guests to book
            </div>

            <table class="table table-bordered modal-table pt-3">
              <thead>
                <tr>
                  <th colspan="2">About</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Ratings & Review</td>
                  <td>2 review</td>
                </tr>
                <tr>
                  <td>Identit</td>
                  <td>Verified</td>
                </tr>
                <tr>
                  <td>Joined In</td>
                  <td class="date-color">2025</td>
                </tr>
                <tr>
                  <td>Lives In</td>
                  <td>Incheon, South Korea</td>
                </tr>
                <tr>
                  <td>Language</td>
                  <td>Japanese & Korean</td>
                </tr>
              </tbody>
            </table>

            <table class="table table-bordered modal-table pt-3">
              <thead>
                <tr>
                  <th colspan="2">Booking Details</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Guests</td>
                  <td>2 Adult</td>
                </tr>
                <tr>
                  <td>Check-in</td>
                  <td>20/11/2025</td>
                </tr>
                <tr>
                  <td>Check-out</td>
                  <td>25/11/2025</td>
                </tr>
                <tr>
                  <td>Booking Date</td>
                  <td>28/10/2025</td>
                </tr>
                <tr>
                  <td>Confirmation Code </td>
                  <td>HMBT738G</td>
                </tr>
                <tr>
                  <td>Cancellation Policy</td>
                  <td>Moderate</td>
                </tr>
              </tbody>
            </table>

            <div class="btnWrap-row">
              <button>Go To Message</button>
              <button>Go To Calendar</button>
              <button>Go To Special Offers</button>
            </div>

            <div class="table-row">
              <h5>Payment Details</h5>
              <div class="tableWrap">
                <table class="table table-bordered modal-table pt-3">
                  <thead>
                    <tr>
                      <th colspan="2">Guest Paid</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>¥ 0 x 4 Nights </td>
                      <td><strong>¥ 0</strong></td>
                    </tr>
                    <tr>
                      <td>Guest Service Fee</td>
                      <td><strong>¥ 0</strong></td>
                    </tr>
                    <tr>
                      <td><strong>Total</strong></td>
                      <td><strong>¥ 0</strong></td>
                    </tr>
                  </tbody>
                </table>

                <table class="table table-bordered modal-table pt-3">
                  <thead>
                    <tr>
                      <th colspan="2">Host Payment</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>4 night room fee</td>
                      <td><strong>¥ 0</strong></td>
                    </tr>
                    <tr>
                      <td>Host Service Fee</td>
                      <td><strong>¥ 0</strong></td>
                    </tr>
                    <tr>
                      <td><strong>Total</strong></td>
                      <td><strong>¥ 0</strong></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="btnWrap-row mb-3">
              <button>Transaction History</button>
              <button>Report this Guest</button>
              <button>Go To History</button>
            </div>

            <div class="common-question">
              <h4 class="cq-title">Common Question</h4>

              <div class="cq-box">
                <h5>Refund Your Guest</h5>
                <p>
                  How hosts refund guests depends on whether it’s during or after their check-in 
                  or start time. <span class="read-more">Read More</span>
                </p>
              </div>

              <div class="cq-box">
                <h5>If your guest cancels their reservation</h5>
                <p>
                  If your guest cancels their reservation, we’ll notify you and automatically 
                  unblock the dates on your calendar so you can host other guests. 
                  <span class="read-more">Read More</span>
                </p>
              </div>

              <div class="cq-box">
                <h5>Your payout if a guest cancels</h5>
                <p>
                  Sometimes, things don’t go according to plan and a guest needs to cancel. 
                  But what happens to your payout? If your guest cancels: If they cancel either 
                  before or after a tri… <span class="read-more">Read More</span>
                </p>
              </div>
            </div>

          </div>
        </div>


      </div>
    </div>
  </div>


  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script>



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

document.getElementById('applyDateFilter').onclick = function () {
    let from = document.getElementById('from_date').value;
    let to   = document.getElementById('to_date').value;

    if (!from || !to) {
        alert('Select both dates');
        return;
    }

    window.location.href =
        "{{ url('admin/orders') }}?from_date=" + from + "&to_date=" + to;
};
document.getElementById('resetDateFilter').onclick = function () {
    document.getElementById('from_date').value = '';
    document.getElementById('to_date').value = '';

    window.location.href = "{{ url('admin/orders') }}";
};
 </script>    
@endsection
