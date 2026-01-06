<?php $__env->startSection('content'); ?>
<?php if($user_type === 'host'): ?>

<style>
.page-title-box{
    display: none;
}
.table .badge {
    font-size: 14px;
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
                        <div class="price"><span class="currencySymbol"><?php echo e($currencySymbol); ?></span> <?php echo e(number_format($totalRevenue, 0)); ?></div>
                        <div class="revenueRatio"><?php echo e(number_format($revenueChangePercent,2)); ?>%<span class="<?php echo e($revenueChangePercent >= 0 ? 'icon-arrow-long-up' : 'icon-arrow-long-down'); ?>"></span> <div class="rationGraph"><div id="trChart"></div></div></div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                    <div class="lastView"><strong><?php echo e($revenueChangeAmount >=0 ? '+' : '-'); ?><?php echo e($currencySymbol); ?> <?php echo e(number_format(abs($revenueChangeAmount),0)); ?></strong> From last month</div>
                    <a href="<?php echo e(route('reports.earnings')); ?>" target="_blank">View More</a>

                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle">Total Bookings</div>
                    <div class="revenueCardPricingBlock">
                        <div class="price"><?php echo e($totalBookings); ?></div>
                        <div class="revenueRatio"><?php echo e(number_format($bookingChangePercent,2)); ?>%<span class="<?php echo e($bookingChangePercent >= 0 ? 'icon-arrow-long-up' : 'icon-arrow-long-down'); ?>"></span> <div class="rationGraph"><div id="TotalBookingChart"></div></div></div>
                    </div>
                </div>
                        <div class="revenueCardFooter">
                    <div class="lastView"><strong><?php echo e($bookingChangeAmount >=0 ? '+' : '-'); ?><?php echo e(number_format(abs($bookingChangeAmount),0)); ?></strong> From last month</div>
                    <a href="#">View More</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="revenueCard">
                <div class="revenueCardBody">
                    <div class="revenueCardTitle">Total Property</div>
                    <div class="revenueCardPricingBlock">
                        <div class="price"><?php echo e($propertyCount); ?></div>
                        <div class="revenueRatio"><?php echo e(number_format($propertyPercentageChange,2)); ?>%<span class="<?php echo e($propertyPercentageChange >= 0 ? 'icon-arrow-long-up' : 'icon-arrow-long-down'); ?>"></span> <div class="rationGraph"><div id="TotalPropertyChart"></div></div> </div>
                    </div>
                </div>
                <div class="revenueCardFooter">
                    <div class="lastView"><strong><?php echo e($propertyPercentageChange >=0 ? '+' : '-'); ?><?php echo e(number_format(abs($propertyPercentageChange),2)); ?>%</strong> From last month</div>
                    <a href="#">View More</a>
                </div>
            </div>
        </div>
    </div>

    <div class="upComingVisitorBlock">
        <div class="upComingVisitorWrap">
            <div class="img"><img src="<?php echo e(asset('/images/properties/p-9.jpg')); ?>" class="d-block w-100 rounded" alt="img-6"></div>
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
                        <p><?php echo e(now()->startOfYear()->format('M j, Y')); ?> - <?php echo e(now()->endOfYear()->format('M j, Y')); ?></p>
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
                            <span class="labelText labelRed">Revenue</span>
                            <span class="labelText labelBlue">Bookings</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mt-4 DashCard">
                <div class="card-header br-b-0 ">
                    <div class="dateTitle">
                        <h5 class="theme-color fw-700">Total Earnings this month</h5>
                        <div class="teText">
                            <div class="price"><?php echo e($currencySymbol); ?> <?php echo e(number_format($revenueThisMonth, 0)); ?></div>
                            <div class="priceScale"><i class="icon-chart"></i><?php echo e(number_format($revenueChangePercent,2)); ?>%</div>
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


    <div class="card p-0 mt-4 DashCard mb-4">
        
        <div class="card-header">
            <div class="card-title">
                <h5 class="mb-0 fs-17">All Transaction <span class="theme-color">[<?php echo e($transactions->total()); ?>]</span></h5>
            </div>
            <div class="btnWrap">
                <div class="dateSelect">
                <select id="transactionFilter" class="form-select">
                    <option value="all" selected>All</option>
                    <option value="last_month">Last Month</option>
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

        <div id="transactionsCard"></div>
        
    </div>
    </div>
	<?php elseif(($user_type ==='agent')||($user_type ==='developer')): ?>
	<div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 ">Total Listings</h4>
                            <p class="text-muted fw-medium fs-22 mb-0"><?php echo e($totalListings); ?> Unit</p>
                        </div>
                        <div>
                           <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 ">Active Listings</h4>
                            <p class="text-muted fw-medium fs-22 mb-0"><?php echo e($activeListings); ?> Unit</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
					
                </div>
            </div>
        </div>		
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 ">Pending Approval</h4>
                            <p class="text-muted fw-medium fs-22 mb-0"><?php echo e($pendingListings); ?> Unit</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                               <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>

       <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 ">Total Guests</h4>
                            <p class="text-muted fw-medium fs-22 mb-0"><?php echo e($totalLeads); ?> Guests</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                               <iconify-icon icon="solar:home-broken"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
    </div>
	<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script-bottom'); ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
      <script>

document.addEventListener('DOMContentLoaded', function () {
    const monthlyRevenue = <?php echo json_encode($monthlyRevenue, 15, 512) ?>;
    const monthlyBookings = <?php echo json_encode($monthlyBookings, 15, 512) ?>;
    const revenueSparkline = <?php echo json_encode($revenueSparkline, 15, 512) ?>;

    const bookingChangePercent = <?php echo e($bookingChangePercent); ?>;
    const propertyChangePercent = <?php echo e($propertyPercentageChange); ?>;
    const revenueChangePercent = <?php echo e($revenueChangePercent); ?>;

    const sparklineEl = document.querySelector('#trChart');
    if (sparklineEl) {
        const revenueSparklineOptions = {
            chart: {
                type: 'bar',
                height: 40,
                width: 32,
                sparkline: { enabled: true },
                toolbar: { show: false }
            },
            grid: { padding: { left: 0, right: 0 } },
            series: [{ data: revenueSparkline.length ? revenueSparkline : [0, 0, 0, 0] }],
            plotOptions: {
                bar: {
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
        new ApexCharts(sparklineEl, revenueSparklineOptions).render();
    }

    const bookingRadialEl = document.querySelector('#TotalBookingChart');
    if (bookingRadialEl) {
        const options = {
            chart: { type: 'radialBar', height: 32, width: 32, sparkline: { enabled: true }, toolbar: { show: false } },
            series: [Math.min(Math.abs(bookingChangePercent), 100)],
            plotOptions: {
                radialBar: {
                    hollow: { size: '70%' },
                    track: { background: '#E036EC', strokeWidth: '100%' },
                    dataLabels: { show: false }
                }
            },
            colors: [bookingChangePercent >= 0 ? '#E036EC' : '#dc3545']
        };
        new ApexCharts(bookingRadialEl, options).render();
    }

    const propertyRadialEl = document.querySelector('#TotalPropertyChart');
    if (propertyRadialEl) {
        const options = {
            chart: { type: 'radialBar', height: 32, width: 32, sparkline: { enabled: true }, toolbar: { show: false } },
            series: [Math.min(Math.abs(propertyChangePercent), 100)],
            plotOptions: {
                radialBar: {
                    hollow: { size: '70%' },
                    track: { background: '#ECB536', strokeWidth: '100%' },
                    dataLabels: { show: false }
                }
            },
            colors: [propertyChangePercent >= 0 ? '#ECB536' : '#dc3545']
        };
        new ApexCharts(propertyRadialEl, options).render();
    }

    const revenueByMonthEl = document.querySelector('#yearChart');
    if (revenueByMonthEl) {
        const options = {
            chart: { type: 'line', height: 260, toolbar: { show: false }, background: 'transparent' },
            series: [
                { name: 'Revenue', data: monthlyRevenue, color: '#ff29ff' },
                { name: 'Bookings', data: monthlyBookings, color: '#3a7bff' }
            ],
            stroke: { width: 2, curve: 'straight' },
            markers: { size: 0 },
            grid: {
                borderColor: '#cccccc',
                strokeDashArray: 4,
                yaxis: { lines: { show: true } },
                xaxis: { lines: { show: false } }
            },
            xaxis: {
                categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                labels: { style: { colors: '#fff' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: { colors: '#fff' },
                    formatter: val => Number(val).toLocaleString()
                }
            },
            legend: { show: false }
        };

        new ApexCharts(revenueByMonthEl, options).render();
    }

    const monthlyEarningsEl = document.querySelector('#EarningChart');
    if (monthlyEarningsEl) {
        const options = {
            chart: { type: 'bar', height: 260, background: 'transparent', toolbar: { show: false } },
            series: [{ name: 'Revenue', data: monthlyRevenue, color: 'rgba(233,109,77,0.26)' }],
            dataLabels: { enabled: false },
            plotOptions: {
                bar: { barHeight: '100%', barWidth: '100%', columnWidth: '22px', borderRadius: 5, horizontal: false, barPadding: 0, barMargin: 0 }
            },
            colors: ['rgba(233,109,77,0.26)', '#E96D4D'],
            grid: { borderColor: 'rgba(255,255,255,0.35)', padding: { left: 0, right: 0 }, strokeDashArray: 4 },
            xaxis: {
                categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                labels: { style: { colors: '#ffffff' } },
                axisTicks: { show: false },
                axisBorder: { show: false }
            },
            yaxis: {
                labels: {
                    style: { colors: '#ffffff' },
                    formatter: (val) => Number(val).toLocaleString()
                }
            },
            legend: { show: false }
        };

        new ApexCharts(monthlyEarningsEl, options).render();
    }
});



</script>



<script>
document.addEventListener('DOMContentLoaded', function () {

    function loadTransactions(url = null) {
        const range = document.getElementById('transactionFilter').value;
        const baseUrl = url ?? "<?php echo e(route('home.transactions.home')); ?>";

        const finalUrl = new URL(baseUrl, window.location.origin);
        finalUrl.searchParams.set('range', range);

        fetch(finalUrl.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('transactionsCard').innerHTML = html;
        });
    }

    // Initial load → ALL
    loadTransactions();

    // Filter change
    document.getElementById('transactionFilter')
        .addEventListener('change', function () {
            loadTransactions();
        });

    // Pagination click
    document.addEventListener('click', function (e) {
        const link = e.target.closest('.pagination a');
        if (link) {
            e.preventDefault();
            loadTransactions(link.href);
        }
    });

});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vertical', ['title' => 'Dashboard', 'subTitle' => 'Dashboard'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/index.blade.php ENDPATH**/ ?>