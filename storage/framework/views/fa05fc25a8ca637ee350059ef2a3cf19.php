<?php $__env->startSection('title', ($title ?? 'Shop') . ' - AzazeL Warehouse'); ?>
<?php $__env->startSection('meta_description', 'Shop ' . ($title ?? 'all products') . ' at AzazeL Warehouse.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em><?php echo e($title ?? 'All'); ?></em> Products</h4>
                    </div>

                    <section class="products-section" aria-label="Product listing">

                        
                        <nav class="filter-shop" aria-label="Product filters">
                            <div class="filter-left">
                                <span class="filter-label">
                                    <i class="fa fa-filter" aria-hidden="true"></i> Filter:
                                </span>
                                <div class="btn-group-filter" role="group">
                                    <a href="<?php echo e(route('shop.all')); ?>"
                                        class="btn-filter <?php echo e(request()->routeIs('shop.all') ? 'active' : ''); ?>">
                                        <i class="fa fa-th-large" aria-hidden="true"></i> All
                                    </a>
                                    <a href="<?php echo e(route('shop.popular')); ?>"
                                        class="btn-filter btn-popular <?php echo e(request()->routeIs('shop.popular') ? 'active' : ''); ?>">
                                        <i class="fa fa-star" aria-hidden="true"></i> Popular
                                    </a>
                                    <a href="<?php echo e(route('shop.new')); ?>"
                                        class="btn-filter btn-new <?php echo e(request()->routeIs('shop.new') ? 'active' : ''); ?>">
                                        <i class="fa fa-clock" aria-hidden="true"></i> New
                                    </a>
                                    <a href="<?php echo e(route('shop.sale')); ?>"
                                        class="btn-filter <?php echo e(request()->routeIs('shop.sale') ? 'active' : ''); ?>">
                                        <i class="fa fa-tag" aria-hidden="true"></i> Sale
                                    </a>
                                    <a href="<?php echo e(route('shop.soldout')); ?>"
                                        class="btn-filter btn-soldout <?php echo e(request()->routeIs('shop.soldout') ? 'active' : ''); ?>">
                                        <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                    </a>
                                </div>
                            </div>
                            <div class="filter-right">
                                <p class="product-count mb-0">
                                    <i class="fa fa-box" aria-hidden="true"></i>
                                    <strong><?php echo e($products->count()); ?></strong> produk
                                </p>
                            </div>
                        </nav>

                        
                        <?php if($products->count() > 0): ?>
                            <div class="row g-3">
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-6 col-sm-6 col-lg-3">
                                        <div class="product-card">

                                            <a href="<?php echo e(route('product.show', $product->id)); ?>"
                                                class="product-card__img-link">
                                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>"
                                                    class="product-card__img" loading="lazy">
                                                <?php if($product->stock <= 0): ?>
                                                    <span class="product-badge badge-soldout">
                                                        <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                    </span>
                                                    <div class="product-overlay" aria-hidden="true"><span>Sold Out</span>
                                                    </div>
                                                <?php elseif($product->is_sale): ?>
                                                    <span class="product-badge badge-sale">
                                                        <i class="fa fa-tag" aria-hidden="true"></i> Sale
                                                    </span>
                                                <?php elseif($product->is_popular): ?>
                                                    <span class="product-badge badge-popular">
                                                        <i class="fa fa-star" aria-hidden="true"></i> Popular
                                                    </span>
                                                <?php elseif($product->created_at >= now()->subDays(7)): ?>
                                                    <span class="product-badge badge-new">
                                                        <i class="fa fa-clock" aria-hidden="true"></i> New
                                                    </span>
                                                <?php endif; ?>
                                            </a>

                                            <div class="product-card__body">
                                                <h3 class="product-card__name">
                                                    <a
                                                        href="<?php echo e(route('product.show', $product->id)); ?>"><?php echo e($product->name); ?></a>
                                                </h3>

                                                <div class="product-card__price">
                                                    <?php if($product->sale_price): ?>
                                                        <s class="price-original">Rp.
                                                            <?php echo e(number_format($product->price, 0, ',', '.')); ?></s>
                                                        <span class="price-sale">Rp.
                                                            <?php echo e(number_format($product->sale_price, 0, ',', '.')); ?></span>
                                                    <?php else: ?>
                                                        <span class="price-normal">Rp.
                                                            <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="product-card__meta">
                                                    <span class="product-card__rating">
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <?php echo e($product->rating ?? 5); ?>

                                                    </span>
                                                    <?php if($product->stock > 0): ?>
                                                        <?php if($product->stock <= 5): ?>
                                                            <span class="stock-badge low-stock">
                                                                <i class="fa fa-exclamation-triangle"
                                                                    aria-hidden="true"></i>
                                                                <?php echo e($product->stock); ?> left!
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="stock-badge in-stock">
                                                                <i class="fa fa-check-circle" aria-hidden="true"></i> In
                                                                Stock
                                                            </span>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="stock-badge out-of-stock">
                                                            <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                        </span>
                                                    <?php endif; ?>
                                                </div>

                                                <?php if($product->stock > 0): ?>
                                                    <a href="<?php echo e(route('product.add-to-cart', $product->id)); ?>"
                                                        class="product-card__btn"
                                                        aria-label="Add <?php echo e($product->name); ?> to cart">
                                                        <i class="fa fa-cart-plus" aria-hidden="true"></i> Add to Cart
                                                    </a>
                                                <?php else: ?>
                                                    <button class="product-card__btn product-card__btn--disabled" disabled
                                                        aria-disabled="true">
                                                        <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                    </button>
                                                <?php endif; ?>
                                            </div>

                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <div class="no-products" role="status">
                                <div class="no-products-icon">
                                    <i class="fa fa-box-open fa-4x" aria-hidden="true"></i>
                                </div>
                                <h3 class="no-products-title">No Products Found</h3>
                                <p class="no-products-text">Tidak ada produk yang sesuai.</p>
                                <div class="no-products-actions">
                                    <a href="<?php echo e(route('shop.all')); ?>" class="product-card__btn"
                                        style="display:inline-flex;width:auto;padding:10px 24px;">
                                        <i class="fa fa-arrow-left me-2" aria-hidden="true"></i>View All Products
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                    </section>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/frontend/shop.blade.php ENDPATH**/ ?>