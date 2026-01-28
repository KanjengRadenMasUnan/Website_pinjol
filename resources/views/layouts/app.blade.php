<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Danaku - Solusi Finansial Cerdas')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 40px -10px rgba(0, 0, 0, 0.05)',
                        'glow': '0 0 20px rgba(37, 99, 235, 0.3)',
                        'glass': '0 8px 32px 0 rgba(31, 38, 135, 0.07)',
                    },
                    backgroundImage: {
                        'grid-pattern': "url(\"data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32' width='32' height='32' fill='none' stroke='%23f1f5f9'%3e%3cpath d='M0 .5H31.5V32'/%3e%3c/svg%3e\")",
                    },
                    animation: {
                        'marquee': 'marquee 40s linear infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'blob': 'blob 7s infinite',
                        'shine': 'shine 1.5s infinite',
                        'spin-slow': 'spin 8s linear infinite',
                    },
                    keyframes: {
                        marquee: {
                            '0%': { transform: 'translateX(0%)' },
                            '100%': { transform: 'translateX(-100%)' },
                        },
                        float: {
                            '0%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                            '100%': { transform: 'translateY(0px)' },
                        },
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        shine: {
                            '100%': { left: '125%' }
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 5px; border: 2px solid #f1f5f9; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Scroll Progress Bar */
        #scroll-progress {
            position: fixed; top: 0; left: 0; width: 0%; height: 3px;
            background: linear-gradient(90deg, #2563eb, #9333ea); z-index: 100;
            transition: width 0.1s;
        }

        /* Glass Utility */
        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }
        
        [x-cloak] { display: none !important; }

        /* Selection Color */
        ::selection { background-color: #dbeafe; color: #1e40af; }
    </style>
</head>
<body class="text-slate-600 antialiased relative">
    
    <div class="fixed inset-0 bg-grid-pattern opacity-[0.6] pointer-events-none -z-50"></div>
    <div class="fixed inset-0 bg-gradient-to-b from-transparent to-slate-50/80 pointer-events-none -z-40"></div>

    <div id="scroll-progress"></div>

    <div x-data="{ show: false }" 
         @scroll.window="show = (window.pageYOffset > 300) ? true : false"
         class="fixed bottom-8 right-8 z-40">
        <button x-show="show" 
                @click="window.scrollTo({top: 0, behavior: 'smooth'})"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-4"
                class="bg-brand-600 hover:bg-brand-700 text-white p-3 rounded-full shadow-lg shadow-brand-500/30 hover:-translate-y-1 transition-all group">
            <i data-lucide="arrow-up" class="w-6 h-6 group-hover:animate-bounce"></i>
        </button>
    </div>

    <nav class="fixed w-full z-50 top-6 px-4 transition-all duration-300" x-data="{ scrolled: false, mobileMenu: false }" @scroll.window="scrolled = (window.pageYOffset > 20) ? true : false">
        <div class="container mx-auto max-w-6xl 2xl:max-w-7xl">
            
            <div class="relative transition-all duration-300"
                 :class="scrolled ? 'translate-y-[-10px]' : ''">
                
                <div class="absolute inset-0 bg-white/70 backdrop-blur-xl rounded-2xl border border-white/60 shadow-[0_8px_30px_rgb(0,0,0,0.04)] z-0 transition-all duration-300"
                     :class="scrolled ? 'shadow-[0_8px_30px_rgb(0,0,0,0.08)] bg-white/90' : ''"></div>

                <div class="relative z-10 px-2 py-2 md:px-6 md:py-3 flex justify-between items-center">

                    <div class="flex items-center gap-6">
                        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                            <div class="relative w-10 h-10 flex items-center justify-center">
                                <div class="absolute inset-0 bg-brand-500 rounded-xl rotate-6 opacity-20 group-hover:rotate-12 transition-transform duration-300"></div>
                                <div class="absolute inset-0 bg-brand-600 rounded-xl -rotate-3 group-hover:rotate-0 transition-transform duration-300"></div>
                                <i data-lucide="wallet" class="w-5 h-5 text-white relative z-10"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-lg font-bold font-display text-slate-900 tracking-tight leading-none group-hover:text-brand-600 transition-colors">Danaku</span>
                                <span class="text-[10px] font-medium text-slate-400 tracking-wider uppercase">Pinjaman Gen Z</span>
                            </div>
                        </a>

                        <div class="hidden lg:block w-px h-8 bg-slate-200"></div>
                    </div>

                    <div class="hidden lg:flex items-center p-1 bg-slate-100/50 rounded-full border border-slate-200/50">
                        <a href="#keunggulan" class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium text-slate-500 hover:text-brand-700 hover:bg-white hover:shadow-sm transition-all duration-200 group">
                            <i data-lucide="zap" class="w-4 h-4 text-slate-400 group-hover:text-brand-500 transition-colors"></i>
                            Kenapa Kita?
                        </a>
                        <a href="#simulasi" class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium text-slate-500 hover:text-brand-700 hover:bg-white hover:shadow-sm transition-all duration-200 group">
                            <i data-lucide="calculator" class="w-4 h-4 text-slate-400 group-hover:text-brand-500 transition-colors"></i>
                            Itung Dulu
                        </a>
                        <a href="#testimoni" class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium text-slate-500 hover:text-brand-700 hover:bg-white hover:shadow-sm transition-all duration-200 group">
                            <i data-lucide="heart" class="w-4 h-4 text-slate-400 group-hover:text-brand-500 transition-colors"></i>
                            Kata Bestie
                        </a>
                    </div>

                    <div class="flex items-center gap-3">
                        @guest
                            <a href="{{ route('login') }}" class="hidden md:flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 hover:text-brand-600 transition-all">
                                <i data-lucide="log-in" class="w-4 h-4"></i>
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="relative group bg-slate-900 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg hover:shadow-brand-500/30 overflow-hidden">
                                <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-100%] group-hover:animate-shine"></div>
                                <span class="relative flex items-center gap-2">
                                    Daftar <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </span>
                            </a>
                        @endguest

                        @auth
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="flex items-center gap-3 pl-2 pr-1 py-1 rounded-full bg-slate-50 border border-slate-200 hover:border-brand-300 transition-all">
                                    <div class="hidden md:block text-right">
                                        <p class="text-[10px] text-slate-400 font-medium uppercase leading-none mb-0.5">Hello,</p>
                                        <p class="text-xs font-bold text-slate-700 leading-none max-w-[80px] truncate">{{ Auth::user()->name }}</p>
                                    </div>
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                </button>
                                
                                <div x-show="open" @click.away="open = false" x-cloak 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                                     class="absolute right-0 top-14 w-60 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50">
                                    
                                    <div class="bg-brand-50 rounded-xl p-3 mb-2 flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-brand-600">
                                            <i data-lucide="crown" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-brand-600 font-bold">Member VIP</p>
                                            <p class="text-[10px] text-brand-400">Limit Tersedia: 50jt</p>
                                        </div>
                                    </div>

                                    <a href="{{ route('user.dashboard') }}" class="flex items-center w-full px-3 py-2.5 text-sm font-medium text-slate-600 rounded-lg hover:bg-slate-50 hover:text-brand-600 transition-colors group">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3 text-slate-400 group-hover:text-brand-500"></i> Dashboard
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="flex items-center w-full px-3 py-2.5 text-sm font-medium text-slate-600 rounded-lg hover:bg-slate-50 hover:text-brand-600 transition-colors group">
                                        <i data-lucide="settings" class="w-4 h-4 mr-3 text-slate-400 group-hover:text-brand-500"></i> Pengaturan
                                    </a>
                                    
                                    <div class="h-px bg-slate-100 my-2"></div>
                                    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center w-full px-3 py-2.5 text-sm font-medium text-red-500 rounded-lg hover:bg-red-50 hover:text-red-600 transition-colors">
                                            <i data-lucide="log-out" class="w-4 h-4 mr-3"></i> Keluar Aja
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth

                        <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">
                            <i data-lucide="menu" class="w-6 h-6"></i>
                        </button>
                    </div>
                </div>

                <div x-show="mobileMenu" x-collapse x-cloak class="lg:hidden border-t border-slate-100 relative z-10 bg-white/50 backdrop-blur-md rounded-b-2xl">
                    <div class="p-4 space-y-2">
                        <a href="#keunggulan" @click="mobileMenu = false" class="block px-4 py-3 rounded-xl text-slate-600 hover:bg-white hover:text-brand-600 hover:shadow-sm font-medium transition-all">
                            Kenapa Kita?
                        </a>
                        <a href="#simulasi" @click="mobileMenu = false" class="block px-4 py-3 rounded-xl text-slate-600 hover:bg-white hover:text-brand-600 hover:shadow-sm font-medium transition-all">
                            Hitung Cicilan
                        </a>
                        <a href="#testimoni" @click="mobileMenu = false" class="block px-4 py-3 rounded-xl text-slate-600 hover:bg-white hover:text-brand-600 hover:shadow-sm font-medium transition-all">
                            Testimoni
                        </a>
                        @guest
                        <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100/50">
                            <a href="{{ route('login') }}" class="text-center py-2.5 rounded-xl border border-slate-200 font-bold text-slate-600 bg-white">Masuk</a>
                            <a href="{{ route('register') }}" class="text-center py-2.5 rounded-xl bg-brand-600 text-white font-bold">Daftar</a>
                        </div>
                        @endguest
                    </div>
                </div>

            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 pt-20 pb-10 mt-20 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-500 via-purple-500 to-brand-500"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>

        <div class="container mx-auto px-6 max-w-6xl 2xl:max-w-7xl relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                
                <div class="space-y-6">
                    <a href="#" class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-brand-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                            <i data-lucide="wallet" class="w-5 h-5"></i>
                        </div>
                        <span class="text-2xl font-bold font-display text-slate-900">Danaku</span>
                    </a>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Platform finansial sahabat Gen Z. <br> 
                        Butuh dana buat healing? <br>
                        Danaku-in aja, sat set langsung cair!
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-brand-600 hover:text-white transition-all duration-300 hover:-translate-y-1">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-brand-600 hover:text-white transition-all duration-300 hover:-translate-y-1">
                            <i data-lucide="twitter" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-brand-600 hover:text-white transition-all duration-300 hover:-translate-y-1">
                            <i data-lucide="facebook" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold font-display text-slate-900 mb-6">Produk Kami</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li><a href="#" class="hover:text-brand-600 transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-200 rounded-full"></span> Pinjaman Kilat</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-200 rounded-full"></span> Dana Usaha</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-200 rounded-full"></span> PayLater</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-200 rounded-full"></span> Topup Game</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold font-display text-slate-900 mb-6">Dukungan</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold font-display text-slate-900 mb-6">Jangan Ketinggalan Info!</h4>
                    <p class="text-xs text-slate-500 mb-4">Dapet promo bunga 0% khusus user baru, mau?</p>
                    <form class="space-y-3">
                        <div class="relative">
                            <i data-lucide="mail" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-4 h-4"></i>
                            <input type="email" placeholder="Email kamu bestie..." class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all">
                        </div>
                        <button class="w-full bg-slate-900 text-white py-3 rounded-xl text-sm font-semibold hover:bg-brand-600 transition-colors shadow-lg hover:shadow-xl">
                            Langganan
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-slate-400 gap-4">
                <p>&copy; 2026 PT Danaku Teknologi Indonesia. Terdaftar & Diawasi OJK.</p>
                <div class="flex items-center gap-6">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        System Online
                    </span>
                    <a href="#" class="hover:text-slate-600">Privacy</a>
                    <a href="#" class="hover:text-slate-600">Terms</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        
        // Init AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 50,
            easing: 'ease-out-cubic',
        });

        // Scroll Progress Bar Logic
        window.onscroll = function() {
            var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            var scrolled = (winScroll / height) * 100;
            document.getElementById("scroll-progress").style.width = scrolled + "%";
        };

        // Navbar Blur Effect on Scroll
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('navbar');
            const container = document.getElementById('nav-container');
            if (window.scrollY > 50) {
                // Saat scroll ke bawah, navbar container sedikit mengecil/lebih compact jika diinginkan
                // Disini kita biarkan, efek glass sudah handle
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>