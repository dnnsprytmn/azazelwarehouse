<?php $__env->startSection('title', 'Order Berhasil - AzazeL Warehouse'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>Checkout</em> Berhasil</h4>
                    </div>

                    <div class="success-section products-section">

                        <div class="success-icon">
                            <i class="fa fa-check-circle" aria-hidden="true"></i>
                        </div>

                        <h2>Thank You for <em>Your Order!</em></h2>
                        <p class="subtitle">Your order has been placed successfully.</p>

                        <div class="order-card">
                            <div class="order-row">
                                <span class="label">Order Number</span>
                                <span class="value"><strong>#<?php echo e($order->order_number); ?></strong></span>
                            </div>
                            <div class="order-row">
                                <span class="label">Order Date</span>
                                <span
                                    class="value"><?php echo e($order->created_at->locale('id')->isoFormat('dddd, D MMMM YYYY HH:mm')); ?></span>
                            </div>
                            <div class="order-row">
                                <span class="label">Total</span>
                                <span class="value" style="color:#ec6090;font-weight:700;">Rp.
                                    <?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                            </div>
                            <div class="order-row">
                                <span class="label">Status</span>
                                <span class="value">
                                    <span class="badge-status <?php echo e($order->status); ?>">
                                        <?php echo e(ucfirst($order->status)); ?>

                                    </span>
                                </span>
                            </div>
                            <div class="order-row">
                                <span class="label">Payment</span>
                                <span class="value">
                                    <span class="badge-status <?php echo e($order->payment_status); ?>">
                                        <?php echo e(ucfirst($order->payment_status)); ?>

                                    </span>
                                </span>
                            </div>
                            <div class="order-row">
                                <span class="label">Method</span>
                                <span
                                    class="value"><?php echo e(ucfirst(str_replace('_', ' ', $order->payment_method ?? '-'))); ?></span>
                            </div>
                        </div>

                        <div class="email-info">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                            Confirmation email sent to <strong><?php echo e($order->customer_email); ?></strong>
                        </div>

                        <div class="btn-group-action">
                            <a href="<?php echo e(route('invoice', $order->id)); ?>" class="btn-action btn-primary" target="_blank"
                                rel="noopener">
                                <i class="fa fa-file-text" aria-hidden="true"></i> View Invoice
                            </a>
                            <a href="<?php echo e(route('home')); ?>" class="btn-action btn-secondary">
                                <i class="fa fa-home" aria-hidden="true"></i> Kembali
                            </a>
                            <a href="<?php echo e(route('shop.all')); ?>" class="btn-action btn-success">
                                <i class="fa fa-shopping-bag" aria-hidden="true"></i> Shop More
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/frontend/checkout-success.blade.php ENDPATH**/ ?>