<?php $__env->startSection('title', 'Customer Detail'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Customer Detail</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.customers.index')); ?>">Customers</a></li>
        <li class="breadcrumb-item active"><?php echo e($customer->customer_name ?? 'Guest'); ?></li>
    </ol>
    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Customer Profile -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body customer-profile">
                    <div class="avatar-large">
                        <?php echo e(strtoupper(substr($customer->customer_name ?? 'G', 0, 2))); ?>

                    </div>
                    <h4 class="customer-name"><?php echo e($customer->customer_name ?? 'Guest'); ?></h4>
                    <p class="customer-email"><?php echo e($customer->customer_email); ?></p>
                    <?php if($customer->customer_phone): ?>
                        <p><i class="fas fa-phone me-2"></i><?php echo e($customer->customer_phone); ?></p>
                    <?php endif; ?>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="number"><?php echo e($customer->total_orders); ?></div>
                                <div class="label">Total Orders</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="number">Rp. <?php echo e(number_format($customer->total_spent, 0, ',', '.')); ?></div>
                                <div class="label">Total Spent</div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-start">
                        <p><strong>First Order:</strong> <?php echo e(\Carbon\Carbon::parse($customer->first_order)->locale('id')->isoFormat('dddd, D MMMM YYYY')); ?></p>
                        <p><strong>Last Order:</strong> <?php echo e(\Carbon\Carbon::parse($customer->last_order)->locale('id')->isoFormat('dddd, D MMMM YYYY')); ?></p>
                        <?php if($customer->shipping_address): ?>
                            <p><strong>Address:</strong> <?php echo e($customer->shipping_address); ?></p>
                        <?php endif; ?>
                        <?php if($customer->shipping_city): ?>
                            <p><strong>City:</strong> <?php echo e($customer->shipping_city); ?></p>
                        <?php endif; ?>
                        <?php if($customer->payment_methods): ?>
                            <p><strong>Payment Methods:</strong> <?php echo e(str_replace(',', ', ', $customer->payment_methods)); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Customer Orders -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-shopping-cart me-1"></i>
                    Order History
                    <span class="badge bg-primary ms-2"><?php echo e($orders->total()); ?> Orders</span>
                </div>
                <div class="card-body">
                    <?php if($orders->count() > 0): ?>
                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="order-item">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <div class="order-number">#<?php echo e($order->order_number); ?></div>
                                    <small class="text-muted"><?php echo e($order->created_at->locale('id')->isoFormat('D MMM YYYY HH:mm')); ?></small>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-<?php echo e($order->status_badge); ?>">
                                        <?php echo e(ucfirst($order->status)); ?>

                                    </span>
                                    <br>
                                    <small class="text-muted"><?php echo e(ucfirst($order->payment_status)); ?></small>
                                </div>
                                <div class="col-md-3">
                                    <div class="order-total">Rp. <?php echo e(number_format($order->total, 0, ',', '.')); ?></div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <!-- Pagination -->
                        <?php if($orders->hasPages()): ?>
                            <div class="mt-3">
                                <?php echo e($orders->links()); ?>

                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                            <h5>No orders found</h5>
                            <p class="text-muted">This customer hasn't placed any orders yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/customers/show.blade.php ENDPATH**/ ?>