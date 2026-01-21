@extends('layouts.app')

@section('title', 'Capital Allocation | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-[#050505]">
    
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>
        <div class="absolute top-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#C5A059]/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-[#C5A059]/3 rounded-full blur-[100px]"></div>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        {{-- HEADER --}}
        <div class="row mb-12 justify-center text-center reveal active">
            <div class="col-lg-8">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <span class="w-8 h-px bg-[#C5A059]"></span>
                    <span class="text-[#C5A059] text-[10px] font-bold uppercase tracking-[0.4em]">Financial Architecture</span>
                    <span class="w-8 h-px bg-[#C5A059]"></span>
                </div>
                <h1 class="text-4xl md:text-5xl font-serif text-white mb-6">Capital <span class="italic text-[#C5A059]">Allocation</span></h1>
                <p class="text-zinc-500 text-xs uppercase tracking-widest font-light">Konfigurasi parameter pendanaan eksklusif Anda</p>
            </div>
        </div>

        <div class="row g-8 justify-center items-start">
            {{-- LEFT: CONFIGURATION FORM --}}
            <div class="col-lg-7 reveal active">
                <div class="bg-[#0A0A0A] border border-white/5 p-8 md:p-12 shadow-2xl relative overflow-hidden">
                    <form action="{{ route('loan.store') }}" method="POST" id="loanForm" class="space-y-12">
                        @csrf
                        <input type="hidden" name="pin" id="hiddenPinField">
                        
                        <div class="space-y-6">
                            <div class="flex justify-between items-end mb-4 border-b border-white/5 pb-4">
                                <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-500">01. Principal Amount</span>
                                <div class="text-right">
                                    <span class="text-[#C5A059] text-[10px] font-bold block uppercase tracking-widest mb-1">IDR</span>
                                    <span id="displayAmount" class="text-3xl md:text-4xl font-serif text-white tracking-tight">0</span>
                                </div>
                            </div>
                            
                            <div class="py-4">
                                <input type="range" name="amount" class="luxury-slider" id="inputAmount" min="5000000" max="150000000" step="1000000" value="50000000">
                                <div class="flex justify-between mt-6 px-1">
                                    <span class="text-[9px] text-zinc-600 font-bold uppercase tracking-widest">Min. 5jt</span>
                                    <span class="text-[9px] text-zinc-600 font-bold uppercase tracking-widest">Max. 150jt</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-500 block border-b border-white/5 pb-4 mb-8">02. Duration & Yield</span>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @php 
                                    $tenors = [
                                        ['m' => 3, 'rate' => 2.5, 'tag' => 'Short'],
                                        ['m' => 6, 'rate' => 4.0, 'tag' => 'Standard'],
                                        ['m' => 12, 'rate' => 6.0, 'tag' => 'Executive']
                                    ];
                                @endphp
                                @foreach($tenors as $t)
                                <div class="relative">
                                    <input type="radio" class="hidden peer" name="tenor" id="t{{$t['m']}}" value="{{$t['m']}}" data-rate="{{$t['rate']}}" {{ $t['m'] == 6 ? 'checked' : '' }}>
                                    <label class="block p-6 bg-black border border-white/5 cursor-pointer transition-all duration-500 peer-checked:border-[#C5A059] peer-checked:bg-[#C5A059]/5 hover:bg-white/[0.02]" for="t{{$t['m']}}">
                                        <span class="text-[8px] font-bold uppercase tracking-widest text-zinc-600 block mb-4 peer-checked:text-[#C5A059]">{{ $t['tag'] }}</span>
                                        <div class="text-2xl font-serif text-white mb-1">{{ $t['m'] }} <small class="text-xs font-sans text-zinc-500">Months</small></div>
                                        <div class="text-[10px] text-[#C5A059] font-bold tracking-widest uppercase">{{ $t['rate'] }}% <small class="text-zinc-600">/ Mo</small></div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="space-y-6">
                            <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-500 block border-b border-white/5 pb-4 mb-4">03. Allocation Purpose</span>
                            <div class="relative">
                                <select name="purpose" class="w-full bg-black border border-white/10 py-4 px-6 text-sm text-white focus:outline-none focus:border-[#C5A059] appearance-none cursor-pointer transition-colors font-light">
                                    <option>Ekspansi Bisnis Strategis</option>
                                    <option>Renovasi Asset Properti</option>
                                    <option>Infrastruktur Pendidikan</option>
                                    <option>Likuiditas Darurat</option>
                                </select>
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="w-4 h-4 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2"></path></svg>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- RIGHT: SETTLEMENT PREVIEW --}}
            <div class="col-lg-4 reveal active" style="transition-delay: 200ms">
                <div class="sticky top-32">
                    <div class="bg-[#0A0A0A] border border-white/5 shadow-2xl overflow-hidden">
                        <div class="p-10 text-center bg-white/[0.02] border-b border-white/5">
                            <p class="text-[9px] uppercase tracking-[0.4em] text-zinc-500 mb-4">Monthly Commitment</p>
                            <h2 class="text-3xl md:text-4xl font-serif text-white" id="resMonthly">Rp 0</h2>
                        </div>
                        
                        <div class="p-10 space-y-6 bg-black/40">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] uppercase tracking-widest text-zinc-600">Principal</span>
                                <span class="text-sm font-serif text-zinc-300" id="resPrincipal">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] uppercase tracking-widest text-zinc-600">Yield (Total Interest)</span>
                                <span class="text-sm font-serif text-[#C5A059]" id="resTotalInterest">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] uppercase tracking-widest text-zinc-600">Security Fee</span>
                                <span class="text-sm font-serif text-zinc-300" id="resAdmin">Rp 0</span>
                            </div>
                            
                            <div class="pt-6 border-t border-white/5">
                                <div class="flex justify-between items-center mb-10">
                                    <span class="text-[10px] uppercase tracking-[0.3em] font-bold text-white">Total Obligation</span>
                                    <span class="text-xl font-serif text-[#C5A059] italic" id="resTotalAll">Rp 0</span>
                                </div>
                                
                                <button type="button" onclick="triggerPinModal()" class="w-full py-5 bg-[#C5A059] text-black text-[10px] font-bold uppercase tracking-[0.4em] hover:bg-white transition-all duration-500 shadow-xl flex justify-between items-center px-10 group">
                                    <span>Execute Request</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="pinModal" class="fixed inset-0 z-[9999] bg-black/90 backdrop-blur-2xl hidden items-center justify-center p-6 opacity-0 transition-all duration-500">
    <div class="w-full max-w-[420px] bg-[#0A0A0A] border border-white/10 p-12 shadow-2xl relative text-center">
        <button onclick="closePinModal()" class="absolute top-6 right-6 text-zinc-600 hover:text-white transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="1.5"></path></svg>
        </button>

        <div class="w-12 h-12 border border-[#C5A059]/30 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-5 h-5 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-width="1.5"></path></svg>
        </div>
        
        <h4 class="font-serif text-2xl text-white mb-2">Vault Authorization</h4>
        <p class="text-zinc-500 text-[10px] uppercase tracking-[0.3em] mb-10">Masukkan 6-digit PIN keamanan Anda</p>

        <div class="mb-10 relative">
            <input type="password" id="pinInput" maxlength="6" 
                   class="w-full bg-transparent border-b-2 border-white/5 text-white text-center text-4xl font-serif tracking-[1.5rem] py-4 focus:outline-none focus:border-[#C5A059] transition-all placeholder-zinc-800" 
                   placeholder="••••••">
        </div>

        <button type="button" id="confirmLoanBtn" onclick="processFinalSubmission()" class="w-full py-5 bg-[#C5A059] text-black text-[10px] font-bold uppercase tracking-[0.4em] hover:bg-white transition-all shadow-xl">
            Confirm Allocation
        </button>
    </div>
</div>

<style>
    /* Premium Luxury Slider */
    .luxury-slider { -webkit-appearance: none; width: 100%; height: 2px; background: rgba(255,255,255,0.05); outline: none; }
    .luxury-slider::-webkit-slider-thumb { -webkit-appearance: none; width: 40px; height: 20px; background: #C5A059; cursor: pointer; transition: 0.3s; box-shadow: 0 0 20px rgba(197, 160, 89, 0.4); }
    
    .reveal { opacity: 0; transform: translateY(30px); transition: all 1.2s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }
    
    #pinModal.show { opacity: 1; display: flex; }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('inputAmount');
        const display = document.getElementById('displayAmount');
        const tenorRadios = document.querySelectorAll('input[name="tenor"]');
        const pinModal = document.getElementById('pinModal');
        const pinInput = document.getElementById('pinInput');

        function formatIDR(val) {
            return new Intl.NumberFormat('id-ID').format(val);
        }

        function calculate() {
            const principal = parseInt(input.value);
            const activeTenor = document.querySelector('input[name="tenor"]:checked');
            const months = parseInt(activeTenor.value);
            const ratePerMonth = parseFloat(activeTenor.dataset.rate);

            const adminFee = principal * 0.01; 
            const totalInterest = (principal * (ratePerMonth / 100) * months);
            const totalRepayment = principal + totalInterest + adminFee;
            const monthlyInstallment = totalRepayment / months;

            display.innerText = formatIDR(principal);
            document.getElementById('resMonthly').innerText = 'IDR ' + formatIDR(Math.round(monthlyInstallment));
            document.getElementById('resPrincipal').innerText = 'IDR ' + formatIDR(principal);
            document.getElementById('resTotalInterest').innerText = 'IDR ' + formatIDR(Math.round(totalInterest));
            document.getElementById('resAdmin').innerText = 'IDR ' + formatIDR(adminFee);
            document.getElementById('resTotalAll').innerText = 'IDR ' + formatIDR(Math.round(totalRepayment));
        }

        input.addEventListener('input', calculate);
        tenorRadios.forEach(r => r.addEventListener('change', calculate));
        
        calculate();

        // REVEAL ANIMATION
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach((el, index) => {
            setTimeout(() => el.classList.add('active'), index * 200);
        });

        // MODAL FUNCTIONS
        window.triggerPinModal = function() {
            pinModal.classList.remove('hidden');
            setTimeout(() => {
                pinModal.classList.add('show');
                pinInput.focus();
            }, 10);
        }

        window.closePinModal = function() {
            pinModal.classList.remove('show');
            setTimeout(() => pinModal.classList.add('hidden'), 500);
            pinInput.value = '';
        }

        window.processFinalSubmission = function() {
            const pin = pinInput.value;
            if(pin.length === 6) {
                document.getElementById('hiddenPinField').value = pin;
                document.getElementById('confirmLoanBtn').innerText = 'PROCESSING...';
                document.getElementById('confirmLoanBtn').disabled = true;
                document.getElementById('loanForm').submit();
            } else {
                pinInput.classList.add('border-red-500');
                setTimeout(() => pinInput.classList.remove('border-red-500'), 1000);
            }
        }

        // Auto submit saat PIN 6 digit terisi
        pinInput.addEventListener('keyup', function() {
            if(this.value.length === 6) {
                processFinalSubmission();
            }
        });
    });
</script>
@endpush