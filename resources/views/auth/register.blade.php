@extends('layouts.app')

@section('title', 'Daftar Akun | Danaku')

@section('content')
<style>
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
    <div class="w-full max-w-5xl glass-panel rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[650px] relative">
        
        <div class="hidden md:flex w-5/12 relative flex-col justify-between p-10 bg-gradient-to-br from-white/40 to-white/10 overflow-hidden border-r border-white/50">
            <div class="relative z-10 mt-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/60 border border-white text-brand-600 text-[10px] font-bold shadow-sm mb-4">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Trusted by 1M+ Users
                </div>
                <h2 class="text-4xl font-extrabold font-display text-slate-900 leading-tight mb-4">
                    Unlock Limit <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Sultan Kamu!</span>
                </h2>
                <p class="text-slate-500 text-sm leading-relaxed max-w-xs">
                    Daftar cuma 2 menit. Verifikasi secepat kilat. Langsung bisa dipake buat checkout barang impian.
                </p>
            </div>

            <div class="relative z-10 w-full mt-auto mb-10 group cursor-default">
                <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full transform translate-y-4"></div>
                <div class="relative bg-white/40 backdrop-blur-xl border border-white/60 p-4 rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500 animate-float">
                    <div class="flex items-center gap-4 mb-4">
                         <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center text-white shadow-lg">
                            <i data-lucide="gift" class="w-5 h-5"></i>
                         </div>
                         <div>
                             <p class="text-xs text-slate-500 font-semibold uppercase">Bonus Pengguna Baru</p>
                             <p class="text-xl font-bold text-slate-800">Bunga 0%</p>
                         </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-[10px] text-slate-500 font-medium bg-white/40 p-2 rounded-lg">
                            <span>Khusus pendaftaran hari ini</span>
                            <span class="text-green-600 font-bold">Aktif ✅</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
        </div>

        <div class="w-full md:w-7/12 p-8 md:p-14 bg-white/60 relative flex flex-col justify-center overflow-hidden">
            
            <div class="absolute top-8 left-8 md:left-14 z-20">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-400 hover:text-brand-600 transition-colors group">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> Balik Login
                </a>
            </div>

            <form id="mainForm" action="{{ route('register') }}" method="POST" class="relative w-full mt-8">
                @csrf
                
                @if(request('amount'))
                    <input type="hidden" name="loan_amount" value="{{ request('amount') }}">
                    <input type="hidden" name="loan_tenor" value="{{ request('tenor') }}">
                @endif

                <div id="step-1" class="transition-all duration-500 ease-out">
                    <div class="mb-6">
                        <h2 class="text-3xl font-bold font-display text-slate-900">Join Circle Sultan! 👑</h2>
                        <p class="text-slate-500 mt-2 text-sm">Isi data bentar, limit langsung cair.</p>
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Nama Lengkap</label>
                            <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Sesuai KTP" 
                                class="w-full px-4 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Email</label>
                            <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="email@kamu.com" 
                                class="w-full px-4 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" x-data="{ show: false }">
                            <div class="space-y-1.5 relative">
                                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Password</label>
                                <input :type="show ? 'text' : 'password'" name="password" id="password" required placeholder="Min 8 Karakter" 
                                    class="w-full px-4 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                            </div>
                            <div class="space-y-1.5 relative">
                                <div class="flex justify-between items-center ml-1">
                                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Confirm</label>
                                    <button type="button" @click="show = !show" class="text-[10px] font-bold text-brand-600 hover:text-brand-800">
                                        <span x-text="show ? 'Hide' : 'Show'"></span>
                                    </button>
                                </div>
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required placeholder="Ulangi Password" 
                                    class="w-full px-4 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                            </div>
                        </div>

                        <div class="flex items-start gap-3 pt-2">
                            <div class="flex items-center h-5">
                                <input type="checkbox" id="terms" required class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            </div>
                            <div class="text-xs text-slate-500">
                                Saya setuju dengan <a href="#" class="font-medium text-brand-600 hover:underline">Syarat & Ketentuan</a> Danaku.
                            </div>
                        </div>
                    </div>

                    <div id="errorStep1" class="hidden mt-4 p-3 bg-red-50 text-red-600 rounded-xl text-xs font-bold flex items-center gap-2"></div>

                    <button type="button" id="btnToStep2" class="btn-shine w-full py-4 rounded-xl bg-slate-900 text-white font-bold text-sm shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 mt-4 flex items-center justify-center gap-2">
                        Lanjut Bikin PIN <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>

                <div id="step-2" class="hidden opacity-0 translate-y-8 transition-all duration-500 w-full">
                    
                    <button type="button" id="btnBackToStep1" class="mb-4 text-slate-400 hover:text-slate-600 transition-colors flex items-center gap-1 text-xs font-bold">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i> Edit Data
                    </button>

                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-brand-100 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
                            <i data-lucide="lock" class="w-8 h-8 text-brand-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold font-display text-slate-900">Amankan Akun 🔒</h2>
                        <p class="text-slate-500 mt-2 text-sm">Buat 6 digit PIN biar dompet lo aman.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-2 text-center">
                            <label class="text-[10px] font-bold text-brand-600 uppercase tracking-widest">PIN Baru</label>
                            <div class="flex justify-center">
                                <input type="password" id="pin_create" maxlength="6" inputmode="numeric" 
                                    class="w-full max-w-[300px] glass-input text-center text-2xl tracking-[0.5rem] font-extrabold text-slate-800 py-3 rounded-xl focus:outline-none focus:ring-4 focus:ring-brand-500/10 transition-all" placeholder="••••••">
                            </div>
                        </div>

                        <div class="space-y-2 text-center">
                            <label class="text-[10px] font-bold text-brand-600 uppercase tracking-widest">Konfirmasi PIN</label>
                            <div class="flex justify-center">
                                <input type="password" id="pin_confirm" maxlength="6" inputmode="numeric" 
                                    class="w-full max-w-[300px] glass-input text-center text-2xl tracking-[0.5rem] font-extrabold text-slate-800 py-3 rounded-xl focus:outline-none focus:ring-4 focus:ring-brand-500/10 transition-all" placeholder="••••••">
                            </div>
                        </div>

                        <input type="hidden" name="pin" id="real_pin">

                        <div id="errorStep2" class="hidden text-center p-2 bg-red-50 rounded-lg text-red-500 text-xs font-bold uppercase tracking-wider">
                            PIN Tidak Cocok
                        </div>

                        <button type="submit" id="btnSubmit" class="btn-shine w-full py-4 rounded-xl bg-gradient-to-r from-brand-600 via-purple-600 to-brand-600 bg-300% animate-gradient text-white font-bold text-sm shadow-xl shadow-brand-500/30 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            Daftar Sekarang 🔥
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const btnToStep2 = document.getElementById('btnToStep2');
    const btnBack = document.getElementById('btnBackToStep1');
    const btnSubmit = document.getElementById('btnSubmit');
    const errorS1 = document.getElementById('errorStep1');
    const errorS2 = document.getElementById('errorStep2');

    // Inputs
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const pass = document.getElementById('password');
    const passConf = document.getElementById('password_confirmation');
    const terms = document.getElementById('terms');
    const pinCreate = document.getElementById('pin_create');
    const pinConfirm = document.getElementById('pin_confirm');
    const realPin = document.getElementById('real_pin');

    // TRANSISI KE STEP 2
    btnToStep2.addEventListener('click', () => {
        errorS1.classList.add('hidden');
        errorS1.innerText = '';

        if(!name.value || !email.value || !pass.value || !passConf.value) {
            errorS1.innerHTML = '<i data-lucide="alert-circle" class="w-4 h-4"></i> Data diri belum lengkap nih!';
            errorS1.classList.remove('hidden');
            lucide.createIcons();
            return;
        }

        if(pass.value !== passConf.value) {
            errorS1.innerHTML = '<i data-lucide="alert-circle" class="w-4 h-4"></i> Password gak sama.';
            errorS1.classList.remove('hidden');
            lucide.createIcons();
            return;
        }

        if(!terms.checked) {
            errorS1.innerHTML = '<i data-lucide="check-circle" class="w-4 h-4"></i> Centang syarat & ketentuan dulu.';
            errorS1.classList.remove('hidden');
            lucide.createIcons();
            return;
        }

        // Logic Tukar Tampilan
        // 1. Fade Out Step 1
        step1.classList.add('opacity-0', '-translate-x-12');
        
        setTimeout(() => {
            // 2. Hide Step 1 sepenuhnya (display:none) agar tidak makan tempat
            step1.classList.add('hidden');
            
            // 3. Munculkan Step 2
            step2.classList.remove('hidden');
            
            // 4. Fade In Step 2 (hapus state transparannya)
            setTimeout(() => {
                step2.classList.remove('opacity-0', 'translate-y-8');
                pinCreate.focus();
                lucide.createIcons(); // Re-init icons untuk step 2
            }, 50);
        }, 500); // Sesuaikan dengan duration-500 di class CSS
    });

    // KEMBALI KE STEP 1
    btnBack.addEventListener('click', () => {
        // Fade Out Step 2
        step2.classList.add('opacity-0', 'translate-y-8');
        
        setTimeout(() => {
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
            
            setTimeout(() => {
                step1.classList.remove('opacity-0', '-translate-x-12');
            }, 50);
        }, 500);
    });

    // SUBMIT FINAL
    btnSubmit.addEventListener('click', (e) => {
        e.preventDefault(); 
        errorS2.classList.add('hidden');

        const p1 = pinCreate.value;
        const p2 = pinConfirm.value;
        const isNumeric = /^\d+$/.test(p1);

        if (p1.length !== 6 || !isNumeric) {
            errorS2.innerText = 'PIN harus 6 digit angka ya.';
            errorS2.classList.remove('hidden');
            pinCreate.focus();
            return;
        }

        if (p1 !== p2) {
            errorS2.innerText = 'Konfirmasi PIN gak cocok.';
            errorS2.classList.remove('hidden');
            pinConfirm.value = '';
            pinConfirm.focus();
            return;
        }

        realPin.value = p1;
        
        btnSubmit.innerHTML = '<i class="animate-spin" data-lucide="loader-2"></i> Lagi Proses...';
        btnSubmit.disabled = true;
        lucide.createIcons();
        
        document.getElementById('mainForm').submit();
    });

    [pinCreate, pinConfirm].forEach(input => {
        input.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
});
</script>
@endpush
@endsection