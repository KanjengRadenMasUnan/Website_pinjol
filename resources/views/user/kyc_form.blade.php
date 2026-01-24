@extends('layouts.app')

@section('title', 'Verifikasi Identitas | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-slate-50 font-sans">
    
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-24">
            
            {{-- LEFT COLUMN: Header & Steps --}}
            <div class="lg:col-span-5 reveal active">
                <div class="sticky top-32">
                    <div class="mb-12">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-8 h-1 bg-brand-600 rounded-full"></span>
                            <span class="text-brand-600 text-[10px] font-bold uppercase tracking-[0.2em]">Identity Protocol</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-display font-extrabold text-slate-900 leading-tight mb-6">
                            Secure <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Validation.</span>
                        </h1>
                        <p class="text-slate-500 text-sm leading-relaxed font-medium">
                            Lengkapi verifikasi identitas Anda untuk membuka akses limit maksimal dan fitur Sultan. Data Anda dilindungi enkripsi bank-grade.
                        </p>
                    </div>

                    <div class="space-y-8 mb-12 relative">
                        <div class="absolute left-5 top-2 bottom-10 w-0.5 bg-slate-200 -z-10"></div>

                        <div class="flex items-center gap-6 group">
                            <div class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center text-xs font-bold shadow-lg shadow-brand-500/30 ring-4 ring-white">01</div>
                            <div>
                                <h6 class="text-slate-900 text-xs font-bold uppercase tracking-widest mb-1">Upload Dokumen</h6>
                                <p class="text-slate-500 text-[10px] uppercase font-medium">Scan KTP Otomatis</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 opacity-60">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-bold ring-4 ring-white">02</div>
                            <div>
                                <h6 class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-1">Review Data</h6>
                                <p class="text-slate-400 text-[10px] uppercase font-medium">Cek Integritas Data</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 opacity-60">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-bold ring-4 ring-white">03</div>
                            <div>
                                <h6 class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-1">Finalisasi</h6>
                                <p class="text-slate-400 text-[10px] uppercase font-medium">Persetujuan Sistem</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-white/60 border border-white/50 backdrop-blur-sm rounded-2xl inline-flex items-center gap-4 shadow-sm">
                        <div class="p-2 bg-green-100 rounded-lg text-green-600">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Security</p>
                            <p class="text-[10px] text-slate-700 font-bold">256-bit End-to-End Encryption</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: Form --}}
            <div class="lg:col-span-7 reveal active" style="transition-delay: 200ms">
                <div class="bg-white border border-slate-100 p-8 md:p-12 shadow-xl shadow-slate-200/50 rounded-[2.5rem] relative overflow-hidden">
                    
                    <div class="absolute top-0 right-0 w-64 h-64 bg-brand-50 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>

                    @if ($errors->any())
                        <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-start gap-3">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <h4 class="text-xs font-bold text-red-600 uppercase tracking-wide mb-1">Form Error</h4>
                                <ul class="list-disc list-inside text-xs text-red-500">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('kyc.store') }}" enctype="multipart/form-data" id="kycForm" class="space-y-10 relative z-10">
                        @csrf

                        <div class="space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <h4 class="text-slate-900 font-display font-bold text-lg">1. Upload E-KTP</h4>
                                <span class="text-[10px] font-bold text-brand-600 bg-brand-50 px-3 py-1 rounded-full">WAJIB</span>
                            </div>
                            
                            <div id="dropZone" class="border-2 border-dashed border-slate-200 bg-slate-50/50 rounded-3xl p-10 text-center transition-all hover:border-brand-400 hover:bg-brand-50/30 cursor-pointer group relative overflow-hidden">
                                <input type="file" name="ktp_photo" id="ktpInput" accept="image/*" class="hidden" required>
                                
                                <div id="previewContainer" class="hidden mb-6 relative z-10">
                                    <img id="imgPreview" src="#" alt="Preview" class="max-h-48 mx-auto rounded-xl shadow-lg border border-slate-200">
                                    <button type="button" id="changePhotoBtn" class="mt-4 text-xs font-bold text-slate-500 hover:text-brand-600 underline">Ganti Foto</button>
                                </div>

                                <div id="uploadPlaceholder" class="relative z-10">
                                    <div class="w-16 h-16 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform text-slate-400 group-hover:text-brand-600">
                                        <i data-lucide="upload-cloud" class="w-8 h-8"></i>
                                    </div>
                                    <p class="text-slate-900 font-bold text-sm mb-1">Klik atau Tarik Foto KTP</p>
                                    <p class="text-slate-400 text-xs">Pastikan foto jelas, tidak buram, dan terbaca.</p>
                                </div>

                                <div id="ocrLoading" class="hidden absolute inset-0 bg-white/90 backdrop-blur-sm z-20 flex flex-col items-center justify-center">
                                    <div class="w-10 h-10 border-4 border-brand-200 border-t-brand-600 rounded-full animate-spin mb-3"></div>
                                    <p class="text-xs font-bold text-brand-600 uppercase tracking-widest animate-pulse">Scanning Data...</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <h4 class="text-slate-900 font-display font-bold text-lg">2. Data Diri</h4>
                                <span class="text-[10px] text-slate-400 italic">Otomatis terisi jika scan berhasil</span>
                            </div>

                            <div class="space-y-5">
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Nama Lengkap (Sesuai KTP)</label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}" id="full_name" required 
                                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all placeholder-slate-300" placeholder="Contoh: Budi Santoso">
                                </div>

                                <div class="grid md:grid-cols-2 gap-5">
                                    <div class="group">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Nomor Induk Kependudukan (NIK)</label>
                                        <input type="text" name="nik" maxlength="16" value="{{ old('nik') }}" id="nik" required 
                                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-mono font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all placeholder-slate-300" placeholder="16 Digit Angka">
                                    </div>
                                    <div class="group">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Nomor HP Aktif</label>
                                        <input type="text" name="phone_number" value="{{ old('phone_number') }}" required 
                                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all placeholder-slate-300" placeholder="08xxxxxxxxxx">
                                    </div>
                                </div>

                                <div class="group">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Alamat Tempat Tinggal</label>
                                    <textarea name="address" id="address" required rows="2" 
                                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all placeholder-slate-300 resize-none" placeholder="Nama Jalan, RT/RW, Kelurahan, Kecamatan"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <h4 class="text-slate-900 font-display font-bold text-lg">3. Data Keuangan</h4>
                            </div>

                            <div class="grid md:grid-cols-2 gap-5">
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Pekerjaan</label>
                                    <input type="text" name="job_title" value="{{ old('job_title') }}" id="job_title" required 
                                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all placeholder-slate-300" placeholder="Contoh: Karyawan Swasta">
                                </div>
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Pendapatan Bulanan</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                            <span class="text-slate-400 font-bold text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="monthly_income" value="{{ old('monthly_income') }}" required 
                                            class="w-full pl-12 pr-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all placeholder-slate-300" placeholder="0">
                                    </div>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-5">
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Bank Pencairan</label>
                                    <div class="relative">
                                        <select name="bank_name" required class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all appearance-none cursor-pointer">
                                            <option value="" disabled selected>Pilih Bank</option>
                                            @foreach(['BCA','Mandiri','BNI','BRI','CIMB Niaga','Bank Jago','Seabank'] as $bank)
                                                <option value="{{ $bank }}" {{ old('bank_name') == $bank ? 'selected' : '' }}>{{ $bank }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-brand-600">Nomor Rekening</label>
                                    <input type="text" name="account_number" value="{{ old('account_number') }}" required 
                                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all placeholder-slate-300 font-mono" placeholder="Nomor Rekening">
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('user.dashboard') }}" class="flex-1 text-center py-4 border border-slate-200 text-slate-500 rounded-2xl text-xs font-bold uppercase tracking-widest hover:bg-slate-50 hover:text-slate-800 transition-all">
                                Batal
                            </a>
                            <button type="submit" id="submitBtn" class="flex-[2] py-4 bg-slate-900 text-white rounded-2xl text-xs font-bold uppercase tracking-widest hover:bg-brand-600 transition-all shadow-lg hover:shadow-brand-500/20 flex items-center justify-center gap-2">
                                Kirim Data Verifikasi <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Clean Numeric Input */
    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    
    /* Reveal Animation */
    .reveal { opacity: 0; transform: translateY(20px); transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Init Icons
    lucide.createIcons();

    const dropZone = document.getElementById('dropZone');
    const ktpInput = document.getElementById('ktpInput');
    const previewContainer = document.getElementById('previewContainer');
    const imgPreview = document.getElementById('imgPreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const changePhotoBtn = document.getElementById('changePhotoBtn');
    const submitBtn = document.getElementById('submitBtn');
    const ocrLoading = document.getElementById('ocrLoading');

    // Staggered Reveal
    const reveals = document.querySelectorAll('.reveal');
    reveals.forEach((el, index) => {
        setTimeout(() => el.classList.add('active'), index * 200);
    });

    // File Upload Logic
    dropZone.addEventListener('click', (e) => {
        if(e.target !== changePhotoBtn) ktpInput.click();
    });

    changePhotoBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        ktpInput.click();
    });

    ktpInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                imgPreview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                uploadPlaceholder.classList.add('hidden');
                
                // Jalankan OCR (Simulasi/Real)
                runKtpOcr(file);
            }
            reader.readAsDataURL(file);
        }
    });

    // Drag & Drop Styling
    ['dragover', 'dragleave', 'drop'].forEach(evt => {
        dropZone.addEventListener(evt, (e) => {
            e.preventDefault();
            if(evt === 'dragover') {
                dropZone.classList.add('border-brand-400', 'bg-brand-50/50');
            } else {
                dropZone.classList.remove('border-brand-400', 'bg-brand-50/50');
            }
        });
    });

    dropZone.addEventListener('drop', (e) => {
        ktpInput.files = e.dataTransfer.files;
        ktpInput.dispatchEvent(new Event('change'));
    });

    // Submit Loading State
    document.getElementById('kycForm').addEventListener('submit', () => {
        submitBtn.innerHTML = '<i class="animate-spin" data-lucide="loader-2"></i> PROCESSING...';
        submitBtn.style.opacity = '0.8';
        submitBtn.disabled = true;
        lucide.createIcons();
    });

    // OCR Logic (Panggilan ke Backend)
    async function runKtpOcr(file) {
        ocrLoading.classList.remove('hidden');
        const formData = new FormData();
        formData.append('ktp_photo', file);
        formData.append('_token', '{{ csrf_token() }}');

        try {
            // Ganti route 'kyc.scan' sesuai route OCR Anda
            const res = await fetch('{{ route('kyc.scan') }}', { 
                method: 'POST',
                body: formData
            });

            const json = await res.json();
            
            if (json.success && json.data) {
                const d = json.data;
                // Auto-fill form fields
                if (d.nama) document.getElementById('full_name').value = d.nama;
                if (d.nik) document.getElementById('nik').value = d.nik;
                if (d.alamat) document.getElementById('address').value = d.alamat;
                if (d.pekerjaan) document.getElementById('job_title').value = d.pekerjaan;
                
                // Flash success highlight
                document.getElementById('full_name').classList.add('ring-2', 'ring-green-500');
                setTimeout(() => document.getElementById('full_name').classList.remove('ring-2', 'ring-green-500'), 2000);
            }

        } catch (e) {
            console.error('OCR Error:', e);
        } finally {
            ocrLoading.classList.add('hidden');
        }
    }
});
</script>
@endpush