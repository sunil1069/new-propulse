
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
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $txn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($transactions->firstItem() + $loop->index); ?></td>
                            <td><?php echo e(optional($txn->booking->property->user)->name ?? '-'); ?></td>
                            <td><?php echo e($txn->created_at->format('d/m/Y')); ?></td>
                            <td>
                                <strong><?php echo e($currencySymbol); ?> <?php echo e(number_format($txn->amount_cents / 100, 0)); ?></strong>
                            </td>
                            <td><?php echo e(ucfirst($txn->provider ?? '-')); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($txn->status === 'succeeded' ? 'green' : 'warning'); ?>">
                                    <?php echo e(ucfirst($txn->status)); ?>

                                </span>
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
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No transactions found
                            </td>
                        </tr>
                        <?php endif; ?>
                        </tbody>

                </table>
            </div>
        </div>
        <div class="card-footer">
            <div class="listingPaageiWrap d-flex justify-content-between align-items-center">

                <div class="totlaPages">
                    Showing
                    <?php echo e($transactions->firstItem() ?? 0); ?>

                    to
                    <?php echo e($transactions->lastItem() ?? 0); ?>

                    of
                    <?php echo e($transactions->total()); ?>

                    entries
                </div>

                <div>
                    <?php echo e($transactions->links('pagination::bootstrap-5')); ?>

                </div>

            </div>
        </div><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/partials/transactions.blade.php ENDPATH**/ ?>