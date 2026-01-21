@extends('layouts.app')

@section('title', 'Akses Vault | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-12 px-6 relative flex items-center justify-center overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 -z-10 w-[1200px] h-[700px] bg-gradient-to-b from-blue-100/50 via-white to-transparent rounded-[100%] blur-3xl"></div>
    <div class="absolute -bottom-24 -left-24 -z-10 w-96 h-96 bg-brand-50/50 rounded-full blur-3xl opacity-60"></div>
    <div class="absolute top-1/2 -right-24 -z-10 w-80 h-80 bg-purple-50/50 rounded-full blur-3xl opacity-60"></div>

    <div class="w-full max-w-[500px] relative z-10">
        <div class="text-center mb-10 space-y-3">
            <div class="inline-flex p-3 bg-white border border-slate-100 rounded-2xl shadow-sm mb-2">
                <i data-lucide="shield-check" class="w-8 h-8 text-brand-600"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight font-display">
                Danaku<span class="text-brand-600">.</span>
            </h1>
            <p class="text-slate-500 font-medium">Portal Keamanan & Akses Dana</p>
        </div>

        <div class="glass border border-white/60 rounded-[2.5rem] shadow-soft p-1 w-full relative group">
            <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-br from-brand-500/10 to-transparent -z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            
            <div class="bg-white/40 backdrop-blur-sm rounded-[2.3rem] p-8 md:p-12 relative overflow-hidden">
                
                <div id="step-1" class="transition-all duration-500 ease-out">
                    <div class="mb-10">
                        <h2 class="text-xl font-bold text-slate-800 mb-2">Login Akun</h2>
                        <div class="h-1 w-10 bg-brand-600 rounded-full"></div>
                    </div>

                    <form id="formStep1" class="space-y-6">
                        @csrf
                        <div class="space-y-2 group">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1 group-focus-within:text-brand-600 transition-colors">Email Keanggotaan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i data-lucide="mail" class="w-5 h-5 text-slate-300"></i>
                                </div>
                                <input type="email" id="email" required placeholder="name@email.com" 
                                    class="w-full pl-12 pr-5 py-4 bg-white border border-slate-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-brand-500/5 focus:border-brand-500 transition-all text-slate-700 shadow-sm">
                            </div>
                        </div>

                        <div class="space-y-2 group">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1 group-focus-within:text-brand-600 transition-colors">Security Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i data-lucide="lock" class="w-5 h-5 text-slate-300"></i>
                                </div>
                                <input type="password" id="password" required placeholder="••••••••" 
                                    class="w-full pl-12 pr-5 py-4 bg-white border border-slate-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-brand-500/5 focus:border-brand-500 transition-all text-slate-700 shadow-sm">
                            </div>
                        </div>

                        <div id="errorStep1" class="hidden flex items-center gap-2 p-4 bg-red-50 rounded-2xl text-red-600 text-sm font-medium animate-in fade-in zoom-in duration-300">
                            <i data-lucide="info" class="w-4 h-4"></i> Akun tidak ditemukan, cek lagi ya.
                        </div>

                        <button type="submit" id="btnStep1" class="w-full py-4.5 bg-slate-900 hover:bg-brand-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-slate-200 transition-all duration-300 transform active:scale-[0.98] flex items-center justify-center gap-3">
                            <span id="textStep1">Buka Akses</span>
                            <i data-lucide="chevron-right" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>

                <div id="step-2" class="hidden opacity-0 translate-y-8 transition-all duration-700">
                    <div class="text-center mb-10">
                        <div class="w-20 h-20 bg-brand-50 rounded-3xl flex items-center justify-center mx-auto mb-6 rotate-3 group-hover:rotate-0 transition-transform duration-500">
                            <i data-lucide="fingerprint" class="w-10 h-10 text-brand-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800">Verifikasi PIN</h2>
                        <p class="text-slate-500 text-sm mt-1">Satu langkah lagi buat masuk</p>
                    </div>

                    <form id="formStep2" class="space-y-10">
                        <div class="flex justify-center">
                            <input type="password" id="pin" maxlength="6" inputmode="numeric"
                                class="w-full max-w-[280px] bg-white border-2 border-slate-50 rounded-3xl py-6 text-center text-4xl tracking-[1.2rem] font-extrabold text-brand-600 focus:outline-none focus:border-brand-500 focus:ring-8 focus:ring-brand-500/5 transition-all placeholder-slate-100 shadow-inner" 
                                placeholder="••••••">
                        </div>

                        <div id="errorStep2" class="hidden text-center p-3 bg-red-50 rounded-xl text-red-500 text-xs font-bold uppercase tracking-wider">
                            PIN Salah. Akses Ditolak.
                        </div>

                        <div class="flex flex-col gap-4">
                            <button type="submit" id="btnStep2" class="w-full py-4 bg-brand-600 text-white rounded-2xl font-bold shadow-lg shadow-brand-500/30 hover:bg-brand-700 transition-all transform active:scale-95">
                                Unlock Dashboard
                            </button>
                            <button type="button" id="btnBack" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors flex items-center justify-center gap-2">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i> Ganti Akun
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        <div class="mt-10 text-center flex flex-col items-center gap-4">
            <p class="text-slate-400 text-sm font-medium">
                Belum terdaftar sebagai member? 
                <a href="{{ url('/register') }}" class="text-brand-600 font-bold hover:text-brand-700 transition-colors ml-1">Request Access →</a>
            </p>
            <div class="h-[1px] w-24 bg-slate-100"></div>
            <a href="{{ url('/') }}" class="text-xs text-slate-400 hover:text-brand-600 transition-colors uppercase tracking-widest font-bold">Kembali ke Home</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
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
        textStep1.innerText = 'Memverifikasi...';
        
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
                        lucide.createIcons(); 
                    }, 50);
                }, 400);
            } else {
                errorS1.classList.remove('hidden');
                textStep1.innerText = 'Buka Akses';
            }
        } catch (error) {
            console.error(error);
            textStep1.innerText = 'Buka Akses';
        }
    });

    // TAHAP 2
    document.getElementById('formStep2').addEventListener('submit', async function(e) {
        e.preventDefault();
        errorS2.classList.add('hidden');
        const btn = document.getElementById('btnStep2');
        const originalText = btn.innerText;
        btn.innerText = 'Membuka Vault...';
        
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