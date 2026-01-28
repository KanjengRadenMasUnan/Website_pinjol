@extends('layouts.app')

@section('title', 'Edit Profil | Danaku')

@section('content')
<style>
    /* Menggunakan style dari template baru Anda */
    .glass-panel {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
    }

    .glass-input {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(203, 213, 225, 0.6);
        transition: all 0.3s ease;
    }
    .glass-input:focus {
        background: white;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .glass-input:disabled {
        background: rgba(241, 245, 249, 0.5); /* Slate-100 dengan opacity */
        cursor: not-allowed;
        color: #64748b; /* Slate-500 */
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

    /* Avatar Hover Overlay */
    .avatar-group:hover .avatar-overlay {
        opacity: 1;
    }
</style>

<div class="fixed inset-0 overflow-hidden -z-10 pointer-events-none">
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
</div>

<div class="flex-grow flex items-center justify-center p-4 pt-32 pb-12 min-h-screen">
    <div class="w-full max-w-5xl glass-panel rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[650px] relative">
        
        <div class="hidden md:flex w-4/12 relative flex-col justify-between p-10 bg-gradient-to-br from-white/40 to-white/10 overflow-hidden border-r border-white/50">
            <div class="relative z-10 mt-6">
                <h2 class="text-3xl font-extrabold font-display text-slate-900 leading-tight mb-2">
                    Saatnya <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Glow Up! ✨</span>
                </h2>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Update data diri lo biar verifikasi makin cepet dan limit makin cair deres.
                </p>
            </div>

            <div class="relative z-10 w-full mt-auto mb-10 group cursor-default">
                <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full transform translate-y-4"></div>
                <div class="relative bg-white/40 backdrop-blur-xl border border-white/60 p-5 rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500 animate-float">
                    <div class="flex items-center gap-4 border-b border-white/40 pb-4 mb-4">
                         <div class="w-12 h-12 rounded-full bg-gradient-to-br from-brand-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg border-2 border-white shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                         </div>
                         <div>
                             <p class="text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                             <div class="flex items-center gap-1 text-[10px] 
                                {{ auth()->user()->kyc_status === 'verified' ? 'text-green-600 bg-green-100' : 'text-slate-600 bg-slate-100' }} 
                                font-bold px-2 py-0.5 rounded-full w-fit mt-1">
                                <i data-lucide="{{ auth()->user()->kyc_status === 'verified' ? 'check-circle' : 'clock' }}" class="w-3 h-3"></i> 
                                {{ auth()->user()->kyc_status === 'verified' ? 'Verified' : ucfirst(auth()->user()->kyc_status ?? 'Unverified') }}
                             </div>
                         </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-500">Member Sejak</span>
                            <span class="font-bold text-slate-700">{{ auth()->user()->created_at->format('Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-500">Status Sultan</span>
                            <span class="font-bold text-brand-600">Gold Tier 🏆</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-brand-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
        </div>

        <div class="w-full md:w-8/12 p-8 md:p-12 bg-white/60 relative flex flex-col overflow-y-auto">
            
            <div class="flex justify-between items-center mb-8">
                <div>
                    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-400 hover:text-brand-600 transition-colors group mb-2">
                        <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Dashboard
                    </a>
                    <h2 class="text-2xl font-bold font-display text-slate-900">Edit Profil Lo 😎</h2>
                </div>
                </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 animate-pulse">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-600 flex-shrink-0">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-green-700">Berhasil!</p>
                        <p class="text-xs text-green-600">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-start gap-3">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 flex-shrink-0 mt-1">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-red-700">Ups, ada yang salah:</p>
                        <ul class="list-disc list-inside text-xs text-red-600 mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form class="space-y-6" action="{{ route('profile.update') }}" method="POST">
                @csrf
                
                <div class="flex items-center gap-6">
                    <div class="relative w-20 h-20 group avatar-group cursor-pointer">
                        <div class="w-full h-full rounded-full bg-gradient-to-br from-brand-500 to-indigo-600 flex items-center justify-center text-white text-2xl font-bold border-4 border-white shadow-md overflow-hidden">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="avatar-overlay absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 transition-opacity duration-300">
                            <i data-lucide="camera" class="w-6 h-6 text-white"></i>
                        </div>
                        </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Foto Profil</h3>
                        <p class="text-xs text-slate-500 mt-1 mb-2">Menggunakan inisial nama secara default.</p>
                        </div>
                </div>

                <div class="border-t border-slate-200/60"></div>

                <div class="grid grid-cols-1 gap-5">
                    
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center ml-1">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Nama Lengkap</label>
                            <span class="text-[10px] text-slate-400" id="nameCounter">0/100</span>
                        </div>
                        <div class="relative group">
                            <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4 h-4 group-focus-within:text-brand-500 transition-colors"></i>
                            <input type="text" name="name" id="nameInput" 
                                   value="{{ old('name', auth()->user()->name) }}" 
                                   required maxlength="100"
                                   class="w-full pl-10 pr-4 py-3 rounded-xl glass-input text-slate-800 font-medium text-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10 @error('name') border-red-500 @enderror">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Email (Dikunci)</label>
                        <div class="relative group">
                            <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4 h-4"></i>
                            <input type="email" value="{{ auth()->user()->email }}" disabled 
                                   class="w-full pl-10 pr-4 py-3 rounded-xl glass-input text-slate-500 font-medium text-sm">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] text-slate-400 font-bold bg-slate-200/50 px-2 py-0.5 rounded-md">
                                <i data-lucide="lock" class="w-3 h-3 inline"></i> Locked
                            </span>
                        </div>
                    </div>

                </div>

                <div class="flex flex-col md:flex-row items-center gap-4 pt-4">
                    <button type="submit" class="btn-shine w-full md:flex-1 py-3.5 rounded-xl bg-slate-900 text-white font-bold text-sm shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('user.dashboard') }}" class="w-full md:w-auto px-6 py-3.5 rounded-xl border border-slate-300 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors text-center">
                        Batal
                    </a>
                </div>

            </form>

            <div class="mt-10 pt-6 border-t border-slate-200/60">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Pengaturan Lainnya</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('password.request') }}" class="flex items-center gap-3 p-4 rounded-xl border border-slate-200 hover:border-brand-200 hover:bg-brand-50/50 transition-all group">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 group-hover:bg-brand-100 group-hover:text-brand-600 transition-colors">
                            <i data-lucide="key" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-700 group-hover:text-brand-700">Ubah Password</p>
                            <p class="text-xs text-slate-500">Amankan akun lo</p>
                        </div>
                    </a>

                    <a href="{{ route('kyc.form') }}" class="flex items-center gap-3 p-4 rounded-xl border border-slate-200 hover:border-brand-200 hover:bg-brand-50/50 transition-all group">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 group-hover:bg-brand-100 group-hover:text-brand-600 transition-colors">
                            <i data-lucide="scan-face" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-700 group-hover:text-brand-700">Verifikasi KYC</p>
                            <p class="text-xs text-slate-500">Upgrade status akun</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Name Character Counter
        const nameInput = document.getElementById('nameInput');
        const nameCounter = document.getElementById('nameCounter');

        if (nameInput && nameCounter) {
            nameInput.addEventListener('input', function() {
                const len = this.value.length;
                nameCounter.textContent = len + '/100';
                
                if (len >= 100) nameCounter.classList.add('text-red-500');
                else nameCounter.classList.remove('text-red-500');
            });
            // Init count
            nameCounter.textContent = nameInput.value.length + '/100';
        }

        // Loading State on Submit
        const form = document.querySelector('form');
        if(form) {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                const originalContent = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="animate-spin" data-lucide="loader-2"></i> Menyimpan...';
                lucide.createIcons();
            });
        }
    });
</script>
@endpush