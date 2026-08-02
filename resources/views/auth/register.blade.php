<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Akun - Sistem Akademik SMPN 66</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 0;
        }
        .register-card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeInUp 0.6s ease;
        }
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
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            text-align: center;
        }
        .register-header h4 {
            color: white;
            margin-bottom: 5px;
            font-weight: 700;
        }
        .register-header p {
            color: rgba(255,255,255,0.9);
            font-size: 0.85rem;
            margin: 0;
        }
        .register-body {
            padding: 30px;
            background: white;
        }
        .form-control {
            border-radius: 10px;
            padding: 11px 15px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .form-control.is-invalid {
            border-color: #dc2626;
        }
        .invalid-feedback {
            font-size: 0.75rem;
            margin-top: 5px;
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .input-icon .form-control {
            padding-left: 45px;
        }
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
        }
        .password-strength {
            margin-top: 8px;
            font-size: 0.7rem;
        }
        .strength-text {
            font-weight: 600;
        }
        .info-box {
            background: #f0f4ff;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .info-box i {
            font-size: 1.2rem;
            color: #667eea;
        }
        .info-box small {
            color: #1e293b;
            flex: 1;
        }
        .email-info {
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="register-card">
                <div class="register-header">
                    <i class="fas fa-user-check fa-2x mb-2" style="color: white;"></i>
                    <h4>Aktivasi Akun</h4>
                    <p>Aktivasi akun dengan email yang telah didaftarkan oleh admin</p>
                </div>
                <div class="register-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Terjadi kesalahan!</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        <small>Silakan aktivasi akun Anda menggunakan email yang sudah didaftarkan oleh admin sekolah.</small>
                    </div>
                    
                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        
                        <!-- Email (harus sudah terdaftar di sistem) -->
                        <div class="mb-3">
                            <label class="form-label required">Email Address</label>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" 
                                       placeholder="Masukkan email dari admin" 
                                       required>
                            </div>
                            <small class="text-muted">Masukkan email yang sudah didaftarkan oleh admin sekolah</small>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Nama Lengkap (ditampilkan jika email valid) -->
                        <div class="mb-3" id="namaField" style="display: none;">
                            <label class="form-label required">Nama Lengkap</label>
                            <div class="input-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" name="name" id="name" 
                                       class="form-control" 
                                       placeholder="Nama lengkap" readonly 
                                       style="background-color: #f1f5f9;">
                            </div>
                            <small class="text-muted">Nama sesuai data dari admin</small>
                        </div>
                        
                        <!-- Password -->
                        <div class="mb-3" id="passwordField" style="display: none;">
                            <label class="form-label required">Buat Password</label>
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" id="password" 
                                       class="form-control" 
                                       placeholder="Minimal 6 karakter" 
                                       onkeyup="checkPasswordStrength()">
                            </div>
                            <div class="password-strength">
                                <span class="text-muted">Kekuatan password: </span>
                                <span id="strengthText" class="strength-text">-</span>
                            </div>
                        </div>
                        
                        <!-- Konfirmasi Password -->
                        <div class="mb-3" id="confirmField" style="display: none;">
                            <label class="form-label required">Konfirmasi Password</label>
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password_confirmation" id="password_confirmation" 
                                       class="form-control" placeholder="Ulangi password">
                            </div>
                        </div>
                        
                        <div id="submitButton" style="display: none;">
                            <button type="submit" class="btn btn-register w-100 text-white">
                                <i class="fas fa-check-circle me-2"></i>Aktivasi Akun
                            </button>
                        </div>
                    </form>
                    
                    <div class="login-link">
                        <p class="mb-0 text-muted">Sudah punya akun?</p>
                        <a href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i>Masuk ke Sistem
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Cek email apakah sudah terdaftar di sistem
    const emailInput = document.getElementById('email');
    const namaField = document.getElementById('namaField');
    const passwordField = document.getElementById('passwordField');
    const confirmField = document.getElementById('confirmField');
    const submitButton = document.getElementById('submitButton');
    const nameInput = document.getElementById('name');
    let emailTimeout;
    
    emailInput.addEventListener('input', function() {
        clearTimeout(emailTimeout);
        const email = this.value;
        
        if (email.length > 3 && email.includes('@')) {
            emailTimeout = setTimeout(() => {
                checkEmail(email);
            }, 500);
        } else {
            hideActivationForm();
        }
    });
    
    function checkEmail(email) {
        fetch('/check-email', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email })
        })
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                // Email terdaftar, tampilkan form aktivasi
                nameInput.value = data.name;
                namaField.style.display = 'block';
                passwordField.style.display = 'block';
                confirmField.style.display = 'block';
                submitButton.style.display = 'block';
                emailInput.classList.remove('is-invalid');
                emailInput.classList.add('is-valid');
            } else {
                // Email tidak terdaftar
                hideActivationForm();
                emailInput.classList.add('is-invalid');
                emailInput.classList.remove('is-valid');
                
                // Tampilkan pesan error
                let errorDiv = emailInput.nextElementSibling;
                if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    emailInput.parentNode.appendChild(errorDiv);
                }
                errorDiv.innerHTML = 'Email tidak terdaftar di sistem. Hubungi admin sekolah.';
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    
    function hideActivationForm() {
        namaField.style.display = 'none';
        passwordField.style.display = 'none';
        confirmField.style.display = 'none';
        submitButton.style.display = 'none';
        nameInput.value = '';
    }
    
    // Check password strength
    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const strengthText = document.getElementById('strengthText');
        
        if (password.length === 0) {
            strengthText.innerHTML = '-';
            strengthText.style.color = '#94a3b8';
            return;
        }
        
        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;
        
        if (strength <= 2) {
            strengthText.innerHTML = 'Lemah';
            strengthText.style.color = '#dc2626';
        } else if (strength <= 4) {
            strengthText.innerHTML = 'Sedang';
            strengthText.style.color = '#f59e0b';
        } else {
            strengthText.innerHTML = 'Kuat';
            strengthText.style.color = '#10b981';
        }
    }
    
    // Password confirmation validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    
    function validatePasswordMatch() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Password tidak cocok');
        } else {
            confirmPassword.setCustomValidity('');
        }
    }
    
    if (password) {
        password.addEventListener('change', validatePasswordMatch);
        password.addEventListener('keyup', validatePasswordMatch);
    }
    if (confirmPassword) {
        confirmPassword.addEventListener('keyup', validatePasswordMatch);
    }
</script>
</body>
</html>