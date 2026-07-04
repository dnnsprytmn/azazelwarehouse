

<?php $__env->startSection('title', 'Orders Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4">

        
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Orders</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Orders</li>
                    </ol>
                </nav>
            </div>
            <span class="badge bg-primary fs-6 px-3 py-2">
                <?php echo e($counts['all']); ?> Total Orders
            </span>
        </header>

        
        <div class="card mb-3">
            <div class="card-body py-3">
                <div class="row g-2 align-items-center">
                    
                    <div class="col-lg-8">
                        <nav aria-label="Order status filter">
                            <div class="d-flex flex-wrap gap-1">
                                <?php $__currentLoopData = [
            'all' => ['label' => 'All', 'color' => 'secondary'],
            'pending' => ['label' => 'Pending', 'color' => 'warning'],
            'processing' => ['label' => 'Processing', 'color' => 'info'],
            'shipped' => ['label' => 'Shipped', 'color' => 'primary'],
            'completed' => ['label' => 'Completed', 'color' => 'success'],
            'cancelled' => ['label' => 'Cancelled', 'color' => 'danger'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $cfg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('admin.orders.index', array_merge(request()->only('search'), ['status' => $key]))); ?>"
                                        class="btn btn-sm <?php echo e($status === $key ? 'btn-' . $cfg['color'] : 'btn-outline-' . $cfg['color']); ?>"
                                        aria-current="<?php echo e($status === $key ? 'page' : 'false'); ?>">
                                        <?php echo e($cfg['label']); ?>

                                        <span class="badge bg-white text-dark ms-1"><?php echo e($counts[$key]); ?></span>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </nav>
                    </div>
                    
                    <div class="col-lg-4">
                        <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" role="search">
                            <input type="hidden" name="status" value="<?php echo e($status); ?>">
                            <div class="input-group">
                                <label for="orderSearch" class="visually-hidden">Search orders</label>
                                <input id="orderSearch" type="search" class="form-control" name="search"
                                    value="<?php echo e($search); ?>" placeholder="Search order, customer...">
                                <button class="btn btn-primary" type="submit" aria-label="Search">
                                    <i class="fas fa-search" aria-hidden="true"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card mb-4">
            <header class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-shopping-cart me-1" aria-hidden="true"></i> Orders List
                    <?php if($search): ?>
                        — <small class="text-muted">results for "<strong><?php echo e($search); ?></strong>"</small>
                    <?php endif; ?>
                </span>
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Payment</th>
                                <th class="text-center" width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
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
                                    <td>
                                        <span title="<?php echo e($order->created_at->format('d M Y H:i')); ?>">
                                            <?php echo e($order->created_at->locale('id')->isoFormat('D MMM YY')); ?>

                                        </span>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp. <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?php echo e($order->status_badge); ?>">
                                            <?php echo e(ucfirst($order->status)); ?>

                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?php echo e($order->payment_status_badge); ?>">
                                            <?php echo e(ucfirst($order->payment_status)); ?>

                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>"
                                                class="btn btn-sm btn-outline-info" title="View">
                                                <i class="fas fa-eye" aria-hidden="true"></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.orders.print', $order)); ?>"
                                                class="btn btn-sm btn-outline-secondary" title="Print" target="_blank"
                                                rel="noopener">
                                                <i class="fas fa-print" aria-hidden="true"></i>
                                            </a>
                                            <form action="<?php echo e(route('admin.orders.destroy', $order)); ?>" method="POST"
                                                onsubmit="return confirm('Hapus order ini? Stok akan dikembalikan.')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block" aria-hidden="true"></i>
                                        <h5>No orders found</h5>
                                        <p class="text-muted">
                                            <?php if($search): ?>
                                                No results for "<?php echo e($search); ?>"
                                            <?php else: ?>
                                                No orders yet
                                            <?php endif; ?>
                                        </p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if($orders->hasPages()): ?>
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing <?php echo e($orders->firstItem()); ?>–<?php echo e($orders->lastItem()); ?> of <?php echo e($orders->total()); ?>

                    </small>
                    <?php echo e($orders->appends(request()->query())->links('pagination::bootstrap-5')); ?>

                </footer>
            <?php endif; ?>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>