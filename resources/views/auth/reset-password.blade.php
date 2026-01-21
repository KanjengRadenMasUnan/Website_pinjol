@extends('layouts.app')

@section('title', 'Reset Password | Danaku - Pinjaman Digital')

@section('content')
<div class="section-padding bg-gradient-light">
    <div class="container">
        <div class="row justify-content-center align-items-center g-5">
            
            {{-- Left Side: Info & Guide --}}
            <div class="col-lg-5" data-aos="fade-right">
                <div class="pe-lg-4">
                    <a href="{{ url('/') }}" class="brand-elegant mb-4 d-inline-block text-decoration-none">
                        <div class="brand-icon">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <span class="brand-text">Dana<span>ku</span></span>
                    </a>
                    
                    <h2 class="fw-bold mb-4">
                        <span class="text-dark">Buat Password</span><br>
                        <span class="text-gradient">Baru</span>
                    </h2>
                    
                    <p class="text-gray-600 mb-4">
                        Buat password baru yang kuat untuk keamanan akun Anda.
                    </p>

                    {{-- Password Requirements --}}
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3 text-gray-800">
                            <i class="fas fa-lock me-2 text-primary"></i> Password yang Aman
                        </h6>
                        <div class="d-flex align-items-start mb-2">
                            <div class="requirement-check me-3">
                                <i class="fas fa-check-circle text-gray-300"></i>
                            </div>
                            <div>
                                <small class="text-gray-600">Minimal 8 karakter</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-2">
                            <div class="requirement-check me-3">
                                <i class="fas fa-check-circle text-gray-300"></i>
                            </div>
                            <div>
                                <small class="text-gray-600">Huruf besar & kecil</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-2">
                            <div class="requirement-check me-3">
                                <i class="fas fa-check-circle text-gray-300"></i>
                            </div>
                            <div>
                                <small class="text-gray-600">Minimal 1 angka</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="requirement-check me-3">
                                <i class="fas fa-check-circle text-gray-300"></i>
                            </div>
                            <div>
                                <small class="text-gray-600">Unik dan mudah diingat</small>
                            </div>
                        </div>
                    </div>

                    {{-- Security Note --}}
                    <div class="bg-white rounded-elegant p-4 shadow-sm">
                        <h6 class="fw-bold mb-3 text-gray-800">
                            <i class="fas fa-shield-alt me-2 text-accent"></i> Keamanan Akun
                        </h6>
                        <p class="text-gray-600 small mb-0">
                            Setelah reset password, Anda akan logout dari semua perangkat. Login kembali dengan password baru.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right Side: Reset Form --}}
            <div class="col-lg-5" data-aos="fade-left" data-aos-delay="200">
                <div class="card border-0 shadow-elegant p-4 p-md-5 rounded-elegant">
                    <div class="text-center mb-4">
                        <div class="reset-icon mx-auto mb-3 bg-gradient-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-unlock-alt fa-lg"></i>
                        </div>
                        <h3 class="fw-bold text-gradient mb-2">Reset Password</h3>
                        <p class="text-gray-500 small">Buat password baru untuk akun Anda</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success border-0 rounded-elegant mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2"></i>
                                <div>{{ session('status') }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-elegant mb-4" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-exclamation-circle mt-1 me-2"></i>
                                <div>
                                    <small class="fw-semibold d-block mb-1">Periksa kesalahan:</small>
                                    <ul class="mb-0 ps-3 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        {{-- Email --}}
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-gray-700 mb-2">
                                Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-envelope text-gray-500"></i>
                                </span>
                                <input id="email" name="email" type="email" 
                                       class="form-control border-start-0 ps-3 @error('email') is-invalid @enderror" 
                                       value="{{ $email ?? old('email') }}" required autocomplete="email" readonly>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- New Password --}}
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold text-gray-700 mb-2">
                                Password Baru
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-lock text-gray-500"></i>
                                </span>
                                <input id="password" name="password" type="password" 
                                       class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror" 
                                       required autocomplete="new-password"
                                       placeholder="Minimal 8 karakter">
                                <button class="btn btn-light border-start-0" type="button" id="togglePassword">
                                    <i class="fas fa-eye text-gray-500"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                            <div class="mt-2" id="passwordStrength">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-gray-600">Kekuatan password:</small>
                                    <small class="fw-semibold" id="strengthText">Lemah</small>
                                </div>
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar bg-danger" id="strengthBar" style="width: 25%;"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold text-gray-700 mb-2">
                                Konfirmasi Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-lock text-gray-500"></i>
                                </span>
                                <input id="password-confirm" name="password_confirmation" type="password" 
                                       class="form-control border-start-0 border-end-0" 
                                       required autocomplete="new-password"
                                       placeholder="Ketik ulang password">
                                <button class="btn btn-light border-start-0" type="button" id="toggleConfirmPassword">
                                    <i class="fas fa-eye text-gray-500"></i>
                                </button>
                            </div>
                            <div class="text-danger small mt-2 d-none" id="passwordError">
                                <i class="fas fa-exclamation-circle me-1"></i> Password tidak cocok
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" class="btn-elegant btn-primary-elegant w-100 py-3 fw-semibold mb-4">
                            <i class="fas fa-save me-2"></i> Simpan Password
                        </button>

                        {{-- Back to Login --}}
                        <div class="text-center pt-3 border-top border-gray-200">
                            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-primary">
                                <i class="fas fa-arrow-left me-2"></i> Kembali ke Login
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Support Info --}}
                <div class="text-center mt-3">
                    <small class="text-gray-500">
                        <i class="fas fa-question-circle me-1"></i> Masih ada masalah?
                        <a href="mailto:support@danaku.id" class="text-decoration-none fw-semibold text-primary">
                            Hubungi Support
                        </a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .section-padding {
        padding: 4rem 0;
    }

    .brand-elegant {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .requirement-check {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .requirement-check .fa-check-circle.text-accent {
        color: var(--accent) !important;
    }

    .input-group {
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: all var(--transition-base);
    }

    .input-group:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .input-group-text {
        border: none;
        background: white;
        padding: 0.75rem 1rem;
    }

    .input-group .form-control {
        border: none;
        padding: 0.75rem 1rem;
        font-size: 0.9375rem;
    }

    .input-group .form-control[readonly] {
        background-color: var(--gray-50);
        color: var(--gray-600);
    }

    .input-group .btn-light {
        border: none;
        background: white;
        color: var(--gray-500);
        padding: 0.75rem 1rem;
        transition: all var(--transition-base);
    }

    .input-group .btn-light:hover {
        background: var(--primary-light);
        color: white;
    }

    .btn-elegant {
        padding: 0.75rem 1.5rem;
    }

    .alert-success {
        background-color: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.2);
        color: var(--accent-dark);
    }

    .alert-danger {
        background-color: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.2);
        color: #dc3545;
    }

    .progress {
        background-color: var(--gray-200);
        border-radius: var(--radius-full);
    }

    .progress-bar {
        border-radius: var(--radius-full);
        transition: width 0.3s ease;
    }

    @media (max-width: 768px) {
        .section-padding {
            padding: 3rem 0;
        }
        
        .col-lg-5 {
            max-width: 500px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggles
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPassword = document.getElementById('password-confirm');

        if (togglePassword && password) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                if (type === 'password') {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        }

        if (toggleConfirmPassword && confirmPassword) {
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                if (type === 'password') {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        }

        // Password strength checker
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        if (passwordInput && strengthBar && strengthText) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 8) strength += 25;
                if (/[A-Z]/.test(password)) strength += 25;
                if (/[a-z]/.test(password)) strength += 25;
                if (/[0-9]/.test(password)) strength += 25;
                
                strengthBar.style.width = strength + '%';
                
                if (strength < 50) {
                    strengthBar.className = 'progress-bar bg-danger';
                    strengthText.textContent = 'Lemah';
                    strengthText.className = 'fw-semibold text-danger';
                } else if (strength < 75) {
                    strengthBar.className = 'progress-bar bg-warning';
                    strengthText.textContent = 'Cukup';
                    strengthText.className = 'fw-semibold text-warning';
                } else {
                    strengthBar.className = 'progress-bar bg-success';
                    strengthText.textContent = 'Kuat';
                    strengthText.className = 'fw-semibold text-success';
                }

                // Update requirement checks in left panel
                updateRequirementCheck('length', password.length >= 8);
                updateRequirementCheck('uppercase', /[A-Z]/.test(password));
                updateRequirementCheck('lowercase', /[a-z]/.test(password));
                updateRequirementCheck('number', /[0-9]/.test(password));
            });
        }

        function updateRequirementCheck(type, isValid) {
            const requirements = {
                'length': 'Minimal 8 karakter',
                'uppercase': 'Huruf besar & kecil',
                'lowercase': 'Huruf besar & kecil',
                'number': 'Minimal 1 angka'
            };
            
            // Find and update all matching requirement items
            document.querySelectorAll('.requirement-check').forEach(check => {
                const textElement = check.nextElementSibling;
                if (textElement && textElement.textContent.includes(requirements[type])) {
                    const icon = check.querySelector('i');
                    if (isValid) {
                        icon.classList.remove('text-gray-300');
                        icon.classList.add('text-accent');
                    } else {
                        icon.classList.remove('text-accent');
                        icon.classList.add('text-gray-300');
                    }
                }
            });
        }

        // Password confirmation
        if (password && confirmPassword) {
            const passwordError = document.getElementById('passwordError');
            
            confirmPassword.addEventListener('input', function() {
                if (this.value && this.value !== password.value) {
                    passwordError.classList.remove('d-none');
                    this.classList.add('is-invalid');
                } else {
                    passwordError.classList.add('d-none');
                    this.classList.remove('is-invalid');
                }
            });
        }

        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Check if passwords match
                if (password && confirmPassword && password.value !== confirmPassword.value) {
                    e.preventDefault();
                    passwordError.classList.remove('d-none');
                    confirmPassword.classList.add('is-invalid');
                    confirmPassword.focus();
                    return false;
                }

                // Check password strength
                const strength = calculatePasswordStrength(password.value);
                if (strength < 50) {
                    e.preventDefault();
                    alert('Password terlalu lemah. Gunakan kombinasi huruf besar, kecil, dan angka.');
                    password.focus();
                    return false;
                }

                // Add loading state
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';
                }
            });
        }

        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            return strength;
        }

        // Input focus effects
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.input-group').classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.closest('.input-group').classList.remove('focused');
            });
        });

        // Auto focus on password field
        if (password) {
            setTimeout(() => {
                password.focus();
            }, 300);
        }
    });
</script>
@endpush