@extends('layouts.app')

@section('title', 'Dashboard Sultan | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-slate-50 font-sans">
    
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-4000"></div>
    </div>

    <div class="container mx-auto max-w-7xl relative z-10">
        
        {{-- 1. HEADER SECTION --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 reveal active">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 border border-brand-100 text-brand-600 text-[10px] font-bold uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-600 animate-pulse"></span>
                    Command Center
                </div>
                <h1 class="text-4xl md:text-5xl font-display font-extrabold text-slate-900 tracking-tight">
                    Halo, <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">{{ Auth::user()->name }}!</span>
                </h1>
            </div>
            
            <div class="flex items-center gap-4 bg-white/80 backdrop-blur-md p-2 pr-6 rounded-2xl border border-white shadow-xl shadow-slate-200/50">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white shadow-lg">
                    <i data-lucide="crown" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[9px] text-slate-400 uppercase tracking-widest font-bold">Member Level</p>
                    <p class="text-sm text-slate-900 font-bold">Elite Sultan ✨</p>
                </div>
            </div>
        </div>

        {{-- 2. BENTO STATS GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12 reveal active">
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-brand-500/10 transition-all duration-500 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-600 group-hover:scale-110 transition-transform">
                        <i data-lucide="wallet" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest italic">Principal</span>
                </div>
                <p class="text-slate-400 text-xs font-medium mb-1">Total Limit</p>
                <h3 class="text-2xl font-display font-bold text-slate-900 tracking-tight">IDR {{ number_format($totalLoans ?? 0, 0, ',', '.') }}</h3>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-green-500/10 transition-all duration-500 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 group-hover:scale-110 transition-transform">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest italic">Success</span>
                </div>
                <p class="text-slate-400 text-xs font-medium mb-1">Cicilan Lunas</p>
                <h3 class="text-2xl font-display font-bold text-slate-900 tracking-tight">{{ $paidLoans ?? 0 }} <span class="text-slate-400 text-sm font-medium">Bulan</span></h3>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-500 group md:col-span-2">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform">
                        <i data-lucide="star" class="w-6 h-6"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest italic">Credit Score</p>
                        <p class="text-purple-600 font-bold text-sm">Cakep Parah ✨</p>
                    </div>
                </div>
                <div class="flex items-end gap-4">
                    <h3 class="text-4xl font-display font-extrabold text-slate-900 tracking-tight">{{ $userRating ?? '4.9' }}<span class="text-slate-300 text-xl">/5.0</span></h3>
                    <div class="flex-1 h-2 bg-slate-100 rounded-full mb-2 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-brand-500 to-purple-500 transition-all duration-1000" style="width: 92%"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. MAIN DASHBOARD CONTENT --}}
        <div class="grid lg:grid-cols-3 gap-8 reveal active" style="transition-delay: 200ms">
            
            {{-- Col 1: Action Center --}}
            <div class="space-y-6">
                <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-600 rounded-full blur-3xl opacity-20 group-hover:scale-150 transition-transform"></div>
                    <h4 class="text-xl font-bold mb-4 relative z-10 italic font-display">Gas Pinjam Lagi?</h4>
                    <p class="text-slate-400 text-xs mb-8 relative z-10 leading-relaxed">Limit lo masih sisa banyak nih. Ambil sekarang buat checkout wishlist lo yang numpuk.</p>
                    <a href="{{ route('loan.create') }}" class="block w-full py-4 bg-brand-600 hover:bg-brand-500 text-white rounded-2xl text-center text-xs font-bold uppercase tracking-widest transition-all relative z-10">
                        Ajukan Pinjaman Baru 🚀
                    </a>
                </div>

                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-sm">
                    <h4 class="text-slate-900 font-bold mb-6 flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-5 h-5 text-brand-600"></i>
                        Identity Protocol
                    </h4>
                    <div class="p-4 bg-slate-50 rounded-2xl flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status</span>
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold uppercase tracking-tighter">Verified</span>
                    </div>
                    <p class="text-[10px] text-slate-400 leading-relaxed italic">Sistem enkripsi kita ngejamin data lo gak bakal bocor ke oknum tak bertanggung jawab.</p>
                </div>
            </div>

            {{-- Col 2 & 3: Active Portfolio & History --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-sm relative overflow-hidden">
                    <div class="flex justify-between items-center mb-10">
                        <h4 class="text-slate-900 font-display font-bold text-xl">Portfolio Aktif</h4>
                        @if($latestLoan)
                        <span class="text-[10px] font-bold px-4 py-1.5 bg-brand-50 text-brand-600 rounded-full uppercase tracking-widest border border-brand-100 animate-pulse">
                            On Track
                        </span>
                        @endif
                    </div>

                    @if($latestLoan)
                    <div class="grid md:grid-cols-2 gap-12">
                        <div>
                            <p class="text-slate-400 text-[10px] uppercase tracking-widest font-bold mb-2">Sisa Tagihan</p>
                            <h2 class="text-4xl font-display font-extrabold text-slate-900 tracking-tight mb-2">IDR {{ number_format($latestLoan->amount, 0, ',', '.') }}</h2>
                            <p class="text-slate-400 text-xs flex items-center gap-1">
                                <i data-lucide="calendar" class="w-3 h-3"></i> Tenor: {{ $latestLoan->tenor_months }} Bulan
                            </p>
                        </div>
                        <div class="flex flex-col justify-center">
                            <div class="flex justify-between items-end mb-2">
                                <p class="text-slate-500 text-[10px] uppercase tracking-widest font-bold">Progress Pelunasan</p>
                                <span class="text-brand-600 font-bold text-sm">{{ $paymentProgress ?? 0 }}%</span>
                            </div>
                            <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden mb-6">
                                <div class="h-full bg-gradient-to-r from-brand-600 to-purple-600 rounded-full transition-all duration-1000" style="width: {{ $paymentProgress ?? 0 }}%"></div>
                            </div>
                            <a href="{{ url('/cicilan') }}" class="w-full py-4 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl text-center text-[10px] font-bold uppercase tracking-widest transition-all shadow-lg">
                                Bayar Cicilan Sekarang
                            </a>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                            <i data-lucide="inbox" class="w-8 h-8"></i>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Belum ada pinjaman yang jalan nih, Bestie.</p>
                    </div>
                    @endif
                </div>

                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-sm">
                    <h4 class="text-slate-900 font-display font-bold text-xl mb-8">Arsip Transaksi</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="border-b border-slate-50">
                                <tr>
                                    <th class="pb-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">ID</th>
                                    <th class="pb-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nominal</th>
                                    <th class="pb-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status</th>
                                    <th class="pb-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-widest">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse ($loans as $loan)
                                <tr class="group hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 font-mono text-xs text-slate-400">#{{ str_pad($loan->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-4 text-sm font-bold text-slate-900">IDR {{ number_format($loan->amount, 0, ',', '.') }}</td>
                                    <td class="py-4">
                                        <span class="text-[9px] font-bold uppercase tracking-tighter px-2.5 py-1 rounded-full
                                            @if($loan->status == 'approved') bg-green-50 text-green-600 
                                            @elseif($loan->status == 'pending_review') bg-orange-50 text-orange-600 
                                            @else bg-slate-50 text-slate-400 @endif">
                                            {{ $loan->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <button class="text-brand-600 hover:text-brand-700 transition-colors">
                                            <i data-lucide="external-link" class="w-4 h-4"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center text-slate-400 text-xs italic tracking-widest">No data available.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Table Styling Fixes */
    table { width: 100%; border-spacing: 0; }
    
    /* Reveal Animation (Sesuai app.blade) */
    .reveal { opacity: 0; transform: translateY(20px); transition: all 1.2s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }

    /* Custom scrollbar untuk mobile table */
    .overflow-x-auto::-webkit-scrollbar { height: 6px; }
    .overflow-x-auto::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
    .overflow-x-auto::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .overflow-x-auto::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Init Lucide Icons
        lucide.createIcons();

        // Staggered Reveal Effect
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach((el, index) => {
            setTimeout(() => {
                el.classList.add('active');
            }, 300 + (index * 150)); 
        });
    });
</script>
@endpush