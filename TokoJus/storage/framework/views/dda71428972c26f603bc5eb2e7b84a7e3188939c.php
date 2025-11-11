<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JuiceFresh</title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍹</text></svg>">
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255, 107, 107, 0.3), rgba(255, 142, 83, 0.3));
            z-index: 1;
        }

        .left-panel-content {
            position: relative;
            z-index: 2;
        }

        .left-panel h1 {
            font-size: 2.5rem;
            margin-bottom: 25px;
            font-weight: 700;
            line-height: 1.2;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .left-panel p {
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 20px;
            opacity: 0.95;
        }

        .highlight {
            color: #FFD700;
            font-weight: 600;
        }

        .right-panel {
            flex: 1;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            justify-content: center;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 28px;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .login-form {
            width: 100%;
        }

        .login-form h2 {
            margin-bottom: 30px;
            color: #333;
            font-size: 1.8rem;
            text-align: center;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #555;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            padding-right: 50px;
            background: #f8f9fa;
        }

        .form-group input:focus {
            border-color: #FF6B6B;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
            outline: none;
            background: white;
            transform: translateY(-2px);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 45px;
            background: none;
            border: none;
            color: #777;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s;
            padding: 0;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .password-toggle:hover {
            color: #FF6B6B;
            background: rgba(255, 107, 107, 0.1);
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 10px;
            transform: scale(1.2);
            accent-color: #FF6B6B;
        }

        .remember-me label {
            color: #555;
            font-size: 0.95rem;
            margin-bottom: 0;
            font-weight: 500;
        }

        .forgot-password {
            color: #FF6B6B;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 0.95rem;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .forgot-password:hover {
            color: #ff3b3b;
            background: rgba(255, 107, 107, 0.1);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }

        .login-btn:active {
            transform: translateY(-1px);
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
            color: #777;
            font-size: 0.9rem;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e1e5e9;
        }

        .divider span {
            background: white;
            padding: 0 15px;
            position: relative;
        }

        .social-login {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 25px;
        }

        .social-btn {
            width: 100%;
            padding: 14px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            background: white;
            color: #333;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 1rem;
        }

        .social-btn:hover {
            border-color: #FF6B6B;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .social-btn.google {
            border-color: #4285F4;
            color: #4285F4;
        }

        .social-btn.google:hover {
            background: #4285F4;
            color: white;
        }

        .social-btn.microsoft {
            border-color: #00A4EF;
            color: #00A4EF;
        }

        .social-btn.microsoft:hover {
            background: #00A4EF;
            color: white;
        }

        .signup-link {
            text-align: center;
            color: #555;
            margin-top: 20px;
            font-size: 0.95rem;
        }

        .signup-link a {
            color: #FF6B6B;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .signup-link a:hover {
            color: #ff3b3b;
            background: rgba(255, 107, 107, 0.1);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 2px solid transparent;
            font-weight: 500;
        }

        .alert-success {
            color: #0f5132;
            background-color: #d1e7dd;
            border-color: #badbcc;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
            font-weight: 500;
        }

        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.1) !important;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }

            .container {
                flex-direction: column;
                min-height: auto;
                max-width: 500px;
            }
            
            .left-panel {
                min-height: 250px;
                padding: 40px 30px;
                text-align: center;
            }

            .left-panel h1 {
                font-size: 2rem;
            }

            .left-panel p {
                font-size: 1rem;
            }

            .right-panel {
                min-height: auto;
                padding: 40px 30px;
            }

            .logo {
                justify-content: center;
                margin-bottom: 30px;
            }

            .login-form h2 {
                font-size: 1.6rem;
                margin-bottom: 25px;
            }

            .remember-forgot {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .left-panel {
                padding: 30px 25px;
                min-height: 200px;
            }

            .left-panel h1 {
                font-size: 1.8rem;
            }

            .left-panel p {
                font-size: 0.95rem;
            }

            .right-panel {
                padding: 30px 25px;
            }

            .logo-text {
                font-size: 1.7rem;
            }

            .logo-icon {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }

            .login-form h2 {
                font-size: 1.4rem;
            }

            .form-group input {
                padding: 14px 16px;
            }

            .social-btn {
                padding: 12px;
                font-size: 0.95rem;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animated {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Loading state */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-right-color: transparent;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="container animated">
        <div class="left-panel">
            <div class="left-panel-content">
                <h1>Selamat Datang di JuiceFresh</h1>
                <p>Rasakan kesegaran alami dari buah-buahan pilihan kami. Nikmati berbagai varian jus buah yang menyegarkan dan menyehatkan.</p>
                <p>Login untuk menikmati <span class="highlight">promo spesial</span> dan pengalaman berbelanja yang lebih personal.</p>
            </div>
        </div>
        
        <div class="right-panel">
            <div class="logo">
                <div class="logo-icon">🍹</div>
                <div class="logo-text">JuiceFresh</div>
            </div>
            
            <div class="login-form">
                <h2>Masuk ke Akun Anda</h2>
                
                <!-- Alert Messages -->
                <?php if(session('success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <ul class="mb-0" style="padding-left: 20px;">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Laravel Form -->
                <form method="POST" action="<?php echo e(route('login.submit')); ?>" id="loginForm">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email" id="email" name="email" class="<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               placeholder="nama@contoh.com" value="<?php echo e(old('email')); ?>" required>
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
                        <label for="password">
                            <i class="fas fa-lock"></i> Kata Sandi
                        </label>
                        <input type="password" id="password" name="password" class="<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               placeholder="Masukkan kata sandi" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            👁️
                        </button>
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
                    
                    <div class="remember-forgot">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Ingat saya</label>
                        </div>
                        <a href="#" class="forgot-password" id="forgotPassword">Lupa kata sandi?</a>
                    </div>
                    
                    <button type="submit" class="login-btn" id="submitBtn">
                        <span class="btn-text">Masuk</span>
                    </button>
                </form>

                <div class="divider">
                    <span>Atau masuk dengan</span>
                </div>

                <div class="social-login">
                    <a href="<?php echo e(route('auth.google')); ?>" class="social-btn google">
                        <i class="fab fa-google"></i>
                        Google
                    </a>
                    <a href="<?php echo e(route('auth.microsoft')); ?>" class="social-btn microsoft">
                        <i class="fab fa-microsoft"></i>
                        Microsoft
                    </a>
                </div>

                <div class="signup-link">
                    Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar di sini</a>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Change icon
                this.innerHTML = type === 'password' ? '👁️' : '🔒';
            });
        }

        // Form submission loading state
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');

        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
                btnText.style.opacity = '0';
            });
        }

        // Animasi hover untuk tombol
        const loginBtn = document.querySelector('.login-btn');
        if (loginBtn) {
            loginBtn.addEventListener('mouseover', function() {
                if (!this.classList.contains('loading')) {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = '0 8px 25px rgba(255, 107, 107, 0.4)';
                }
            });
            
            loginBtn.addEventListener('mouseout', function() {
                if (!this.classList.contains('loading')) {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 4px 15px rgba(255, 107, 107, 0.3)';
                }
            });
        }

        // Fitur lupa password dengan SweetAlert
        const forgotPassword = document.getElementById('forgotPassword');
        if (forgotPassword) {
            forgotPassword.addEventListener('click', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Lupa Kata Sandi?',
                    html: `
                        <p>Masukkan email Anda untuk mereset kata sandi:</p>
                        <input type="email" id="resetEmail" class="swal2-input" placeholder="Email Anda">
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Kirim Link Reset',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#FF6B6B',
                    cancelButtonColor: '#6c757d',
                    background: '#fff',
                    iconColor: '#FF6B6B',
                    showClass: {
                        popup: 'animated fadeInUp'
                    },
                    hideClass: {
                        popup: 'animated fadeOutDown'
                    },
                    preConfirm: () => {
                        const email = Swal.getPopup().querySelector('#resetEmail').value;
                        if (!email) {
                            Swal.showValidationMessage('Harap masukkan email Anda');
                            return false;
                        }
                        return { email: email };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Link Terkirim!',
                            text: 'Kami telah mengirim link reset password ke email Anda.',
                            icon: 'success',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#FF6B6B',
                            background: '#fff',
                            iconColor: '#FF6B6B',
                            showClass: {
                                popup: 'animated fadeInUp'
                            }
                        });
                    }
                });
            });
        }

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    alert.style.transition = 'opacity 0.5s ease';
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500);
                }, 5000);
            });

            // Auto-focus email field
            const emailField = document.getElementById('email');
            if (emailField && !emailField.value) {
                emailField.focus();
            }
        });

        // Enhanced input animations
        const inputs = document.querySelectorAll('.form-group input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

       // Ganti kode social login di login.blade.php dengan ini:

// Login dengan Google - Redirect ke halaman verifikasi
document.getElementById('googleLogin').addEventListener('click', function() {
    window.location.href = "<?php echo e(route('auth.google')); ?>";
});

// Login dengan Microsoft - Redirect ke halaman verifikasi  
document.getElementById('microsoftLogin').addEventListener('click', function() {
    window.location.href = "<?php echo e(route('auth.microsoft')); ?>";
});

// Fitur daftar akun dengan SweetAlert - Redirect ke halaman registrasi
document.getElementById('signupLink').addEventListener('click', function(e) {
    e.preventDefault();
    window.location.href = "<?php echo e(route('register')); ?>";
});
    </script>
</body>
</html><?php /**PATH C:\laragon\www\TokoJus\resources\views/login.blade.php ENDPATH**/ ?>