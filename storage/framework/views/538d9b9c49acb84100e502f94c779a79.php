<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4">

        
        <div class="dashboard-welcome mt-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h2 class="welcome-title mb-1">
                        Halo, <span><?php echo e(Auth::guard('admin')->user()->name); ?></span>! 👋
                    </h2>
                    <p class="welcome-sub mb-0">Here's what's happening with your store today.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="badge-role">
                        <?php echo e(ucfirst(str_replace('_', ' ', Auth::guard('admin')->user()->role ?? 'admin'))); ?>

                    </span>
                    <span class="date-badge">
                        <i class="fas fa-calendar-alt me-1" aria-hidden="true"></i>
                        <?php echo e(now()->locale('id')->isoFormat('D MMM YYYY')); ?>

                    </span>
                </div>
            </div>
        </div>

        
        <div class="row stats-row g-3 mt-2">
            <div class="col-xl-3 col-md-6">
                <div class="stats-card bg-warning">
                    <div class="stats-icon" aria-hidden="true"><i class="fas fa-box"></i></div>
                    <div class="stats-content">
                        <div class="stats-number"><?php echo e(number_format($totalProducts)); ?></div>
                        <div class="stats-label">Total Products</div>
                    </div>
                    <div class="stats-footer">
                        <a href="<?php echo e(route('admin.products.index')); ?>">View Products</a>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card bg-danger">
                    <div class="stats-icon" aria-hidden="true"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stats-content">
                        <div class="stats-number"><?php echo e(number_format($totalOrders)); ?></div>
                        <div class="stats-label">Total Orders</div>
                    </div>
                    <div class="stats-footer">
                        <a href="<?php echo e(route('admin.orders.index')); ?>">View Orders</a>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card bg-success">
                    <div class="stats-icon" aria-hidden="true"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stats-content">
                        <div class="stats-number">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></div>
                        <div class="stats-label">Total Revenue</div>
                    </div>
                    <div class="stats-footer">
                        <a href="<?php echo e(route('admin.revenue.index')); ?>">View Revenue</a>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card bg-primary">
                    <div class="stats-icon" aria-hidden="true"><i class="fas fa-users"></i></div>
                    <div class="stats-content">
                        <div class="stats-number"><?php echo e(number_format($totalAdmins)); ?></div>
                        <div class="stats-label">Total Admins</div>
                    </div>
                    <div class="stats-footer">
                        <?php if(Auth::guard('admin')->user()->role !== 'staff'): ?>
                            <a href="<?php echo e(route('admin.admins.index')); ?>">View Admins</a>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        <?php else: ?>
                            <span class="restricted"><i class="fas fa-lock me-1"></i> Restricted</span>
                            <i class="fas fa-lock" aria-hidden="true"></i>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row g-3 mb-3">
            <div class="col-xl-7">
                <div class="card h-100">
                    <header class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-chart-line me-2" aria-hidden="true"></i>Sales Overview</span>
                        <span class="badge bg-primary"><?php echo e(now()->subMonths(6)->format('M Y')); ?> –
                            <?php echo e(now()->format('M Y')); ?></span>
                    </header>
                    <div class="card-body">
                        <div style="position:relative; height:200px;">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card h-100">
                    <header class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-chart-pie me-2" aria-hidden="true"></i>Order Status</span>
                        <span class="badge bg-primary"><?php echo e(array_sum($statusData ?? [])); ?> Total</span>
                    </header>
                    <div class="card-body d-flex flex-column">
                        <div style="position:relative; height:180px;">
                            <canvas id="orderStatusChart"></canvas>
                        </div>
                        <div class="order-status-legend mt-2" id="statusLegend" role="list"></div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card mb-3">
            <header class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-receipt me-2" aria-hidden="true"></i>Recent Orders
                </span>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-primary">
                    View All <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </header>
            <div class="card-body p-0">
                <?php if($recentOrders->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th class="d-none d-md-table-cell">Date</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center" width="60"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-muted"><?php echo e($loop->iteration); ?></td>
                                        <td>
                                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>"
                                                class="fw-semibold text-decoration-none">
                                                #<?php echo e($order->order_number); ?>

                                            </a>
                                        </td>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($order->customer_name ?? 'Guest'); ?></div>
                                            <small class="text-muted"><?php echo e($order->customer_email); ?></small>
                                        </td>
                                        <td class="d-none d-md-table-cell text-muted">
                                            <?php echo e($order->created_at->locale('id')->isoFormat('D MMM YY')); ?>

                                        </td>
                                        <td class="text-end fw-semibold">
                                            Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                                        </td>
                                        <td class="text-center">
                                            <?php
                                                $sc =
                                                    [
                                                        'pending' => 'warning',
                                                        'processing' => 'info',
                                                        'shipped' => 'primary',
                                                        'completed' => 'success',
                                                        'cancelled' => 'danger',
                                                    ][$order->status ?? 'pending'] ?? 'secondary';
                                            ?>
                                            <span
                                                class="badge bg-<?php echo e($sc); ?>"><?php echo e(ucfirst($order->status ?? 'pending')); ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>"
                                                class="btn btn-sm btn-outline-info" title="View">
                                                <i class="fas fa-eye" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 d-block" aria-hidden="true"></i>
                        <p>No recent orders to display.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card mb-4">
            <header class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-box me-2" aria-hidden="true"></i>Recent Products
                </span>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-sm btn-outline-primary">
                    Manage <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </header>
            <div class="card-body p-0">
                <?php if($recentProducts->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th width="60">Img</th>
                                    <th>Name</th>
                                    <th class="text-end">Price</th>
                                    <th class="d-none d-md-table-cell">Added</th>
                                    <th class="text-center" width="60"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $recentProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-muted"><?php echo e($loop->iteration); ?></td>
                                        <td>
                                            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>"
                                                width="44" height="44"
                                                style="object-fit:cover;border-radius:8px;border:1px solid #e8eaed;">
                                        </td>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($product->name); ?></div>
                                            <small class="text-muted">#<?php echo e($product->id); ?></small>
                                        </td>
                                        <td class="text-end fw-semibold">
                                            Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                                        </td>
                                        <td class="d-none d-md-table-cell text-muted">
                                            <?php echo e($product->created_at->locale('id')->isoFormat('D MMM YY')); ?>

                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo e(route('admin.products.edit', $product)); ?>"
                                                class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-box fa-3x mb-3 d-block" aria-hidden="true"></i>
                        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Add First Product
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                /* ── Sales Line Chart ───────────────────── */
                const salesCtx = document.getElementById('salesChart').getContext('2d');
                const chartMonths = <?php echo json_encode($chartMonths, 15, 512) ?>;
                const chartSales = <?php echo json_encode($chartSales, 15, 512) ?>;

                new Chart(salesCtx, {
                    type: 'line',
                    data: {
                        labels: chartMonths.length ? chartMonths : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Sales Revenue',
                            data: chartSales.length ? chartSales : [0, 0, 0, 0, 0, 0],
                            backgroundColor: 'rgba(78,115,223,0.08)',
                            borderColor: 'rgba(78,115,223,1)',
                            borderWidth: 2.5,
                            pointBackgroundColor: 'rgba(78,115,223,1)',
                            pointBorderColor: '#fff',
                            pointRadius: 4,
                            fill: true,
                            tension: 0.35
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
                                    },
                                    boxWidth: 12
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: v => 'Rp ' + (v >= 1e6 ? (v / 1e6).toFixed(1) + 'jt' : v
                                        .toLocaleString('id-ID'))
                                }
                            }
                        }
                    }
                });

                /* ── Doughnut Chart ─────────────────────── */
                const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
                const statusLabels = <?php echo json_encode($statusLabels, 15, 512) ?>;
                const statusColors = <?php echo json_encode($statusColors, 15, 512) ?>;
                const statusData = <?php echo json_encode($statusData, 15, 512) ?>;
                const totalOrders = statusData.reduce((a, b) => a + b, 0);

                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusData,
                            backgroundColor: statusColors,
                            borderColor: '#fff',
                            borderWidth: 2,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: ctx => {
                                        const pct = totalOrders > 0 ? ((ctx.parsed / totalOrders) * 100)
                                            .toFixed(1) : 0;
                                        return `${ctx.label}: ${ctx.parsed} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    },
                    plugins: [{
                        id: 'centerText',
                        beforeDraw(chart) {
                            const {
                                ctx,
                                chartArea
                            } = chart;
                            const cx = (chartArea.left + chartArea.right) / 2;
                            const cy = (chartArea.top + chartArea.bottom) / 2;
                            const total = chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                            ctx.save();
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.font = 'bold 22px Poppins, sans-serif';
                            ctx.fillStyle = '#2d3436';
                            ctx.fillText(total, cx, cy - 8);
                            ctx.font = '12px Poppins, sans-serif';
                            ctx.fillStyle = '#6c757d';
                            ctx.fillText('Total Orders', cx, cy + 14);
                            ctx.restore();
                        }
                    }]
                });

                /* ── Legend ─────────────────────────────── */
                const leg = document.getElementById('statusLegend');
                leg.innerHTML = statusLabels.map((lbl, i) => {
                    const c = statusData[i];
                    const pct = totalOrders > 0 ? ((c / totalOrders) * 100).toFixed(1) : 0;
                    return `<div class="legend-item" role="listitem">
            <span class="legend-color" style="background:${statusColors[i]}"></span>
            ${lbl}: <strong>${c}</strong> <span class="text-muted">(${pct}%)</span>
        </div>`;
                }).join('');
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>