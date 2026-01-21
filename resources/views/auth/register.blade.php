@extends('layouts.app')

@section('title', 'Membership Application | Danaku')

@section('content')
<div class="min-h-screen bg-[#050505] flex items-center justify-center p-4 sm:p-8 select-none relative overflow-hidden">
    
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>
        <div class="absolute top-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#C5A059]/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[600px] h-[600px] bg-[#C5A059]/3 rounded-full blur-[100px]"></div>
    </div>

    <div class="w-full max-w-[1100px] grid grid-cols-1 lg:grid-cols-12 bg-[#0A0A0A] rounded-[20px] border border-white/5 shadow-[0_0_50px_rgba(0,0,0,0.8)] relative z-10 overflow-hidden min-h-[700px]">
        
        <div class="lg:col-span-5 relative hidden lg:flex flex-col justify-between p-16 bg-[#080808] border-r border-white/5 overflow-hidden group">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover grayscale opacity-20 group-hover:scale-110 transition-transform duration-[30s]">
                <div class="absolute inset-0 bg-gradient-to-b from-[#080808] via-transparent to-[#080808]"></div>
            </div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 mb-8 opacity-80">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                    <span class="text-white font-serif tracking-[0.3em] uppercase text-[10px]">Private Registration</span>
                </div>
                
                <h2 class="font-serif text-5xl text-white leading-[1.1] mb-6">
                    A New <br>
                    <span class="italic text-[#C5A059]">Standard.</span>
                </h2>
                <p class="text-zinc-500 text-sm leading-relaxed max-w-xs">
                    Bergabunglah dengan ekosistem finansial paling eksklusif. Keamanan mutlak untuk pertumbuhan aset Anda.
                </p>
            </div>

            <div class="relative z-10 space-y-6 border-t border-white/5 pt-10">
                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-full border border-[#C5A059]/30 flex items-center justify-center text-[#C5A059] text-[10px]">01</div>
                    <span class="text-[10px] uppercase tracking-widest text-zinc-400">Identity Protection</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-full border border-[#C5A059]/30 flex items-center justify-center text-[#C5A059] text-[10px]">02</div>
                    <span class="text-[10px] uppercase tracking-widest text-zinc-400">Fast Track Approval</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-full border border-[#C5A059]/30 flex items-center justify-center text-[#C5A059] text-[10px]">03</div>
                    <span class="text-[10px] uppercase tracking-widest text-zinc-400">Priority Support</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 p-8 md:p-16 flex items-center bg-[#0A0A0A]">
            <div class="w-full">
                <div class="mb-12">
                    <h3 class="font-serif text-3xl text-white mb-2">Create Account</h3>
                    <p class="text-zinc-500 text-xs tracking-wide">Silakan lengkapi data keanggotaan Anda.</p>
                    
                    @if(request('amount'))
                    <div class="mt-6 p-4 border border-[#C5A059]/20 bg-[#C5A059]/5 rounded-sm">
                        <p class="text-[10px] text-[#C5A059] uppercase tracking-widest font-bold mb-1">Pre-Approved Offer</p>
                        <p class="text-zinc-400 text-xs font-light">
                            Limit IDR <span class="text-white font-medium">{{ number_format(request('amount')) }}</span> 
                            Tenor <span class="text-white font-medium">{{ request('tenor') }} Months</span>
                        </p>
                    </div>
                    @endif
                </div>

                <form action="{{ route('register') }}" method="POST" id="formRegister" class="space-y-10">
                    @csrf
                    
                    @if(request('amount'))
                        <input type="hidden" name="loan_amount" value="{{ request('amount') }}">
                        <input type="hidden" name="loan_tenor" value="{{ request('tenor') }}">
                    @endif

                    <div class="grid md:grid-cols-2 gap-x-10 gap-y-10">
                        <div class="group relative">
                            <input type="text" name="name" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-all placeholder-transparent">
                            <label class="absolute left-0 -top-4 text-[10px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Full Name</label>
                        </div>

                        <div class="group relative">
                            <input type="email" name="email" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-all placeholder-transparent">
                            <label class="absolute left-0 -top-4 text-[10px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Email Address</label>
                        </div>

                        <div class="group relative">
                            <input type="password" name="password" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-all placeholder-transparent">
                            <label class="absolute left-0 -top-4 text-[10px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Password</label>
                        </div>

                        <div class="group relative">
                            <input type="password" name="password_confirmation" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-all placeholder-transparent">
                            <label class="absolute left-0 -top-4 text-[10px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Confirm Password</label>
                        </div>
                    </div>

                    <div class="pt-4">
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" required class="mt-1 accent-[#C5A059]">
                            <span class="text-zinc-500 text-[10px] uppercase tracking-widest leading-relaxed group-hover:text-zinc-400 transition-colors">
                                I agree to the <a href="#" class="text-white hover:text-[#C5A059] underline underline-offset-4">Terms</a> and <a href="#" class="text-white hover:text-[#C5A059] underline underline-offset-4">Privacy Policy</a>.
                            </span>
                        </label>
                    </div>

                    <button type="button" onclick="showPinOverlay()" class="w-full py-5 bg-[#C5A059] text-black text-[10px] font-bold uppercase tracking-[0.4em] hover:bg-white transition-all duration-500 shadow-xl">
                        Apply Now
                    </button>
                </form>

                <div class="text-center mt-12">
                    <p class="text-zinc-600 text-[9px] uppercase tracking-[0.3em]">
                        Already a member? <a href="{{ route('login') }}" class="text-white hover:text-[#C5A059] transition-colors border-b border-white/20 pb-0.5">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="pinOverlay" style="display: none;" class="fixed inset-0 z-[10000] bg-black/90 backdrop-blur-2xl flex items-center justify-center p-6">
    <div class="w-full max-w-[420px] bg-[#0A0A0A] border border-white/10 p-12 shadow-2xl relative animate-pop">
        
        <button onclick="hidePinOverlay()" class="absolute top-6 right-6 text-zinc-600 hover:text-white transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="text-center mb-12">
            <div class="w-12 h-12 border border-[#C5A059]/30 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-5 h-5 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h4 class="font-serif text-2xl text-white mb-2">Vault Security PIN</h4>
            <p class="text-zinc-500 text-[10px] uppercase tracking-widest">Buat PIN akses 6-digit Anda</p>
        </div>

        <div class="space-y-10">
            <div class="relative">
                <label class="block text-[9px] uppercase tracking-[0.4em] text-zinc-600 mb-4 text-center">New PIN</label>
                <input type="password" id="pin1" maxlength="6" class="w-full bg-transparent border-b border-white/10 text-white text-center text-4xl font-serif tracking-[1.5rem] py-4 focus:outline-none focus:border-[#C5A059] transition-all placeholder-zinc-900" placeholder="••••••">
            </div>

            <div class="relative">
                <label class="block text-[9px] uppercase tracking-[0.4em] text-zinc-600 mb-4 text-center">Confirm PIN</label>
                <input type="password" id="pin2" maxlength="6" class="w-full bg-transparent border-b border-white/10 text-white text-center text-4xl font-serif tracking-[1.5rem] py-4 focus:outline-none focus:border-[#C5A059] transition-all placeholder-zinc-900" placeholder="••••••">
            </div>
            
            <div id="pinError" class="text-red-500 text-[9px] uppercase tracking-widest text-center hidden">
                PIN mismatch or insufficient digits
            </div>
        </div>

        <button type="button" onclick="submitFinalForm()" id="btnFinal" class="w-full bg-[#C5A059] text-black text-[10px] font-bold uppercase tracking-[0.4em] py-5 mt-10 hover:bg-white transition-all shadow-lg">
            Complete Application
        </button>
    </div>
</div>

<style>
    @keyframes pop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .animate-pop { animation: pop 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
</style>

<script>
    function showPinOverlay() {
        const form = document.getElementById('formRegister');
        if (form.checkValidity()) {
            const overlay = document.getElementById('pinOverlay');
            overlay.style.display = 'flex';
            setTimeout(() => document.getElementById('pin1').focus(), 100);
        } else {
            form.reportValidity();
        }
    }

    function hidePinOverlay() {
        document.getElementById('pinOverlay').style.display = 'none';
    }

    function submitFinalForm() {
        const p1 = document.getElementById('pin1').value;
        const p2 = document.getElementById('pin2').value;
        const errorDiv = document.getElementById('pinError');

        if (p1.length !== 6 || p2.length !== 6) { 
            errorDiv.innerText = "PIN must be 6 digits";
            errorDiv.classList.remove('hidden');
            return; 
        }
        
        if (p1 !== p2) { 
            errorDiv.innerText = "PIN confirmation mismatch";
            errorDiv.classList.remove('hidden');
            return; 
        }

        errorDiv.classList.add('hidden');
        const form = document.getElementById('formRegister');
        
        let pinInput = form.querySelector('input[name="pin"]');
        if (!pinInput) {
            pinInput = document.createElement('input');
            pinInput.type = 'hidden';
            pinInput.name = 'pin';
            form.appendChild(pinInput);
        }
        pinInput.value = p1;

        const btn = document.getElementById('btnFinal');
        btn.innerText = 'PROCESSING...';
        btn.disabled = true;

        form.submit();
    }
</script>
@endsection