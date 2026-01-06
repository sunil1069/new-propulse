<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; }
        h2 { margin-bottom: 5px; }
    </style>
</head>
<body>

<h2>Earnings Report – <?php echo e($month); ?>/<?php echo e($year); ?></h2>

<p><strong>Total Earnings:</strong> ¥ <?php echo e(number_format($total, 2)); ?></p>

<table>
    <thead>
        <tr>
            <th>Host Name</th>
            <th>Booking Code</th>
            <th>Property Title</th>
            <th>Date</th>
            <th>Amount (¥)</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $txn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($txn->host_name); ?></td>
            <td><?php echo e($txn->booking_code); ?></td>
            <td><?php echo e($txn->property_title); ?></td>
            <td><?php echo e(\Carbon\Carbon::parse($txn->created_at)->format('Y-m-d')); ?></td>
            <td><?php echo e(number_format($txn->amount_cents / 100, 2)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

</body>
</html>
<?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/reports/pdf/earningsPdf.blade.php ENDPATH**/ ?>