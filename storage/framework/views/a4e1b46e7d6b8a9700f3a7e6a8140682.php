<?php $__env->startSection('title', 'Track Order - AzazeL Warehouse'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <section class="track-section products-section" aria-label="Track your order">

                        <div class="heading-section mb-2">
                            <h4><em>Track</em> Your Order</h4>
                        </div>
                        <p class="track-subtitle">Enter your order ID to check the status of your order</p>

                        
                        <form action="<?php echo e(route('track.order.search')); ?>" method="POST" aria-label="Order search"
                            id="trackForm">
                            <?php echo csrf_field(); ?>
                            <div class="track-search-bar">
                                <input type="text" name="order_id" id="order_id"
                                    placeholder="Contoh: ORD-20260620-XXXXX"
                                    value="<?php echo e(old('order_id', isset($order) ? $order->order_number : (isset($orderId) ? $orderId : ''))); ?>"
                                    required>
                                <button type="submit" id="trackBtn">
                                    <i class="fa fa-search" id="trackIcon"></i>
                                    <span id="trackBtnText">Track Order</span>
                                </button>
                            </div>
                        </form>

                        <p class="track-hint">
                            <i class="fa fa-info-circle"></i>
                            Enter your order ID to check order status
                        </p>

                        
                        <?php if(isset($notFound) && $notFound): ?>
                            <div class="track-not-found slide-up">
                                <div class="track-not-found__icon">
                                    <i class="fa fa-exclamation"></i>
                                </div>
                                <h3><em>Order</em> Not Found</h3>
                                <p>We couldn't find any order with the ID:</p>
                                <div class="track-not-found__id">
                                    <i class="fa fa-hashtag"></i>
                                    <?php echo e($orderId); ?>

                                </div>
                                <p class="track-not-found__sub">Please check your order ID and try again.</p>

                                <div class="track-not-found__suggestions">
                                    <p class="suggestions-title">
                                        <i class="fa fa-lightbulb"></i> Suggestions
                                    </p>
                                    <ul>
                                        <li><i class="fa fa-check-circle"></i> Make sure you entered the correct order ID
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> Check your email for the order confirmation
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> The order ID format is: ORD-YYYYMMDD-XXXXX
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> Contact us if you need assistance</li>
                                    </ul>
                                </div>

                                <a href="<?php echo e(route('track.order')); ?>" class="track-try-again">
                                    <i class="fa fa-search"></i> Try Again
                                </a>
                            </div>
                        <?php endif; ?>

                        
                        <?php if(isset($order) && $order): ?>
                            <div class="track-card slide-up">

                                <div class="track-card__header">
                                    <div class="track-card__title">
                                        <span>Order </span>
                                        <strong>#<?php echo e($order->order_number); ?></strong>
                                    </div>
                                    <span class="badge-status <?php echo e($order->status); ?>">
                                        <?php echo e(ucfirst($order->status)); ?>

                                    </span>
                                </div>

                                <div class="track-card__grid">
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Order Date</span>
                                        <span
                                            class="track-cell-value"><?php echo e($order->created_at->locale('id')->isoFormat('dddd, D MMMM YYYY HH:mm')); ?></span>
                                    </div>
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Total</span>
                                        <span class="track-cell-value text-pink">Rp.
                                            <?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                                    </div>
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Payment Status</span>
                                        <span class="track-cell-value">
                                            <span class="badge-status <?php echo e($order->payment_status); ?>">
                                                <?php echo e(ucfirst($order->payment_status)); ?>

                                            </span>
                                        </span>
                                    </div>
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Method</span>
                                        <span
                                            class="track-cell-value"><?php echo e(ucfirst(str_replace('_', ' ', $order->payment_method ?? '-'))); ?></span>
                                    </div>
                                </div>

                                <div class="track-card__items">
                                    <p class="track-card__items-title">
                                        <i class="fa fa-box-open"></i> Order Items
                                    </p>
                                    <?php if($order->items): ?>
                                        <?php $items = json_decode($order->items, true); ?>
                                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="track-card__item-row">
                                                <span><?php echo e($item['name'] ?? 'Product'); ?> &times;
                                                    <?php echo e($item['quantity'] ?? 1); ?></span>
                                                <span class="text-pink">Rp.
                                                    <?php echo e(number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.')); ?></span>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>

                                <div class="track-card__actions">
                                    <a href="<?php echo e(route('invoice', $order->id)); ?>" class="btn-action btn-primary"
                                        target="_blank" rel="noopener">
                                        <i class="fa fa-file-alt"></i> View Invoice
                                    </a>
                                    <a href="<?php echo e(route('home')); ?>" class="btn-action btn-secondary">
                                        <i class="fa fa-home"></i> Back to Home
                                    </a>
                                </div>

                            </div>
                        <?php endif; ?>

                    </section>

                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            document.getElementById('trackForm').addEventListener('submit', function() {
                const btn = document.getElementById('trackBtn');
                const icon = document.getElementById('trackIcon');
                const text = document.getElementById('trackBtnText');
                btn.disabled = true;
                icon.className = 'fa fa-spinner fa-spin';
                text.textContent = 'Searching...';
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/frontend/track-order.blade.php ENDPATH**/ ?>