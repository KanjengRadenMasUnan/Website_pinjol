@extends('layouts.app')

@section('title', 'Reset Password | Danaku')

@section('content')
<style>
    /* Menggunakan style template baru agar konsisten */
    .glass-panel {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
    }

    .glass-input {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(203, 213, 225, 0.6);
        transition: all 0.3s ease;
    }
    .glass-input:focus {
        background: white;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    .glass-input:read-only {
        background: rgba(241, 245, 249, 0.5); /* Slate-100 opacity */
        cursor: not-allowed;
        color: #64748b;
    }

    .btn-shine {
        position: relative;
        overflow: hidden;
    }
    .btn-shine::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 50%;
        height: 100%;
        background: linear-gradient(to right, transparent, rgba(255,255,255,0.3), transparent);
        transform: skewX(-25deg);
        animation: shine 3s infinite;
    }
    @keyframes shine {
        100% { left: 125%; }
    }
</style>

<div class="fixed inset-0 overflow-hidden -z-10 pointer-events-none">
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
</div>

<div class="flex-grow flex items-center justify-center p-4 pt-32 pb-12 min-h-screen">
    <div class="w-full max-w-5xl glass-panel rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[600px] relative">
        
        <div class="hidden md:flex w-5/12 relative flex-col justify-between p-10 bg-gradient-to-br from-white/40 to-white/10 overflow-hidden border-r border-white/50">
            <div class="relative z-10 mt-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/60 border border-white text-brand-600 text-[10px] font-bold shadow-sm mb-4">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Secure Reset
                </div>
                <h2 class="text-4xl font-extrabold font-display text-slate-900 leading-tight mb-4">
                    Buat Password <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Baru Yuk! 🔒</span>
                </h2>
                <p class="text-slate-500 text-sm leading-relaxed max-w-xs">
                    Pastikan password baru lo kuat, unik, dan susah ditebak sama mantan.
                </p>
            </div>

            <div class="relative z-10 w-full mt-auto mb-10 group cursor-default">
                <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full transform translate-y-4"></div>
                <div class="relative bg-white/40 backdrop-blur-xl border border-white/60 p-5 rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500 animate-float">
                    <div class="flex items-center gap-3 mb-4">
                         <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-500 to-indigo-600 flex items-center justify-center text-white shadow-lg">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                         </div>
                         <h3 class="text-sm font-bold text-slate-800">Tips Password Aman</h3>
                    </div>
                    
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-xs text-slate-600 requirement-check">
                            <i data-lucide="check-circle" class="w-4 h-4 text-slate-300 transition-colors"></i>
                            <span>Minimal 8 karakter</span>
                        </li>
                        <li class="flex items-center gap-3 text-xs text-slate-600 requirement-check">
                            <i data-lucide="check-circle" class="w-4 h-4 text-slate-300 transition-colors"></i>
                            <span>Huruf Besar & Kecil</span>
                        </li>
                        <li class="flex items-center gap-3 text-xs text-slate-600 requirement-check">
                            <i data-lucide="check-circle" class="w-4 h-4 text-slate-300 transition-colors"></i>
                            <span>Minimal 1 Angka</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
        </div>

        <div class="w-full md:w-7/12 p-8 md:p-14 bg-white/60 relative flex flex-col justify-center">
            
            <div class="mb-8">
                <h2 class="text-3xl font-bold font-display text-slate-900">Reset Password 🔐</h2>
                <p class="text-slate-500 mt-2 text-sm">Masukin password baru untuk akun lo.</p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 animate-pulse">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-600 flex-shrink-0">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                    </div>
                    <p class="text-xs font-bold text-green-700">{{ session('status') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-start gap-3">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 flex-shrink-0 mt-1">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-red-700">Ups, cek lagi:</p>
                        <ul class="list-disc list-inside text-xs text-red-600 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Email</label>
                    <div class="relative group">
                        <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
                        <input type="email" name="email" value="{{ $email ?? old('email') }}" required readonly 
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl glass-input text-slate-600 font-medium text-sm focus:outline-none">
                    </div>
                </div>

                <div class="space-y-1.5" x-data="{ show: false }">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Password Baru</label>
                    <div class="relative group">
                        <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-focus-within:text-brand-500 transition-colors"></i>
                        <input :type="show ? 'text' : 'password'" name="password" id="password" required placeholder="Min 8 karakter"
                               class="w-full pl-12 pr-12 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                            <i :data-lucide="show ? 'eye-off' : 'eye'" class="w-5 h-5"></i>
                        </button>
                    </div>
                    
                    <div class="mt-2 h-1 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div id="strengthBar" class="h-full bg-red-500 transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <p id="strengthText" class="text-[10px] text-slate-400 font-bold text-right mt-1">Lemah</p>
                </div>

                <div class="space-y-1.5" x-data="{ show: false }">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Konfirmasi Password</label>
                    <div class="relative group">
                        <i data-lucide="check-circle" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-focus-within:text-brand-500 transition-colors"></i>
                        <input :type="show ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required placeholder="Ketik ulang password"
                               class="w-full pl-12 pr-12 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                            <i :data-lucide="show ? 'eye-off' : 'eye'" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <p id="passwordError" class="hidden text-xs text-red-500 font-bold mt-1 ml-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> Password gak cocok nih.
                    </p>
                </div>

                <button type="submit" class="btn-shine w-full py-4 rounded-xl bg-slate-900 text-white font-bold text-sm shadow-xl hover:bg-brand-600 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Password Baru
                </button>
            </form>

            <div class="mt-8 text-center border-t border-slate-200 pt-6">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-brand-600 transition-colors">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        const passwordError = document.getElementById('passwordError');
        const reqChecks = document.querySelectorAll('.requirement-check');

        // Logic Strength Checker
        if (passwordInput && strengthBar && strengthText) {
            passwordInput.addEventListener('input', function() {
                const val = this.value;
                let strength = 0;
                
                // Logic simple: 
                // 1. Length >= 8
                // 2. Ada Huruf Besar
                // 3. Ada Huruf Kecil
                // 4. Ada Angka

                const hasLen = val.length >= 8;
                const hasUpper = /[A-Z]/.test(val);
                const hasLower = /[a-z]/.test(val);
                const hasNum = /[0-9]/.test(val);

                if (hasLen) strength += 25;
                if (hasUpper) strength += 25;
                if (hasLower) strength += 25;
                if (hasNum) strength += 25;

                // Update Bar UI
                strengthBar.style.width = strength + '%';
                if (strength <= 25) {
                    strengthBar.className = 'h-full bg-red-500 transition-all duration-300';
                    strengthText.innerText = 'Lemah';
                    strengthText.className = 'text-[10px] text-red-500 font-bold text-right mt-1';
                } else if (strength <= 75) {
                    strengthBar.className = 'h-full bg-yellow-500 transition-all duration-300';
                    strengthText.innerText = 'Lumayan';
                    strengthText.className = 'text-[10px] text-yellow-600 font-bold text-right mt-1';
                } else {
                    strengthBar.className = 'h-full bg-green-500 transition-all duration-300';
                    strengthText.innerText = 'Kuat Banget 🔥';
                    strengthText.className = 'text-[10px] text-green-600 font-bold text-right mt-1';
                }

                // Update Left Side Checks
                updateCheck(reqChecks[0], hasLen);
                updateCheck(reqChecks[1], hasUpper && hasLower);
                updateCheck(reqChecks[2], hasNum);
            });
        }

        function updateCheck(el, isValid) {
            const icon = el.querySelector('i');
            if (isValid) {
                el.classList.remove('text-slate-600');
                el.classList.add('text-green-600', 'font-bold');
                icon.classList.remove('text-slate-300');
                icon.classList.add('text-green-500');
            } else {
                el.classList.add('text-slate-600');
                el.classList.remove('text-green-600', 'font-bold');
                icon.classList.add('text-slate-300');
                icon.classList.remove('text-green-500');
            }
        }

        // Logic Match Password
        if (passwordInput && confirmInput) {
            confirmInput.addEventListener('input', function() {
                if (this.value && this.value !== passwordInput.value) {
                    passwordError.classList.remove('hidden');
                    this.classList.add('border-red-500');
                } else {
                    passwordError.classList.add('hidden');
                    this.classList.remove('border-red-500');
                }
            });
        }

        // Loading State
        const form = document.querySelector('form');
        if(form) {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.innerHTML = '<i class="animate-spin" data-lucide="loader-2"></i> Menyimpan...';
                lucide.createIcons();
            });
        }
    });
</script>
@endpush
