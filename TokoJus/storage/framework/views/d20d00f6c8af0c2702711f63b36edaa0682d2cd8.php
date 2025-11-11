<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login dengan <?php echo e($provider_name); ?> - JuiceFresh</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 24px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .provider-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: <?php echo e($provider_color); ?>;
        }

        h2 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1.5rem;
        }

        .provider-name {
            color: <?php echo e($provider_color); ?>;
            font-weight: 700;
        }

        .description {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        input:focus {
            border-color: <?php echo e($provider_color); ?>;
            outline: none;
            box-shadow: 0 0 0 3px rgba(66, 133, 244, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 1rem;
            padding: 5px;
            transition: color 0.3s;
        }

        .password-toggle:hover {
            color: <?php echo e($provider_color); ?>;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: <?php echo e($provider_color); ?>;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .forgot-password {
            text-align: center;
            margin-bottom: 20px;
        }

        .forgot-password a {
            color: <?php echo e($provider_color); ?>;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .back-link {
            color: #666;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: #333;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .requirements {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
            font-size: 0.9rem;
        }

        .requirements h4 {
            margin-bottom: 10px;
            color: #333;
        }

        .requirements ul {
            padding-left: 20px;
            color: #666;
        }

        .requirements li {
            margin-bottom: 5px;
        }

        .toggle-form {
            margin-top: 15px;
            color: #666;
        }

        .toggle-form a {
            color: <?php echo e($provider_color); ?>;
            text-decoration: none;
            font-weight: 600;
        }

        .toggle-form a:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 0.8rem;
            height: 15px;
        }

        .strength-weak { color: #e74c3c; }
        .strength-medium { color: #f39c12; }
        .strength-strong { color: #27ae60; }

        .reset-password-btn {
            width: 100%;
            padding: 14px;
            background: #FF6B6B;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .reset-password-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <div class="logo-icon">🍹</div>
            <div class="logo-text">JuiceFresh</div>
        </div>

        <div class="provider-icon">
            <?php if($provider == 'google'): ?>
                <i class="fab fa-google"></i>
            <?php else: ?>
                <i class="fab fa-microsoft"></i>
            <?php endif; ?>
        </div>

        <!-- Form Login -->
        <div id="login-form">
            <h2>Masuk dengan <span class="provider-name"><?php echo e($provider_name); ?></span></h2>
            <p class="description">
                Masukkan kredensial akun <?php echo e($provider_name); ?> Anda yang sudah terdaftar di JuiceFresh.
            </p>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <strong><i class="fas fa-exclamation-triangle"></i> Error:</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <strong><i class="fas fa-check-circle"></i> Sukses:</strong> <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e($provider == 'google' ? route('auth.google.process') : route('auth.microsoft.process')); ?>" id="loginForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="email">Email <?php echo e($provider_name); ?></label>
                    <input type="email" id="email" name="email" 
                           placeholder="contoh{{ $expected_domain }}" 
                           value="<?php echo e(old('email')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Masukkan password" required>
                    <button type="button" class="password-toggle" id="toggleLoginPassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <button type="submit" class="login-btn" id="loginButton">
                    <i class="fab fa-<?php echo e($provider); ?>"></i> 
                    Masuk dengan <?php echo e($provider_name); ?>

                </button>

                <div class="forgot-password">
                    <a href="#" id="show-forgot-password">Lupa password?</a>
                </div>
            </form>

            <div class="toggle-form">
                Belum punya akun? <a href="#" id="show-register">Daftar di sini</a>
            </div>
        </div>

        <!-- Form Pendaftaran -->
        <div id="register-form" class="hidden">
            <h2>Daftar dengan <span class="provider-name"><?php echo e($provider_name); ?></span></h2>
            <p class="description">
                Daftarkan akun <?php echo e($provider_name); ?> Anda untuk bergabung dengan JuiceFresh.
            </p>

            <form method="POST" action="<?php echo e($provider == 'google' ? route('auth.google.process') : route('auth.microsoft.process')); ?>" id="registerForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="provider" value="<?php echo e($provider); ?>">
                
                <div class="form-group">
                    <label for="reg-name">Nama Lengkap</label>
                    <input type="text" id="reg-name" name="name" 
                           placeholder="Masukkan nama lengkap" 
                           value="<?php echo e(old('name')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-email">Email <?php echo e($provider_name); ?></label>
                    <input type="email" id="reg-email" name="email" 
                           placeholder="contoh{{ $expected_domain }}" 
                           value="<?php echo e(old('email')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="reg-password">Password</label>
                    <input type="password" id="reg-password" name="password" 
                           placeholder="Buat password (minimal 8 karakter)" 
                           minlength="8" required>
                    <button type="button" class="password-toggle" id="toggleRegPassword">
                        <i class="fas fa-eye"></i>
                    </button>
                    <div class="password-strength" id="passwordStrength"></div>
                </div>
                
                <div class="form-group">
                    <label for="reg-password-confirm">Konfirmasi Password</label>
                    <input type="password" id="reg-password-confirm" name="password_confirmation" 
                           placeholder="Ulangi password" required>
                    <button type="button" class="password-toggle" id="toggleRegPasswordConfirm">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <button type="submit" class="register-btn" id="registerButton">
                    <i class="fas fa-user-plus"></i> 
                    Daftar dengan <?php echo e($provider_name); ?>

                </button>
            </form>

            <div class="toggle-form">
                Sudah punya akun? <a href="#" id="show-login">Masuk di sini</a>
            </div>
        </div>

        <!-- Form Lupa Password -->
        <div id="forgot-password-form" class="hidden">
            <h2>Lupa Password</h2>
            <p class="description">
                Masukkan email <?php echo e($provider_name); ?> Anda untuk mereset password.
            </p>

            <form method="POST" action="<?php echo e($provider == 'google' ? route('auth.google.process') : route('auth.microsoft.process')); ?>" id="forgotPasswordForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="forgot_password">
                <input type="hidden" name="provider" value="<?php echo e($provider); ?>">
                
                <div class="form-group">
                    <label for="forgot-email">Email <?php echo e($provider_name); ?></label>
                    <input type="email" id="forgot-email" name="email" 
                           placeholder="contoh{{ $expected_domain }}" 
                           value="<?php echo e(old('email')); ?>" required>
                </div>

                <button type="submit" class="reset-password-btn" id="resetPasswordButton">
                    <i class="fas fa-key"></i> 
                    Reset Password
                </button>
            </form>

            <div class="toggle-form">
                Ingat password? <a href="#" id="show-login-from-forgot">Masuk di sini</a>
            </div>
        </div>

        <div class="requirements">
            <h4><i class="fas fa-info-circle"></i> Persyaratan:</h4>
            <ul>
                <li>Email harus menggunakan domain {{ $expected_domain }}</li>
                <li>Password minimal 8 karakter</li>
                <li>Pastikan data yang Anda masukkan valid</li>
            </ul>
        </div>

        <a href="<?php echo e(route('login')); ?>" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke halaman login
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const forgotPasswordForm = document.getElementById('forgot-password-form');
            const showRegister = document.getElementById('show-register');
            const showLogin = document.getElementById('show-login');
            const showForgotPassword = document.getElementById('show-forgot-password');
            const showLoginFromForgot = document.getElementById('show-login-from-forgot');
            
            // Simpan data user di localStorage untuk simulasi
            let users = JSON.parse(localStorage.getItem('juicefresh_users')) || [];
            
            // Tambahkan user demo jika belum ada
            if (users.length === 0) {
                users.push({
                    email: 'demo{{ $expected_domain }}',
                    password: 'password123',
                    name: 'Demo User'
                });
                localStorage.setItem('juicefresh_users', JSON.stringify(users));
            }
            
            // Toggle antara form login, pendaftaran, dan lupa password
            showRegister.addEventListener('click', function(e) {
                e.preventDefault();
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                forgotPasswordForm.classList.add('hidden');
                document.getElementById('reg-name').focus();
            });
            
            showLogin.addEventListener('click', function(e) {
                e.preventDefault();
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                forgotPasswordForm.classList.add('hidden');
                document.getElementById('email').focus();
            });
            
            showForgotPassword.addEventListener('click', function(e) {
                e.preventDefault();
                loginForm.classList.add('hidden');
                registerForm.classList.add('hidden');
                forgotPasswordForm.classList.remove('hidden');
                document.getElementById('forgot-email').focus();
            });
            
            showLoginFromForgot.addEventListener('click', function(e) {
                e.preventDefault();
                forgotPasswordForm.classList.add('hidden');
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                document.getElementById('email').focus();
            });
            
            // Validasi domain email
            const emailInput = document.getElementById('email');
            const regEmailInput = document.getElementById('reg-email');
            const forgotEmailInput = document.getElementById('forgot-email');
            const expectedDomain = "<?php echo e($expected_domain); ?>";
            
            function validateEmailDomain(input) {
                const email = input.value;
                if (email && !email.endsWith('@' + expectedDomain)) {
                    input.style.borderColor = '#FF6B6B';
                    input.setCustomValidity(`Email harus menggunakan domain @${expectedDomain}`);
                    return false;
                } else {
                    input.style.borderColor = '#e1e5e9';
                    input.setCustomValidity('');
                    return true;
                }
            }
            
            emailInput.addEventListener('blur', function() {
                validateEmailDomain(this);
            });
            
            regEmailInput.addEventListener('blur', function() {
                validateEmailDomain(this);
            });
            
            forgotEmailInput.addEventListener('blur', function() {
                validateEmailDomain(this);
            });
            
            // Validasi konfirmasi password
            const passwordInput = document.getElementById('reg-password');
            const passwordConfirmInput = document.getElementById('reg-password-confirm');
            
            function validatePassword() {
                if (passwordInput.value !== passwordConfirmInput.value) {
                    passwordConfirmInput.setCustomValidity('Password tidak cocok');
                    passwordConfirmInput.style.borderColor = '#FF6B6B';
                    return false;
                } else {
                    passwordConfirmInput.setCustomValidity('');
                    passwordConfirmInput.style.borderColor = '#e1e5e9';
                    return true;
                }
            }
            
            passwordInput.addEventListener('keyup', validatePassword);
            passwordConfirmInput.addEventListener('keyup', validatePassword);
            
            // Toggle visibility password untuk login
            const toggleLoginPassword = document.getElementById('toggleLoginPassword');
            const loginPassword = document.getElementById('password');
            
            toggleLoginPassword.addEventListener('click', function() {
                const type = loginPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                loginPassword.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
            
            // Toggle visibility password untuk registrasi
            const toggleRegPassword = document.getElementById('toggleRegPassword');
            const regPassword = document.getElementById('reg-password');
            
            toggleRegPassword.addEventListener('click', function() {
                const type = regPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                regPassword.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
            
            // Toggle visibility konfirmasi password
            const toggleRegPasswordConfirm = document.getElementById('toggleRegPasswordConfirm');
            const regPasswordConfirm = document.getElementById('reg-password-confirm');
            
            toggleRegPasswordConfirm.addEventListener('click', function() {
                const type = regPasswordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
                regPasswordConfirm.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
            
            // Indikator kekuatan password
            const passwordStrength = document.getElementById('passwordStrength');
            
            regPassword.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let message = '';
                let className = '';
                
                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                if (password.match(/\d/)) strength++;
                if (password.match(/[^a-zA-Z\d]/)) strength++;
                
                switch(strength) {
                    case 0:
                    case 1:
                        message = 'Password lemah';
                        className = 'strength-weak';
                        break;
                    case 2:
                    case 3:
                        message = 'Password cukup';
                        className = 'strength-medium';
                        break;
                    case 4:
                        message = 'Password kuat';
                        className = 'strength-strong';
                        break;
                }
                
                passwordStrength.textContent = message;
                passwordStrength.className = 'password-strength ' + className;
            });
            
            // SweetAlert untuk form submission
            const loginButton = document.getElementById('loginButton');
            const registerButton = document.getElementById('registerButton');
            const resetPasswordButton = document.getElementById('resetPasswordButton');
            
            loginButton.addEventListener('click', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                if (!validateEmailDomain(emailInput)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Email Tidak Valid',
                        text: `Email harus menggunakan domain @${expectedDomain}`,
                        confirmButtonColor: '<?php echo e($provider_color); ?>'
                    });
                    return;
                }
                
                if (!password) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Password Kosong',
                        text: 'Silakan masukkan password Anda',
                        confirmButtonColor: '<?php echo e($provider_color); ?>'
                    });
                    return;
                }
                
                // Validasi login dengan data dari localStorage
                const users = JSON.parse(localStorage.getItem('juicefresh_users')) || [];
                const user = users.find(u => u.email === email);
                
                if (!user) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: 'Email tidak terdaftar',
                        confirmButtonColor: '<?php echo e($provider_color); ?>'
                    });
                    return;
                }
                
                if (user.password !== password) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: 'Password salah',
                        confirmButtonColor: '<?php echo e($provider_color); ?>'
                    });
                    return;
                }
                
                // Login berhasil
                Swal.fire({
                    title: 'Login Berhasil!',
                    text: `Selamat datang, ${user.name}!`,
                    icon: 'success',
                    confirmButtonColor: '<?php echo e($provider_color); ?>',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    // Simpan status login di localStorage
                    localStorage.setItem('juicefresh_current_user', JSON.stringify(user));
                    // Redirect ke dashboard atau halaman utama
                    window.location.href = '/dashboard';
                });
            });
            
            registerButton.addEventListener('click', function(e) {
                e.preventDefault();
                
                const name = document.getElementById('reg-name').value;
                const email = document.getElementById('reg-email').value;
                const password = document.getElementById('reg-password').value;
                const passwordConfirm = document.getElementById('reg-password-confirm').value;
                
                if (!name) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Nama Kosong',
                        text: 'Silakan masukkan nama lengkap Anda',
                        confirmButtonColor: '#4CAF50'
                    });
                    return;
                }
                
                if (!validateEmailDomain(regEmailInput)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Email Tidak Valid',
                        text: `Email harus menggunakan domain @${expectedDomain}`,
                        confirmButtonColor: '#4CAF50'
                    });
                    return;
                }
                
                if (password !== passwordConfirm) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Password Tidak Cocok',
                        text: 'Pastikan password dan konfirmasi password sama',
                        confirmButtonColor: '#4CAF50'
                    });
                    return;
                }
                
                if (password.length < 8) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Password Terlalu Pendek',
                        text: 'Password harus minimal 8 karakter',
                        confirmButtonColor: '#4CAF50'
                    });
                    return;
                }
                
                // Simpan data user baru ke localStorage
                const users = JSON.parse(localStorage.getItem('juicefresh_users')) || [];
                const existingUser = users.find(u => u.email === email);
                
                if (existingUser) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Pendaftaran Gagal',
                        text: 'Email sudah terdaftar',
                        confirmButtonColor: '#4CAF50'
                    });
                    return;
                }
                
                // Tambahkan user baru
                const newUser = {
                    email: email,
                    password: password,
                    name: name
                };
                users.push(newUser);
                localStorage.setItem('juicefresh_users', JSON.stringify(users));
                
                // Pendaftaran berhasil
                Swal.fire({
                    title: 'Pendaftaran Berhasil!',
                    text: 'Akun Anda telah berhasil dibuat. Silakan login dengan email dan password Anda.',
                    icon: 'success',
                    confirmButtonColor: '#4CAF50'
                }).then(() => {
                    // Kembali ke form login
                    registerForm.classList.add('hidden');
                    loginForm.classList.remove('hidden');
                    document.getElementById('email').value = email;
                    document.getElementById('password').value = '';
                    document.getElementById('email').focus();
                });
            });
            
            resetPasswordButton.addEventListener('click', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('forgot-email').value;
                
                if (!validateEmailDomain(forgotEmailInput)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Email Tidak Valid',
                        text: `Email harus menggunakan domain @${expectedDomain}`,
                        confirmButtonColor: '#FF6B6B'
                    });
                    return;
                }
                
                // Validasi email terdaftar
                const users = JSON.parse(localStorage.getItem('juicefresh_users')) || [];
                const user = users.find(u => u.email === email);
                
                if (!user) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Email Tidak Ditemukan',
                        text: 'Email tidak terdaftar di sistem',
                        confirmButtonColor: '#FF6B6B'
                    });
                    return;
                }
                
                // Reset password berhasil
                Swal.fire({
                    title: 'Reset Password Berhasil!',
                    html: `Link reset password telah dikirim ke <strong>${email}</strong><br><br>
                           <small>Untuk demo, password Anda tetap: <strong>${user.password}</strong></small>`,
                    icon: 'success',
                    confirmButtonColor: '#FF6B6B'
                }).then(() => {
                    // Kembali ke form login
                    forgotPasswordForm.classList.add('hidden');
                    loginForm.classList.remove('hidden');
                    document.getElementById('email').value = email;
                    document.getElementById('email').focus();
                });
            });
            
            // Auto-focus email field
            if (emailInput) {
                emailInput.focus();
            }
            
            // Tampilkan SweetAlert jika ada error dari server
            <?php if($errors->any()): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    html: `<?php echo implode('<br>', $errors->all()); ?>`,
                    confirmButtonColor: '<?php echo e($provider_color); ?>'
                });
            <?php endif; ?>
            
            <?php if(session('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '<?php echo e(session('success')); ?>',
                    confirmButtonColor: '<?php echo e($provider_color); ?>'
                });
            <?php endif; ?>
        });
    </script>
</body>
</html><?php /**PATH C:\laragon\www\TokoJus\resources\views/social-login.blade.php ENDPATH**/ ?>