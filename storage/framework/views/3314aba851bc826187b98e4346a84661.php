<?php $__env->startSection('title', 'Revenue Overview'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Revenue Overview</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item active">Revenue</li>
    </ol>

    <!-- Total Revenue -->
    <div class="revenue-stats">
        <div class="row align-items-center">
            <div class="col-md-8">
                <small><i class="fas fa-chart-line me-1"></i> Total Revenue</small>
                <h2>Rp. <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></h2>
                <p class="mb-0">
                    <i class="fas fa-calendar me-1"></i>
                    All time revenue from completed orders
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="<?php echo e(route('admin.revenue.detail')); ?>" class="btn btn-light">
                    <i class="fas fa-arrow-right me-1"></i> View Details
                </a>
            </div>
        </div>
    </div>

    <hr>

    <!-- Quick Stats -->
    <div class="row mb-4 mt-2">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-number">Rp. <?php echo e(number_format($stats['today'], 0, ',', '.')); ?></div>
                <div class="stat-label">Today's Revenue</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-week"></i></div>
                <div class="stat-number">Rp. <?php echo e(number_format($stats['this_week'], 0, ',', '.')); ?></div>
                <div class="stat-label">This Week</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-week"></i></div>
                <div class="stat-number">Rp. <?php echo e(number_format($stats['this_month'], 0, ',', '.')); ?></div>
                <div class="stat-label">This Month</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-week"></i></div>
                <div class="stat-number">Rp. <?php echo e(number_format($stats['this_year'], 0, ',', '.')); ?></div>
                <div class="stat-label">This Year</div>
            </div>
        </div>
    </div>

    <!-- Monthly Revenue Chart -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-chart-bar me-1"></i>
            Monthly Revenue (Last 12 Months)
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Revenue by Payment Method -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-credit-card me-1"></i>
                    Revenue by Payment Method
                </div>
                <div class="card-body">
                    <?php if($revenueByPayment->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Payment Method</th>
                                        <th>Revenue</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $revenueByPayment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $percentage = $totalRevenue > 0 ? ($item->total / $totalRevenue * 100) : 0;
                                        ?>
                                        <tr>
                                            <td>
                                                <span class="payment-method-badge <?php echo e($item->payment_method ?? 'unknown'); ?>">
                                                    <?php echo e(ucfirst(str_replace('_', ' ', $item->payment_method ?? 'Unknown'))); ?>

                                                </span>
                                            </td>
                                            <td>Rp. <?php echo e(number_format($item->total, 0, ',', '.')); ?></td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" 
                                                         role="progressbar" 
                                                         style="width: <?php echo e($percentage); ?>%"
                                                         aria-valuenow="<?php echo e($percentage); ?>" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        <?php echo e(number_format($percentage, 1)); ?>%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-inbox fa-2x text-muted"></i>
                            <p class="text-muted">No payment data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-history me-1"></i>
                    Recent Transactions
                    <a href="<?php echo e(route('admin.revenue.detail')); ?>" class="btn btn-sm btn-primary float-end">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    <?php if($recentTransactions->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <a href="<?php echo e(route('admin.orders.show', $transaction)); ?>">
                                                #<?php echo e($transaction->order_number); ?>

                                            </a>
                                        </td>
                                        <td><?php echo e($transaction->customer_name ?? 'Guest'); ?></td>
                                        <td>Rp. <?php echo e(number_format($transaction->total, 0, ',', '.')); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-inbox fa-2x text-muted"></i>
                            <p class="text-muted">No transactions found</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Monthly Revenue Chart
        const ctx = document.getElementById('monthlyRevenueChart').getContext('2d');
        const chartLabels = <?php echo json_encode($chartLabels, 15, 512) ?>;
        const chartData = <?php echo json_encode($chartData, 15, 512) ?>;
        
        // Default labels jika kosong
        const labels = chartLabels.length > 0 ? chartLabels : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const data = chartData.length > 0 ? chartData : [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: data,
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                    hoverBackgroundColor: 'rgba(13, 110, 253, 0.9)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp. ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp. ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/revenue/index.blade.php ENDPATH**/ ?>