@extends('layouts.app')

@section('title', 'Ajukan Pinjaman | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-slate-50 font-sans">
    
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        {{-- HEADER --}}
        <div class="text-center mb-16 reveal active">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-brand-100 text-brand-600 text-[10px] font-bold uppercase tracking-widest shadow-sm mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-600 animate-pulse"></span>
                Financial Architecture
            </div>
            <h1 class="text-4xl md:text-5xl font-display font-extrabold text-slate-900 mb-4">
                Capital <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Allocation</span>
            </h1>
            <p class="text-slate-500 text-sm font-medium max-w-lg mx-auto">Tentukan nominal dan tenor yang pas buat gaya hidup lo. Transparan, tanpa biaya tersembunyi.</p>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            
            {{-- LEFT: CONFIGURATION FORM --}}
            <div class="lg:col-span-7 reveal active">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 md:p-12 shadow-xl shadow-slate-200/50 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-50 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>

                    <form action="{{ route('loan.store') }}" method="POST" id="loanForm" class="space-y-12 relative z-10">
                        @csrf
                        <input type="hidden" name="pin" id="hiddenPinField">
                        
                        <div class="space-y-6">
                            <div class="flex justify-between items-end border-b border-slate-100 pb-4">
                                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">01. Nominal Pinjaman</span>
                                <div class="text-right">
                                    <span class="text-brand-600 text-[10px] font-bold block uppercase tracking-widest mb-1">IDR</span>
                                    <span id="displayAmount" class="text-3xl md:text-4xl font-display font-extrabold text-slate-900 tracking-tight">0</span>
                                </div>
                            </div>
                            
                            <div class="py-4 px-2">
                                <input type="range" name="amount" class="modern-slider w-full" id="inputAmount" min="5000000" max="150000000" step="1000000" value="50000000">
                                <div class="flex justify-between mt-4">
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Min. 5jt</span>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Max. 150jt</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 block border-b border-slate-100 pb-4">02. Durasi & Bunga</span>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @php 
                                    $tenors = [
                                        ['m' => 3, 'rate' => 2.5, 'tag' => 'Kilat', 'color' => 'blue'],
                                        ['m' => 6, 'rate' => 4.0, 'tag' => 'Populer', 'color' => 'purple'],
                                        ['m' => 12, 'rate' => 6.0, 'tag' => 'Santai', 'color' => 'pink']
                                    ];
                                @endphp
                                @foreach($tenors as $t)
                                <div class="relative">
                                    <input type="radio" class="hidden peer" name="tenor" id="t{{$t['m']}}" value="{{$t['m']}}" data-rate="{{$t['rate']}}" {{ $t['m'] == 6 ? 'checked' : '' }}>
                                    <label class="block p-6 bg-slate-50 border-2 border-transparent rounded-2xl cursor-pointer transition-all duration-300 peer-checked:border-brand-500 peer-checked:bg-white peer-checked:shadow-lg hover:bg-white hover:shadow-md group" for="t{{$t['m']}}">
                                        <span class="text-[9px] font-bold uppercase tracking-widest text-slate-400 block mb-3 group-hover:text-brand-500 peer-checked:text-brand-600 transition-colors">{{ $t['tag'] }}</span>
                                        <div class="text-2xl font-display font-bold text-slate-900 mb-1">{{ $t['m'] }} <span class="text-sm font-sans font-medium text-slate-500">Bulan</span></div>
                                        <div class="text-[10px] text-slate-500 font-bold tracking-widest uppercase bg-white px-2 py-1 rounded-md inline-block shadow-sm border border-slate-100">{{ $t['rate'] }}% /Bln</div>
                                    </label>
                                    
                                    <div class="absolute top-4 right-4 w-5 h-5 bg-brand-600 rounded-full text-white items-center justify-center hidden peer-checked:flex shadow-md scale-0 peer-checked:scale-100 transition-transform">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="space-y-6">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 block border-b border-slate-100 pb-4">03. Tujuan Penggunaan</span>
                            <div class="relative group">
                                <select name="purpose" class="w-full bg-slate-50 border-2 border-transparent py-4 px-6 text-sm text-slate-700 font-bold rounded-2xl focus:outline-none focus:border-brand-500 focus:bg-white transition-all appearance-none cursor-pointer">
                                    <option>Modal Usaha / Bisnis</option>
                                    <option>Renovasi Rumah</option>
                                    <option>Biaya Pendidikan</option>
                                    <option>Kebutuhan Darurat</option>
                                    <option>Investasi Gadget/Elektronik</option>
                                    <option>Lifestyle & Liburan</option>
                                </select>
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-hover:text-brand-600 transition-colors">
                                    <i data-lucide="chevron-down" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- RIGHT: SETTLEMENT PREVIEW --}}
            <div class="lg:col-span-5 reveal active" style="transition-delay: 200ms">
                <div class="sticky top-32">
                    <div class="bg-white border border-slate-100 rounded-[2.5rem] shadow-2xl shadow-brand-900/10 overflow-hidden relative">
                        
                        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-r from-brand-600 to-purple-600"></div>
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl -mr-10 -mt-10"></div>

                        <div class="p-8 relative z-10 text-center">
                            <p class="text-[10px] uppercase tracking-[0.3em] text-brand-100 font-bold mb-2">Estimasi Cicilan</p>
                            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-white" id="resMonthly">Rp 0</h2>
                            <p class="text-xs text-white/80 mt-2 font-medium">per bulan</p>
                        </div>
                        
                        <div class="p-8 space-y-5 bg-white rounded-t-[2.5rem] -mt-6 relative z-20">
                            <div class="flex justify-between items-center py-2 border-b border-slate-50">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pokok Pinjaman</span>
                                <span class="text-sm font-bold text-slate-700" id="resPrincipal">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-slate-50">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Bunga</span>
                                <span class="text-sm font-bold text-brand-600" id="resTotalInterest">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-slate-50">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Biaya Admin (1%)</span>
                                <span class="text-sm font-bold text-slate-700" id="resAdmin">Rp 0</span>
                            </div>
                            
                            <div class="bg-slate-50 rounded-2xl p-5 mt-4 border border-slate-100">
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-slate-500">Total Pengembalian</span>
                                    <span class="text-lg font-display font-bold text-slate-900" id="resTotalAll">Rp 0</span>
                                </div>
                                <div class="flex gap-2 text-[10px] text-slate-400">
                                    <i data-lucide="info" class="w-3 h-3 mt-0.5"></i>
                                    <p>Sudah termasuk pokok, bunga, dan biaya layanan. Tidak ada biaya lain saat pencairan.</p>
                                </div>
                            </div>
                            
                            <button type="button" onclick="triggerPinModal()" class="w-full py-4 mt-4 bg-slate-900 text-white text-xs font-bold uppercase tracking-[0.3em] rounded-xl hover:bg-brand-600 transition-all shadow-lg hover:shadow-brand-500/30 flex justify-center items-center gap-3 group">
                                Ajukan Sekarang
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="pinModal" class="fixed inset-0 z-[9999] bg-white/80 backdrop-blur-xl hidden items-center justify-center p-6 opacity-0 transition-all duration-500">
    <div class="w-full max-w-[420px] bg-white border border-slate-100 p-10 rounded-[2.5rem] shadow-2xl relative text-center transform scale-95 transition-transform duration-300" id="modalContent">
        
        <button onclick="closePinModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-900 bg-slate-50 p-2 rounded-full hover:bg-slate-100 transition-all">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="w-16 h-16 bg-brand-50 rounded-[1.5rem] flex items-center justify-center mx-auto mb-6">
            <i data-lucide="shield-check" class="w-8 h-8 text-brand-600"></i>
        </div>
        
        <h4 class="font-display font-bold text-2xl text-slate-900 mb-2">Otorisasi Vault</h4>
        <p class="text-slate-500 text-xs font-medium mb-8">Masukkan 6-digit PIN keamanan Anda untuk mengkonfirmasi alokasi dana ini.</p>

        <div class="mb-8 relative">
            <input type="password" id="pinInput" maxlength="6" inputmode="numeric"
                   class="w-full bg-white border-2 border-slate-100 rounded-2xl text-center text-3xl font-extrabold tracking-[1rem] py-4 text-slate-800 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all placeholder-slate-200" 
                   placeholder="••••••">
        </div>

        <button type="button" id="confirmLoanBtn" onclick="processFinalSubmission()" class="w-full py-4 bg-brand-600 text-white text-xs font-bold uppercase tracking-[0.3em] rounded-xl hover:bg-brand-700 transition-all shadow-lg transform active:scale-95">
            Konfirmasi & Cairkan
        </button>
    </div>
</div>

<style>
    /* Modern Slider Styling */
    .modern-slider {
        -webkit-appearance: none;
        height: 6px;
        background: #e2e8f0;
        border-radius: 5px;
        outline: none;
    }
    .modern-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #2563eb; /* Brand Blue */
        border: 4px solid white;
        box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.4);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .modern-slider::-webkit-slider-thumb:hover {
        transform: scale(1.2);
    }
    
    .reveal { opacity: 0; transform: translateY(30px); transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }
    
    #pinModal.show { opacity: 1; display: flex; }
    #pinModal.show #modalContent { transform: scale(1); }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Init Icons
        lucide.createIcons();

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
            document.getElementById('resMonthly').innerText = 'Rp ' + formatIDR(Math.round(monthlyInstallment));
            document.getElementById('resPrincipal').innerText = 'Rp ' + formatIDR(principal);
            document.getElementById('resTotalInterest').innerText = 'Rp ' + formatIDR(Math.round(totalInterest));
            document.getElementById('resAdmin').innerText = 'Rp ' + formatIDR(adminFee);
            document.getElementById('resTotalAll').innerText = 'Rp ' + formatIDR(Math.round(totalRepayment));
        }

        input.addEventListener('input', calculate);
        tenorRadios.forEach(r => r.addEventListener('change', calculate));
        
        calculate();

        // Reveal Animation
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach((el, index) => {
            setTimeout(() => el.classList.add('active'), index * 200);
        });

        // Modal Functions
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
                const btn = document.getElementById('confirmLoanBtn');
                btn.innerHTML = '<i class="animate-spin" data-lucide="loader-2"></i> MEMPROSES...';
                btn.disabled = true;
                lucide.createIcons();
                document.getElementById('loanForm').submit();
            } else {
                pinInput.classList.add('border-red-500', 'ring-red-200');
                setTimeout(() => pinInput.classList.remove('border-red-500', 'ring-red-200'), 1000);
            }
        }

        pinInput.addEventListener('keyup', function() {
            if(this.value.length === 6) {
                processFinalSubmission();
            }
        });
    });
</script>
@endpush