<?php $__env->startSection('title', 'Customers Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4">

        
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Customers</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Customers</li>
                    </ol>
                </nav>
            </div>
            <span class="badge bg-primary fs-6 px-3 py-2">
                <?php echo e($totalCustomers); ?> Unique Customers
            </span>
        </header>

        
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75">Total Orders</div>
                            <div class="h3 mb-0 fw-bold"><?php echo e(number_format($totalOrders)); ?></div>
                        </div>
                        <i class="fas fa-shopping-cart fa-2x opacity-50" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card bg-success text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75">Total Revenue</div>
                            <div class="h3 mb-0 fw-bold">Rp. <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></div>
                        </div>
                        <i class="fas fa-money-bill-wave fa-2x opacity-50" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75">Average Spent</div>
                            <div class="h3 mb-0 fw-bold">Rp. <?php echo e(number_format($averageSpent, 0, ',', '.')); ?></div>
                        </div>
                        <i class="fas fa-chart-line fa-2x opacity-50" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card mb-3">
            <div class="card-body py-3">
                <form method="GET" action="<?php echo e(route('admin.customers.index')); ?>" id="filterForm" role="search">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fas fa-search"></i>
                                </span>
                                <label for="customerSearch" class="visually-hidden">Search customers</label>
                                <input id="customerSearch" type="search" class="form-control" name="search"
                                    value="<?php echo e(request('search')); ?>" placeholder="Search by name, email, or phone...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="sortSelect" class="visually-hidden">Sort by</label>
                            <select id="sortSelect" class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="latest" <?php echo e(request('sort') == 'latest' ? 'selected' : ''); ?>>Latest Order
                                </option>
                                <option value="oldest" <?php echo e(request('sort') == 'oldest' ? 'selected' : ''); ?>>Oldest Order
                                </option>
                                <option value="most_orders" <?php echo e(request('sort') == 'most_orders' ? 'selected' : ''); ?>>Most
                                    Orders</option>
                                <option value="most_spent" <?php echo e(request('sort') == 'most_spent' ? 'selected' : ''); ?>>Most
                                    Spent</option>
                                <option value="name_asc" <?php echo e(request('sort') == 'name_asc' ? 'selected' : ''); ?>>Name A–Z
                                </option>
                                <option value="name_desc" <?php echo e(request('sort') == 'name_desc' ? 'selected' : ''); ?>>Name Z–A
                                </option>
                            </select>
                        </div>
                        <div class="col-auto d-flex gap-1">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1" aria-hidden="true"></i> Search
                            </button>
                            <?php if(request('search') || request('sort')): ?>
                                <a href="<?php echo e(route('admin.customers.index')); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times" aria-hidden="true"></i> Clear
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if(request('search')): ?>
                        <p class="mt-2 mb-0 text-muted small">
                            Results for "<strong><?php echo e(request('search')); ?></strong>"
                            <span class="badge bg-primary ms-1"><?php echo e($customers->total()); ?></span>
                        </p>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        
        <div class="card mb-4">
            <header class="card-header">
                <i class="fas fa-users me-1" aria-hidden="true"></i> Customers List
                <span class="badge bg-primary ms-1"><?php echo e($totalCustomers); ?></span>
                <small class="text-muted ms-2">Unique by email</small>
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th>Customer</th>
                                <th class="text-center">Orders</th>
                                <th class="text-end">Total Spent</th>
                                <th>Last Order</th>
                                <th class="text-center" width="80">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="text-center text-muted"><?php echo e($loop->iteration); ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($customer->customer_name ?? 'Guest'); ?></div>
                                        <div class="text-muted small"><?php echo e($customer->customer_email); ?></div>
                                        <?php if($customer->customer_phone): ?>
                                            <div class="text-muted small">
                                                <i class="fas fa-phone me-1" aria-hidden="true"></i>
                                                <?php echo e($customer->customer_phone); ?>

                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary"><?php echo e($customer->total_orders); ?></span>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp. <?php echo e(number_format($customer->total_spent, 0, ',', '.')); ?>

                                    </td>
                                    <td>
                                        <?php if($customer->last_order): ?>
                                            <time datetime="<?php echo e($customer->last_order); ?>">
                                                <?php echo e(\Carbon\Carbon::parse($customer->last_order)->locale('id')->isoFormat('D MMM YYYY')); ?>

                                            </time>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo e(route('admin.customers.show', $customer->customer_email)); ?>"
                                            class="btn btn-sm btn-outline-info" title="View Details">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3 d-block" aria-hidden="true"></i>
                                        <h5>No customers found</h5>
                                        <p class="text-muted">Customers will appear here after their first order</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if($customers->hasPages()): ?>
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing <?php echo e($customers->firstItem()); ?>–<?php echo e($customers->lastItem()); ?> of <?php echo e($customers->total()); ?>

                    </small>
                    <?php echo e($customers->appends(request()->query())->links('pagination::bootstrap-5')); ?>

                </footer>
            <?php endif; ?>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>