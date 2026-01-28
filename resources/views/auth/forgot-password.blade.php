@extends('layouts.app')

@section('title', 'Lupa Password | Danaku')

@section('content')
<style>
    /* Menggunakan style dari template baru */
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
    <div class="w-full max-w-5xl glass-panel rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[550px] relative">
        
        <div class="hidden md:flex w-5/12 relative flex-col justify-between p-10 bg-gradient-to-br from-white/40 to-white/10 overflow-hidden border-r border-white/50">
            <div class="relative z-10 mt-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/60 border border-white text-brand-600 text-[10px] font-bold shadow-sm mb-4">
                    <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
                    Account Recovery
                </div>
                <h2 class="text-4xl font-extrabold font-display text-slate-900 leading-tight mb-4">
                    Reset Password <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Anda</span>
                </h2>
                <p class="text-slate-500 text-sm leading-relaxed max-w-xs">
                    Jangan panik, cukup masukkan email Anda dan kami akan kirimkan tautan untuk reset password.
                </p>
            </div>

            <div class="relative z-10 w-full mt-auto mb-10 group cursor-default">
                <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full transform translate-y-4"></div>
                <div class="relative bg-white/40 backdrop-blur-xl border border-white/60 p-5 rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500 animate-float">
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center text-xs font-bold shrink-0">1</div>
                            <div>
                                <h6 class="text-xs font-bold text-slate-800">Masukkan Email</h6>
                                <p class="text-[10px] text-slate-500">Email harus terdaftar sebelumnya</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center text-xs font-bold shrink-0">2</div>
                            <div>
                                <h6 class="text-xs font-bold text-slate-800">Cek Inbox</h6>
                                <p class="text-[10px] text-slate-500">Link reset dikirim ke email Anda</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center text-xs font-bold shrink-0">3</div>
                            <div>
                                <h6 class="text-xs font-bold text-slate-800">Buat Password Baru</h6>
                                <p class="text-[10px] text-slate-500">Gunakan password yang aman</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-orange-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
        </div>

        <div class="w-full md:w-7/12 p-8 md:p-14 bg-white/60 relative flex flex-col justify-center">
            
            <div class="mb-8">
                <h2 class="text-3xl font-bold font-display text-slate-900">Lupa Password? 🤔</h2>
                <p class="text-slate-500 mt-2 text-sm">Santai, kami bantu balikin akses akun lo.</p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 animate-pulse">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-600 flex-shrink-0">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                    </div>
                    <p class="text-xs font-bold text-green-700">{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Email Terdaftar</label>
                    <div class="relative group">
                        <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-focus-within:text-brand-500 transition-colors"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" 
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-brand-500/10 @error('email') border-red-500 @enderror">
                    </div>
                    @error('email')
                        <p class="text-xs text-red-500 font-bold ml-1 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="btn-shine w-full py-4 rounded-xl bg-slate-900 text-white font-bold text-sm shadow-xl hover:bg-brand-600 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i> Kirim Link Reset
                </button>
            </form>

            <div class="mt-6 bg-slate-50 border border-slate-100 rounded-xl p-4 flex gap-3 items-start">
                <i data-lucide="info" class="w-4 h-4 text-slate-400 mt-0.5 shrink-0"></i>
                <div>
                    <h4 class="text-xs font-bold text-slate-700">Tips Keamanan</h4>
                    <p class="text-[10px] text-slate-500 mt-1 leading-relaxed">
                        Link reset cuma berlaku 60 menit. Kalo gak ada di inbox, coba cek folder <strong>Spam/Junk</strong> ya!
                    </p>
                </div>
            </div>

            <div class="mt-8 text-center border-t border-slate-200 pt-6">
                <p class="text-sm text-slate-500 mb-3">Inget passwordnya?</p>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold text-sm hover:bg-slate-50 hover:text-brand-600 transition-colors">
                    <i data-lucide="log-in" class="w-4 h-4"></i> Login Aja
                </a>
            </div>
            
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto focus email
        const emailInput = document.getElementById('email');
        if (emailInput) {
            setTimeout(() => {
                emailInput.focus();
            }, 300);
        }

        // Loading State
        const form = document.querySelector('form');
        if(form) {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.innerHTML = '<i class="animate-spin" data-lucide="loader-2"></i> Mengirim...';
                lucide.createIcons();
            });
        }
    });
</script>
@endpush