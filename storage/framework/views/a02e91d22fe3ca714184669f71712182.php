<?php $__env->startSection('title', 'Admin Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4">

        
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Admin Management</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Admins</li>
                    </ol>
                </nav>
            </div>
            <?php if(Auth::guard('admin')->user()->role !== 'staff'): ?>
                <a href="<?php echo e(route('admin.admins.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1" aria-hidden="true"></i> Add New Admin
                </a>
            <?php endif; ?>
        </header>

        
        <div class="card mb-4">
            <header class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-users-cog me-1" aria-hidden="true"></i> Admins List
                    <span class="badge bg-primary ms-1"><?php echo e($totalAdmins); ?></span>
                </span>
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th width="56">Avatar</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th class="text-center" width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $me = Auth::guard('admin')->user();
                                    $isStaff = $me->role === 'staff';
                                    $isSelf = $admin->id === $me->id;
                                ?>
                                <tr>
                                    <td class="text-center text-muted"><?php echo e($loop->iteration); ?></td>
                                    <td>
                                        <div class="admin-avatar <?php echo e($isSelf ? 'self' : ''); ?>"
                                            aria-label="<?php echo e($admin->name); ?> avatar" role="img">
                                            <?php echo e(strtoupper(substr($admin->name, 0, 2))); ?>

                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">
                                            <?php echo e($admin->name); ?>

                                            <?php if($isSelf): ?>
                                                <span class="badge bg-success ms-1">You</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="mailto:<?php echo e($admin->email); ?>" class="text-decoration-none">
                                            <?php echo e($admin->email); ?>

                                        </a>
                                    </td>
                                    <td>
                                        <span class="role-badge role-<?php echo e($admin->role); ?>">
                                            <?php echo e(ucfirst(str_replace('_', ' ', $admin->role))); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <time datetime="<?php echo e($admin->created_at->toISOString()); ?>">
                                            <?php echo e($admin->created_at->locale('id')->isoFormat('D MMM YYYY')); ?>

                                        </time>
                                    </td>
                                    <td class="text-center">
                                        <?php if($isStaff || $isSelf): ?>
                                            <button class="btn btn-sm btn-outline-secondary" disabled
                                                title="<?php echo e($isSelf ? 'Edit via Profile' : 'Staff cannot edit admins'); ?>">
                                                <i class="fas fa-lock" aria-hidden="true"></i>
                                            </button>
                                            <?php if($isSelf): ?>
                                                <a href="<?php echo e(route('admin.profile.edit')); ?>"
                                                    class="btn btn-sm btn-outline-primary" title="Edit your profile">
                                                    <i class="fas fa-user-edit" aria-hidden="true"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="<?php echo e(route('admin.admins.edit', $admin)); ?>"
                                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit" aria-hidden="true"></i>
                                                </a>
                                                <form action="<?php echo e(route('admin.admins.destroy', $admin)); ?>" method="POST"
                                                    onsubmit="return confirm('Hapus admin <?php echo e(addslashes($admin->name)); ?>?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Delete">
                                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3 d-block" aria-hidden="true"></i>
                                        <h5>No admins found</h5>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if($admins->hasPages()): ?>
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing <?php echo e($admins->firstItem()); ?>–<?php echo e($admins->lastItem()); ?> of <?php echo e($admins->total()); ?>

                    </small>
                    <?php echo e($admins->links('pagination::bootstrap-5')); ?>

                </footer>
            <?php endif; ?>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/admins/index.blade.php ENDPATH**/ ?>