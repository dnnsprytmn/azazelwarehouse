<?php $__env->startSection('title', 'Home - AzazeL Warehouse'); ?>
<?php $__env->startSection('meta_description', 'AzazeL Warehouse — Thrift & Streetwear store. Browse hoodies, crewnecks, and more.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    
                    <section class="main-banner" aria-label="Hero banner">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="header-text">
                                    <p>Welcome To AzazeL Warehouse</p>
                                    <h4><em>Browse</em> Our Popular Products Here</h4>
                                    <div class="main-button">
                                        <a href="<?php echo e(route('shop.all')); ?>">Shop Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    
                    <div class="heading-section mt-5">
                        <h4 id="popular-heading"><em>Most Popular</em> Products</h4>
                    </div>

                    <section class="products-section" aria-labelledby="popular-heading">
                        <div class="row g-3">
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="col-6 col-sm-6 col-lg-3">
                                    <div class="product-card">

                                        
                                        <a href="<?php echo e(route('product.show', $product->id)); ?>" class="product-card__img-link">
                                            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>"
                                                class="product-card__img" loading="lazy">
                                            
                                            <?php if($product->stock <= 0): ?>
                                                <span class="product-badge badge-soldout">
                                                    <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                </span>
                                                <div class="product-overlay" aria-hidden="true"><span>Sold Out</span></div>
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
                                                <a href="<?php echo e(route('product.show', $product->id)); ?>"><?php echo e($product->name); ?></a>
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
                                                    <?php echo e($product->rating ?? 4.5); ?>

                                                </span>
                                                <?php if($product->stock > 0): ?>
                                                    <?php if($product->stock <= 5): ?>
                                                        <span class="stock-badge low-stock">
                                                            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                                            <?php echo e($product->stock); ?> left!
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="stock-badge in-stock">
                                                            <i class="fa fa-check-circle" aria-hidden="true"></i> In Stock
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
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-12 text-center py-5">
                                    <i class="fa fa-box fa-4x text-muted mb-3 d-block" aria-hidden="true"></i>
                                    <h3 style="color:#fff;">No products found</h3>
                                    <p class="text-muted">Check back later for new products.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if($products->count() > 0): ?>
                            <div class="text-center mt-4">
                                <div class="main-button">
                                    <a href="<?php echo e(route('shop.all')); ?>">Discover More Products</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </section>

                    
                    <section class="gaming-library" aria-labelledby="categories-heading">
                        <header class="heading-section">
                            <h4 id="categories-heading"><em>Shop</em> Categories</h4>
                        </header>

                        <div class="item">
                            <ul>
                                <li><i class="fa fa-tag fa-2x text-primary" aria-hidden="true"></i></li>
                                <li>
                                    <h4>All Products</h4><span>Browse all products</span>
                                </li>
                                <li>
                                    <h4>Items</h4><span><?php echo e($products->count()); ?> Products</span>
                                </li>
                                <li>
                                    <h4>Popular</h4><span>Best Sellers</span>
                                </li>
                                <li>
                                    <h4>Available</h4><span>In Stock</span>
                                </li>
                                <li>
                                    <div class="main-border-button"><a href="<?php echo e(route('shop.all')); ?>">Shop Now</a></div>
                                </li>
                            </ul>
                        </div>

                        <div class="item">
                            <ul>
                                <li><i class="fa fa-star fa-2x text-warning" aria-hidden="true"></i></li>
                                <li>
                                    <h4>Popular Items</h4><span>Most loved products</span>
                                </li>
                                <li>
                                    <h4>Top Rated</h4><span>High Ratings</span>
                                </li>
                                <li>
                                    <h4>Best Sellers</h4><span>Most Sold</span>
                                </li>
                                <li>
                                    <h4>Featured</h4><span>Editor's Pick</span>
                                </li>
                                <li>
                                    <div class="main-border-button"><a href="<?php echo e(route('shop.popular')); ?>">View Popular</a>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="item last-item">
                            <ul>
                                <li><i class="fa fa-tag fa-2x text-danger" aria-hidden="true"></i></li>
                                <li>
                                    <h4>Sale Items</h4><span>Special discounts</span>
                                </li>
                                <li>
                                    <h4>On Sale</h4><span>Limited Time</span>
                                </li>
                                <li>
                                    <h4>Discount</h4><span>Up to 50%</span>
                                </li>
                                <li>
                                    <h4>Hurry Up!</h4><span>Limited Stock</span>
                                </li>
                                <li>
                                    <div class="main-border-button"><a href="<?php echo e(route('shop.sale')); ?>">View Sales</a></div>
                                </li>
                            </ul>
                        </div>

                        <div class="main-button">
                            <a href="<?php echo e(route('shop.all')); ?>">View All Products</a>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/frontend/home.blade.php ENDPATH**/ ?>