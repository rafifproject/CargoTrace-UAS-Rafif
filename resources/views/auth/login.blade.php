<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke CargoTrace | Global Shipment Visibility & Tracking Platform</title>
    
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
        
        /* Modern deep space background with fallback */
        .bg-space-network {
            background-color: #020817;
            background-image: url('{{ asset('images/earth-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Glassmorphism Card exactly matching the UAS mockup */
        .glass-card {
            background: rgba(11, 23, 50, 0.65);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(0, 180, 255, 0.22);
            box-shadow: 0 0 45px -5px rgba(0, 168, 232, 0.18), 0 25px 60px -15px rgba(0, 0, 0, 0.7);
        }

        /* Form Inputs */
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

        /* Primary Action Button (Bright Cyan-Blue Pill) */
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

    {{-- Gradient Atmospheric Overlays --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background: radial-gradient(circle at 75% 50%, rgba(2, 8, 23, 0.3) 0%, rgba(2, 8, 23, 0.8) 100%);">
    </div>

    {{-- Main Container --}}
    <div class="relative z-10 w-full max-w-7xl mx-auto px-6 sm:px-10 lg:px-12 py-10 flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12">

        {{-- LEFT COLUMN: Glowing 3D Logo & Brand Presentation --}}
        <div class="w-full lg:flex-1 max-w-lg xl:max-w-xl flex flex-col justify-center items-start text-left">
            
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-blue-300 hover:text-[#00C2FF] transition mb-3 px-3 py-1 rounded-full bg-white/5 border border-white/10 hover:border-[#00C2FF]/40">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>{{ __('Kembali ke Beranda') }}</span>
            </a>

            <div class="flex items-center gap-4 sm:gap-5 mb-3 sm:mb-4">
                {{-- Interactive 3D Draggable CargoTrace Cube & Orbit Logo --}}
                <div id="login-3d-logo-stage"
                     class="relative w-24 h-24 sm:w-28 sm:h-28 flex-shrink-0 flex items-center justify-center cursor-grab active:cursor-grabbing select-none"
                     style="perspective: 650px; touch-action: none;"
                     title="Geser / putar logo 3D CargoTrace">
                    <div class="absolute inset-2 rounded-full bg-cyan-500/20 blur-xl pointer-events-none"></div>
                    <div id="login-3d-cube"
                         class="relative w-12 h-12 sm:w-12 sm:h-12"
                         style="transform-style: preserve-3d; transform: rotateX(-24deg) rotateY(36deg);">
                        {{-- Front --}}
                        <div class="absolute inset-0 rounded-[4px] border-2 border-cyan-300/85 shadow-[0_0_20px_rgba(0,194,255,0.35)]"
                             style="transform: translateZ(24px); background: linear-gradient(135deg, #0284C7, #0369A1);"></div>
                        {{-- Back --}}
                        <div class="absolute inset-0 rounded-[4px] border-2 border-cyan-400/70"
                             style="transform: rotateY(180deg) translateZ(24px); background: linear-gradient(135deg, #0369A1, #075985);"></div>
                        {{-- Right --}}
                        <div class="absolute inset-0 rounded-[4px] border-2 border-sky-300/80"
                             style="transform: rotateY(90deg) translateZ(24px); background: linear-gradient(135deg, #0EA5E9, #0284C7);"></div>
                        {{-- Left --}}
                        <div class="absolute inset-0 rounded-[4px] border-2 border-sky-500/80"
                             style="transform: rotateY(-90deg) translateZ(24px); background: linear-gradient(135deg, #0369A1, #0C4A6E);"></div>
                        {{-- Top --}}
                        <div class="absolute inset-0 rounded-[4px] border-2 border-cyan-200/90"
                             style="transform: rotateX(90deg) translateZ(24px); background: linear-gradient(135deg, #38BDF8, #0284C7);"></div>
                        {{-- Bottom --}}
                        <div class="absolute inset-0 rounded-[4px] border-2 border-cyan-600/80"
                             style="transform: rotateX(-90deg) translateZ(24px); background: linear-gradient(135deg, #075985, #0A1938);"></div>
                        {{-- 3D Half-Swoosh Orbital Ring (Clears all cube corners cleanly) --}}
                        <div class="absolute -inset-8 pointer-events-none"
                             style="transform: rotateX(68deg) rotateY(-18deg); transform-style: preserve-3d;">
                            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 class="w-full h-full drop-shadow-[0_0_12px_rgba(0,240,255,0.85)]">
                                <defs>
                                    <linearGradient id="login3dOrbit" x1="8" y1="88" x2="112" y2="28" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#00F0FF"/>
                                        <stop offset="50%" stop-color="#00A8E8"/>
                                        <stop offset="100%" stop-color="#38BDF8"/>
                                    </linearGradient>
                                </defs>
                                <circle cx="60" cy="60" r="52"
                                        fill="none" stroke="url(#login3dOrbit)" stroke-width="4.5"/>
                                <g transform="translate(99, 38) rotate(-38) scale(1.15)">
                                    <path d="M0,0 L12,-4 L10,0 L14,3 L10,3 L8,6 L6,6 L7,2 L2,2 Z" fill="#00F0FF" stroke="#FFFFFF" stroke-width="0.8"/>
                                </g>
                                <g transform="translate(108, 24) rotate(-38) scale(0.9)">
                                    <path d="M0,0 L12,-4 L10,0 L14,3 L10,3 L8,6 L6,6 L7,2 L2,2 Z" fill="#38BDF8" stroke="#FFFFFF" stroke-width="0.8"/>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- CargoTrace Wordmark --}}
                <div class="font-outfit">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-none">
                        Cargo<span class="text-[#00C2FF]">Trace</span>
                    </h1>
                </div>
            </div>

            {{-- Subtitles & Business Theme --}}
            <div class="mt-3 sm:mt-4 space-y-2">
                <!-- Business Case Badge removed per user request -->

                <div>
                    <h2 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug">
                        {{ __('Rantai Pasok Ekspor Kopi Spesialti Global') }}
                    </h2>
                    <p class="text-sm sm:text-base font-bold text-[#00C2FF] tracking-wide mt-1 flex items-center gap-2">
                        <span>{{ __('Santos Exporters S.A. — Pelabuhan Santos ke Pasar Dunia') }}</span>
                    </p>
                </div>

                <p class="text-xs sm:text-sm text-slate-300/80 leading-relaxed max-w-lg pt-1">
                    {{ __('Platform Visibilitas Pelacakan Kargo Maritim & Manajemen Logistik Rantai Pasok') }}
                </p>
            </div>

            {{-- Demo Accounts Quick-Fill Badge (For UAS Evaluation) --}}
            <div class="mt-6 sm:mt-8 pt-5 sm:pt-6 border-t border-slate-700/50 w-full max-w-md">
                <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2.5">
                    {{ __('Akun Demo — Klik untuk Isi Cepat:') }}
                </p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="fillLogin('admin@cargotrace.id','password')"
                        class="px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-cyan-500/30 bg-cyan-950/40 text-cyan-300 font-medium hover:bg-cyan-900/60 transition-all flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="shield" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-cyan-400"></i>
                        <span>Administrator</span>
                    </button>
                    <button type="button" onclick="fillLogin('operator@cargotrace.id','password')"
                        class="px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-emerald-500/30 bg-emerald-950/40 text-emerald-300 font-medium hover:bg-emerald-900/60 transition-all flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="settings" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-400"></i>
                        <span>Operator</span>
                    </button>
                    <button type="button" onclick="fillLogin('customer@globalmart.com','password')"
                        class="px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-indigo-500/30 bg-indigo-950/40 text-indigo-300 font-medium hover:bg-indigo-900/60 transition-all flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="user" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-indigo-400"></i>
                        <span>Customer</span>
                    </button>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN: Glassmorphism Login Card --}}
        <div class="w-full sm:w-[400px] lg:w-[420px] flex-shrink-0">
            <div class="glass-card rounded-2xl sm:rounded-3xl p-7 sm:p-8 shadow-2xl relative">

                {{-- Language Selector Pill (Top Right) --}}
                <div class="flex justify-end mb-2">
                    <a href="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-slate-600/60 bg-slate-800/80 text-xs text-white cursor-pointer hover:border-cyan-400 hover:text-cyan-300 transition-colors">
                        <span class="text-xs">{{ app()->getLocale() === 'en' ? '🇬🇧' : '🇮🇩' }}</span>
                        <span class="font-semibold text-xs">{{ app()->getLocale() === 'en' ? 'EN' : 'ID' }}</span>
                        <i data-lucide="refresh-cw" class="w-3 h-3 text-cyan-400"></i>
                    </a>
                </div>

                {{-- Card Header --}}
                <div class="mb-5">
                    <div class="inline-flex items-center gap-1.5 text-amber-300 text-[11px] font-semibold mb-2">
                        <span>☕</span>
                        <span>Santos Exporters Hub</span>
                    </div>
                    <h2 class="text-2xl sm:text-[26px] font-bold text-white tracking-tight leading-tight">
                        {{ __('Masuk ke CargoTrace') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300/85 mt-1 leading-relaxed">
                        {{ __('Kelola, pantau, dan lacak ekspor kargo kopi global dalam satu platform terpadu.') }}
                    </p>
                </div>

                {{-- Flash Message / Error Alerts --}}
                @if(session('status'))
                    <div class="mb-4 p-3 rounded-xl text-xs font-medium flex items-center gap-2 bg-emerald-950/60 border border-emerald-500/40 text-emerald-300">
                        <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-3 rounded-xl text-xs font-medium flex items-center gap-2 bg-rose-950/60 border border-rose-500/40 text-rose-300">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Form Login --}}
                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Email Input --}}
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="{{ __('Alamat Email') }}"
                               class="input-dark w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm">
                    </div>

                    {{-- Password Input with Show/Hide Toggle --}}
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                               placeholder="{{ __('Kata Sandi') }}"
                               class="input-dark w-full pl-10 pr-10 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-200">
                            <i data-lucide="eye" class="w-4 h-4" id="eye-icon"></i>
                        </button>
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" id="remember" name="remember" class="w-3.5 h-3.5 rounded border-slate-600 bg-slate-800 text-cyan-500 focus:ring-cyan-500">
                            <span class="text-slate-300">{{ __('Ingat Saya') }}</span>
                        </label>
                        <a href="javascript:alert('Gunakan password demo: password');" class="text-slate-300 hover:text-cyan-300 transition-colors">
                            {{ __('Lupa kata sandi?') }}
                        </a>
                    </div>

                    {{-- Submit Button (Rounded Pill Gradient) --}}
                    <button type="submit"
                            class="btn-cyan-glow w-full mt-2 py-2.5 sm:py-3 px-5 rounded-xl text-xs sm:text-sm font-semibold text-white flex items-center justify-center gap-2">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>{{ __('Masuk') }}</span>
                    </button>
                </form>

                {{-- Register Link --}}
                <div class="mt-6 text-center">
                    <p class="text-xs text-slate-300">
                        {{ __('Belum memiliki akun?') }}
                        <a href="{{ route('register') }}" class="font-semibold text-[#00C2FF] hover:text-cyan-300 transition-colors ml-1">
                            {{ __('Daftar Sekarang') }}
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();

        function fillLogin(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }

        function togglePassword() {
            const pw = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                pw.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        // Interactive 3D Draggable CargoTrace Cube Logo
        (function () {
            const stage = document.getElementById('login-3d-logo-stage');
            const cube  = document.getElementById('login-3d-cube');
            if (!stage || !cube) return;

            let rotX = -24, rotY = 36;
            let velX = 0, velY = 0.35;
            let dragging = false, lastX = 0, lastY = 0;

            function render() {
                if (!dragging) {
                    rotY += velY;
                    rotX += velX;
                    velX *= 0.94;
                    velY = velY * 0.96 + 0.35 * 0.04;
                }
                cube.style.transform = `rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg)`;
                requestAnimationFrame(render);
            }
            requestAnimationFrame(render);

            stage.addEventListener('pointerdown', (e) => {
                dragging = true;
                lastX = e.clientX;
                lastY = e.clientY;
                stage.setPointerCapture(e.pointerId);
            });
            stage.addEventListener('pointermove', (e) => {
                if (!dragging) return;
                const dx = e.clientX - lastX;
                const dy = e.clientY - lastY;
                rotY += dx * 0.75;
                rotX -= dy * 0.75;
                velY = dx * 0.2;
                velX = -dy * 0.2;
                lastX = e.clientX;
                lastY = e.clientY;
            });
            const stopDrag = () => { dragging = false; };
            stage.addEventListener('pointerup', stopDrag);
            stage.addEventListener('pointercancel', stopDrag);
        })();
    </script>
</body>
</html>
