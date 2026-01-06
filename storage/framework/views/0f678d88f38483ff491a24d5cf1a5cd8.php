

<?php $__env->startSection('content'); ?>

<div class="sectionWrap">
    <div class="row grid16">

        <?php $__currentLoopData = $monthlyReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="earningBlockWrap">

                <div class="earningBlockHead">
                    <div class="month"><?php echo e($report->month_name); ?></div>

                    <div class="dropdown">
                        <button class="table-iconBtn dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="icon-v-dots"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item view-report"
                                   href="#"
                                   data-month="<?php echo e($report->month); ?>"
                                   data-month-name="<?php echo e($report->month_name); ?>"
                                   data-year="<?php echo e($report->year); ?>"
                                   data-amount="<?php echo e($report->total_amount); ?>"
                                   data-bookings="<?php echo e($report->total_bookings); ?>"
                                   data-bs-toggle="modal"
                                   data-bs-target="#viewReportModal">
                                    <i class="icon-eye1"></i> View Report
                                </a>

                            </li>
                        </ul>
                    </div>
                </div>

                <div class="earningBlockBody">
                    <div class="price">
                        <?php echo e($currencySymbol); ?> <?php echo e(number_format($report->total_amount,0)); ?>

                    </div>

                    <div class="priceScaleWrap">
                        <div class="priceScaleCircle">
                            <i class="icon-chart"></i>
                            <?php echo e($report->total_bookings); ?> bookings
                        </div>
                        <div class="text">in <?php echo e($report->year); ?></div>
                    </div>
                </div>

            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</div>


 <div class="modal fade" id="viewReportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-w-930 modal-dialog-centered ">
      <div class="modal-content">

        <div class="modal-header modal-header-dark">
          <div class="modal-header-title">
            <h5 id="modalTitle">Month Report</h5>
            <p>Lorem ipsum is placeholder text commonly used in the graphic</p>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          
          <div class="mTitleWrap">
              <div class="mTitleBlock">
                <h5>Overview</h5>  
              </div>
              
          </div>

          <div class="row">
            <div class="col-lg-4">
              <div class="m-earningReportBlock">
                <div class="icon"><i class="icon-te"></i></div>
                <div class="cont">
                  <h6>Total Earned</h6>
                  <h2 id="modalTotalEarned">¥ 0</h2>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="m-earningReportBlock">
                <div class="icon"><i class="icon-tnb"></i></div>
                <div class="cont">
                  <h6>Total Night Booked</h6>
                  <h2 id="modalTotalBookings">0</h2>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="m-earningReportBlock">
                <div class="icon"><i class="icon-night-stay"></i></div>
                <div class="cont">
                  <h6>Average Night Stay</h6>
                  <h2>0</h2>
                </div>
              </div>
            </div>
          </div>

          <div class="mTitleWrap">
              <div class="mTitleBlock">
                <h5 id="modalMonthSummary">Month Summary</h5>  
              </div>

            <div class="dropdown">
                <button class="btn btn-export btnDropdown dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="icon-export iconLeft"></i> Export
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item export-link" data-type="csv" href="#">CSV</a></li>
                  <li><a class="dropdown-item export-link" data-type="excel" href="#">Excel</a></li>
                  <li><a class="dropdown-item export-link" data-type="pdf" href="#">PDF</a></li>
                </ul>
              </div>
          </div>
            
          <div class="summryTableWrap responsive-table ">
            <table class="table">
              <thead>
                <tr>
                  <th colspan="2">Summary Details</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Summary</td>
                  <td class="color-org">Earnings</td>
                </tr>
                <tr>
                  <td>Gross Earnings</td>
                  <td><strong id="modalGrossEarnings">¥ 0</strong></td>
                </tr>
                <tr>
                  <td>Adjustments</td>
                  <td>0</td>
                </tr>
                <tr>
                  <td>Service Fee</td>
                  <td><strong>0</strong></td>
                </tr>
                <tr>
                  <td>Tax Withheld</td>
                  <td><strong>0</strong></td>
                </tr>
                <tr>
                  <td>Total Pay</td>
                  <td><strong id="modalTotalPay">¥ 0</strong></td>

                </tr>
              </tbody>
            </table>
            </div>
        </div>
      </div>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script-bottom'); ?>
<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.view-report');
    if (!btn) return;

    const monthName = btn.dataset.monthName;
    const year = btn.dataset.year;
    const amount = Number(btn.dataset.amount);
    const bookings = btn.dataset.bookings;

    // Modal main title
    document.getElementById('modalTitle').innerText =
        monthName + ' ' + year + ' Report';

    // Month summary title (THIS PART)
    document.getElementById('modalMonthSummary').innerText =
        monthName + ' ' + year + ' Month Summary';

    // Overview
    document.getElementById('modalTotalEarned').innerText =
        '¥ ' + amount.toLocaleString();

    document.getElementById('modalTotalBookings').innerText =
        bookings;

    // Summary
    document.getElementById('modalGrossEarnings').innerText =
        '¥ ' + amount.toLocaleString();

    document.getElementById('modalTotalPay').innerText =
        '¥ ' + amount.toLocaleString();
});
</script>

<script>
let selectedMonth = null;
let selectedYear = null;

document.addEventListener('click', function (e) {

    const viewBtn = e.target.closest('.view-report');
    if (viewBtn) {
        selectedMonth = viewBtn.dataset.month;
        selectedYear  = viewBtn.dataset.year;
    }

    const exportBtn = e.target.closest('.export-link');
    if (!exportBtn) return;

    const type = exportBtn.dataset.type;

    const url = `<?php echo e(route('earnings.export')); ?>`
        + `?month=${selectedMonth}`
        + `&year=${selectedYear}`
        + `&type=${type}`;

    window.location.href = url;
});
</script>




<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.vertical', ['title' => 'Earnings Reports'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/reports/earnings.blade.php ENDPATH**/ ?>