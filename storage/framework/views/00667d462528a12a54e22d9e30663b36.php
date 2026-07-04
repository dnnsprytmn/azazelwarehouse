<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="Admin login panel AzazeL Warehouse">
    <title>Admin Login — AzazeL Warehouse</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ── Reset ─────────────────────────────── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* ── Base ──────────────────────────────── */
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f1011;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Background glow */
        body::before {
            content: '';
            position: fixed;
            top: -150px;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 400px;
            background: radial-gradient(ellipse, rgba(236, 96, 144, 0.1) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── Layout ────────────────────────────── */
        .login-page {
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 1;
        }

        /* ── Brand header ───────────────────────── */
        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-header__icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #ec6090, #c93d6d);
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 8px 32px rgba(236, 96, 144, 0.4);
            aria-hidden: true;
        }

        .login-header__icon i {
            font-size: 26px;
            color: #fff;
        }

        .login-header__title {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 1px;
        }

        .login-header__title span {
            color: #ec6090;
        }

        .login-header__subtitle {
            font-size: 13px;
            color: #555;
            margin-top: 4px;
        }

        /* ── Card ──────────────────────────────── */
        .login-card {
            background: #181a1b;
            border: 1px solid #252728;
            border-radius: 20px;
            padding: 32px;
        }

        /* ── Alert ─────────────────────────────── */
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert--danger {
            background: rgba(220, 53, 69, 0.08);
            border: 1px solid rgba(220, 53, 69, 0.25);
            color: #f08080;
        }

        .alert--success {
            background: rgba(40, 167, 69, 0.08);
            border: 1px solid rgba(40, 167, 69, 0.25);
            color: #80c880;
        }

        /* ── Form ──────────────────────────────── */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .form-field {
            margin-bottom: 20px;
        }

        .form-field__label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        /* Input wrapper */
        .input-group {
            display: flex;
            align-items: center;
            background: #0f1011;
            border: 1.5px solid #252728;
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-group:focus-within {
            border-color: #ec6090;
            box-shadow: 0 0 0 3px rgba(236, 96, 144, 0.12);
        }

        .input-group__icon {
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ec6090;
            font-size: 14px;
            pointer-events: none;
        }

        .input-group__control {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: #e8e8e8;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            padding: 13px 10px 13px 0;
            min-width: 0;
        }

        .input-group__control::placeholder {
            color: #3a3c3d;
        }

        .input-group__toggle {
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: none;
            border: none;
            color: #555;
            font-size: 14px;
            cursor: pointer;
            padding: 0;
            transition: color 0.2s;
        }

        .input-group__toggle:hover {
            color: #ec6090;
        }

        .form-field__error {
            display: block;
            color: #f08080;
            font-size: 11px;
            margin-top: 5px;
        }

        /* ── Remember me ────────────────────────── */
        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .form-check__input {
            width: 15px;
            height: 15px;
            accent-color: #ec6090;
            cursor: pointer;
            flex-shrink: 0;
        }

        .form-check__label {
            font-size: 13px;
            color: #666;
            cursor: pointer;
        }

        /* ── Buttons ────────────────────────────── */
        .btn-primary {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #ec6090, #d44a7a);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.25s, transform 0.25s, box-shadow 0.25s;
            margin-bottom: 14px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #d44a7a, #c93d6d);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(236, 96, 144, 0.4);
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-secondary {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1.5px solid #252728;
            border-radius: 12px;
            color: #555;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: border-color 0.25s, color 0.25s;
        }

        .btn-secondary:hover {
            border-color: #ec6090;
            color: #ec6090;
        }

        /* Divider */
        .form-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            color: #333;
            font-size: 12px;
        }

        .form-divider::before,
        .form-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #252728;
        }

        /* ── Toast ──────────────────────────────── */
        .toast-region {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .toast-item {
            background: #181a1b;
            border: 1px solid #252728;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
            transform: translateX(110%);
            opacity: 0;
            min-width: 260px;
            max-width: 320px;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s;
        }

        .toast-item.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast-item--error {
            border-left: 3px solid #dc3545;
        }

        .toast-item--success {
            border-left: 3px solid #28a745;
        }

        .toast-item__title {
            font-size: 13px;
            font-weight: 700;
            color: #fff;
        }

        .toast-item__message {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }

        .toast-item__close {
            background: none;
            border: none;
            color: #444;
            cursor: pointer;
            font-size: 14px;
            margin-left: auto;
            flex-shrink: 0;
            line-height: 1;
        }
    </style>
</head>

<body>

    
    <aside class="toast-region" id="toastRegion" aria-live="polite" aria-atomic="true"></aside>

    
    <div class="login-page">

        
        <header class="login-header">
            <div class="login-header__icon" aria-hidden="true">
                <i class="fas fa-shield-halved"></i>
            </div>
            <h1 class="login-header__title">AZAZEL<span>WAREHOUSE</span></h1>
            <p class="login-header__subtitle">Admin Panel — Masuk untuk melanjutkan</p>
        </header>

        
        <section class="login-card" aria-label="Form login admin">

            
            <?php if(session('error')): ?>
                <div class="alert alert--danger" role="alert">
                    <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                    <span><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
                <div class="alert alert--success" role="alert">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            
            <form method="POST" action="<?php echo e(route('admin.login.post')); ?>" id="loginForm" class="login-form" novalidate>
                <?php echo csrf_field(); ?>

                
                <div class="form-field">
                    <label class="form-field__label" for="email">
                        Email Address
                    </label>
                    <div class="input-group">
                        <span class="input-group__icon" aria-hidden="true">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input class="input-group__control" type="email" id="email" name="email"
                            value="<?php echo e(old('email')); ?>" placeholder="admin@example.com" autocomplete="email" required
                            autofocus>
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="form-field__error" role="alert"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-field">
                    <label class="form-field__label" for="password">
                        Password
                    </label>
                    <div class="input-group">
                        <span class="input-group__icon" aria-hidden="true">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input class="input-group__control" type="password" id="password" name="password"
                            placeholder="Masukkan password" autocomplete="current-password" required>
                        <button type="button" class="input-group__toggle" id="togglePwBtn"
                            aria-label="Toggle visibility password">
                            <i class="fas fa-eye" id="togglePwIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="form-field__error" role="alert"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-check">
                    <input class="form-check__input" type="checkbox" id="remember" name="remember" value="1"
                        <?php echo e(old('remember') ? 'checked' : ''); ?>>
                    <label class="form-check__label" for="remember">
                        Remember me 30 hari
                    </label>
                </div>

                
                <button type="submit" class="btn-primary" id="submitBtn">
                    <i class="fas fa-sign-in-alt" id="submitIcon" aria-hidden="true"></i>
                    <span id="submitText">Sign In</span>
                </button>

                <p class="form-divider" aria-hidden="true">atau</p>

                <a href="<?php echo e(route('home')); ?>" class="btn-secondary">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    Kembali ke Website
                </a>

            </form>
        </section>

    </div>

    <script>
        /* ── Toggle password visibility ──── */
        document.getElementById('togglePwBtn').addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePwIcon');
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
            this.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });

        /* ── Loading state on submit ──────── */
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            const icon = document.getElementById('submitIcon');
            const text = document.getElementById('submitText');

            btn.disabled = true;
            icon.className = 'fas fa-spinner fa-spin';
            text.textContent = 'Signing in...';
        });

        /* ── Toast helper ─────────────────── */
        function showToast(type, title, message) {
            const region = document.getElementById('toastRegion');
            const item = document.createElement('div');

            item.className = `toast-item toast-item--${type}`;
            item.setAttribute('role', 'alert');
            item.innerHTML = `
                <div>
                    <p class="toast-item__title">${title}</p>
                    <p class="toast-item__message">${message}</p>
                </div>
                <button class="toast-item__close" aria-label="Tutup notifikasi">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>`;

            item.querySelector('.toast-item__close').addEventListener('click', () => item.remove());
            region.appendChild(item);
            requestAnimationFrame(() => item.classList.add('show'));
            setTimeout(() => {
                item.classList.remove('show');
                setTimeout(() => item.remove(), 400);
            }, 4000);
        }

        /* ── Flash session → toast ────────── */
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(session('error')): ?>
                showToast('error', 'Login Gagal', '<?php echo e(addslashes(session('error'))); ?>');
            <?php endif; ?>
            <?php if(session('success')): ?>
                showToast('success', 'Berhasil', '<?php echo e(addslashes(session('success'))); ?>');
            <?php endif; ?>
            <?php if(session('warning')): ?>
                showToast('error', 'Akses Ditolak', '<?php echo e(addslashes(session('warning'))); ?>');
            <?php endif; ?>
        });
    </script>

</body>

</html>
<?php /**PATH D:\1\azazelwarehouse\resources\views/admin/login.blade.php ENDPATH**/ ?>