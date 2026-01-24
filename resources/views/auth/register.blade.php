@extends('layouts.app')

@section('title', 'Join Circle Sultan | Danaku')

@section('content')
<style>
    nav#navbar { display: none !important; }
    footer { display: none !important; }
    
    /* Custom Animation for Overlay */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-up { animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
</style>

<div class="min-h-screen pt-24 pb-12 px-6 relative flex items-center justify-center overflow-hidden font-sans">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 -z-10 w-[1200px] h-[700px] bg-gradient-to-b from-blue-100/50 via-white to-transparent rounded-[100%] blur-3xl"></div>
    <div class="absolute -bottom-24 -left-24 -z-10 w-96 h-96 bg-brand-50/50 rounded-full blur-3xl opacity-60"></div>
    <div class="absolute top-1/2 -right-24 -z-10 w-80 h-80 bg-purple-50/50 rounded-full blur-3xl opacity-60"></div>

    <div class="w-full max-w-[550px] relative z-10">
        <div class="text-center mb-8 space-y-3">
            <div class="inline-flex p-3 bg-white border border-slate-100 rounded-2xl shadow-sm mb-2">
                <i data-lucide="user-plus" class="w-8 h-8 text-brand-600"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">
                Join Danaku<span class="text-brand-600">.</span>
            </h1>
            <p class="text-slate-500 font-medium">Buat Akun & Atur Keamanan Vault</p>
        </div>

        <div class="glass border border-white/60 rounded-[2.5rem] shadow-soft p-1 w-full relative group">
            <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-br from-brand-500/10 to-transparent -z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            
            <div class="bg-white/60 backdrop-blur-md rounded-[2.3rem] p-8 md:p-10 relative overflow-hidden">
                
                <form id="formRegister" action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    @if(request('amount'))
                        <input type="hidden" name="loan_amount" value="{{ request('amount') }}">
                        <input type="hidden" name="loan_tenor" value="{{ request('tenor') }}">
                        
                        <div class="p-4 bg-brand-50 border border-brand-100 rounded-2xl flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-brand-100 rounded-full flex items-center justify-center text-brand-600">
                                <i data-lucide="gift" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-brand-600 font-bold">Penawaran Spesial</p>
                                <p class="text-xs text-slate-600 font-medium">Limit <span class="text-slate-900 font-bold">IDR {{ number_format(request('amount')) }}</span> disiapkan.</p>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-1 group">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-4 group-focus-within:text-brand-600 transition-colors">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i data-lucide="user" class="w-5 h-5 text-slate-300 group-focus-within:text-brand-500 transition-colors"></i>
                            </div>
                            <input type="text" name="name" required placeholder="Nama sesuai KTP" 
                                class="w-full pl-14 pr-5 py-4 bg-white border border-slate-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all text-slate-700 shadow-sm font-medium">
                        </div>
                    </div>

                    <div class="space-y-1 group">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-4 group-focus-within:text-brand-600 transition-colors">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i data-lucide="mail" class="w-5 h-5 text-slate-300 group-focus-within:text-brand-500 transition-colors"></i>
                            </div>
                            <input type="email" name="email" required placeholder="name@email.com" 
                                class="w-full pl-14 pr-5 py-4 bg-white border border-slate-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all text-slate-700 shadow-sm font-medium">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="space-y-1 group">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-4 group-focus-within:text-brand-600 transition-colors">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                    <i data-lucide="lock" class="w-5 h-5 text-slate-300 group-focus-within:text-brand-500 transition-colors"></i>
                                </div>
                                <input type="password" name="password" required placeholder="••••••••" 
                                    class="w-full pl-14 pr-5 py-4 bg-white border border-slate-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all text-slate-700 shadow-sm font-medium">
                            </div>
                        </div>
                        <div class="space-y-1 group">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-4 group-focus-within:text-brand-600 transition-colors">Confirm</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-slate-300 group-focus-within:text-brand-500 transition-colors"></i>
                                </div>
                                <input type="password" name="password_confirmation" required placeholder="••••••••" 
                                    class="w-full pl-14 pr-5 py-4 bg-white border border-slate-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all text-slate-700 shadow-sm font-medium">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-start gap-3 cursor-pointer group select-none">
                            <div class="relative flex items-center mt-0.5">
                                <input type="checkbox" required class="peer sr-only">
                                <div class="w-5 h-5 border-2 border-slate-200 rounded-lg bg-white peer-checked:bg-brand-600 peer-checked:border-brand-600 transition-all shadow-sm"></div>
                                <i data-lucide="check" class="absolute w-3.5 h-3.5 text-white left-[3px] opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                            </div>
                            <span class="text-slate-500 text-xs leading-relaxed group-hover:text-slate-600 transition-colors">
                                Setuju dengan <a href="#" class="text-brand-600 font-bold hover:underline">Terms</a> & <a href="#" class="text-brand-600 font-bold hover:underline">Privacy Policy</a>.
                            </span>
                        </label>
                    </div>

                    <button type="button" onclick="showPinOverlay()" class="w-full py-4.5 bg-slate-900 hover:bg-brand-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-slate-200 hover:shadow-brand-500/20 transition-all duration-300 transform active:scale-[0.98] flex items-center justify-center gap-2 group">
                        Lanjut Bikin PIN <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-8 text-center">
            <p class="text-slate-400 text-sm font-medium">
                Udah punya akun? 
                <a href="{{ route('login') }}" class="text-brand-600 font-bold hover:text-brand-700 transition-colors ml-1 hover:underline">Login Aja</a>
            </p>
        </div>
    </div>
</div>

<div id="pinOverlay" style="display: none;" class="fixed inset-0 z-[10000] bg-white/80 backdrop-blur-xl flex items-center justify-center p-6 transition-all duration-300 opacity-0">
    <div class="w-full max-w-[450px] bg-white border border-slate-100 rounded-[2.5rem] p-10 shadow-2xl relative animate-slide-up transform translate-y-4">
        
        <button onclick="hidePinOverlay()" class="absolute top-6 right-6 p-2 rounded-full text-slate-400 hover:text-slate-900 hover:bg-slate-50 transition-all">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>

        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-brand-50 rounded-[1.5rem] flex items-center justify-center mx-auto mb-6">
                <i data-lucide="fingerprint" class="w-10 h-10 text-brand-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-800">Buat PIN Keamanan</h2>
            <p class="text-slate-500 text-sm mt-2">PIN 6-digit ini bakal jadi kunci brankas lo.</p>
        </div>

        <div class="space-y-8">
            <div class="space-y-3">
                <label class="block text-[10px] uppercase tracking-widest text-brand-600 font-bold text-center">PIN Baru</label>
                <div class="flex justify-center">
                    <input type="password" id="pin1" maxlength="6" inputmode="numeric" 
                        class="w-full max-w-[280px] bg-white border-2 border-slate-100 rounded-2xl py-4 text-center text-3xl tracking-[0.8rem] font-extrabold text-slate-800 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/5 transition-all placeholder-slate-200" placeholder="••••••">
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] uppercase tracking-widest text-brand-600 font-bold text-center">Konfirmasi PIN</label>
                <div class="flex justify-center">
                    <input type="password" id="pin2" maxlength="6" inputmode="numeric"
                        class="w-full max-w-[280px] bg-white border-2 border-slate-100 rounded-2xl py-4 text-center text-3xl tracking-[0.8rem] font-extrabold text-slate-800 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/5 transition-all placeholder-slate-200" placeholder="••••••">
                </div>
            </div>
            
            <div id="pinError" class="hidden p-3 bg-red-50 text-red-600 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                <span id="pinErrorText">PIN tidak cocok</span>
            </div>
        </div>

        <button type="button" onclick="submitFinalForm()" id="btnFinal" class="w-full mt-10 py-4 bg-brand-600 hover:bg-brand-700 text-white rounded-2xl font-bold shadow-lg shadow-brand-500/30 transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
            Simpan & Daftar <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </button>
    </div>
</div>

<script>
    function showPinOverlay() {
        const form = document.getElementById('formRegister');
        if (form.checkValidity()) {
            const overlay = document.getElementById('pinOverlay');
            overlay.style.display = 'flex';
            // Trigger animation
            setTimeout(() => {
                overlay.classList.remove('opacity-0');
                document.getElementById('pin1').focus();
            }, 10);
        } else {
            form.reportValidity();
        }
    }

    function hidePinOverlay() {
        const overlay = document.getElementById('pinOverlay');
        overlay.classList.add('opacity-0');
        setTimeout(() => {
            overlay.style.display = 'none';
        }, 300);
    }

    function submitFinalForm() {
        const p1 = document.getElementById('pin1').value;
        const p2 = document.getElementById('pin2').value;
        const errorDiv = document.getElementById('pinError');
        const errorText = document.getElementById('pinErrorText');

        if (p1.length !== 6 || p2.length !== 6) { 
            errorText.innerText = "PIN harus 6 digit angka";
            errorDiv.classList.remove('hidden');
            return; 
        }
        
        if (p1 !== p2) { 
            errorText.innerText = "Konfirmasi PIN tidak cocok";
            errorDiv.classList.remove('hidden');
            return; 
        }

        errorDiv.classList.add('hidden');
        const form = document.getElementById('formRegister');
        
        // Inject PIN to form
        let pinInput = form.querySelector('input[name="pin"]');
        if (!pinInput) {
            pinInput = document.createElement('input');
            pinInput.type = 'hidden';
            pinInput.name = 'pin';
            form.appendChild(pinInput);
        }
        pinInput.value = p1;

        const btn = document.getElementById('btnFinal');
        btn.innerHTML = '<i class="animate-spin" data-lucide="loader-2"></i> Memproses...';
        btn.disabled = true;
        lucide.createIcons();

        form.submit();
    }
</script>
@endsection