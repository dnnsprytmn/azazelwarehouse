<?php $__env->startSection('title', 'Edit Profile'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4">

        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Profile</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
                    </ol>
                </nav>
            </div>
        </header>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                
                <div class="card mb-4">
                    <div class="card-body text-center py-4">
                        <div class="profile-avatar mx-auto mb-3" aria-hidden="true"
                            style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#4e73df,#224abe);display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:#fff;">
                            <?php echo e(strtoupper(substr($admin->name, 0, 2))); ?>

                        </div>
                        <h5 class="mb-1"><?php echo e($admin->name); ?></h5>
                        <span
                            class="badge bg-<?php echo e(match ($admin->role) {
                                'super_admin' => 'danger',
                                'admin' => 'primary',
                                'manager' => 'warning',
                                default => 'secondary',
                            }); ?>">
                            <?php echo e(ucfirst(str_replace('_', ' ', $admin->role))); ?>

                        </span>
                        <div class="text-muted small mt-1"><?php echo e($admin->email); ?></div>
                    </div>
                </div>

                
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-user-edit me-2" aria-hidden="true"></i>Edit Profile
                    </header>
                    <div class="card-body">

                        <form action="<?php echo e(route('admin.profile.update')); ?>" method="POST" novalidate>
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            
                            <section aria-labelledby="personal-info-heading" class="mb-4">
                                <h6 id="personal-info-heading" class="text-muted text-uppercase small fw-bold mb-3">
                                    <i class="fas fa-user me-2" aria-hidden="true"></i>Personal Information
                                </h6>

                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="name" name="name" value="<?php echo e(old('name', $admin->name)); ?>"
                                        autocomplete="name" required>
                                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback" role="alert"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="email" name="email" value="<?php echo e(old('email', $admin->email)); ?>"
                                        autocomplete="email" required>
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback" role="alert"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">Role</label>
                                    <input type="text" class="form-control" disabled
                                        value="<?php echo e(ucfirst(str_replace('_', ' ', $admin->role))); ?>">
                                    <div class="form-text">Role diubah oleh Super Admin.</div>
                                </div>
                            </section>

                            <hr>

                            
                            <section aria-labelledby="password-heading" class="mb-4">
                                <h6 id="password-heading" class="text-muted text-uppercase small fw-bold mb-1">
                                    <i class="fas fa-key me-2" aria-hidden="true"></i>Change Password
                                </h6>
                                <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengubah password.</p>

                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Current Password</label>
                                    <input type="password"
                                        class="form-control <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="current_password" name="current_password" placeholder="Password saat ini"
                                        autocomplete="current-password">
                                    <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback" role="alert"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password"
                                            class="form-control <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="new_password" name="new_password" placeholder="Min. 6 karakter"
                                            autocomplete="new-password">
                                        <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback" role="alert"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="new_password_confirmation" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="new_password_confirmation"
                                            name="new_password_confirmation" placeholder="Ulangi password baru"
                                            autocomplete="new-password">
                                    </div>
                                </div>
                            </section>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Back
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1" aria-hidden="true"></i> Save Changes
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\1\azazelwarehouse\resources\views/admin/profile/edit.blade.php ENDPATH**/ ?>