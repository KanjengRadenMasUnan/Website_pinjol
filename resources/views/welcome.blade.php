@extends('layouts.app')

@section('title', 'Danaku - Pinjaman Sat Set Anti Ribet')

@section('content')
    <section class="pt-44 pb-24 px-6 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
            <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
        </div>

        <div class="container mx-auto max-w-5xl 2xl:max-w-7xl text-center relative z-10">
            
            <div data-aos="fade-down" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/80 backdrop-blur-md border border-slate-200 text-slate-600 text-xs font-semibold shadow-sm mb-8 hover:scale-105 transition-transform cursor-default">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
                OJK Certified & No Tipu-Tipu
            </div>

            <h1 data-aos="fade-up" data-aos-delay="100" class="text-5xl md:text-7xl font-extrabold text-slate-900 leading-tight tracking-tight mb-6">
                Butuh Dana Cepet Buat Flexing? <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-purple-600 to-brand-600 bg-300% animate-gradient">Pake Danaku Aja.</span>
            </h1>

            <p data-aos="fade-up" data-aos-delay="200" class="text-lg md:text-xl text-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                Pinjaman online legal paling <i>gercep</i>. Gak pake drama, gak pake ribet. Cocok buat lo yang butuh dana <i>sat-set</i> buat healing atau checkout keranjang.
            </p>

            <div data-aos="zoom-in" data-aos-delay="300" class="flex flex-col sm:flex-row justify-center gap-4 mb-20">
                @guest
                    <a href="#simulasi" class="btn-shine bg-brand-600 hover:bg-brand-700 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-xl shadow-brand-600/30 transition-all hover:-translate-y-1">
                        Cek Cicilan
                    </a>
                    <a href="#faq" class="bg-white hover:bg-slate-50 text-slate-900 border border-slate-200 px-8 py-4 rounded-xl font-semibold text-lg shadow-sm transition-all hover:border-slate-300 hover:shadow-md">
                        Kepoin Cara Kerja
                    </a>
                @endguest

                @auth
                    <a href="{{ route('user.dashboard') }}" class="btn-shine bg-brand-600 hover:bg-brand-700 text-white px-12 py-4 rounded-xl font-bold text-xl shadow-xl shadow-brand-600/30 transition-all hover:-translate-y-1 hover:scale-105 flex items-center gap-2">
                        Ajukan Sekarang Mas Bro 🚀
                    </a>
                @endauth
            </div>

            <div data-aos="fade-up" data-aos-delay="400" class="relative mx-auto max-w-4xl transition-all duration-300 animate-float">
                <div class="relative rounded-2xl border border-slate-200/60 bg-white/40 backdrop-blur-xl p-2 shadow-2xl shadow-brand-900/10 ring-1 ring-white/50">
                    <div class="rounded-xl border border-slate-100 bg-white overflow-hidden relative">
                         <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/40 to-transparent translate-x-[-100%] animate-[shine_3s_infinite]"></div>
                        
                        <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3 flex items-center gap-2">
                            <div class="flex gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-red-400/80"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-400/80"></div>
                                <div class="w-3 h-3 rounded-full bg-green-400/80"></div>
                            </div>
                            <div class="mx-auto w-1/3 h-6 rounded-md bg-white border border-slate-200 shadow-sm flex items-center justify-center text-[10px] text-slate-400 font-mono">
                                <i data-lucide="lock" class="w-3 h-3 mr-1"></i> secure.danaku.id
                            </div>
                        </div>
                        
                        <div class="grid md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-100 h-64">
                            <div class="bg-slate-50 hidden md:flex items-center justify-center p-8">
                                <div class="relative group cursor-pointer">
                                    <div class="absolute inset-0 bg-gradient-to-r from-red-500 to-orange-500 rounded-lg blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                                    <svg class="w-24 h-24 relative z-10 drop-shadow-sm transition-transform group-hover:scale-110 duration-300" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="7" cy="12" r="7" fill="#EB001B"/>
                                        <circle cx="17" cy="12" r="7" fill="#F79E1B" fill-opacity="0.9"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="col-span-2 p-8 text-left flex flex-col justify-center">
                                <div class="flex justify-between items-start mb-6">
                                    <div>
                                        <p class="text-sm text-slate-500 font-medium uppercase tracking-wide">Limit Sultan Lo</p>
                                        <h3 class="text-4xl font-extrabold text-slate-900 mt-2 tracking-tight">Rp 50.000.000</h3>
                                    </div>
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1 animate-pulse">
                                        🔥 On Fire
                                    </span>
                                </div>
                                <div class="mt-4">
                                    <div class="flex justify-between text-xs text-slate-400 mb-2">
                                        <span>Skor Kredit: Cakep ✨</span>
                                        <span>750/850</span>
                                    </div>
                                    <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-brand-500 to-purple-500 w-[90%] rounded-full relative overflow-hidden">
                                             <div class="absolute inset-0 bg-white/30 w-full animate-[shine_2s_infinite]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="keunggulan" class="py-24 bg-white relative">
        <div class="container mx-auto px-6 max-w-6xl 2xl:max-w-7xl transition-all duration-300">
            <div class="mb-16 text-center md:text-left">
                <h2 data-aos="fade-right" class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Kenapa Harus Danaku?</h2>
                <p data-aos="fade-right" data-aos-delay="100" class="text-slate-500 text-lg max-w-2xl">Kita ngertiin banget kebutuhan Gen Z. Gak pake ribet, gak pake drama.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[280px]">
                <div data-aos="fade-up" data-aos-delay="0" class="md:col-span-2 rounded-[2rem] bg-slate-50 p-8 border border-slate-100 relative overflow-hidden group hover:shadow-xl hover:shadow-brand-500/10 transition-all duration-500 hover:-translate-y-2 cursor-default">
                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-brand-600 mb-4 group-hover:scale-110 transition-transform duration-300">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-slate-900 mb-2">Cair Secepat Kilat ⚡</h3>
                            <p class="text-slate-500 max-w-md">Sistem AI kita kerja lembur bagai kuda buat nge-acc pinjaman lo.</p>
                        </div>
                    </div>
                    <div class="absolute right-0 bottom-0 w-64 h-64 bg-gradient-to-tl from-brand-100 to-transparent rounded-tl-full opacity-50 group-hover:scale-125 transition-transform duration-700 ease-in-out"></div>
                </div>

                <div data-aos="fade-up" data-aos-delay="100" class="md:row-span-2 rounded-[2rem] bg-slate-900 p-8 text-white relative overflow-hidden group hover:shadow-2xl hover:shadow-slate-900/30 transition-all duration-500 hover:-translate-y-2 cursor-default">
                    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 to-slate-800 z-0"></div>
                    <div class="absolute top-0 right-0 w-64 h-64 bg-brand-600 rounded-full blur-[80px] opacity-20 group-hover:opacity-40 group-hover:scale-110 transition-all duration-700"></div>
                    
                    <div class="relative z-10 h-full flex flex-col">
                        <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-xl flex items-center justify-center text-white mb-6 group-hover:rotate-12 transition-transform">
                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Aman & Legal, Bestie!</h3>
                        <p class="text-slate-300 leading-relaxed mb-auto">Diawasi OJK, data enkripsi canggih. No drama DC teriak-teriak.</p>
                        
                        <div class="mt-8 pt-8 border-t border-white/10 space-y-3">
                            <div class="flex items-center gap-3 group/item">
                                <i data-lucide="check-circle" class="text-green-400 w-5 h-5 group-hover/item:scale-125 transition-transform"></i>
                                <span class="text-sm font-medium">No Biaya Siluman</span>
                            </div>
                            <div class="flex items-center gap-3 group/item">
                                <i data-lucide="check-circle" class="text-green-400 w-5 h-5 group-hover/item:scale-125 transition-transform"></i>
                                <span class="text-sm font-medium">Data Privasi Aman</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="rounded-[2rem] bg-white border border-slate-200 p-8 hover:border-brand-200 hover:shadow-lg transition-all duration-500 hover:-translate-y-2 cursor-default group">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="percent" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Bunga Cincai & Flat</h3>
                    <p class="text-slate-500 text-sm">Bunga bersahabat banget nggak kaya pinjol lain.</p>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="rounded-[2rem] bg-gradient-to-br from-brand-600 to-purple-600 p-8 text-white relative overflow-hidden group hover:shadow-xl hover:shadow-purple-600/30 transition-all duration-500 hover:-translate-y-2 cursor-default">
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center text-white mb-6 group-hover:animate-bounce">
                            <i data-lucide="gift" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Banjir Reward</h3>
                        <p class="text-white/80 text-sm">Bayar on-time = dapet cashback & limit naik!</p>
                    </div>
                    <div class="absolute -right-4 -bottom-4 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="simulasi" class="py-24 bg-slate-900 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 right-0 w-[600px] h-[600px] bg-brand-600/20 rounded-full blur-[100px] animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-purple-600/20 rounded-full blur-[100px] animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <div class="container mx-auto px-6 max-w-4xl 2xl:max-w-5xl relative z-10">
            <div class="text-center mb-12">
                <span data-aos="fade-down" class="text-brand-400 font-semibold tracking-wider uppercase text-sm">Kalkulator Anti Halu</span>
                <h2 data-aos="fade-up" class="text-3xl md:text-5xl font-bold text-white mt-2">Cek Cicilan Sesuai Gaya Hidup</h2>
            </div>

            <div data-aos="zoom-in-up" class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-[2.5rem] p-8 md:p-12 shadow-2xl">
                <div class="grid md:grid-cols-2 gap-12">
                    <div class="space-y-10">
                         <div>
                            <div class="flex justify-between items-end mb-4">
                                <label class="text-slate-300 text-sm font-medium">Mau Pinjam Berapa?</label>
                                <span class="text-2xl font-bold text-white" id="amount-txt">Rp 5.000.000</span>
                            </div>
                            <input type="range" id="amount-range" min="1000000" max="150000000" step="1000000" value="5000000" class="w-full h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer">
                        </div>

                        <div>
                            <div class="flex justify-between items-end mb-4">
                                <label class="text-slate-300 text-sm font-medium">Lama Pinjaman</label>
                                <span class="text-2xl font-bold text-white" id="tenure-txt">3 Bulan</span>
                            </div>
                            <input type="range" id="tenure-range" min="1" max="3" step="1" value="1" class="w-full h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                             <div class="bg-white/5 rounded-xl p-4 border border-white/5 hover:bg-white/10 transition">
                                 <p class="text-xs text-slate-400 mb-1">Bunga</p>
                                 <p class="text-white font-semibold" id="rate-display">2.5% / Bln</p>
                             </div>
                             <div class="bg-white/5 rounded-xl p-4 border border-white/5 hover:bg-white/10 transition">
                                 <p class="text-xs text-slate-400 mb-1">Biaya Admin</p>
                                 <p class="text-white font-semibold">Rp 50.000</p>
                             </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-b from-brand-600 to-brand-700 rounded-3xl p-8 flex flex-col justify-center items-center text-center shadow-lg shadow-brand-900/50 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        
                        <p class="text-brand-100 text-sm font-medium mb-2">Estimasi Cicilan per Bulan</p>
                        <h3 class="text-4xl md:text-5xl font-bold text-white mb-8 transition-all" id="monthly-txt">Rp 1.791.666</h3>
                        
                        <button class="btn-shine w-full bg-white text-brand-700 hover:bg-slate-50 py-4 rounded-xl font-bold text-lg transition-all transform hover:scale-105 flex items-center justify-center gap-2 shadow-lg">
                            Gas Ajukan Sekarang <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="testimoni" class="py-24 bg-slate-50 overflow-hidden">
        <div class="container mx-auto px-6 mb-12 text-center">
            <h2 data-aos="fade-up" class="text-3xl font-bold text-slate-900">Apa Kata Netizen?</h2>
            <p data-aos="fade-up" data-aos-delay="100" class="text-slate-500 mt-2">Bukan review bayaran, ini jujur dari hati ✨</p>
        </div>

        <div class="relative w-full flex overflow-hidden mask-gradient">
            
            <div class="absolute left-0 top-0 bottom-0 w-20 md:w-32 bg-gradient-to-r from-slate-50 to-transparent z-10"></div>
            <div class="absolute right-0 top-0 bottom-0 w-20 md:w-32 bg-gradient-to-l from-slate-50 to-transparent z-10"></div>

            <div class="flex animate-marquee whitespace-nowrap gap-6 py-4">
                <div class="w-[350px] md:w-[400px] bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow whitespace-normal flex-shrink-0">
                    <div class="flex gap-1 text-yellow-400 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 mb-6 italic text-sm md:text-base">"Jujurly ngebantu banget pas lagi fomo tiket konser! 😭🔥 Prosesnya sat set wat wet. Love banget Danaku!"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-200 rounded-full bg-cover" style="background-image: url('https://i.pravatar.cc/100?img=12')"></div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Andi Pratama</p>
                            <p class="text-xs text-slate-500">Mahasiswa</p>
                        </div>
                    </div>
                </div>

                <div class="w-[350px] md:w-[400px] bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow whitespace-normal flex-shrink-0">
                    <div class="flex gap-1 text-yellow-400 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 mb-6 italic text-sm md:text-base">"Awalnya ragu pinjol, tapi ini beda. Legalitas jelas, bunga masuk akal, dan CS-nya ramah parah. Valid no debat."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-200 rounded-full bg-cover" style="background-image: url('https://i.pravatar.cc/100?img=44')"></div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Jessica Tan</p>
                            <p class="text-xs text-slate-500">Freelancer</p>
                        </div>
                    </div>
                </div>

                <div class="w-[350px] md:w-[400px] bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow whitespace-normal flex-shrink-0">
                    <div class="flex gap-1 text-yellow-400 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 mb-6 italic text-sm md:text-base">"Limitnya lumayan banget buat modal usaha sampingan. Aplikasi user-friendly, gak bikin pusing orang awam."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-200 rounded-full bg-cover" style="background-image: url('https://i.pravatar.cc/100?img=33')"></div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Rudi Hermawan</p>
                            <p class="text-xs text-slate-500">Content Creator</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex animate-marquee whitespace-nowrap gap-6 py-4 ml-6" aria-hidden="true">
                <div class="w-[350px] md:w-[400px] bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow whitespace-normal flex-shrink-0">
                    <div class="flex gap-1 text-yellow-400 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 mb-6 italic text-sm md:text-base">"Jujurly ngebantu banget pas lagi fomo tiket konser! 😭🔥 Prosesnya sat set wat wet. Love banget Danaku!"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-200 rounded-full bg-cover" style="background-image: url('https://i.pravatar.cc/100?img=12')"></div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Andi Pratama</p>
                            <p class="text-xs text-slate-500">Mahasiswa</p>
                        </div>
                    </div>
                </div>

                <div class="w-[350px] md:w-[400px] bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow whitespace-normal flex-shrink-0">
                    <div class="flex gap-1 text-yellow-400 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 mb-6 italic text-sm md:text-base">"Awalnya ragu pinjol, tapi ini beda. Legalitas jelas, bunga masuk akal, dan CS-nya ramah parah. Valid no debat."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-200 rounded-full bg-cover" style="background-image: url('https://i.pravatar.cc/100?img=44')"></div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Jessica Tan</p>
                            <p class="text-xs text-slate-500">Freelancer</p>
                        </div>
                    </div>
                </div>

                <div class="w-[350px] md:w-[400px] bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow whitespace-normal flex-shrink-0">
                    <div class="flex gap-1 text-yellow-400 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i><i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 mb-6 italic text-sm md:text-base">"Limitnya lumayan banget buat modal usaha sampingan. Aplikasi user-friendly, gak bikin pusing orang awam."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-200 rounded-full bg-cover" style="background-image: url('https://i.pravatar.cc/100?img=33')"></div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Rudi Hermawan</p>
                            <p class="text-xs text-slate-500">Content Creator</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-6xl 2xl:max-w-7xl">
            <div class="grid md:grid-cols-12 gap-12">
                <div class="md:col-span-4" data-aos="fade-right">
                    <h2 class="text-3xl font-bold text-slate-900 mb-4">Yang Sering Ditanyain Netizen</h2>
                    <p class="text-slate-500 mb-8">Masih bingung? Sans, tim support kita siap bantu 24/7 kok.</p>
                    <a href="#" class="inline-flex items-center gap-2 text-brand-600 font-semibold hover:gap-3 transition-all hover:text-brand-700">
                        Chat Admin <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="md:col-span-8 space-y-4">
                    <details class="group bg-slate-50 rounded-2xl p-6 open:bg-white open:shadow-lg open:ring-1 open:ring-slate-100 transition-all cursor-pointer" data-aos="fade-up" data-aos-delay="0">
                        <summary class="flex justify-between items-center font-bold text-slate-800 list-none">
                            Syaratnya ribet gak sih?
                            <span class="transform group-open:rotate-180 transition-transform"><i data-lucide="chevron-down" class="text-slate-400"></i></span>
                        </summary>
                        <p class="mt-4 text-slate-600 leading-relaxed animate-[fadeIn_0.3s_ease-in]">
                            Gak dong! Cukup modal e-KTP sama rekening bank pribadi atas nama sendiri. Gak perlu jaminan surat tanah atau BPKB kok.
                        </p>
                    </details>
                    
                    <details class="group bg-slate-50 rounded-2xl p-6 open:bg-white open:shadow-lg open:ring-1 open:ring-slate-100 transition-all cursor-pointer" data-aos="fade-up" data-aos-delay="100">
                        <summary class="flex justify-between items-center font-bold text-slate-800 list-none">
                            Berapa lama cairnya?
                            <span class="transform group-open:rotate-180 transition-transform"><i data-lucide="chevron-down" class="text-slate-400"></i></span>
                        </summary>
                        <p class="mt-4 text-slate-600 leading-relaxed animate-[fadeIn_0.3s_ease-in]">
                            Kalau data lo lengkap dan fotonya jelas, sistem AI kita cuma butuh 5-15 menit buat verifikasi. Duit langsung "Ting!" masuk rekening.
                        </p>
                    </details>

                    <details class="group bg-slate-50 rounded-2xl p-6 open:bg-white open:shadow-lg open:ring-1 open:ring-slate-100 transition-all cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                        <summary class="flex justify-between items-center font-bold text-slate-800 list-none">
                            Aman gak nih? Takut data bocor.
                            <span class="transform group-open:rotate-180 transition-transform"><i data-lucide="chevron-down" class="text-slate-400"></i></span>
                        </summary>
                        <p class="mt-4 text-slate-600 leading-relaxed animate-[fadeIn_0.3s_ease-in]">
                            Santuy, aman banget! Kita udah ISO 27001 dan diawasi OJK. Data lo dienkripsi, gak bakal kita sebar ke pihak lain tanpa izin lo.
                        </p>
                    </details>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        // Calculator Logic
        const amountRange = document.getElementById('amount-range');
        const tenureRange = document.getElementById('tenure-range');
        const amountTxt = document.getElementById('amount-txt');
        const tenureTxt = document.getElementById('tenure-txt');
        const monthlyTxt = document.getElementById('monthly-txt');
        const rateDisplay = document.getElementById('rate-display');

        const formatIDR = (num) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);
        }

        const calculate = () => {
            const P = parseInt(amountRange.value);
            const sliderValue = parseInt(tenureRange.value);
            let T = 3;
            let rate = 0.025; // Default 3 bulan

            if (sliderValue === 1) {
                T = 3;
                rate = 0.025; // 2.5%
            } else if (sliderValue === 2) {
                T = 6;
                rate = 0.04; // 4%
            } else if (sliderValue === 3) {
                T = 12;
                rate = 0.06; // 6%
            }
            
            // Interest Calculation
            const totalInterest = P * rate * T;
            const total = P + totalInterest + 50000; // admin fee
            const monthly = total / T;

            // Update UI
            amountTxt.innerText = formatIDR(P);
            tenureTxt.innerText = T + " Bulan";
            rateDisplay.innerText = (rate * 100).toFixed(1) + "% / Bln";
            monthlyTxt.innerText = formatIDR(monthly);
        }

        amountRange.addEventListener('input', calculate);
        tenureRange.addEventListener('input', calculate);

        // Initial Calculation
        calculate();
    </script>
    @endpush
@endsection