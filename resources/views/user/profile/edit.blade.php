@extends('layouts.app')

@section('title', 'Edit Profil | Danaku - Pinjaman Digital')

@section('content')
<div class="section-padding bg-gradient-light" style="padding-top: 100px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- Breadcrumb --}}
                <div class="mb-5" data-aos="fade-down">
                    <a href="{{ route('user.dashboard') }}" class="text-decoration-none text-primary mb-4 d-inline-flex align-items-center">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                    <h2 class="display-5 fw-bold mb-3">
                        <span class="text-dark">Edit</span>
                        <span class="text-gradient">Profil</span>
                    </h2>
                    <p class="lead text-gray-600">Kelola informasi profil dan preferensi akun Anda.</p>
                </div>

                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-elegant shadow-elegant mb-5" role="alert" data-aos="fade-down">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-accent bg-opacity-10 text-accent p-2 rounded-circle me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="flex-grow-1">{{ session('success') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-elegant shadow-elegant mb-5" role="alert" data-aos="fade-down">
                        <div class="d-flex align-items-start">
                            <div class="icon-circle bg-danger bg-opacity-10 text-danger p-2 rounded-circle me-3 mt-1">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div>
                                <div class="fw-semibold mb-1">Terdapat kesalahan:</div>
                                <ul class="mb-0 ps-3 small">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row g-5">
                    {{-- Left Column: Profile Form --}}
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-elegant rounded-elegant p-4 p-lg-5" data-aos="fade-right">
                            <div class="text-center mb-5">
                                <div class="calculator-icon mx-auto mb-3 bg-gradient-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle" 
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-user-edit fa-lg"></i>
                                </div>
                                <h3 class="text-gradient fw-bold">Informasi Profil</h3>
                                <p class="text-gray-500">Perbarui data diri Anda</p>
                            </div>

                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf

                                {{-- Name --}}
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="fw-semibold text-gray-700">
                                            <i class="fas fa-user me-2 text-primary"></i>Nama Lengkap
                                        </label>
                                        <small class="text-gray-500" id="nameCounter">0/100 karakter</small>
                                    </div>
                                    <div class="input-group input-group-elegant">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </span>
                                        <input type="text" name="name" id="name" 
                                               class="form-control border-start-0 ps-3 @error('name') is-invalid @enderror" 
                                               value="{{ old('name', auth()->user()->name) }}" 
                                               required placeholder="Masukkan nama lengkap"
                                               maxlength="100">
                                    </div>
                                    @error('name')
                                        <div class="text-danger small mt-2 d-flex align-items-center">
                                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Email (Readonly) --}}
                                <div class="mb-4">
                                    <label class="fw-semibold text-gray-700 mb-2">
                                        <i class="fas fa-envelope me-2 text-primary"></i>Email
                                    </label>
                                    <div class="input-group input-group-elegant">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="fas fa-envelope text-gray-500"></i>
                                        </span>
                                        <input type="email" 
                                               class="form-control border-start-0 ps-3 bg-gray-50" 
                                               value="{{ auth()->user()->email }}" 
                                               readonly disabled>
                                    </div>
                                    <small class="text-gray-500 mt-2 d-flex align-items-center">
                                        <i class="fas fa-info-circle me-1"></i> Email tidak dapat diubah
                                    </small>
                                </div>

                                {{-- Submit Button --}}
                                <button type="submit" class="btn-elegant btn-primary-elegant w-100 py-3 fw-semibold mt-5">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                            </form>
                        </div>

                        {{-- Account Actions --}}
                        <div class="mt-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="card border-0 shadow-elegant rounded-elegant p-4">
                                <h4 class="fw-bold text-gray-800 mb-4">
                                    <i class="fas fa-cog me-2 text-primary"></i> Pengaturan Akun
                                </h4>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <a href="{{ route('password.request') }}" class="btn-elegant btn-outline-elegant w-100 py-3 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-key me-2"></i> Ubah Password
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="{{ route('kyc.form') }}" class="btn-elegant btn-outline-elegant w-100 py-3 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-id-card me-2"></i> Verifikasi KYC
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Profile Info & Tips --}}
                    <div class="col-lg-4">
                        {{-- Profile Card --}}
                        <div class="card border-0 shadow-elegant rounded-elegant p-4 mb-4 sticky-top" style="top: 120px;" data-aos="fade-left">
                            <div class="text-center mb-4">
                                <div class="user-avatar-elegant mx-auto mb-3" style="width: 90px; height: 90px;">
                                    <span class="fw-bold fs-3">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                </div>
                                <h4 class="fw-bold text-gray-800 mb-2">{{ auth()->user()->name }}</h4>
                                <div class="badge-elegant bg-gradient-accent text-white mb-3">
                                    <i class="fas fa-user-check me-2"></i> 
                                    {{ auth()->user()->kyc_status === 'verified' ? 'Terverifikasi' : 'Belum Verifikasi' }}
                                </div>
                                <p class="text-gray-600 small mb-0">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="profile-info">
                                <div class="d-flex align-items-center mb-3 p-3 bg-gray-50 rounded-elegant hover-lift-sm">
                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div>
                                        <small class="text-gray-500 d-block">Bergabung Sejak</small>
                                        <span class="fw-bold text-gray-800">
                                            {{ auth()->user()->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-3 p-3 bg-gray-50 rounded-elegant hover-lift-sm">
                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <div>
                                        <small class="text-gray-500 d-block">Status KYC</small>
                                        <span class="fw-bold 
                                            @if(auth()->user()->kyc_status === 'verified') text-accent
                                            @elseif(auth()->user()->kyc_status === 'pending') text-warning
                                            @elseif(auth()->user()->kyc_status === 'rejected') text-danger
                                            @else text-gray-600 @endif">
                                            {{ ucfirst(auth()->user()->kyc_status) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center p-3 bg-gray-50 rounded-elegant hover-lift-sm">
                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div>
                                        <small class="text-gray-500 d-block">Keamanan Akun</small>
                                        <span class="fw-bold text-accent">
                                            <i class="fas fa-check-circle me-1"></i> Aman
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Security Tips --}}
                        <div class="card border-0 shadow-elegant rounded-elegant p-4" data-aos="fade-left" data-aos-delay="100">
                            <h4 class="fw-bold text-gray-800 mb-3">
                                <i class="fas fa-shield-alt me-2 text-accent"></i> Tips Keamanan
                            </h4>
                            <ul class="list-unstyled small text-gray-600 mb-0">
                                <li class="mb-3 d-flex align-items-start">
                                    <div class="icon-circle bg-accent bg-opacity-10 text-accent p-1 rounded-circle me-3 mt-1">
                                        <i class="fas fa-check fa-xs"></i>
                                    </div>
                                    <span>Gunakan nama asli untuk mempermudah verifikasi</span>
                                </li>
                                <li class="mb-3 d-flex align-items-start">
                                    <div class="icon-circle bg-accent bg-opacity-10 text-accent p-1 rounded-circle me-3 mt-1">
                                        <i class="fas fa-check fa-xs"></i>
                                    </div>
                                    <span>Pastikan email Anda aktif dan dapat diakses</span>
                                </li>
                                <li class="mb-3 d-flex align-items-start">
                                    <div class="icon-circle bg-accent bg-opacity-10 text-accent p-1 rounded-circle me-3 mt-1">
                                        <i class="fas fa-check fa-xs"></i>
                                    </div>
                                    <span>Verifikasi KYC untuk mendapatkan akses penuh</span>
                                </li>
                                <li class="d-flex align-items-start">
                                    <div class="icon-circle bg-accent bg-opacity-10 text-accent p-1 rounded-circle me-3 mt-1">
                                        <i class="fas fa-check fa-xs"></i>
                                    </div>
                                    <span>Gunakan password yang kuat dan berbeda</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .section-padding {
        padding: 3rem 0;
    }

    .calculator-icon {
        background: var(--primary-gradient);
        transition: transform var(--transition-base);
    }

    .calculator-icon:hover {
        transform: rotate(-10deg) scale(1.05);
    }

    .user-avatar-elegant {
        background: var(--primary-gradient);
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        box-shadow: var(--shadow-md);
        transition: transform var(--transition-base);
    }

    .user-avatar-elegant:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-lg);
    }

    .input-group-elegant {
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: all var(--transition-base);
        background: white;
    }

    .input-group-elegant:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .input-group-elegant .input-group-text {
        border: none;
        background: white;
        padding: 0.75rem 1rem;
        color: var(--gray-500);
        border-right: 1px solid var(--gray-200);
    }

    .input-group-elegant .form-control {
        border: none;
        padding: 0.75rem 1rem;
        font-size: 0.9375rem;
    }

    .input-group-elegant .form-control:disabled,
    .input-group-elegant .form-control:read-only {
        background-color: var(--gray-50);
        color: var(--gray-600);
    }

    .badge-elegant {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        border-radius: var(--radius-full);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .bg-gray-50 {
        background-color: var(--gray-50);
    }

    .hover-lift-sm {
        transition: transform var(--transition-base);
    }

    .hover-lift-sm:hover {
        transform: translateY(-2px);
    }

    .icon-circle {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .alert {
        border: none;
        border-left: 4px solid;
        border-radius: var(--radius-md);
        padding: 1rem 1.5rem;
    }

    .alert-success {
        border-left-color: var(--accent);
        background-color: rgba(16, 185, 129, 0.08);
    }

    .alert-danger {
        border-left-color: #ef4444;
        background-color: rgba(239, 68, 68, 0.08);
    }

    .sticky-top {
        position: -webkit-sticky;
        position: sticky;
    }

    @media (max-width: 992px) {
        .section-padding {
            padding: 2rem 0;
        }

        .sticky-top {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .section-padding {
            padding: 1.5rem 0;
        }

        .card {
            padding: 1.5rem !important;
        }

        .user-avatar-elegant {
            width: 70px !important;
            height: 70px !important;
        }

        .calculator-icon {
            width: 60px !important;
            height: 60px !important;
        }

        .display-5 {
            font-size: 2.5rem;
        }
    }

    @media (max-width: 576px) {
        .btn-elegant {
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
        }

        .badge-elegant {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }

        .display-5 {
            font-size: 2rem;
        }

        .lead {
            font-size: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Edit profile page loaded');

        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                offset: 50,
                once: true,
                easing: 'ease-out-cubic'
            });
        }

        // Name character counter
        const nameInput = document.getElementById('name');
        const nameCounter = document.getElementById('nameCounter');

        if (nameInput && nameCounter) {
            function updateNameCounter() {
                const count = nameInput.value.length;
                nameCounter.textContent = `${count}/100 karakter`;
                
                // Change color when approaching limit
                if (count > 90) {
                    nameCounter.classList.add('text-warning');
                    nameCounter.classList.remove('text-gray-500');
                } else if (count > 95) {
                    nameCounter.classList.add('text-danger');
                    nameCounter.classList.remove('text-warning');
                } else {
                    nameCounter.classList.remove('text-warning', 'text-danger');
                    nameCounter.classList.add('text-gray-500');
                }
            }

            nameInput.addEventListener('input', updateNameCounter);
            updateNameCounter(); // Initial count
        }

        // Form submission loading state
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    // Store original content
                    const originalHTML = submitButton.innerHTML;
                    
                    // Set loading state
                    submitButton.classList.add('loading');
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';
                    submitButton.disabled = true;
                    
                    // Restore original state after 3 seconds if form takes too long
                    setTimeout(() => {
                        if (submitButton.disabled) {
                            submitButton.classList.remove('loading');
                            submitButton.innerHTML = originalHTML;
                            submitButton.disabled = false;
                        }
                    }, 3000);
                }
            });
        }

        // Input focus effects
        const inputs = document.querySelectorAll('.form-control:not(:disabled):not(:read-only)');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.input-group-elegant').classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.closest('.input-group-elegant').classList.remove('focused');
            });
        });

        // Auto-focus name field if empty
        if (nameInput && !nameInput.value.trim()) {
            setTimeout(() => {
                nameInput.focus();
            }, 300);
        }

        // Alert auto-dismiss
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                if (alert.classList.contains('show')) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        });

        // Add form validation for name field
        if (nameInput) {
            nameInput.addEventListener('blur', function() {
                const value = this.value.trim();
                if (value.length < 3) {
                    this.classList.add('is-invalid');
                    
                    // Show error message if not already present
                    let errorDiv = this.parentElement.nextElementSibling;
                    if (!errorDiv || !errorDiv.classList.contains('text-danger')) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'text-danger small mt-2 d-flex align-items-center';
                        errorDiv.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Nama minimal 3 karakter';
                        this.parentElement.parentElement.appendChild(errorDiv);
                    }
                } else {
                    this.classList.remove('is-invalid');
                    
                    // Remove error message if exists
                    const errorDiv = this.parentElement.nextElementSibling;
                    if (errorDiv && errorDiv.classList.contains('text-danger')) {
                        errorDiv.remove();
                    }
                }
            });
        }

        console.log('Edit profile JavaScript initialized');
    });

    // Add loading animation style
    const style = document.createElement('style');
    style.textContent = `
        .btn-elegant.loading {
            position: relative;
            color: transparent !important;
            pointer-events: none;
        }

        .btn-elegant.loading::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            top: 50%;
            left: 50%;
            margin-top: -9px;
            margin-left: -9px;
            border: 2px solid white;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .input-group-elegant.is-invalid {
            border-color: #dc3545 !important;
        }

        .input-group-elegant.is-invalid:focus-within {
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
        }
        
        .text-warning {
            color: #f59e0b !important;
        }
        
        .text-danger {
            color: #dc3545 !important;
        }
    `;
    document.head.appendChild(style);
</script>
@endpush