<?php $__env->startSection('title', 'Revenue Detail'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Revenue Detail</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.revenue.index')); ?>">Revenue</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>

    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" action="<?php echo e(route('admin.revenue.detail')); ?>" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="start_date" value="<?php echo e($startDate); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="end_date" value="<?php echo e($endDate); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Payment Method</label>
                <select class="form-select" name="payment_method">
                    <option value="all" <?php echo e($paymentMethod == 'all' ? 'selected' : ''); ?>>All Methods</option>
                    <?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($method); ?>" <?php echo e($paymentMethod == $method ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst(str_replace('_', ' ', $method))); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <a href="<?php echo e(route('admin.revenue.detail')); ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Total Filtered -->
    <div class="total-filtered">
        <div class="row align-items-center mt-2 mb-2">
            <div class="col-md-6">
                <small><i class="fas fa-money-bill-wave me-1"></i> Total Revenue (Filtered)</small>
                <h3>Rp. <?php echo e(number_format($totalFiltered, 0, ',', '.')); ?></h3>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="badge bg-light text-dark">
                    <i class="fas fa-calendar me-1"></i>
                    <?php echo e($startDate); ?> - <?php echo e($endDate); ?>

                </span>
                <span class="badge bg-light text-dark ms-2">
                    <i class="fas fa-list me-1"></i>
                    <?php echo e($transactions->total()); ?> Transactions
                </span>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Transaction List
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <strong>#<?php echo e($transaction->order_number); ?></strong>
                            </td>
                            <td><?php echo e($transaction->customer_name ?? 'Guest'); ?></td>
                            <td><?php echo e($transaction->created_at->locale('id')->isoFormat('D MMM YYYY HH:mm')); ?></td>
                            <td>
                                <span class="payment-method-badge <?php echo e($transaction->payment_method ?? 'unknown'); ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $transaction->payment_method ?? 'Unknown'))); ?>

                                </span>
                            </td>
                            <td>
                                <?php
                                    $statusClass = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                    ][$transaction->status ?? 'pending'] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?php echo e($statusClass); ?>">
                                    <?php echo e(ucfirst($transaction->status ?? 'Pending')); ?>

                                </span>
                            </td>
                            <td>
                                <strong>Rp. <?php echo e(number_format($transaction->total, 0, ',', '.')); ?></strong>
                            </td>
                            <td>
                                <a href="<?php echo e(route('admin.orders.show', $transaction)); ?>" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <h5>No transactions found</h5>
                                <p class="text-muted">Try adjusting your filters</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($transactions->hasPages()): ?>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Showing <?php echo e($transactions->firstItem() ?? 0); ?> to <?php echo e($transactions->lastItem() ?? 0); ?> 
                        of <?php echo e($transactions->total()); ?> results
                    </div>
                    <div>
                        <?php echo e($transactions->appends(request()->query())->links()); ?>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/revenue/detail.blade.php ENDPATH**/ ?>