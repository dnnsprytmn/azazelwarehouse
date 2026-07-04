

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
            <div class="card-body">
                
                <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" role="search" id="orderFilterForm">
                    <input type="hidden" name="status" value="<?php echo e($status); ?>">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fas fa-search"></i>
                                </span>
                                <label for="orderSearch" class="visually-hidden">Search orders</label>
                                <input id="orderSearch" type="search" class="form-control" name="search"
                                    value="<?php echo e($search); ?>" placeholder="Search by order ID or customer...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="orderSort" class="visually-hidden">Sort by</label>
                            <select id="orderSort" class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="latest" <?php echo e(request('sort', 'latest') == 'latest' ? 'selected' : ''); ?>>Latest
                                </option>
                                <option value="oldest" <?php echo e(request('sort') == 'oldest' ? 'selected' : ''); ?>>Oldest</option>
                                <option value="highest" <?php echo e(request('sort') == 'highest' ? 'selected' : ''); ?>>Highest Total
                                </option>
                                <option value="lowest" <?php echo e(request('sort') == 'lowest' ? 'selected' : ''); ?>>Lowest Total
                                </option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1" aria-hidden="true"></i> Search
                            </button>
                            <?php if($search || $status !== 'all' || request('sort', 'latest') !== 'latest'): ?>
                                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-secondary ms-1">
                                    <i class="fas fa-times me-1" aria-hidden="true"></i> Clear
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        
        <nav class="mb-3" aria-label="Order status filter">
            <div class="order-status-pills">
                <?php $__currentLoopData = [
            'all' => ['label' => 'Semua', 'dot' => '#6c757d'],
            'pending' => ['label' => 'Pending', 'dot' => '#ffc107'],
            'processing' => ['label' => 'Processing', 'dot' => '#17a2b8'],
            'shipped' => ['label' => 'Shipped', 'dot' => '#0d6efd'],
            'completed' => ['label' => 'Completed', 'dot' => '#28a745'],
            'cancelled' => ['label' => 'Cancelled', 'dot' => '#dc3545'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $cfg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('admin.orders.index', array_merge(request()->only('search', 'sort'), ['status' => $key]))); ?>"
                        class="status-pill"
                        style="border-color:<?php echo e($cfg['dot']); ?>;color:<?php echo e($status === $key ? '#fff' : $cfg['dot']); ?>;background:<?php echo e($status === $key ? $cfg['dot'] : '#fff'); ?>;"
                        aria-current="<?php echo e($status === $key ? 'page' : 'false'); ?>">
                        <span class="status-dot"
                            style="background:<?php echo e($status === $key ? 'rgba(255,255,255,0.7)' : $cfg['dot']); ?>;"></span>
                        <?php echo e($cfg['label']); ?>

                        <strong><?php echo e($counts[$key]); ?></strong>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </nav>

        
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
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <div class="empty-state__icon">
                                                <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                                            </div>
                                            <h5 class="empty-state__title">
                                                <?php if($search): ?>
                                                    Pesanan tidak ditemukan
                                                <?php else: ?>
                                                    Belum ada pesanan
                                                <?php endif; ?>
                                            </h5>
                                            <p class="empty-state__text">
                                                <?php if($search): ?>
                                                    Tidak ada hasil untuk "<strong><?php echo e($search); ?></strong>"
                                                <?php elseif($status !== 'all'): ?>
                                                    Tidak ada pesanan dengan status <strong><?php echo e(ucfirst($status)); ?></strong>
                                                <?php else: ?>
                                                    Pesanan dari pelanggan akan muncul di sini
                                                <?php endif; ?>
                                            </p>
                                            <?php if($search || $status !== 'all'): ?>
                                                <a href="<?php echo e(route('admin.orders.index')); ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-times me-1" aria-hidden="true"></i> Clear filter
                                                </a>
                                            <?php endif; ?>
                                        </div>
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