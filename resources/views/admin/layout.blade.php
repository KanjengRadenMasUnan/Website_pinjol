<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Danaku - Solusi Finansial Cerdas')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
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
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 40px -10px rgba(0, 0, 0, 0.08)',
                        'glow': '0 0 20px rgba(37, 99, 235, 0.3)',
                    },
                    animation: {
                        'marquee': 'marquee 40s linear infinite',
                        'float': 'float 6s ease-in-out infinite',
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
                        }
                    },
                    screens: {
                        '3xl': '1920px', // Custom breakpoint untuk layar lebar
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Hide scrollbar for marquee container */
        .hide-scrollbar::-webkit-scrollbar { display: none; }

        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        /* Slider Styling */
        input[type=range] {
            -webkit-appearance: none;
            background: transparent;
        }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 24px;
            width: 24px;
            border-radius: 50%;
            background: #2563eb;
            border: 3px solid #fff;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
            margin-top: -10px;
            cursor: pointer;
            transition: transform 0.1s;
        }
        input[type=range]::-webkit-slider-thumb:hover { transform: scale(1.1); }
        input[type=range]::-webkit-slider-runnable-track {
            width: 100%;
            height: 6px;
            cursor: pointer;
            background: #e2e8f0;
            border-radius: 99px;
        }

        /* --- INTELLIGENT SCALING LOGIC --- */
        html {
            font-size: 16px; /* Base size untuk laptop standar (1366px / scaling 125-150%) */
        }

        /* Layar menengah (Laptop Hi-Res Scaling Rendah) */
        @media (min-width: 1440px) {
            html {
                font-size: 18px; /* Zoom 112.5% */
            }
        }

        /* Layar Desktop Full HD (1920px Scaling 100%) */
        @media (min-width: 1920px) {
            html {
                font-size: 20px; /* Zoom 125% - Membuat konten terlihat pas di monitor besar */
            }
        }

        /* Layar 2K/4K */
        @media (min-width: 2560px) {
            html {
                font-size: 24px; /* Zoom 150% */
            }
        }
    </style>
</head>
<body class="text-slate-600 antialiased overflow-x-hidden selection:bg-brand-600 selection:text-white">

    <!-- Navbar (Floating) -->
    <nav class="fixed w-full z-50 top-4 px-4">
        <div class="container mx-auto max-w-6xl 2xl:max-w-7xl transition-all duration-300">
            <div class="glass rounded-full px-6 py-3 flex justify-between items-center shadow-soft">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-brand-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-brand-600/20 transition-transform group-hover:scale-110">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                    <span class="text-lg font-bold text-slate-900 tracking-tight group-hover:text-brand-600 transition-colors">Danaku</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="#keunggulan" class="hover:text-brand-600 transition-colors">Kenapa Kita?</a>
                    <a href="#simulasi" class="hover:text-brand-600 transition-colors">Itung Dulu</a>
                    <a href="#testimoni" class="hover:text-brand-600 transition-colors">Kata Bestie</a>
                    <a href="#faq" class="hover:text-brand-600 transition-colors">Kepo?</a>
                </div>

                <!-- CTA -->
                <div class="flex items-center gap-4">
                    <a href="{{ url('/login') }}" class="text-sm font-semibold text-slate-900 hover:text-brand-600 hidden sm:block">Login</a>
                    <a href="{{ url('/register') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2 rounded-full text-sm font-semibold transition-all shadow-lg shadow-slate-900/20 flex items-center gap-2">
                        Gas Daftar 🚀
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 pt-16 pb-8">
        <div class="container mx-auto px-6 2xl:px-12 transition-all duration-300">
            <div class="flex flex-col md:flex-row justify-between gap-12 mb-16">
                <div class="max-w-xs">
                    <a href="#" class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 bg-brand-600 rounded-full flex items-center justify-center text-white">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xl font-bold text-slate-900">Danaku</span>
                    </a>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Solusi finansial buat generasi masa kini yang anti ribet. Cepet, aman, dan pastinya bikin hidup lo makin mudah.
                    </p>
                </div>

                <div class="flex flex-wrap gap-12 sm:gap-24">
                    <div>
                        <h4 class="font-bold text-slate-900 mb-6 text-sm uppercase tracking-wide">Produk</h4>
                        <ul class="space-y-3 text-sm text-slate-500">
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Pinjaman Tunai</a></li>
                            <li><a href="#" class="hover:text-brand-600 transition-colors">PayLater</a></li>
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Dana Usaha</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-6 text-sm uppercase tracking-wide">Kepoin Kita</h4>
                        <ul class="space-y-3 text-sm text-slate-500">
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Tentang Kami</a></li>
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Karir</a></li>
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Hubungi Kami</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-6 text-sm uppercase tracking-wide">Legalitas</h4>
                        <ul class="space-y-3 text-sm text-slate-500">
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Syarat & Ketentuan</a></li>
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Kebijakan Privasi</a></li>
                            <li><a href="#" class="hover:text-brand-600 transition-colors">Lisensi OJK</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-slate-400">
                <p>&copy; 2024 PT Danaku Teknologi Indonesia. All rights reserved.</p>
                <div class="flex items-center gap-2 mt-4 md:mt-0">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    <span>System Operational</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Init Icons
        lucide.createIcons();
    </script>

    <!-- Page Specific Scripts -->
    @stack('scripts')
</body>
</html>