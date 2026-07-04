

<?php $__env->startSection('title', 'Order Detail — #' . $order->order_number); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4">

        
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Order Detail</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.orders.index')); ?>">Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">#<?php echo e($order->order_number); ?></li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('admin.orders.print', $order)); ?>" class="btn btn-outline-secondary" target="_blank"
                    rel="noopener">
                    <i class="fas fa-print me-1" aria-hidden="true"></i> Print
                </a>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Back
                </a>
            </div>
        </header>

        
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2" aria-hidden="true"></i>
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">

            
            <div class="col-lg-8">

                
                <article class="card mb-4">
                    <header class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-box me-2" aria-hidden="true"></i>Order Items</span>
                        <span class="badge bg-primary">
                            <?php echo e(collect(json_decode($order->items ?? '[]', true))->sum('quantity')); ?> item(s)
                        </span>
                    </header>
                    <div class="card-body p-0">
                        <?php $items = json_decode($order->items ?? '[]', true); ?>
                        <?php if(count($items) > 0): ?>
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?php echo e($item['name'] ?? 'Product'); ?></div>
                                            </td>
                                            <td class="text-center"><?php echo e($item['quantity'] ?? 1); ?></td>
                                            <td class="text-end">Rp. <?php echo e(number_format($item['price'] ?? 0, 0, ',', '.')); ?>

                                            </td>
                                            <td class="text-end fw-bold">
                                                Rp.
                                                <?php echo e(number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.')); ?>

                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                                <tfoot class="table-light">
                                    <?php if($order->shipping_cost > 0): ?>
                                        <tr>
                                            <td colspan="3" class="text-end text-muted">Shipping</td>
                                            <td class="text-end">Rp.
                                                <?php echo e(number_format($order->shipping_cost, 0, ',', '.')); ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">TOTAL</td>
                                        <td class="text-end fw-bold text-primary fs-5">
                                            Rp. <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-box-open fa-2x mb-2 d-block" aria-hidden="true"></i>
                                No items found
                            </div>
                        <?php endif; ?>
                    </div>
                </article>

                
                <article class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-user me-2" aria-hidden="true"></i>Customer & Shipping
                    </header>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <h6 class="text-muted text-uppercase small fw-bold mb-3">Customer</h6>
                                <dl class="mb-0">
                                    <dt class="text-muted small">Name</dt>
                                    <dd class="fw-semibold"><?php echo e($order->customer_name ?? 'Guest'); ?></dd>
                                    <dt class="text-muted small">Email</dt>
                                    <dd>
                                        <a href="mailto:<?php echo e($order->customer_email); ?>">
                                            <?php echo e($order->customer_email ?? '-'); ?>

                                        </a>
                                    </dd>
                                    <dt class="text-muted small">Phone</dt>
                                    <dd><?php echo e($order->customer_phone ?? '-'); ?></dd>
                                </dl>
                            </div>
                            <div class="col-sm-6">
                                <h6 class="text-muted text-uppercase small fw-bold mb-3">Shipping Address</h6>
                                <address class="mb-0">
                                    <?php if($order->shipping_address): ?>
                                        <?php echo e($order->shipping_address); ?><br>
                                    <?php endif; ?>
                                    <?php if($order->shipping_city): ?>
                                        <?php echo e($order->shipping_city); ?>

                                        <?php if($order->shipping_postal_code): ?>
                                            <?php echo e($order->shipping_postal_code); ?>

                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <?php if(!$order->shipping_address && !$order->shipping_city): ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </address>
                            </div>
                        </div>
                    </div>
                </article>

                
                <?php if($order->notes): ?>
                    <article class="card mb-4">
                        <header class="card-header">
                            <i class="fas fa-sticky-note me-2" aria-hidden="true"></i>Order Notes
                        </header>
                        <div class="card-body">
                            <p class="mb-0"><?php echo e($order->notes); ?></p>
                        </div>
                    </article>
                <?php endif; ?>

            </div>

            
            <aside class="col-lg-4">

                
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-info-circle me-2" aria-hidden="true"></i>Order Summary
                    </header>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted">Order ID</dt>
                            <dd class="col-7 fw-semibold">#<?php echo e($order->order_number); ?></dd>

                            <dt class="col-5 text-muted">Date</dt>
                            <dd class="col-7"><?php echo e($order->created_at->locale('id')->isoFormat('D MMM YYYY HH:mm')); ?></dd>

                            <dt class="col-5 text-muted">Status</dt>
                            <dd class="col-7">
                                <span class="badge bg-<?php echo e($order->status_badge); ?>">
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>
                            </dd>

                            <dt class="col-5 text-muted">Payment</dt>
                            <dd class="col-7">
                                <span class="badge bg-<?php echo e($order->payment_status_badge); ?>">
                                    <?php echo e(ucfirst($order->payment_status)); ?>

                                </span>
                            </dd>

                            <?php if($order->payment_method): ?>
                                <dt class="col-5 text-muted">Method</dt>
                                <dd class="col-7"><?php echo e(ucfirst(str_replace('_', ' ', $order->payment_method))); ?></dd>
                            <?php endif; ?>

                            <dt class="col-5 text-muted">Subtotal</dt>
                            <dd class="col-7">Rp. <?php echo e(number_format($order->subtotal, 0, ',', '.')); ?></dd>

                            <?php if($order->shipping_cost > 0): ?>
                                <dt class="col-5 text-muted">Shipping</dt>
                                <dd class="col-7">Rp. <?php echo e(number_format($order->shipping_cost, 0, ',', '.')); ?></dd>
                            <?php endif; ?>

                            <dt class="col-5 fw-bold">Total</dt>
                            <dd class="col-7 fw-bold text-primary fs-5">
                                Rp. <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                            </dd>
                        </dl>
                    </div>
                </div>

                
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-edit me-2" aria-hidden="true"></i>Update Order Status
                    </header>
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.orders.update-status', $order)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <div class="mb-3">
                                <label for="status" class="form-label">Order Status</label>
                                <select name="status" id="status" class="form-select">
                                    <?php $__currentLoopData = ['pending', 'processing', 'shipped', 'completed', 'cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($s); ?>"
                                            <?php echo e($order->status === $s ? 'selected' : ''); ?>>
                                            <?php echo e(ucfirst($s)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1" aria-hidden="true"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>

                
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-credit-card me-2" aria-hidden="true"></i>Update Payment
                    </header>
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.orders.update-payment', $order)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <div class="mb-3">
                                <label for="payment_status" class="form-label">Payment Status</label>
                                <select name="payment_status" id="payment_status" class="form-select">
                                    <?php $__currentLoopData = ['unpaid', 'paid', 'refunded']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ps): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($ps); ?>"
                                            <?php echo e($order->payment_status === $ps ? 'selected' : ''); ?>>
                                            <?php echo e(ucfirst($ps)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-save me-1" aria-hidden="true"></i> Update Payment
                            </button>
                        </form>
                    </div>
                </div>

                
                <div class="card mb-4 border-danger">
                    <header class="card-header bg-danger text-white">
                        <i class="fas fa-exclamation-triangle me-2" aria-hidden="true"></i>Danger Zone
                    </header>
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.orders.destroy', $order)); ?>" method="POST"
                            onsubmit="return confirm('Hapus order ini permanen? Stok akan dikembalikan.')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-1" aria-hidden="true"></i> Hapus Order
                            </button>
                        </form>
                    </div>
                </div>

            </aside>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>