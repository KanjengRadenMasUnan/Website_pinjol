@extends('layouts.app')

@section('title', 'Executive Overview | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-[#050505]">
    
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>
        <div class="absolute top-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#C5A059]/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-[#C5A059]/3 rounded-full blur-[100px]"></div>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        {{-- 1. EXECUTIVE HEADER --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-6 reveal active">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-8 h-px bg-[#C5A059]"></span>
                    <span class="text-[#C5A059] text-[10px] font-bold uppercase tracking-[0.4em]">Management Console</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-serif text-white leading-tight">
                    Welcome, <span class="italic">{{ Auth::user()->name }}</span>
                </h1>
            </div>
            
            <div class="flex items-center gap-6 pb-2">
                <div class="text-right hidden md:block">
                    <p class="text-[9px] text-zinc-600 uppercase tracking-widest mb-1">Current Status</p>
                    <p class="text-xs text-zinc-300 font-medium tracking-wide">Elite Member Access</p>
                </div>
                <div class="w-12 h-12 border border-white/10 rounded-full flex items-center justify-center bg-white/5 backdrop-blur-md">
                    <svg class="w-5 h-5 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="1.5"></path></svg>
                </div>
            </div>
        </div>

        {{-- 2. METRICS GRID --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8 mb-16 reveal active">
            <div class="bg-[#0A0A0A] border border-white/5 p-8 rounded-sm group hover:border-[#C5A059]/30 transition-all duration-700 relative overflow-hidden">
                <p class="text-zinc-600 text-[9px] uppercase tracking-[0.3em] mb-4">Total Principal</p>
                <h3 class="text-xl md:text-2xl font-serif text-white tracking-wide">IDR {{ number_format($totalLoans ?? 0, 0, ',', '.') }}</h3>
                <div class="absolute bottom-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-[#C5A059]/20 to-transparent scale-x-0 group-hover:scale-x-100 transition-transform duration-700"></div>
            </div>

            <div class="bg-[#0A0A0A] border border-white/5 p-8 rounded-sm group hover:border-[#C5A059]/30 transition-all duration-700 relative overflow-hidden">
                <p class="text-zinc-600 text-[9px] uppercase tracking-[0.3em] mb-4">Settled Loans</p>
                <h3 class="text-xl md:text-2xl font-serif text-white tracking-wide">{{ $paidLoans ?? 0 }} <span class="text-zinc-700 text-sm font-sans italic ml-1">Assets</span></h3>
                <div class="absolute bottom-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-[#C5A059]/20 to-transparent scale-x-0 group-hover:scale-x-100 transition-transform duration-700"></div>
            </div>

            <div class="bg-[#0A0A0A] border border-white/5 p-8 rounded-sm group hover:border-[#C5A059]/30 transition-all duration-700 relative overflow-hidden">
                <p class="text-zinc-600 text-[9px] uppercase tracking-[0.3em] mb-4">Pending Cycles</p>
                <h3 class="text-xl md:text-2xl font-serif text-white tracking-wide">{{ $pendingPayments ?? 0 }} <span class="text-zinc-700 text-sm font-sans italic ml-1">Due</span></h3>
                <div class="absolute bottom-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-[#C5A059]/20 to-transparent scale-x-0 group-hover:scale-x-100 transition-transform duration-700"></div>
            </div>

            <div class="bg-[#0A0A0A] border border-white/5 p-8 rounded-sm group hover:border-[#C5A059]/30 transition-all duration-700 relative overflow-hidden">
                <p class="text-zinc-600 text-[9px] uppercase tracking-[0.3em] mb-4">Credit Rating</p>
                <h3 class="text-xl md:text-2xl font-serif text-[#C5A059] tracking-widest">{{ $userRating ?? '4.9' }}<span class="text-zinc-700 text-xs font-sans tracking-normal ml-1">/5.0</span></h3>
                <div class="absolute bottom-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-[#C5A059]/20 to-transparent scale-x-0 group-hover:scale-x-100 transition-transform duration-700"></div>
            </div>
        </div>

        {{-- 3. INTERACTIVE BENTO GRID --}}
        <div class="grid lg:grid-cols-3 gap-8 mb-16">
            
            <div class="reveal active">
                <div class="bg-[#0A0A0A] border border-white/5 p-10 h-full flex flex-col justify-between hover:bg-white/[0.01] transition-all">
                    <div>
                        <h4 class="text-white font-serif text-xl mb-8 flex items-center gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                            Identity Vault
                        </h4>
                        
                        <div class="p-6 border border-white/5 bg-black/40 rounded-sm mb-8">
                            <p class="text-[10px] text-zinc-500 uppercase tracking-widest mb-2">Protocol Status</p>
                            <p class="text-sm font-serif 
                                @if($kycStatus == 'verified') text-[#C5A059] 
                                @elseif($kycStatus == 'pending') text-amber-500/80 
                                @else text-zinc-500 @endif">
                                {{ strtoupper($kycStatus ?? 'NOT SUBMITTED') }}
                            </p>
                        </div>
                        
                        <p class="text-xs text-zinc-500 leading-loose font-light">Verifikasi enkripsi tingkat tinggi diperlukan untuk menjaga integritas transaksi privat Anda.</p>
                    </div>

                    @if($kycStatus !== 'verified')
                        <a href="{{ route('kyc.form') }}" class="mt-12 block text-center py-5 bg-[#C5A059] text-black text-[10px] font-bold uppercase tracking-[0.3em] hover:bg-white transition-all duration-500">
                            Apply Identity Protocol
                        </a>
                    @else
                        <div class="mt-12 py-5 border border-[#C5A059]/30 text-[#C5A059] text-[9px] font-bold uppercase tracking-[0.4em] text-center">
                            Standard Verified
                        </div>
                    @endif
                </div>
            </div>

            <div class="reveal active" style="transition-delay: 150ms">
                <div class="bg-[#0A0A0A] border border-white/5 p-10 h-full flex flex-col justify-between hover:bg-white/[0.01] transition-all">
                    <div>
                        <h4 class="text-white font-serif text-xl mb-8 flex items-center gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                            Current Portfolio
                        </h4>
                        
                        @if($latestLoan)
                            <div class="text-center py-10 border border-white/5 bg-white/[0.01] rounded-sm mb-6">
                                <p class="text-zinc-600 text-[9px] uppercase tracking-widest mb-2">Active Principal</p>
                                <h2 class="text-3xl font-serif text-white tracking-tight">IDR {{ number_format($latestLoan->amount, 0, ',', '.') }}</h2>
                                <div class="mt-4 inline-block px-3 py-1 bg-[#C5A059]/10 border border-[#C5A059]/20 text-[#C5A059] text-[8px] uppercase tracking-widest">
                                    {{ $latestLoan->status }}
                                </div>
                            </div>
                        @else
                            <div class="text-center py-16 border border-dashed border-white/10 rounded-sm mb-6">
                                <p class="text-zinc-700 text-[10px] uppercase tracking-widest">No Active Liquidity</p>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('loan.create') }}" class="mt-12 block text-center py-5 border border-white/10 text-white text-[10px] font-bold uppercase tracking-[0.3em] hover:border-[#C5A059] hover:text-[#C5A059] transition-all">
                        Request New Liquidity
                    </a>
                </div>
            </div>

            <div class="reveal active" style="transition-delay: 300ms">
                <div class="bg-[#0A0A0A] border border-white/5 p-10 h-full flex flex-col justify-between hover:bg-white/[0.01] transition-all">
                    <div>
                        <h4 class="text-white font-serif text-xl mb-8 flex items-center gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C5A059]"></span>
                            Settlement Flow
                        </h4>
                        
                        <div class="mb-10">
                            <div class="flex justify-between items-end mb-3">
                                <p class="text-zinc-600 text-[9px] uppercase tracking-widest">Completion Progress</p>
                                <p class="text-white text-xs font-serif italic">{{ $paymentProgress ?? 0 }}%</p>
                            </div>
                            <div class="w-full h-[2px] bg-white/5 overflow-hidden">
                                <div class="h-full bg-[#C5A059] transition-all duration-1000 ease-in-out" style="width: {{ $paymentProgress ?? 0 }}%"></div>
                            </div>
                        </div>

                        @if($pendingPayments > 0)
                            <div class="flex items-start gap-4 p-5 bg-red-500/[0.03] border border-red-500/10">
                                <div class="w-1.5 h-1.5 rounded-full bg-red-500 mt-1.5 animate-pulse"></div>
                                <p class="text-[11px] text-zinc-500 leading-relaxed">
                                    <span class="text-red-400 font-bold uppercase tracking-wider block mb-1">Payment Required</span>
                                    Segera selesaikan {{ $pendingPayments }} cicilan tertunda untuk menjaga skor kredit Anda.
                                </p>
                            </div>
                        @else
                            <div class="flex items-start gap-4 p-5 bg-green-500/[0.03] border border-green-500/10">
                                <div class="w-1.5 h-1.5 rounded-full bg-green-500 mt-1.5"></div>
                                <p class="text-[11px] text-zinc-500 leading-relaxed uppercase tracking-widest">Account in Perfect Standing</p>
                            </div>
                        @endif
                    </div>

                    <a href="{{ url('/cicilan') }}" class="mt-12 block text-center py-5 {{ $pendingPayments > 0 ? 'bg-white text-black' : 'bg-white/5 text-zinc-400' }} text-[10px] font-bold uppercase tracking-[0.3em] hover:bg-[#C5A059] hover:text-black transition-all">
                        Execute Settlement
                    </a>
                </div>
            </div>
        </div>

        {{-- 4. ARCHIVE TABLE --}}
        <div class="reveal active" style="transition-delay: 450ms">
            <div class="flex justify-between items-center mb-8 border-b border-white/5 pb-6">
                <h4 class="text-white font-serif text-xl italic">Historical Archives</h4>
                <div class="px-4 py-1 border border-white/5 rounded-full text-[9px] text-zinc-600 uppercase tracking-widest">
                    {{ $loanCount ?? 0 }} Records Found
                </div>
            </div>

            <div class="bg-[#0A0A0A] border border-white/5 overflow-hidden rounded-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/[0.02]">
                                <th class="p-6 text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-600 border-b border-white/5">Reference</th>
                                <th class="p-6 text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-600 border-b border-white/5">Allocation Date</th>
                                <th class="p-6 text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-600 border-b border-white/5">Principal</th>
                                <th class="p-6 text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-600 border-b border-white/5">Cycle</th>
                                <th class="p-6 text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-600 border-b border-white/5">Status</th>
                                <th class="p-6 text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-600 border-b border-white/5 text-right">Operation</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-xs">
                            @forelse ($loans as $loan)
                                <tr class="hover:bg-white/[0.01] transition-colors group">
                                    <td class="p-6 font-mono text-zinc-400">#{{ str_pad($loan->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td class="p-6 text-zinc-500 tracking-wide">{{ $loan->created_at->format('d M, Y') }}</td>
                                    <td class="p-6 text-white font-serif">IDR {{ number_format($loan->amount, 0, ',', '.') }}</td>
                                    <td class="p-6 text-zinc-500 uppercase tracking-widest">{{ $loan->tenor_months }} Mo.</td>
                                    <td class="p-6">
                                        <span class="text-[9px] font-bold uppercase tracking-[0.2em]
                                            @if($loan->status == 'approved') text-green-500 
                                            @elseif($loan->status == 'pending_review') text-amber-500/80 
                                            @elseif($loan->status == 'rejected') text-red-500/80 
                                            @else text-zinc-600 @endif">
                                            {{ str_replace('_', ' ', $loan->status) }}
                                        </span>
                                    </td>
                                    <td class="p-6 text-right">
                                        <button class="text-[9px] font-bold uppercase tracking-widest text-zinc-700 hover:text-[#C5A059] transition-colors">View Report</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-24 text-center text-zinc-700 text-[10px] uppercase tracking-[0.5em] italic">No transaction records detected.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Table Fixes */
    table { width: 100%; border-spacing: 0; }
    
    /* Animation selaras app.blade */
    .reveal { opacity: 0; transform: translateY(20px); transition: all 1.2s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }

    /* Hide horizontal scrollbar but allow scroll */
    .overflow-x-auto {
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none;  /* IE and Edge */
    }
    .overflow-x-auto::-webkit-scrollbar { display: none; } /* Chrome, Safari and Opera */
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Trigger reveal manual untuk dashboard item agar tidak telat muncul
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach((el, index) => {
            setTimeout(() => {
                el.classList.add('active');
            }, 300 + (index * 100)); // Mulai muncul setelah animasi Danaku selesai
        });
    });
</script>
@endpush