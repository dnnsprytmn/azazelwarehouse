

<?php $__env->startSection('title', 'Products Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4">

        
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Products</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Products</li>
                    </ol>
                </nav>
            </div>
            <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-1" aria-hidden="true"></i> Add New Product
            </a>
        </header>

        
        <div class="card mb-3">
            <div class="card-body py-3">
                <form method="GET" action="<?php echo e(route('admin.products.index')); ?>" role="search">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fas fa-search"></i>
                                </span>
                                <label for="searchInput" class="visually-hidden">Search products</label>
                                <input type="search" id="searchInput" class="form-control" name="search"
                                    value="<?php echo e($search); ?>" placeholder="Search by name or description...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="sortSelect" class="visually-hidden">Sort by</label>
                            <select id="sortSelect" class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="latest" <?php echo e($sort == 'latest' ? 'selected' : ''); ?>>Latest</option>
                                <option value="oldest" <?php echo e($sort == 'oldest' ? 'selected' : ''); ?>>Oldest</option>
                                <option value="price_high" <?php echo e($sort == 'price_high' ? 'selected' : ''); ?>>Price: High→Low
                                </option>
                                <option value="price_low" <?php echo e($sort == 'price_low' ? 'selected' : ''); ?>>Price: Low→High
                                </option>
                                <option value="name_asc" <?php echo e($sort == 'name_asc' ? 'selected' : ''); ?>>Name A→Z</option>
                                <option value="name_desc" <?php echo e($sort == 'name_desc' ? 'selected' : ''); ?>>Name Z→A</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1" aria-hidden="true"></i> Search
                            </button>
                            <?php if($search || $status !== 'all' || $sort !== 'latest'): ?>
                                <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-outline-secondary ms-1">
                                    <i class="fas fa-times me-1" aria-hidden="true"></i> Clear
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        
        <nav class="mb-3" aria-label="Product status filter">
            <div class="order-status-pills">
                <?php $__currentLoopData = [
            'all' => ['label' => 'Semua', 'dot' => '#6c757d'],
            'active' => ['label' => 'Active', 'dot' => '#28a745'],
            'inactive' => ['label' => 'Inactive', 'dot' => '#6c757d'],
            'low_stock' => ['label' => 'Low Stock', 'dot' => '#ffc107'],
            'out_of_stock' => ['label' => 'Out of Stock', 'dot' => '#dc3545'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $cfg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('admin.products.index', array_merge(request()->only('search', 'sort'), ['status' => $key]))); ?>"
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
                    <i class="fas fa-box me-1" aria-hidden="true"></i> Products List
                    <span class="badge bg-primary ms-1"><?php echo e($products->total()); ?></span>
                </span>
                <?php if($search): ?>
                    <small class="text-muted">Results for: "<strong><?php echo e($search); ?></strong>"</small>
                <?php endif; ?>
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th width="70">Image</th>
                                <th>Name</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Sale Price</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Rating</th>
                                <th class="text-center" width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="text-center text-muted"><?php echo e($products->firstItem() + $index); ?></td>
                                    <td>
                                        <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>"
                                            class="product-image" width="50" height="50"
                                            style="object-fit:cover;border-radius:6px;">
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($product->name); ?></div>
                                        <div class="mt-1">
                                            <?php if(!$product->is_active): ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                            <?php if($product->is_popular): ?>
                                                <span class="badge bg-warning text-dark">Popular</span>
                                            <?php endif; ?>
                                            <?php if($product->is_sale): ?>
                                                <span class="badge bg-danger">Sale</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp. <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                                    </td>
                                    <td class="text-end">
                                        <?php if($product->sale_price): ?>
                                            <span class="text-danger fw-semibold">
                                                Rp. <?php echo e(number_format($product->sale_price, 0, ',', '.')); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($product->stock <= 0): ?>
                                            <span class="stock-badge out-of-stock">
                                                <i class="fas fa-times-circle me-1"
                                                    aria-hidden="true"></i><?php echo e($product->stock); ?>

                                            </span>
                                        <?php elseif($product->stock <= 5): ?>
                                            <span class="stock-badge low-stock">
                                                <i class="fas fa-exclamation-triangle me-1"
                                                    aria-hidden="true"></i><?php echo e($product->stock); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="stock-badge in-stock">
                                                <i class="fas fa-check-circle me-1"
                                                    aria-hidden="true"></i><?php echo e($product->stock); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fa<?php echo e($i <= $product->rating ? 's' : 'r'); ?> fa-star text-warning"
                                                aria-hidden="true"></i>
                                        <?php endfor; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="<?php echo e(route('admin.products.edit', $product)); ?>"
                                                class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit" aria-hidden="true"></i>
                                            </a>
                                            <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST"
                                                onsubmit="return confirm('Hapus produk ini dan gambarnya?')">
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
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-state__icon">
                                                <i class="fas fa-box-open" aria-hidden="true"></i>
                                            </div>
                                            <h5 class="empty-state__title">
                                                <?php if($search): ?>
                                                    Produk tidak ditemukan
                                                <?php else: ?>
                                                    Belum ada produk
                                                <?php endif; ?>
                                            </h5>
                                            <p class="empty-state__text">
                                                <?php if($search): ?>
                                                    Tidak ada hasil untuk "<strong><?php echo e($search); ?></strong>"
                                                <?php elseif($status !== 'all'): ?>
                                                    Tidak ada produk dengan status
                                                    <strong><?php echo e(ucfirst(str_replace('_', ' ', $status))); ?></strong>
                                                <?php else: ?>
                                                    Mulai tambahkan produk pertama kamu
                                                <?php endif; ?>
                                            </p>
                                            <div class="d-flex gap-2 justify-content-center flex-wrap">
                                                <?php if($search || $status !== 'all'): ?>
                                                    <a href="<?php echo e(route('admin.products.index')); ?>"
                                                        class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-times me-1" aria-hidden="true"></i> Clear filter
                                                    </a>
                                                <?php endif; ?>
                                                <a href="<?php echo e(route('admin.products.create')); ?>"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="fas fa-plus me-1" aria-hidden="true"></i> Tambah Produk
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if($products->hasPages()): ?>
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing <?php echo e($products->firstItem()); ?>–<?php echo e($products->lastItem()); ?> of <?php echo e($products->total()); ?>

                    </small>
                    <?php echo e($products->appends(request()->query())->links('pagination::bootstrap-5')); ?>

                </footer>
            <?php endif; ?>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/products/index.blade.php ENDPATH**/ ?>