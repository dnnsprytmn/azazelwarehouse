<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Admin Register — AzazeL Warehouse</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #111314;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -200px;
            left: -200px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(236, 96, 144, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-brand__icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ec6090, #d44a7a);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(236, 96, 144, 0.35);
        }

        .login-brand__icon i {
            font-size: 24px;
            color: #fff;
        }

        .login-brand h1 {
            font-size: 22px;
            font-weight: 800;
            color: #fff;
        }

        .login-brand h1 span {
            color: #ec6090;
        }

        .login-brand p {
            font-size: 13px;
            color: #555;
            margin-top: 4px;
        }

        .login-card {
            background: #1a1c1d;
            border: 1px solid #2a2c2d;
            border-radius: 20px;
            padding: 32px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .input-wrapper {
            display: flex;
            align-items: center;
            background: #111314;
            border: 1px solid #2a2c2d;
            border-radius: 10px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-wrapper:focus-within {
            border-color: #ec6090;
            box-shadow: 0 0 0 3px rgba(236, 96, 144, 0.12);
        }

        .input-wrapper i.input-icon {
            padding: 0 4px 0 14px;
            color: #888;
            font-size: 14px;
            pointer-events: none;
            flex-shrink: 0;
            transition: color 0.2s;
        }

        .input-wrapper:focus-within i.input-icon {
            color: #ec6090;
        }

        .input-wrapper input {
            flex: 1;
            background: transparent;
            border: none;
            border-radius: 0;
            color: #fff;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            padding: 12px 8px;
            outline: none;
            min-width: 0;
        }

        .input-wrapper input:focus {
            border: none;
            box-shadow: none;
            outline: none;
        }

        .input-wrapper input::placeholder {
            color: #3a3c3d;
        }

        .input-wrapper input.is-invalid {
            border: none;
        }

        .input-wrapper .toggle-password {
            padding: 0 14px 0 4px;
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 14px;
            flex-shrink: 0;
            transition: color 0.2s;
            line-height: 1;
        }

        .input-wrapper .toggle-password:hover {
            color: #ec6090;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 11px;
            margin-top: 5px;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #ec6090, #e75e8d);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #d44a7a, #c93d6d);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(236, 96, 144, 0.35);
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-back {
            width: 100%;
            padding: 11px;
            background: transparent;
            border: 1px solid #2a2c2d;
            border-radius: 12px;
            color: #666;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s;
        }

        .btn-back:hover {
            border-color: #ec6090;
            color: #ec6090;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #2a2c2d;
        }

        .divider span {
            font-size: 12px;
            color: #444;
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #444;
        }

        .login-footer a {
            color: #ec6090;
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="login-brand">
            <div class="login-brand__icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>AZAZEL<span>WAREHOUSE</span></h1>
            <p>Buat akun admin baru</p>
        </div>

        <div class="login-card">

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.register.post')); ?>" id="registerForm">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>"
                            placeholder="Your full name" class="<?php echo e($errors->has('name') ? 'is-invalid' : ''); ?>" required
                            autofocus>
                    </div>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                            placeholder="admin@example.com" class="<?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>"
                            required>
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
                            class="<?php echo e($errors->has('password') ? 'is-invalid' : ''); ?>" required>
                        <button type="button" class="toggle-password" onclick="togglePass('password','eye1')"
                            aria-label="Toggle">
                            <i class="fas fa-eye" id="eye1"></i>
                        </button>
                    </div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password" required>
                        <button type="button" class="toggle-password"
                            onclick="togglePass('password_confirmation','eye2')" aria-label="Toggle">
                            <i class="fas fa-eye" id="eye2"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="submitBtn">
                    <i class="fas fa-user-plus" id="submitIcon"></i>
                    <span id="submitText">Create Account</span>
                </button>

                <div class="divider"><span>atau</span></div>

                <a href="<?php echo e(route('home')); ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Website
                </a>
            </form>
        </div>

        <div class="login-footer">
            Sudah punya akun? <a href="<?php echo e(route('admin.login')); ?>">Sign in di sini</a>
        </div>

    </div>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        }

        document.getElementById('registerForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            document.getElementById('submitIcon').className = 'fas fa-spinner fa-spin';
            document.getElementById('submitText').textContent = 'Creating...';
        });
    </script>

</body>

</html>
<?php /**PATH D:\1\azazelwarehouse\resources\views/admin/register.blade.php ENDPATH**/ ?>