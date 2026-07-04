<?php $__env->startSection('title', $product->name . ' - AzazeL Warehouse'); ?>
<?php $__env->startSection('meta_description', $product->description ?? 'Buy ' . $product->name . ' at AzazeL Warehouse.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    
                    <nav aria-label="Breadcrumb" class="pd-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo e(route('shop.all')); ?>">Shop</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo e($product->name); ?></li>
                        </ol>
                    </nav>

                    <section class="pd-section">
                        <div class="row g-0">

                            
                            <div class="col-lg-5">
                                <div class="pd-image-box">
                                    
                                    <?php if($product->stock <= 0): ?>
                                        <span class="product-badge badge-soldout">
                                            <i class="fa fa-times-circle"></i> Sold Out
                                        </span>
                                        <div class="product-overlay"><span>Sold Out</span></div>
                                    <?php elseif($product->is_sale && $product->sale_price): ?>
                                        <span class="product-badge badge-sale">
                                            <i class="fa fa-tag"></i> Sale
                                        </span>
                                    <?php elseif($product->is_popular): ?>
                                        <span class="product-badge badge-popular">
                                            <i class="fa fa-star"></i> Popular
                                        </span>
                                    <?php endif; ?>

                                    <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="pd-image">
                                </div>
                            </div>

                            
                            <div class="col-lg-7">
                                <div class="pd-info">

                                    
                                    <h1 class="pd-name"><?php echo e($product->name); ?></h1>

                                    
                                    <div class="pd-rating">
                                        <?php $rating = (int)($product->rating ?? 5); ?>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fa fa-star <?php echo e($i <= $rating ? 'filled' : 'empty'); ?>"></i>
                                        <?php endfor; ?>
                                        <span class="pd-rating-text">(<?php echo e($rating); ?>/5)</span>
                                    </div>

                                    
                                    <div class="pd-price">
                                        <?php if($product->sale_price): ?>
                                            <s class="pd-price-original">Rp.
                                                <?php echo e(number_format($product->price, 0, ',', '.')); ?></s>
                                            <span class="pd-price-sale">Rp.
                                                <?php echo e(number_format($product->sale_price, 0, ',', '.')); ?></span>
                                            <?php $discount = round((($product->price - $product->sale_price) / $product->price) * 100); ?>
                                            <span class="pd-discount">-<?php echo e($discount); ?>%</span>
                                        <?php else: ?>
                                            <span class="pd-price-normal">Rp.
                                                <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    
                                    <div class="pd-divider"></div>

                                    
                                    <div class="pd-meta-grid">
                                        <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-box"></i> Stok</span>
                                            <?php if($product->stock > 5): ?>
                                                <span class="stock-badge in-stock">
                                                    <i class="fa fa-check-circle"></i> <?php echo e($product->stock); ?> tersedia
                                                </span>
                                            <?php elseif($product->stock > 0): ?>
                                                <span class="stock-badge low-stock">
                                                    <i class="fa fa-exclamation-triangle"></i> <?php echo e($product->stock); ?>

                                                    tersisa!
                                                </span>
                                            <?php else: ?>
                                                <span class="stock-badge out-of-stock">
                                                    <i class="fa fa-times-circle"></i> Habis
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-tag"></i> Kategori</span>
                                            <span class="pd-meta-value">
                                                <?php echo e($product->is_sale ? 'Sale' : ($product->is_popular ? 'Popular' : 'Regular')); ?>

                                            </span>
                                        </div>
                                        <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-truck"></i> Ongkir</span>
                                            <span class="pd-meta-value" style="font-size:11px;">Menyesuaikan lokasi</span>
                                        </div>
                                        <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-shield-alt"></i> Garansi</span>
                                            <span class="pd-meta-value">7 Hari Retur</span>
                                        </div>
                                    </div>

                                    
                                    <div class="pd-divider"></div>

                                    
                                    <?php if($product->description): ?>
                                        <div class="pd-desc">
                                            <h3 class="pd-desc-title"><i class="fa fa-info-circle"></i> Deskripsi</h3>
                                            <p class="pd-desc-text"><?php echo e($product->description); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <div class="pd-actions">
                                        <?php if($product->stock > 0): ?>
                                            <a href="<?php echo e(route('product.add-to-cart', $product->id)); ?>" class="pd-btn-cart">
                                                <i class="fa fa-cart-plus"></i> Add to Cart
                                            </a>
                                        <?php else: ?>
                                            <button class="pd-btn-cart pd-btn-disabled" disabled>
                                                <i class="fa fa-times-circle"></i> Sold Out
                                            </button>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('shop.all')); ?>" class="pd-btn-back">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>

                                    
                                    <div class="pd-trust">
                                        <div class="pd-trust-item">
                                            <i class="fa fa-lock"></i>
                                            <span>Pembayaran Aman</span>
                                        </div>
                                        <div class="pd-trust-item">
                                            <i class="fa fa-truck"></i>
                                            <span>Pengiriman Kapan Saja</span>
                                        </div>
                                        <div class="pd-trust-item">
                                            <i class="fa fa-headset"></i>
                                            <span>24/7 Support</span>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/frontend/product-detail.blade.php ENDPATH**/ ?>