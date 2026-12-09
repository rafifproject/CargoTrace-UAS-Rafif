<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Masuk ke CargoTrace') }} | Global Logistics Tracking Platform</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background-color: #F4EFE6;
            color: #0F382B;
        }

        .bg-global-logistics {
            background-color: #F4EFE6;
            background-image: url('{{ asset('images/login-bg-santos.jpg') }}');
            background-size: cover;
            background-position: center bottom;
            background-repeat: no-repeat;
        }

        /* Soft Ivory Login Card with Interactive Shadow */
        .login-ivory-card {
            background-color: #FCF9F4;
            border: 1px solid #E2DACD;
            box-shadow: 0 20px 45px -12px rgba(15, 56, 43, 0.22), 0 4px 12px -2px rgba(38, 32, 27, 0.08);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .login-ivory-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 26px 52px -12px rgba(15, 56, 43, 0.28), 0 8px 16px -4px rgba(158, 63, 34, 0.08);
        }

        /* Warm Form Inputs */
        .input-warm {
            background-color: #F4EFE6;
            border: 1px solid #DDD4C6;
            color: #0F382B;
            transition: all 0.2s ease;
        }
        .input-warm::placeholder {
            color: #7A736A;
        }
        .input-warm:focus {
            outline: none;
            background-color: #FFFFFF;
            border-color: #0F382B;
            box-shadow: 0 0 0 3px rgba(15, 56, 43, 0.12);
        }

        /* Primary Forest Green Button */
        .btn-forest {
            background-color: #0F382B;
            color: #FCF9F4;
            box-shadow: 0 4px 12px rgba(15, 56, 43, 0.22);
            transition: all 0.2s ease;
        }
        .btn-forest:hover {
            background-color: #164D3B;
            box-shadow: 0 8px 20px rgba(15, 56, 43, 0.3);
            transform: translateY(-1px);
        }
        .btn-forest:active {
            transform: translateY(0);
        }

        /* Demo Pill Interactive */
        .demo-pill {
            background-color: rgba(252, 249, 244, 0.9);
            border: 1px solid #D5C9B8;
            color: #0F382B;
            transition: all 0.2s ease;
        }
        .demo-pill:hover {
            background-color: #0F382B;
            border-color: #0F382B;
            color: #FCF9F4;
            box-shadow: 0 6px 14px -4px rgba(15, 56, 43, 0.25);
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="h-full bg-global-logistics relative overflow-x-hidden min-h-screen flex flex-col justify-between">

    {{-- Top Bar: Brand Lockup (Left) & Back / Language (Right) --}}
    <header class="relative z-10 w-full max-w-6xl mx-auto px-5 sm:px-8 lg:px-10 pt-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            {{-- Interactive 3D Draggable CargoTrace Cube Logo --}}
            <div id="login-3d-logo-stage"
                 class="relative w-11 h-11 flex-shrink-0 flex items-center justify-center cursor-grab active:cursor-grabbing select-none"
                 style="perspective: 500px; touch-action: none;"
                 title="Geser / putar logo 3D CargoTrace">
                <div id="login-3d-cube"
                     class="relative w-7 h-7"
                     style="transform-style: preserve-3d; transform: rotateX(-24deg) rotateY(36deg);">
                    <div class="absolute inset-0 rounded-[2px] border border-cyan-300/85" style="transform: translateZ(14px); background: linear-gradient(135deg, #0284C7, #0369A1);"></div>
                    <div class="absolute inset-0 rounded-[2px] border border-cyan-400/70" style="transform: rotateY(180deg) translateZ(14px); background: linear-gradient(135deg, #0369A1, #075985);"></div>
                    <div class="absolute inset-0 rounded-[2px] border border-sky-300/80" style="transform: rotateY(90deg) translateZ(14px); background: linear-gradient(135deg, #0EA5E9, #0284C7);"></div>
                    <div class="absolute inset-0 rounded-[2px] border border-sky-500/80" style="transform: rotateY(-90deg) translateZ(14px); background: linear-gradient(135deg, #0369A1, #0C4A6E);"></div>
                    <div class="absolute inset-0 rounded-[2px] border border-cyan-200/90" style="transform: rotateX(90deg) translateZ(14px); background: linear-gradient(135deg, #38BDF8, #0284C7);"></div>
                    <div class="absolute inset-0 rounded-[2px] border border-cyan-600/80" style="transform: rotateX(-90deg) translateZ(14px); background: linear-gradient(135deg, #075985, #0A1938);"></div>
                    {{-- Orbital Ring --}}
                    <div class="absolute -inset-4 pointer-events-none" style="transform: rotateX(68deg) rotateY(-18deg); transform-style: preserve-3d;">
                        <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-[0_0_8px_rgba(0,194,255,0.65)]">
                            <defs>
                                <linearGradient id="login3dOrbit" x1="8" y1="88" x2="112" y2="28" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#00F0FF"/>
                                    <stop offset="50%" stop-color="#00A8E8"/>
                                    <stop offset="100%" stop-color="#38BDF8"/>
                                </linearGradient>
                            </defs>
                            <circle cx="60" cy="60" r="50" fill="none" stroke="url(#login3dOrbit)" stroke-width="5"/>
                            <g transform="translate(99, 38) rotate(-38) scale(1.1)">
                                <path d="M0,0 L12,-4 L10,0 L14,3 L10,3 L8,6 L6,6 L7,2 L2,2 Z" fill="#00F0FF" stroke="#FFFFFF" stroke-width="0.8"/>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="font-display flex items-center gap-3">
                <span class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#0F382B] leading-none">
                    Cargo<span class="text-[#9E3F22]">Trace</span>
                </span>
                <span class="hidden sm:inline-block h-6 w-px bg-[#0F382B]/25"></span>
                <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-[0.12em] text-[#0F382B]/80 leading-tight">
                    Global Logistics<br>Tracking Platform
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0F382B] hover:text-[#9E3F22] transition-colors px-3 py-1.5 rounded-lg bg-[#FCF9F4]/85 border border-[#E2DACD] shadow-xs">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>{{ __('Beranda') }}</span>
            </a>
            <a href="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}"
               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#E2DACD] bg-[#FCF9F4]/85 text-xs font-semibold text-[#0F382B] hover:border-[#0F382B] transition-colors shadow-xs">
                <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                <span>{{ app()->getLocale() === 'en' ? 'EN' : 'ID' }}</span>
            </a>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="relative z-10 w-full max-w-6xl mx-auto px-5 sm:px-8 lg:px-10 py-6 my-auto flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12">

        {{-- LEFT COLUMN: Hero Copy + Demo Quick-Fill --}}
        <div class="w-full lg:flex-1 max-w-md flex flex-col justify-center items-start text-left">
            <h1 class="font-display text-3xl sm:text-4xl lg:text-[2.6rem] font-extrabold text-[#0F382B] tracking-tight leading-[1.12]">
                {{ app()->getLocale() === 'en' ? 'Track, Ship, Deliver,' : 'Lacak, Kirim, Antar,' }}
                <span class="block text-[#9E3F22]">{{ app()->getLocale() === 'en' ? 'Worldwide.' : 'Ke Seluruh Dunia.' }}</span>
            </h1>

            <div class="w-10 h-[3px] rounded-full bg-[#9E3F22] my-3.5"></div>

            <p class="text-xs sm:text-sm text-[#26201B]/85 leading-relaxed max-w-sm font-medium">
                {{ __('Platform terpadu untuk memantau dan mengelola pengiriman kargo Anda melalui jalur udara, laut, dan darat.') }}
            </p>

            {{-- Demo Account Quick-Fill --}}
            <div class="mt-6 pt-4 border-t border-[#0F382B]/15 w-full max-w-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#0F382B]/70 mb-2">
                    {{ __('Akun Demo — Klik untuk Isi Cepat:') }}
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="fillLogin('customer@globalmart.com','password')"
                        class="demo-pill px-3.5 py-1.5 text-xs rounded-lg font-semibold flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                        <span>Customer</span>
                    </button>
                    <span id="demo-filled-hint" class="hidden text-[11px] font-semibold text-[#0F382B] bg-[#E2E9DD] px-2 py-0.5 rounded items-center gap-1">
                        <i data-lucide="check" class="w-3 h-3"></i> Terisi
                    </span>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Soft Ivory Login Card --}}
        <div class="w-full sm:w-[350px] lg:w-[365px] flex-shrink-0 lg:-mt-14">
            <div class="login-ivory-card rounded-2xl p-5 sm:p-6 relative">

                {{-- Card Header --}}
                <div class="mb-4">
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-[#0F382B] tracking-tight leading-tight">
                        {{ __('Selamat Datang') }}
                    </h2>
                    <p class="text-xs text-[#66625B] mt-1 leading-relaxed">
                        {{ __('Masuk ke akun CargoTrace Anda untuk mengelola pengiriman.') }}
                    </p>
                </div>

                {{-- Flash Message / Error Alerts --}}
                @if(session('status'))
                    <div class="mb-4 px-3 py-2.5 rounded-lg text-xs font-medium flex items-center gap-2 bg-[#E2E9DD] border border-[#C6D4BE] text-[#2F5538]">
                        <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-[#3E6B48]"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 px-3 py-2.5 rounded-lg text-xs font-medium flex items-center gap-2 bg-[#F6E4E1] border border-[#E6C3BD] text-[#8F3529]">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Form Login --}}
                <form action="{{ route('login.post') }}" method="POST" class="space-y-3.5">
                    @csrf

                    {{-- Email Input --}}
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-[#66625B]">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="{{ __('Alamat Email') }}"
                               class="input-warm w-full pl-10 pr-4 py-2.5 rounded-lg text-xs sm:text-sm">
                    </div>

                    {{-- Password Input --}}
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-[#66625B]">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                               placeholder="{{ __('Kata Sandi') }}"
                               class="input-warm w-full pl-10 pr-10 py-2.5 rounded-lg text-xs sm:text-sm">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#66625B] hover:text-[#0F382B] transition-colors cursor-pointer">
                            <i data-lucide="eye" class="w-4 h-4" id="eye-icon"></i>
                        </button>
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" id="remember" name="remember" class="w-3.5 h-3.5 rounded border-[#D5C9B8] text-[#0F382B] focus:ring-[#0F382B]">
                            <span class="text-[#57524A]">{{ __('Ingat Saya') }}</span>
                        </label>
                        <a href="javascript:alert('Gunakan password demo: password');" class="text-[#9E3F22] hover:underline font-medium">
                            {{ __('Lupa kata sandi?') }}
                        </a>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                            class="btn-forest w-full mt-1 py-2.5 px-5 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 cursor-pointer">
                        <span>{{ __('Masuk') }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                {{-- Register Link --}}
                <div class="mt-5 text-center">
                    <p class="text-xs text-[#66625B]">
                        {{ __('Belum memiliki akun?') }}
                        <a href="{{ route('register') }}" class="font-semibold text-[#9E3F22] hover:underline ml-1">
                            {{ __('Daftar Sekarang') }}
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </main>

    {{-- Bottom Spacer --}}
    <div class="h-4"></div>

    <script>
        lucide.createIcons();

        function fillLogin(email, pass) {
            const emailEl = document.getElementById('email');
            const passEl = document.getElementById('password');
            emailEl.value = email;
            passEl.value = pass;
            emailEl.focus();

            const hint = document.getElementById('demo-filled-hint');
            if (hint) {
                hint.classList.remove('hidden');
                hint.classList.add('inline-flex');
                setTimeout(() => {
                    hint.classList.add('hidden');
                    hint.classList.remove('inline-flex');
                }, 2500);
            }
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
