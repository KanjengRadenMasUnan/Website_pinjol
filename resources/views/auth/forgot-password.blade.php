@extends('layouts.app')

@section('title', 'Lupa Password | Danaku - Pinjaman Digital')

@section('content')
<div class="section-padding bg-gradient-light">
    <div class="container">
        <div class="row justify-content-center align-items-center g-5">
            
            {{-- Left Side: Info & Security --}}
            <div class="col-lg-5" data-aos="fade-right">
                <div class="pe-lg-4">
                    <a href="{{ url('/') }}" class="brand-elegant mb-4 d-inline-block text-decoration-none">
                        <div class="brand-icon">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <span class="brand-text">Dana<span>ku</span></span>
                    </a>
                    
                    <h2 class="fw-bold mb-4">
                        <span class="text-dark">Reset Password</span><br>
                        <span class="text-gradient">Anda</span>
                    </h2>
                    
                    <p class="text-gray-600 mb-4">
                        Masukkan email Anda untuk menerima tautan reset password.
                    </p>

                    {{-- Security Steps --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="step-number me-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 36px; height: 36px;">
                                    <span class="fw-bold text-primary">1</span>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-gray-800">Masukkan Email</h6>
                                <p class="text-gray-600 small mb-0">Email harus sama dengan yang terdaftar</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="step-number me-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 36px; height: 36px;">
                                    <span class="fw-bold text-primary">2</span>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-gray-800">Terima Email</h6>
                                <p class="text-gray-600 small mb-0">Link reset akan dikirim ke email Anda</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="step-number me-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 36px; height: 36px;">
                                    <span class="fw-bold text-primary">3</span>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-gray-800">Reset Password</h6>
                                <p class="text-gray-600 small mb-0">Buat password baru yang kuat</p>
                            </div>
                        </div>
                    </div>

                    {{-- Security Tips --}}
                    <div class="bg-white rounded-elegant p-4 shadow-sm">
                        <h6 class="fw-bold mb-3 text-gray-800">
                            <i class="fas fa-shield-alt me-2 text-accent"></i> Tips Keamanan
                        </h6>
                        <ul class="list-unstyled small text-gray-600 mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-accent me-2"></i> Link reset berlaku 60 menit
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-accent me-2"></i> Periksa folder spam/junk
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-accent me-2"></i> Gunakan password yang kuat
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Right Side: Reset Form --}}
            <div class="col-lg-5" data-aos="fade-left" data-aos-delay="200">
                <div class="card border-0 shadow-elegant p-4 p-md-5 rounded-elegant">
                    <div class="text-center mb-4">
                        <div class="password-icon mx-auto mb-3 bg-gradient-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-key fa-lg"></i>
                        </div>
                        <h3 class="fw-bold text-gradient mb-2">Lupa Password?</h3>
                        <p class="text-gray-500 small">Kami akan mengirim link reset ke email Anda</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success border-0 rounded-elegant mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2"></i>
                                <div>{{ session('status') }}</div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-gray-700 mb-2">
                                Email Terdaftar
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-envelope text-gray-500"></i>
                                </span>
                                <input id="email" name="email" type="email" 
                                       class="form-control border-start-0 ps-3 @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" required autocomplete="email" autofocus
                                       placeholder="email@contoh.com">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" class="btn-elegant btn-primary-elegant w-100 py-3 fw-semibold mb-4">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Link Reset
                        </button>

                        {{-- Security Note --}}
                        <div class="bg-gray-50 rounded-elegant p-3 mb-4">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-info-circle text-primary mt-1 me-2"></i>
                                <div>
                                    <small class="fw-semibold text-gray-700 d-block mb-1">Keamanan Akun Anda</small>
                                    <small class="text-gray-600">
                                        Link reset password akan kadaluarsa dalam 60 menit. Jika tidak menerima email, periksa folder spam.
                                    </small>
                                </div>
                            </div>
                        </div>

                        {{-- Back to Login --}}
                        <div class="text-center pt-3 border-top border-gray-200">
                            <p class="mb-3 text-gray-600 small">Ingat password Anda?</p>
                            <a href="{{ route('login') }}" class="btn-elegant btn-outline-elegant px-4 py-2 fw-semibold">
                                <i class="fas fa-sign-in-alt me-2"></i> Kembali Login
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Support Info --}}
                <div class="text-center mt-3">
                    <small class="text-gray-500">
                        <i class="fas fa-question-circle me-1"></i> Butuh bantuan?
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

    .step-number {
        flex-shrink: 0;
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

    .btn-elegant {
        padding: 0.75rem 1.5rem;
    }

    .bg-gray-50 {
        background-color: var(--gray-50);
    }

    .alert-success {
        background-color: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.2);
        color: var(--accent-dark);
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
        // Auto focus on email field
        const emailInput = document.getElementById('email');
        if (emailInput) {
            setTimeout(() => {
                emailInput.focus();
            }, 300);
        }

        // Email validation
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const email = this.value.trim();
                if (email && !isValidEmail(email)) {
                    this.classList.add('is-invalid');
                    const errorDiv = this.parentElement.parentElement.querySelector('.invalid-feedback');
                    if (!errorDiv) {
                        const errorElement = document.createElement('div');
                        errorElement.className = 'invalid-feedback d-block';
                        errorElement.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Format email tidak valid';
                        this.parentElement.parentElement.appendChild(errorElement);
                    }
                } else {
                    this.classList.remove('is-invalid');
                    const errorDiv = this.parentElement.parentElement.querySelector('.invalid-feedback');
                    if (errorDiv) {
                        errorDiv.remove();
                    }
                }
            });
        }

        function isValidEmail(email) {
            const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(String(email).toLowerCase());
        }

        // Loading state for submit button
        const submitButton = document.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.addEventListener('click', function() {
                const form = this.closest('form');
                if (form.checkValidity()) {
                    // Add loading animation
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Mengirim...';
                    this.disabled = true;
                    
                    // Re-enable after 3 seconds in case of error
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                    }, 3000);
                }
            });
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
    });
</script>
@endpush