@extends('layouts.app')

@section('title', 'Portfolio Status | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-[#050505]">
    
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>
        <div class="absolute top-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#C5A059]/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-[#C5A059]/3 rounded-full blur-[100px]"></div>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        {{-- 1. PAGE HEADER --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-6 reveal active">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-8 h-px bg-[#C5A059]"></span>
                    <span class="text-[#C5A059] text-[10px] font-bold uppercase tracking-[0.4em]">Transaction Management</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-serif text-white leading-tight">
                    Loan <span class="italic text-[#C5A059]">Portfolio</span> & Cycles
                </h1>
                <p class="text-zinc-500 text-xs mt-4 uppercase tracking-widest font-light">Monitor your capital allocations and settlement schedules</p>
            </div>
            
            <div class="flex items-center gap-4 p-3 bg-white/5 border border-white/5 backdrop-blur-md rounded-sm">
                <div class="text-right">
                    <p class="text-[8px] text-zinc-600 uppercase tracking-widest mb-1">Identity Protocol</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest 
                        @if(Auth::user()->kyc_status === 'verified') text-[#C5A059] 
                        @elseif(Auth::user()->kyc_status === 'pending') text-amber-500 
                        @else text-red-500 @endif">
                        KYC: {{ Auth::user()->kyc_status }}
                    </p>
                </div>
                <div class="w-px h-8 bg-white/10 mx-2"></div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center border border-white/10 text-white">
                    @if(Auth::user()->kyc_status === 'verified')
                        <svg class="w-5 h-5 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="1.5"></path></svg>
                    @else
                        <svg class="w-5 h-5 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="1.5"></path></svg>
                    @endif
                </div>
            </div>
        </div>

        {{-- 2. KYC ADVISORY BOX --}}
        @if(Auth::user()->kyc_status !== 'verified')
        <div class="reveal active mb-12">
            <div class="bg-[#0A0A0A] border border-white/5 p-8 flex flex-col md:flex-row items-center justify-between gap-8 hover:border-[#C5A059]/20 transition-all">
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 rounded-full bg-amber-500/5 flex items-center justify-center border border-amber-500/10">
                        <svg class="w-8 h-8 text-amber-500/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-width="1.5"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-white font-serif text-lg mb-1">Attention Required: KYC Protocol</h4>
                        <p class="text-xs text-zinc-500 max-w-xl leading-relaxed">
                            @if(Auth::user()->kyc_status === 'pending')
                                Berkas identitas Anda sedang dalam tinjauan keamanan. Mohon tunggu proses validasi selama 1-2 jam kerja.
                            @elseif(Auth::user()->kyc_status === 'rejected')
                                Validasi identitas ditolak. Alasan: <span class="text-red-500/80 italic">{{ Auth::user()->rejection_reason ?? 'Data tidak sesuai.' }}</span>
                            @else
                                Selesaikan verifikasi identitas untuk membuka akses limit pinjaman yang lebih tinggi dan fitur eksklusif lainnya.
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route('kyc.form') }}" class="w-full md:w-auto px-8 py-4 bg-white/5 border border-white/10 text-white text-[10px] font-bold uppercase tracking-[0.3em] hover:bg-[#C5A059] hover:text-black transition-all">
                    Update Profile
                </a>
            </div>
        </div>
        @endif

        {{-- 3. PORTFOLIO SUMMARY STATS --}}
        @if($loans->isNotEmpty())
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-16 reveal active">
            @php
                $approvedCount = $loans->where('status', 'approved')->count();
                $totalApprovedAmount = $loans->where('status', 'approved')->sum('amount');
                $lateCount = 0;
                foreach($loans as $l) { if($l->status == 'approved') { $lateCount += $l->payments->where('status', 'late')->count(); } }
            @endphp
            <div class="bg-[#0A0A0A] border border-white/5 p-8 group hover:bg-white/[0.01] transition-all">
                <p class="text-zinc-600 text-[9px] uppercase tracking-widest mb-4">Total Approved</p>
                <h3 class="text-2xl font-serif text-white">{{ $approvedCount }} <span class="text-zinc-700 text-xs font-sans">Files</span></h3>
            </div>
            <div class="bg-[#0A0A0A] border border-white/5 p-8 group hover:bg-white/[0.01] transition-all">
                <p class="text-zinc-600 text-[9px] uppercase tracking-widest mb-4">Capital Outlay</p>
                <h3 class="text-2xl font-serif text-[#C5A059]">IDR {{ number_format($totalApprovedAmount, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-[#0A0A0A] border border-white/5 p-8 group hover:bg-white/[0.01] transition-all">
                <p class="text-zinc-600 text-[9px] uppercase tracking-widest mb-4">Active Cycles</p>
                <h3 class="text-2xl font-serif text-white">{{ $loans->where('status', 'pending_review')->count() }} <span class="text-zinc-700 text-xs font-sans">Pending</span></h3>
            </div>
            <div class="bg-[#0A0A0A] border border-white/5 p-8 group hover:bg-white/[0.01] transition-all">
                <p class="text-zinc-600 text-[9px] uppercase tracking-widest mb-4">Security Late</p>
                <h3 class="text-2xl font-serif @if($lateCount > 0) text-red-500/80 @else text-white @endif">{{ $lateCount }}</h3>
            </div>
        </div>
        @endif

        {{-- 4. LOAN CARDS LIST --}}
        <div class="space-y-12">
            @forelse($loans as $loan)
            <div class="reveal active">
                <div class="bg-[#0A0A0A] border border-white/5 overflow-hidden shadow-2xl rounded-sm">
                    {{-- Loan Card Header --}}
                    <div class="p-8 border-b border-white/5 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white/[0.01]">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 rounded-full border border-white/5 flex items-center justify-center bg-black">
                                <svg class="w-6 h-6 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="1.5"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-white font-serif text-xl mb-1">Loan Allocation #{{ str_pad($loan->id, 6, '0', STR_PAD_LEFT) }}</h4>
                                <div class="flex gap-4">
                                    <span class="text-[9px] text-[#C5A059] uppercase tracking-widest font-bold">{{ $loan->status }}</span>
                                    <span class="text-[9px] text-zinc-600 uppercase tracking-widest">{{ $loan->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-8">
                            <div class="text-right">
                                <p class="text-[9px] text-zinc-600 uppercase tracking-widest mb-1">Principal</p>
                                <p class="text-xl font-serif text-white">IDR {{ number_format($loan->amount, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] text-zinc-600 uppercase tracking-widest mb-1">Duration</p>
                                <p class="text-xl font-serif text-white">{{ $loan->tenor_months }} <span class="text-xs font-sans italic">Months</span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Payment Schedule Table (Only for Approved) --}}
                    @if($loan->status == 'approved' && $loan->payments->isNotEmpty())
                    <div class="p-8">
                        <h6 class="text-[10px] font-bold uppercase tracking-[0.4em] text-zinc-500 mb-8 border-l-2 border-[#C5A059] pl-4">Repayment Schedule</h6>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-zinc-600">
                                        <th class="pb-6 text-[9px] uppercase tracking-widest font-bold">Sequence</th>
                                        <th class="pb-6 text-[9px] uppercase tracking-widest font-bold">Maturity Date</th>
                                        <th class="pb-6 text-[9px] uppercase tracking-widest font-bold">Amount Due</th>
                                        <th class="pb-6 text-[9px] uppercase tracking-widest font-bold">Overdue Penalty</th>
                                        <th class="pb-6 text-[9px] uppercase tracking-widest font-bold">Status</th>
                                        <th class="pb-6 text-[9px] uppercase tracking-widest font-bold text-right">Operation</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    @foreach($loan->payments as $payment)
                                    <tr class="group hover:bg-white/[0.01] transition-colors">
                                        <td class="py-6 text-zinc-400 font-mono text-xs">#{{ $loop->iteration }}</td>
                                        <td class="py-6 text-white text-xs">
                                            {{ \Carbon\Carbon::parse($payment->due_date)->format('d M, Y') }}
                                            @if($payment->status == 'late')
                                                <span class="ml-2 text-[8px] px-2 py-0.5 bg-red-500/10 text-red-500 border border-red-500/20 uppercase tracking-widest font-bold">Overdue</span>
                                            @endif
                                        </td>
                                        <td class="py-6 text-white font-serif text-sm italic">IDR {{ number_format($payment->due_amount, 0, ',', '.') }}</td>
                                        <td class="py-6 text-xs {{ $payment->penalty_amount > 0 ? 'text-red-500/70' : 'text-zinc-600' }}">
                                            {{ $payment->penalty_amount > 0 ? 'IDR '.number_format($payment->penalty_amount, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="py-6">
                                            <span class="text-[9px] font-bold uppercase tracking-widest 
                                                @if($payment->status == 'paid') text-[#C5A059] 
                                                @elseif($payment->status == 'pending') text-zinc-500 
                                                @else text-red-500/80 @endif">
                                                {{ $payment->status }}
                                            </span>
                                        </td>
                                        <td class="py-6 text-right">
                                            @if($payment->status != 'paid')
                                                <form method="POST" action="{{ route('payment.process', $payment) }}">
                                                    @csrf
                                                    <input type="hidden" name="method" value="Direct Transfer">
                                                    <button type="submit" class="text-[9px] font-bold uppercase tracking-[0.3em] text-white hover:text-[#C5A059] transition-colors border-b border-white/10 hover:border-[#C5A059]">
                                                        Process Payment
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-[9px] font-bold uppercase tracking-widest text-[#C5A059]/40">Settled</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="p-16 text-center">
                        <p class="text-zinc-600 text-xs italic tracking-widest uppercase">Repayment schedule will be generated upon approval.</p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="reveal active py-32 text-center bg-[#0A0A0A] border border-white/5">
                <div class="w-20 h-20 rounded-full border border-white/5 flex items-center justify-center mx-auto mb-8 opacity-20">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" stroke-width="1.5"></path></svg>
                </div>
                <h4 class="text-white font-serif text-2xl mb-4 italic">The Vault is Empty.</h4>
                <p class="text-zinc-500 text-sm max-w-sm mx-auto mb-10 leading-loose">You do not have any active or historical loan applications in our records.</p>
                @if(Auth::user()->kyc_status === 'verified')
                    <a href="{{ route('loan.create') }}" class="inline-block px-12 py-5 bg-[#C5A059] text-black text-[10px] font-bold uppercase tracking-[0.3em] hover:bg-white transition-all shadow-lg">Request Liquidity</a>
                @else
                    <a href="{{ route('kyc.form') }}" class="inline-block px-12 py-5 border border-[#C5A059]/30 text-[#C5A059] text-[10px] font-bold uppercase tracking-[0.3em] hover:bg-[#C5A059] hover:text-black transition-all">Submit KYC Identity</a>
                @endif
            </div>
            @endforelse
        </div>

        {{-- 5. PAGINATION (CLEAN) --}}
        @if($loans->hasPages())
        <div class="mt-20 flex justify-center">
            {{ $loans->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>
</div>

<style>
    /* Pagination Overrides for Luxury Dark Theme */
    .pagination .page-link { background-color: transparent; border: 1px solid rgba(255,255,255,0.05); color: #71717a; font-size: 10px; padding: 12px 18px; text-transform: uppercase; letter-spacing: 0.2em; margin: 0 4px; }
    .pagination .page-item.active .page-link { background-color: #C5A059; border-color: #C5A059; color: #000; font-weight: 700; }
    .pagination .page-link:hover { background-color: rgba(255,255,255,0.05); color: #fff; }

    .reveal { opacity: 0; transform: translateY(20px); transition: all 1s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach((el, index) => {
            setTimeout(() => {
                el.classList.add('active');
            }, index * 150);
        });
    });
</script>
@endpush