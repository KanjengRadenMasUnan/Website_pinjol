@extends('layouts.app')

@section('title', 'Identity Protocol | Danaku')

@section('content')
<div class="min-h-screen pt-32 pb-20 px-6 relative overflow-hidden bg-[#050505]">
    
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>
        <div class="absolute top-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#C5A059]/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[600px] h-[600px] bg-[#C5A059]/3 rounded-full blur-[100px]"></div>
    </div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="grid lg:grid-cols-12 gap-16">
            
            <div class="lg:col-span-5 reveal active">
                <div class="sticky top-32">
                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-8 h-px bg-[#C5A059]"></span>
                            <span class="text-[#C5A059] text-[10px] font-bold uppercase tracking-[0.4em]">Identity Protocol</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-serif text-white leading-tight mb-6">
                            Secure <span class="italic">Validation.</span>
                        </h1>
                        <p class="text-zinc-500 text-sm leading-loose font-light max-w-sm">
                            Lengkapi verifikasi identitas Anda untuk membuka akses penuh ke layanan finansial premium kami. Privasi Anda dilindungi enkripsi tingkat bank.
                        </p>
                    </div>

                    <div class="space-y-8 mb-12">
                        <div class="flex items-center gap-6 group">
                            <div class="w-10 h-10 rounded-full border border-[#C5A059] flex items-center justify-center text-[#C5A059] text-xs font-bold shadow-[0_0_15px_rgba(197,160,89,0.2)]">01</div>
                            <div>
                                <h6 class="text-white text-xs font-bold uppercase tracking-widest mb-1">Personal Details</h6>
                                <p class="text-zinc-600 text-[10px] uppercase">Information integrity check</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 opacity-40" id="step-doc">
                            <div class="w-10 h-10 rounded-full border border-zinc-700 flex items-center justify-center text-zinc-500 text-xs font-bold">02</div>
                            <div>
                                <h6 class="text-zinc-500 text-xs font-bold uppercase tracking-widest mb-1">Document Vault</h6>
                                <p class="text-zinc-600 text-[10px] uppercase">Upload identity records</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 opacity-40">
                            <div class="w-10 h-10 rounded-full border border-zinc-700 flex items-center justify-center text-zinc-500 text-xs font-bold">03</div>
                            <div>
                                <h6 class="text-zinc-500 text-xs font-bold uppercase tracking-widest mb-1">Clearance</h6>
                                <p class="text-zinc-600 text-[10px] uppercase">Final administrative review</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 border border-white/5 bg-white/[0.02] backdrop-blur-sm inline-flex items-center gap-4">
                        <svg class="w-5 h-5 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="1.5"></path></svg>
                        <span class="text-[9px] text-zinc-400 font-bold uppercase tracking-[0.2em]">End-to-End Encrypted System</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 reveal active" style="transition-delay: 200ms">
                <div class="bg-[#0A0A0A] border border-white/5 p-8 md:p-12 shadow-2xl relative overflow-hidden">
                    
                    @if ($errors->any())
                        <div class="mb-8 p-4 bg-red-500/5 border border-red-500/20 text-red-500 text-[10px] uppercase tracking-widest leading-relaxed">
                            <ul class="list-none p-0 m-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-circle me-2"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('kyc.store') }}" enctype="multipart/form-data" id="kycForm" class="space-y-10">
                        @csrf

                        <div class="space-y-8">
                            <h4 class="text-white font-serif text-xl italic mb-8 border-b border-white/5 pb-4">Personal Profile</h4>
                            
                            <div class="group relative">
                                <input type="text" name="full_name" value="{{ old('full_name') }}" id="full_name" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-colors placeholder-transparent">
                                <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Legal Full Name (As per ID)</label>
                            </div>

                            <div class="grid md:grid-cols-2 gap-10">
                                <div class="group relative">
                                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-colors placeholder-transparent">
                                    <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Mobile Number</label>
                                </div>
                                <div class="group relative">
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik') }}" id="nik" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-colors placeholder-transparent font-mono tracking-wider">
                                    <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Identity Number (NIK)</label>
                                </div>
                            </div>

                            <div class="group relative">
                                <textarea name="address" id="address" required rows="2" class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-all placeholder-transparent resize-none">{{ old('address') }}</textarea>
                                <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Residential Address</label>
                            </div>
                        </div>

                        <div class="space-y-8 pt-6">
                            <h4 class="text-white font-serif text-xl italic mb-8 border-b border-white/5 pb-4">Financial Status</h4>
                            
                            <div class="grid md:grid-cols-2 gap-10">
                                <div class="group relative">
                                    <input type="text" name="job_title" value="{{ old('job_title') }}" id="job_title" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-colors placeholder-transparent">
                                    <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Occupation</label>
                                </div>
                                <div class="group relative">
                                    <div class="flex items-center border-b border-white/10 group-focus-within:border-[#C5A059] transition-colors">
                                        <span class="text-zinc-500 text-xs mr-2">IDR</span>
                                        <input type="number" name="monthly_income" value="{{ old('monthly_income') }}" required class="peer w-full bg-transparent py-3 text-sm text-white focus:outline-none placeholder-transparent">
                                    </div>
                                    <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all">Monthly Revenue</label>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-10">
                                <div class="group relative">
                                    <select name="bank_name" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-colors appearance-none cursor-pointer">
                                        <option value="" disabled selected class="bg-[#0A0A0A]">Select Bank</option>
                                        @foreach(['BCA','Mandiri','BNI','BRI','CIMB Niaga','Bank Danamon','Bank Mega','Bank Jago'] as $bank)
                                            <option value="{{ $bank }}" {{ old('bank_name') == $bank ? 'selected' : '' }} class="bg-[#0A0A0A]">{{ $bank }}</option>
                                        @endforeach
                                    </select>
                                    <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all">Settlement Bank</label>
                                </div>
                                <div class="group relative">
                                    <input type="text" name="account_number" value="{{ old('account_number') }}" required class="peer w-full bg-transparent border-b border-white/10 py-3 text-sm text-white focus:outline-none focus:border-[#C5A059] transition-colors placeholder-transparent">
                                    <label class="absolute left-0 -top-4 text-[9px] uppercase tracking-widest text-zinc-600 transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-[#C5A059]">Account Number</label>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-8 pt-6">
                            <h4 class="text-white font-serif text-xl italic mb-8 border-b border-white/5 pb-4">Document Clearance</h4>
                            <div class="relative">
                                <label class="block text-[9px] uppercase tracking-[0.4em] text-zinc-600 mb-6 text-center">Digital Scan of ID Card (KTP)</label>
                                <div id="dropZone" class="border-2 border-dashed border-white/5 bg-white/[0.01] rounded-sm p-10 text-center transition-all hover:border-[#C5A059]/30 hover:bg-white/[0.02] cursor-pointer group">
                                    <input type="file" name="ktp_photo" id="ktpInput" accept="image/*" class="hidden" required>
                                    <div id="previewContainer" class="hidden mb-6">
                                        <img id="imgPreview" src="#" alt="Preview" class="max-h-40 mx-auto border border-white/10 shadow-xl">
                                    </div>
                                    <div id="uploadPlaceholder">
                                        <svg class="w-10 h-10 text-zinc-700 mx-auto mb-4 group-hover:text-[#C5A059] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" stroke-width="1"></path><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="1"></path></svg>
                                        <p class="text-zinc-500 text-[10px] uppercase tracking-widest">Click to upload or drag photo</p>
                                    </div>
                                    <p id="fileNameDisplay" class="text-[#C5A059] text-[10px] font-bold mt-4 uppercase tracking-widest hidden"></p>
                                </div>
                                <div id="ocrLoading" class="hidden mt-4 text-center">
                                    <div class="inline-flex items-center gap-2 text-[10px] text-[#C5A059] uppercase tracking-widest font-bold animate-pulse">
                                        <i class="fas fa-circle-notch fa-spin"></i> Analyzing Security Document...
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-10 flex flex-col sm:flex-row gap-6">
                            <a href="{{ route('user.dashboard') }}" class="flex-1 text-center py-5 border border-white/10 text-zinc-500 text-[10px] font-bold uppercase tracking-[0.3em] hover:text-white hover:border-white/20 transition-all">Cancel</a>
                            <button type="submit" id="submitBtn" class="flex-[2] py-5 bg-[#C5A059] text-black text-[10px] font-bold uppercase tracking-[0.4em] hover:bg-white transition-all duration-500 shadow-2xl">
                                Execute Protocol
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .reveal { opacity: 0; transform: translateY(20px); transition: all 1.2s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23444' stroke-linecap='round' stroke-linejoin='round' stroke-width='1' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        background-size: 1.5em 1.5em;
    }
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    const ktpInput = document.getElementById('ktpInput');
    const previewContainer = document.getElementById('previewContainer');
    const imgPreview = document.getElementById('imgPreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const fileNameDisplay = document.getElementById('fileNameDisplay');
    const submitBtn = document.getElementById('submitBtn');
    const ocrLoading = document.getElementById('ocrLoading');

    const reveals = document.querySelectorAll('.reveal');
    reveals.forEach((el, index) => {
        setTimeout(() => el.classList.add('active'), index * 200);
    });

    dropZone.addEventListener('click', () => ktpInput.click());

    ktpInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            
            const reader = new FileReader();
            reader.onload = function(e) {
                imgPreview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                uploadPlaceholder.classList.add('hidden');
                fileNameDisplay.innerText = file.name;
                fileNameDisplay.classList.remove('hidden');
                
                // Jalankan OCR otomatis setelah upload
                runKtpOcr(file);
            }
            reader.readAsDataURL(file);
        }
    });

    ['dragover', 'dragleave', 'drop'].forEach(evt => {
        dropZone.addEventListener(evt, (e) => {
            e.preventDefault();
            if(evt === 'dragover') dropZone.style.borderColor = '#C5A059';
            else dropZone.style.borderColor = 'rgba(255,255,255,0.05)';
        });
    });

    dropZone.addEventListener('drop', (e) => {
        ktpInput.files = e.dataTransfer.files;
        ktpInput.dispatchEvent(new Event('change'));
    });

    document.getElementById('kycForm').addEventListener('submit', () => {
        submitBtn.innerText = 'EXECUTING...';
        submitBtn.style.opacity = '0.7';
        submitBtn.disabled = true;
    });

    async function runKtpOcr(file) {
        ocrLoading.classList.remove('hidden');
        const formData = new FormData();
        formData.append('ktp_photo', file);
        formData.append('_token', '{{ csrf_token() }}');

        try {
            const res = await fetch('{{ route('kyc.scan') }}', { // Pastikan route name sesuai dengan controller scan
                method: 'POST',
                body: formData
            });

            const json = await res.json();
            if (!json.success || !json.data) return;

            const d = json.data;

            if (d.nama && document.getElementById('full_name')) {
                document.getElementById('full_name').value = d.nama;
            }
            if (d.nik && document.getElementById('nik')) {
                document.getElementById('nik').value = d.nik;
            }
            if (d.alamat && document.getElementById('address')) {
                document.getElementById('address').value = d.alamat;
            }
            if (d.pekerjaan && document.getElementById('job_title')) {
                document.getElementById('job_title').value = d.pekerjaan;
            }

        } catch (e) {
            console.error('OCR failed', e);
        } finally {
            ocrLoading.classList.add('hidden');
        }
    }
});
</script>
@endpush