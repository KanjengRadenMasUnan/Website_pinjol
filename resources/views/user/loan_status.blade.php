@extends('layouts.app')

@section('title', 'Portfolio Saya | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-slate-50 font-sans">
    
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        {{-- 1. PAGE HEADER --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 reveal active">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-8 h-1 bg-brand-600 rounded-full"></span>
                    <span class="text-brand-600 text-[10px] font-bold uppercase tracking-[0.2em]">Transaction Management</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-display font-extrabold text-slate-900 leading-tight">
                    Portfolio & <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Siklus Pinjaman</span>
                </h1>
                <p class="text-slate-500 text-sm mt-4 font-medium max-w-lg">Pantau alokasi dana dan jadwal pembayaran cicilan Anda secara real-time.</p>
            </div>
            
            <div class="flex items-center gap-4 bg-white/80 backdrop-blur-md p-2 pr-6 rounded-2xl border border-white shadow-lg shadow-brand-500/5">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-md
                    @if(Auth::user()->kyc_status === 'verified') bg-gradient-to-br from-green-500 to-emerald-600 text-white
                    @elseif(Auth::user()->kyc_status === 'pending') bg-gradient-to-br from-orange-400 to-amber-500 text-white
                    @else bg-slate-100 text-slate-400 @endif">
                    
                    @if(Auth::user()->kyc_status === 'verified')
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    @else
                        <i data-lucide="shield-alert" class="w-6 h-6"></i>
                    @endif
                </div>
                <div class="text-left">
                    <p class="text-[9px] text-slate-400 uppercase tracking-widest font-bold">Identity Protocol</p>
                    <p class="text-sm font-bold uppercase tracking-wide
                        @if(Auth::user()->kyc_status === 'verified') text-green-600
                        @elseif(Auth::user()->kyc_status === 'pending') text-orange-500
                        @else text-slate-500 @endif">
                        {{ Auth::user()->kyc_status }}
                    </p>
                </div>
            </div>
        </div>

        {{-- 2. KYC ADVISORY BOX --}}
        @if(Auth::user()->kyc_status !== 'verified')
        <div class="reveal active mb-12">
            <div class="bg-white border border-slate-100 rounded-[2rem] p-8 shadow-lg shadow-orange-500/5 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-2 h-full bg-orange-400"></div>
                
                <div class="flex items-start gap-6 relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-500 flex-shrink-0">
                        <i data-lucide="alert-triangle" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h4 class="text-slate-900 font-bold text-lg mb-2">Attention Required: KYC Protocol</h4>
                        <p class="text-sm text-slate-500 max-w-2xl leading-relaxed">
                            @if(Auth::user()->kyc_status === 'pending')
                                Berkas identitas Anda sedang dalam tinjauan keamanan. Mohon tunggu proses validasi selama 1-2 jam kerja.
                            @elseif(Auth::user()->kyc_status === 'rejected')
                                Validasi identitas ditolak. Alasan: <span class="text-red-500 font-bold">{{ Auth::user()->rejection_reason ?? 'Data tidak sesuai.' }}</span>
                            @else
                                Selesaikan verifikasi identitas untuk membuka akses limit pinjaman yang lebih tinggi dan fitur eksklusif lainnya.
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route('kyc.form') }}" class="w-full md:w-auto px-8 py-4 bg-orange-500 text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-orange-600 transition-all shadow-lg hover:shadow-orange-500/20 text-center relative z-10">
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
            
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <p class="text-slate-400 text-[10px] uppercase tracking-widest font-bold mb-3">Total Approved</p>
                <h3 class="text-2xl font-display font-bold text-slate-900">{{ $approvedCount }} <span class="text-slate-400 text-sm font-medium">Files</span></h3>
            </div>
            
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <p class="text-slate-400 text-[10px] uppercase tracking-widest font-bold mb-3">Capital Outlay</p>
                <h3 class="text-2xl font-display font-bold text-brand-600">IDR {{ number_format($totalApprovedAmount/1000000, 1, ',', '.') }}<span class="text-sm">Jt</span></h3>
            </div>
            
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <p class="text-slate-400 text-[10px] uppercase tracking-widest font-bold mb-3">Active Cycles</p>
                <h3 class="text-2xl font-display font-bold text-slate-900">{{ $loans->where('status', 'pending_review')->count() }} <span class="text-slate-400 text-sm font-medium">Pending</span></h3>
            </div>
            
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <p class="text-slate-400 text-[10px] uppercase tracking-widest font-bold mb-3">Security Late</p>
                <h3 class="text-2xl font-display font-bold @if($lateCount > 0) text-red-500 @else text-slate-900 @endif">{{ $lateCount }}</h3>
            </div>
        </div>
        @endif

        {{-- 4. LOAN CARDS LIST --}}
        <div class="space-y-10">
            @forelse($loans as $loan)
            <div class="reveal active">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500">
                    
                    {{-- Loan Card Header --}}
                    <div class="p-8 border-b border-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-slate-50/50">
                        <div class="flex items-center gap-6">
                            <div class="w-16 h-16 rounded-2xl bg-white border border-slate-100 flex items-center justify-center shadow-sm text-brand-600">
                                <i data-lucide="file-text" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <h4 class="text-slate-900 font-display font-bold text-xl mb-1">Loan Allocation #{{ str_pad($loan->id, 6, '0', STR_PAD_LEFT) }}</h4>
                                <div class="flex items-center gap-3">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-white
                                        @if($loan->status == 'approved') text-green-600 border-green-100
                                        @elseif($loan->status == 'pending_review') text-orange-600 border-orange-100
                                        @else text-red-500 border-red-100 @endif">
                                        {{ str_replace('_', ' ', $loan->status) }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest flex items-center gap-1">
                                        <i data-lucide="calendar" class="w-3 h-3"></i> {{ $loan->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-10">
                            <div class="text-right">
                                <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold mb-1">Principal</p>
                                <p class="text-xl font-display font-bold text-slate-900">IDR {{ number_format($loan->amount, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold mb-1">Duration</p>
                                <p class="text-xl font-display font-bold text-slate-900">{{ $loan->tenor_months }} <span class="text-xs text-slate-400 font-medium">Bulan</span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Payment Schedule Table (Only for Approved) --}}
                    @if($loan->status == 'approved' && $loan->payments->isNotEmpty())
                    <div class="p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="h-8 w-1 bg-brand-600 rounded-full"></div>
                            <h6 class="text-xs font-bold uppercase tracking-[0.2em] text-slate-500">Jadwal Pembayaran</h6>
                        </div>
                        
                        <div class="overflow-x-auto rounded-2xl border border-slate-100">
                            <table class="w-full text-left">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="p-4 text-[10px] text-slate-400 uppercase tracking-widest font-bold">Seq</th>
                                        <th class="p-4 text-[10px] text-slate-400 uppercase tracking-widest font-bold">Jatuh Tempo</th>
                                        <th class="p-4 text-[10px] text-slate-400 uppercase tracking-widest font-bold">Tagihan</th>
                                        <th class="p-4 text-[10px] text-slate-400 uppercase tracking-widest font-bold">Denda</th>
                                        <th class="p-4 text-[10px] text-slate-400 uppercase tracking-widest font-bold">Status</th>
                                        <th class="p-4 text-[10px] text-slate-400 uppercase tracking-widest font-bold text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50 text-sm">
                                    @foreach($loan->payments as $payment)
                                    <tr class="group hover:bg-slate-50/50 transition-colors">
                                        <td class="p-4 text-slate-400 font-mono text-xs font-bold">#{{ $loop->iteration }}</td>
                                        <td class="p-4 text-slate-700 font-medium text-xs">
                                            {{ \Carbon\Carbon::parse($payment->due_date)->format('d M, Y') }}
                                            @if($payment->status == 'late')
                                                <span class="ml-2 text-[8px] px-2 py-0.5 bg-red-50 text-red-500 rounded border border-red-100 uppercase tracking-widest font-bold">Telat</span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-slate-900 font-bold">IDR {{ number_format($payment->due_amount, 0, ',', '.') }}</td>
                                        <td class="p-4 text-xs font-medium {{ $payment->penalty_amount > 0 ? 'text-red-500' : 'text-slate-400' }}">
                                            {{ $payment->penalty_amount > 0 ? '+ '.number_format($payment->penalty_amount, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="p-4">
                                            <span class="text-[9px] font-bold uppercase tracking-widest px-2 py-1 rounded-md
                                                @if($payment->status == 'paid') bg-green-50 text-green-600 
                                                @elseif($payment->status == 'pending') bg-slate-100 text-slate-500 
                                                @else bg-red-50 text-red-500 @endif">
                                                {{ $payment->status }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-right">
                                            @if($payment->status != 'paid')
                                                <form method="POST" action="{{ route('payment.process', $payment) }}">
                                                    @csrf
                                                    <input type="hidden" name="method" value="Direct Transfer">
                                                    <button type="submit" class="text-[10px] font-bold uppercase tracking-wider text-white bg-slate-900 hover:bg-brand-600 px-4 py-2 rounded-lg transition-all shadow-sm">
                                                        Bayar
                                                    </button>
                                                </form>
                                            @else
                                                <div class="flex items-center justify-end gap-1 text-green-600">
                                                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                                    <span class="text-[10px] font-bold uppercase tracking-wider">Lunas</span>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="p-12 text-center bg-slate-50/30">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 rounded-full text-slate-500">
                            <i data-lucide="hourglass" class="w-4 h-4"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">Menunggu Persetujuan</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="reveal active py-24 text-center bg-white border border-slate-100 rounded-[2.5rem] shadow-sm">
                <div class="w-24 h-24 rounded-[2rem] bg-slate-50 flex items-center justify-center mx-auto mb-6 text-slate-300">
                    <i data-lucide="folder-open" class="w-12 h-12"></i>
                </div>
                <h4 class="text-slate-900 font-display font-bold text-2xl mb-2">Portfolio Kosong</h4>
                <p class="text-slate-500 text-sm max-w-sm mx-auto mb-8 leading-relaxed">Belum ada riwayat pinjaman aktif maupun arsip transaksi di akun ini.</p>
                
                @if(Auth::user()->kyc_status === 'verified')
                    <a href="{{ route('loan.create') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-brand-600 text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-500/20">
                        Ajukan Pinjaman <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                @else
                    <a href="{{ route('kyc.form') }}" class="inline-flex items-center gap-2 px-8 py-4 border border-brand-200 text-brand-600 bg-brand-50 text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-brand-100 transition-all">
                        Verifikasi Identitas
                    </a>
                @endif
            </div>
            @endforelse
        </div>

        {{-- 5. PAGINATION --}}
        @if($loans->hasPages())
        <div class="mt-16 flex justify-center">
            {{ $loans->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>
</div>

<style>
    /* Pagination Overrides for Light Modern Theme */
    .pagination .page-link { background-color: white; border: 1px solid #e2e8f0; color: #64748b; font-size: 10px; padding: 12px 18px; text-transform: uppercase; letter-spacing: 0.1em; margin: 0 4px; border-radius: 12px; font-weight: 600; }
    .pagination .page-item.active .page-link { background-color: #2563eb; border-color: #2563eb; color: white; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
    .pagination .page-link:hover { background-color: #f8fafc; color: #2563eb; }

    /* Reveal Animation */
    .reveal { opacity: 0; transform: translateY(20px); transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Init Lucide Icons
        lucide.createIcons();

        // Staggered Reveal Animation
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach((el, index) => {
            setTimeout(() => {
                el.classList.add('active');
            }, 100 + (index * 150));
        });
    });
</script>
@endpush