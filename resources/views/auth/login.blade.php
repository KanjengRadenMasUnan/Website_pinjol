@extends('layouts.app')

@section('title', 'Masuk - Danaku')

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
    <div class="w-full max-w-5xl glass-panel rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[600px] relative">
        
        <div class="hidden md:flex w-5/12 relative flex-col justify-between p-10 bg-gradient-to-br from-white/40 to-white/10 overflow-hidden border-r border-white/50">
            <div class="relative z-10 mt-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/60 border border-white text-brand-600 text-[10px] font-bold shadow-sm mb-4">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    OJK Certified
                </div>
                <h2 class="text-4xl font-extrabold font-display text-slate-900 leading-tight mb-4">
                    Butuh Dana <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Buat Flexing?</span>
                </h2>
                <p class="text-slate-500 text-sm leading-relaxed max-w-xs">
                    Login sekarang biar bisa sat-set checkout wishlist lo. Limit sultan menanti!
                </p>
            </div>

            <div class="relative z-10 w-full mt-auto mb-10 group cursor-default">
                <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full transform translate-y-4"></div>
                <div class="relative bg-white/40 backdrop-blur-xl border border-white/60 p-4 rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500 animate-float">
                    <div class="flex items-center gap-4 mb-4">
                         <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center text-white shadow-lg">
                            <i data-lucide="zap" class="w-5 h-5"></i>
                         </div>
                         <div>
                             <p class="text-xs text-slate-500 font-semibold uppercase">Limit Tersedia</p>
                             <p class="text-xl font-bold text-slate-800">Rp 50.000.000</p>
                         </div>
                    </div>
                    <div class="space-y-2">
                        <div class="h-2 w-full bg-white/50 rounded-full overflow-hidden">
                            <div class="h-full w-3/4 bg-gradient-to-r from-brand-500 to-purple-500 rounded-full"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-500 font-medium">
                            <span>Credit Score: Cakep ✨</span>
                            <span>750/850</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-brand-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
        </div>

        <div class="w-full md:w-7/12 p-8 md:p-14 bg-white/60 relative flex flex-col justify-center">
            
            <div id="step-1" class="transition-all duration-500 ease-out">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold font-display text-slate-900">Welcome Back, Bestie! 👋</h2>
                    <p class="text-slate-500 mt-2 text-sm">Masukin akun lo buat lanjutin proses.</p>
                </div>

                <form id="formStep1" class="space-y-5">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Email / No. HP</label>
                        <div class="relative group">
                            <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-focus-within:text-brand-500 transition-colors"></i>
                            <input type="email" id="email" required placeholder="user@danaku.id" 
                                class="w-full pl-12 pr-4 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                        </div>
                    </div>

                    <div x-data="{ show: false }" class="space-y-1.5">
                        <div class="flex justify-between items-center ml-1">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Password</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline">Lupa?</a>
                        </div>
                        <div class="relative group">
                            <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-focus-within:text-brand-500 transition-colors"></i>
                            <input :type="show ? 'text' : 'password'" id="password" required placeholder="••••••••" 
                                class="w-full pl-12 pr-12 py-3.5 rounded-xl glass-input text-slate-800 font-medium text-sm placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-brand-500/10">
                            <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                                <i :data-lucide="show ? 'eye-off' : 'eye'" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>

                    <div id="errorStep1" class="hidden flex items-center gap-2 p-3 bg-red-50 rounded-xl text-red-600 text-xs font-bold animate-pulse">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i> 
                        <span>Akun tidak ditemukan, cek lagi ya.</span>
                    </div>

                    <button type="submit" id="btnStep1" class="btn-shine w-full py-4 rounded-xl bg-gradient-to-r from-brand-600 via-purple-600 to-brand-600 bg-300% animate-gradient text-white font-bold text-sm shadow-xl shadow-brand-500/30 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                        <span id="textStep1">Gas Masuk 🚀</span>
                    </button>
                </form>

                <div class="relative flex py-8 items-center">
                    <div class="flex-grow border-t border-slate-200"></div>
                    <span class="flex-shrink-0 mx-4 text-slate-400 text-[10px] font-bold uppercase tracking-widest">Atau Login Pake</span>
                    <div class="flex-grow border-t border-slate-200"></div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button class="flex items-center justify-center gap-2 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition-all text-sm font-semibold text-slate-600 shadow-sm">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5" alt="Google"> Google
                    </button>
                    <button class="flex items-center justify-center gap-2 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition-all text-sm font-semibold text-slate-600 shadow-sm">
                        <img src="https://www.svgrepo.com/show/511330/apple-173.svg" class="w-5 h-5" alt="Apple"> Apple
                    </button>
                </div>
            </div>

            <div id="step-2" class="hidden opacity-0 translate-y-8 transition-all duration-700">
                <div class="mb-8 text-center">
                    <div class="w-16 h-16 bg-brand-100 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
                        <i data-lucide="fingerprint" class="w-8 h-8 text-brand-600"></i>
                    </div>
                    <h2 class="text-2xl font-bold font-display text-slate-900">Security Check 🔒</h2>
                    <p class="text-slate-500 mt-2 text-sm">Masukin PIN 6 digit lo buat buka vault.</p>
                </div>

                <form id="formStep2" class="space-y-8">
                    <div class="flex justify-center group">
                        <input type="password" id="pin" maxlength="6" inputmode="numeric" required
                            class="w-full max-w-[280px] glass-input text-center text-4xl tracking-[1rem] font-extrabold text-brand-600 py-4 rounded-2xl focus:outline-none focus:ring-4 focus:ring-brand-500/20 placeholder-slate-300 transition-all" 
                            placeholder="••••••">
                    </div>

                    <div id="errorStep2" class="hidden text-center p-3 bg-red-50 rounded-xl text-red-500 text-xs font-bold uppercase tracking-wider">
                        PIN Salah. Akses Ditolak.
                    </div>

                    <div class="space-y-3">
                        <button type="submit" id="btnStep2" class="btn-shine w-full py-4 rounded-xl bg-gradient-to-r from-brand-600 via-purple-600 to-brand-600 bg-300% animate-gradient text-white font-bold text-sm shadow-xl shadow-brand-500/30 hover:scale-[1.02] active:scale-[0.98] transition-all">
                            Buka Vault Sekarang
                        </button>
                        <button type="button" id="btnBack" class="w-full py-3 text-slate-400 hover:text-slate-600 text-sm font-bold transition-colors">
                            ← Bukan Akun Lo? Ganti
                        </button>
                    </div>
                </form>
            </div>

            <p class="mt-8 text-center text-sm text-slate-500">
                Belum punya akun? <a href="{{ url('/register') }}" class="font-bold text-brand-600 hover:text-brand-700 hover:underline">Daftar sini, gratis!</a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
// LOGIKA ASLI (TIDAK DIUBAH, HANYA DIPASANG KEMBALI)
document.addEventListener('DOMContentLoaded', function() {
    let currentUserEmail = '';
    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const errorS1 = document.getElementById('errorStep1');
    const errorS2 = document.getElementById('errorStep2');
    const textStep1 = document.getElementById('textStep1');

    // TAHAP 1
    document.getElementById('formStep1').addEventListener('submit', async function(e) {
        e.preventDefault();
        errorS1.classList.add('hidden');
        textStep1.innerText = 'Lagi Cek Data...'; // Sedikit wording update biar ga kaku
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const response = await fetch('{{ route("login") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email, password })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                currentUserEmail = data.email;
                
                // Animasi Keluar Step 1
                step1.classList.add('opacity-0', '-translate-x-12');
                setTimeout(() => {
                    step1.classList.add('hidden');
                    step2.classList.remove('hidden');
                    
                    // Animasi Masuk Step 2
                    setTimeout(() => {
                        step2.classList.remove('opacity-0', 'translate-y-8');
                        document.getElementById('pin').focus();
                        lucide.createIcons(); // Refresh icon jika perlu
                    }, 50);
                }, 400);
            } else {
                errorS1.classList.remove('hidden');
                textStep1.innerText = 'Gas Masuk 🚀';
            }
        } catch (error) {
            console.error(error);
            textStep1.innerText = 'Gas Masuk 🚀';
        }
    });

    // TAHAP 2
    document.getElementById('formStep2').addEventListener('submit', async function(e) {
        e.preventDefault();
        errorS2.classList.add('hidden');
        const btn = document.getElementById('btnStep2');
        const originalText = btn.innerText;
        btn.innerText = 'Unlocking...';
        
        const pin = document.getElementById('pin').value;

        try {
            const response = await fetch('{{ route("login.pin") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email: currentUserEmail, pin: pin })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                window.location.href = data.redirect;
            } else {
                errorS2.classList.remove('hidden');
                btn.innerText = originalText;
                document.getElementById('pin').value = '';
                document.getElementById('pin').focus();
            }
        } catch (error) {
            console.error(error);
            btn.innerText = originalText;
        }
    });

    document.getElementById('btnBack').addEventListener('click', () => {
        location.reload();
    });
});
</script>
@endpush
@endsection