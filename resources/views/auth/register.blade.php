<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Customer | CargoTrace - Global Shipment Visibility & Tracking Platform</title>
    
    <!-- Favicon: CargoTrace Official 3D Box & Orbit Logo -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .font-outfit { font-family: 'Outfit', sans-serif; }
        
        .bg-space-network {
            background-color: #020817;
            background-image: url('{{ asset('images/earth-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .glass-card {
            background: rgba(11, 23, 50, 0.65);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(0, 180, 255, 0.22);
            box-shadow: 0 0 45px -5px rgba(0, 168, 232, 0.18), 0 25px 60px -15px rgba(0, 0, 0, 0.7);
        }

        .input-dark {
            background: rgba(15, 28, 60, 0.75);
            border: 1px solid rgba(100, 160, 240, 0.25);
            color: #ffffff;
            transition: all 0.2s ease-in-out;
        }
        .input-dark::placeholder {
            color: rgba(160, 195, 240, 0.5);
        }
        .input-dark:focus {
            outline: none;
            border-color: #00B4D8;
            box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.2);
            background: rgba(18, 35, 75, 0.85);
        }

        .btn-cyan-glow {
            background: linear-gradient(135deg, #00B4D8 0%, #0077B6 50%, #023E8A 100%);
            box-shadow: 0 4px 20px rgba(0, 180, 216, 0.4);
            transition: all 0.2s ease-in-out;
        }
        .btn-cyan-glow:hover {
            background: linear-gradient(135deg, #00C7EC 0%, #0088D4 50%, #0056B3 100%);
            box-shadow: 0 6px 28px rgba(0, 199, 236, 0.55);
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="h-full bg-space-network relative overflow-x-hidden min-h-screen flex items-center justify-center">

    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background: radial-gradient(circle at 75% 50%, rgba(2, 8, 23, 0.3) 0%, rgba(2, 8, 23, 0.8) 100%);">
    </div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-6 sm:px-10 lg:px-12 py-10 flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12">

        {{-- LEFT COLUMN: Glowing 3D Logo & Brand Presentation --}}
        <div class="w-full lg:flex-1 max-w-lg xl:max-w-xl flex flex-col justify-center items-start text-left">
            <div class="flex items-center gap-4 sm:gap-5 mb-3 sm:mb-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 relative flex-shrink-0 flex items-center justify-center" style="perspective: 600px;">
                    <div class="relative w-11 h-11 sm:w-12 sm:h-12" style="transform-style: preserve-3d; transform: rotateX(-22deg) rotateY(35deg);">
                        <div class="absolute inset-0 bg-sky-400/90 border border-sky-300/80" style="transform: translateZ(22px);"></div>
                        <div class="absolute inset-0 bg-sky-700/90 border border-sky-400/60" style="transform: rotateY(180deg) translateZ(22px);"></div>
                        <div class="absolute inset-0 bg-sky-600/90 border border-sky-300/70" style="transform: rotateY(90deg) translateZ(22px);"></div>
                        <div class="absolute inset-0 bg-sky-800/90 border border-sky-400/60" style="transform: rotateY(-90deg) translateZ(22px);"></div>
                        <div class="absolute inset-0 bg-sky-300/90 border border-sky-200/90" style="transform: rotateX(90deg) translateZ(22px);"></div>
                        <div class="absolute inset-0 bg-sky-900/90 border border-sky-500/60" style="transform: rotateX(-90deg) translateZ(22px);"></div>
                        <div class="absolute -inset-4 pointer-events-none" style="transform: rotateX(68deg) rotateY(-18deg); transform-style: preserve-3d;">
                            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-[0_0_8px_rgba(0,194,255,0.65)]">
                                <defs>
                                    <linearGradient id="reg3dOrbit" x1="8" y1="88" x2="112" y2="28" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#00F0FF"/>
                                        <stop offset="50%" stop-color="#00A8E8"/>
                                        <stop offset="100%" stop-color="#38BDF8"/>
                                    </linearGradient>
                                </defs>
                                <circle cx="60" cy="60" r="50" fill="none" stroke="url(#reg3dOrbit)" stroke-width="5"/>
                                <g transform="translate(99, 38) rotate(-38) scale(1.1)">
                                    <path d="M0,0 L12,-4 L10,0 L14,3 L10,3 L8,6 L6,6 L7,2 L2,2 Z" fill="#00F0FF" stroke="#FFFFFF" stroke-width="0.8"/>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="font-outfit">
                    <div class="mb-2">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-300 hover:text-cyan-300 transition-colors px-3 py-1 rounded-full bg-slate-800/70 border border-slate-700/60">
                            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                            <span>{{ __('Kembali ke Beranda') }}</span>
                        </a>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-none">
                        Cargo<span class="text-[#00C2FF]">Trace</span>
                    </h1>
                </div>
            </div>

            <div class="mt-2 sm:mt-3 space-y-0.5 sm:space-y-1">
                <p class="text-base sm:text-lg lg:text-xl font-bold text-slate-100 tracking-wide">
                    Global Shipment Visibility &
                </p>
                <p class="text-base sm:text-lg lg:text-xl font-bold text-[#00C2FF] tracking-wide">
                    Tracking Platform
                </p>
            </div>

            <div class="mt-6 sm:mt-8 pt-5 sm:pt-6 border-t border-slate-700/50 flex items-center gap-2 text-cyan-400 text-xs sm:text-sm font-semibold">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
                <span>Registrasi Publik Resmi: Portal Akses Customer</span>
            </div>
        </div>

        {{-- RIGHT COLUMN: Glassmorphism Register Card (Mockup 02) --}}
        <div class="w-full sm:w-[400px] lg:w-[420px] flex-shrink-0">
            <div class="glass-card rounded-2xl sm:rounded-3xl p-7 sm:p-8 shadow-2xl relative">

                {{-- Language Selector Pill --}}
                <div class="flex justify-end mb-2">
                    <a href="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-slate-600/60 bg-slate-800/80 text-xs text-white cursor-pointer hover:border-cyan-400 hover:text-cyan-300 transition-colors">
                        <span class="text-xs">{{ app()->getLocale() === 'en' ? '🇺🇸' : '🇮🇩' }}</span>
                        <span class="font-semibold text-slate-200 text-xs">{{ strtoupper(app()->getLocale()) }}</span>
                        <i data-lucide="refresh-cw" class="w-3 h-3 text-slate-400"></i>
                    </a>
                </div>

                {{-- Card Header --}}
                <div class="mb-5">
                    <h2 class="text-2xl sm:text-[26px] font-bold text-white tracking-tight leading-tight">
                        Buat Akun Customer
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300/85 mt-1.5 leading-relaxed">
                        Buat akun untuk memantau pengiriman Anda.
                    </p>
                </div>

                {{-- Error Alerts --}}
                @if($errors->any())
                    <div class="mb-4 p-3 rounded-xl text-xs font-medium flex items-center gap-2 bg-rose-950/60 border border-rose-500/40 text-rose-300">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Register Form --}}
                <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="name" class="block text-xs font-medium text-slate-300 mb-1">Nama Lengkap <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                                   placeholder="Masukkan nama lengkap"
                                   class="input-dark w-full pl-10 pr-4 py-2.5 rounded-xl text-xs sm:text-sm">
                        </div>
                    </div>

                    {{-- Alamat Email --}}
                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-300 mb-1">Alamat Email <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                   placeholder="nama@perusahaan.com"
                                   class="input-dark w-full pl-10 pr-4 py-2.5 rounded-xl text-xs sm:text-sm">
                        </div>
                    </div>

                    {{-- Perusahaan (Opsional) --}}
                    <div>
                        <label for="company_name" class="block text-xs font-medium text-slate-300 mb-1">Perusahaan / Organisasi (Opsional)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                                <i data-lucide="building" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                                   placeholder="PT IndoNusa Logistics"
                                   class="input-dark w-full pl-10 pr-4 py-2.5 rounded-xl text-xs sm:text-sm">
                        </div>
                    </div>

                    {{-- Kata Sandi & Ulangi Sandi --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="password" class="block text-xs font-medium text-slate-300 mb-1">Kata Sandi <span class="text-rose-400">*</span></label>
                            <input type="password" id="password" name="password" required
                                   placeholder="••••••••"
                                   class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-medium text-slate-300 mb-1">Ulangi Sandi <span class="text-rose-400">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                   placeholder="••••••••"
                                   class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm">
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                            class="btn-cyan-glow w-full mt-3 py-3 px-5 rounded-2xl text-xs sm:text-sm font-semibold text-white flex items-center justify-center gap-2">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Daftar</span>
                    </button>
                </form>

                {{-- Login Link --}}
                <div class="mt-6 text-center">
                    <p class="text-xs text-slate-300">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-[#00C2FF] hover:text-cyan-300 transition-colors ml-1">
                            Masuk sekarang
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
