<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Daftar Akun Customer') }} | Global Logistics Tracking Platform</title>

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
            background-color: #FFFFFF;
            border-color: #0F382B;
            box-shadow: 0 0 0 3px rgba(15, 56, 43, 0.12);
            outline: none;
        }
    </style>
</head>
<body class="h-full min-h-screen flex flex-col justify-between bg-global-logistics relative overflow-x-hidden">

    {{-- Subtle Top & Left Atmospheric Gradient for Crisp Readability --}}
    <div class="fixed inset-0 pointer-events-none z-0"
         style="background: linear-gradient(95deg, rgba(244, 239, 230, 0.88) 0%, rgba(244, 239, 230, 0.56) 38%, rgba(244, 239, 230, 0.14) 70%, rgba(15, 56, 43, 0.08) 100%);"></div>

    {{-- TOP HEADER BAR (Matches Login Page 90%) --}}
    <header class="relative z-20 w-full max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pt-5 sm:pt-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 sm:w-11 sm:h-11 relative flex-shrink-0 flex items-center justify-center" style="perspective: 400px;">
                <div class="relative w-7 h-7" style="transform-style: preserve-3d; transform: rotateX(-22deg) rotateY(35deg);">
                    <div class="absolute inset-0 bg-[#0F382B] border border-[#1E5945]" style="transform: translateZ(14px);"></div>
                    <div class="absolute inset-0 bg-[#09241B] border border-[#1E5945]" style="transform: rotateY(180deg) translateZ(14px);"></div>
                    <div class="absolute inset-0 bg-[#144736] border border-[#1E5945]" style="transform: rotateY(90deg) translateZ(14px);"></div>
                    <div class="absolute inset-0 bg-[#0B2B20] border border-[#1E5945]" style="transform: rotateY(-90deg) translateZ(14px);"></div>
                    <div class="absolute inset-0 bg-[#1B5C47] border border-[#2C7A60]" style="transform: rotateX(90deg) translateZ(14px);"></div>
                    <div class="absolute inset-0 bg-[#071D15] border border-[#1E5945]" style="transform: rotateX(-90deg) translateZ(14px);"></div>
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
                <i data-lucide="globe" class="w-3.5 h-3.5 text-[#0F382B]/70"></i>
                <span>{{ strtoupper(app()->getLocale()) }}</span>
            </a>
        </div>
    </header>

    {{-- MAIN CONTENT: Split Left Brand Copy + Right Ivory Register Card --}}
    <main class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-6 sm:py-8 flex-1 flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12">

        {{-- LEFT COLUMN --}}
        <div class="w-full lg:flex-1 max-w-xl flex flex-col justify-center items-start text-left">
            <h1 class="font-display text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold tracking-tight text-[#0F382B] leading-[1.12]">
                {{ __('Lacak, Kirim, Antar,') }}<br>
                <span class="text-[#9E3F22]">{{ __('Ke Seluruh Dunia.') }}</span>
            </h1>

            <div class="w-12 h-1 bg-[#9E3F22] rounded-full my-4"></div>

            <p class="text-sm sm:text-base text-[#26201B]/85 leading-relaxed max-w-md font-medium">
                {{ __('Platform terpadu untuk memantau dan mengelola pengiriman kargo Anda melalui jalur udara, laut, dan darat.') }}
            </p>

            <div class="mt-5 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#FCF9F4]/85 border border-[#E2DACD] text-xs font-semibold text-[#0F382B]">
                <i data-lucide="shield-check" class="w-4 h-4 text-[#9E3F22]"></i>
                <span>{{ __('Registrasi Publik Resmi: Portal Akses Customer') }}</span>
            </div>
        </div>

        {{-- RIGHT COLUMN: Ivory Register Card (Matches Login Card Width, Slightly Taller for Extra Fields) --}}
        <div class="w-full sm:w-[400px] lg:w-[420px] flex-shrink-0">
            <div class="login-ivory-card rounded-2xl p-6 sm:p-7 relative">

                <div class="mb-4">
                    <h2 class="font-display text-2xl font-extrabold text-[#0F382B] tracking-tight leading-tight">
                        {{ __('Buat Akun Customer') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#5C544B] mt-1">
                        {{ __('Buat akun untuk memantau pengiriman Anda.') }}
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-[#9E3F22]/10 border border-[#9E3F22]/30 p-3 text-xs text-[#9E3F22] font-medium">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-[#0F382B] mb-1">
                            {{ __('Nama Lengkap') }} <span class="text-[#9E3F22]">*</span>
                        </label>
                        <div class="relative">
                            <i data-lucide="user" class="w-4 h-4 text-[#7A736A] absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                                placeholder="{{ __('Masukkan nama lengkap') }}"
                                class="input-warm w-full pl-10 pr-3.5 py-2.5 rounded-xl text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#0F382B] mb-1">
                            {{ __('Alamat Email') }} <span class="text-[#9E3F22]">*</span>
                        </label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-[#7A736A] absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                placeholder="nama@perusahaan.com"
                                class="input-warm w-full pl-10 pr-3.5 py-2.5 rounded-xl text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="company_name" class="block text-xs font-semibold text-[#0F382B] mb-1">
                            {{ __('Perusahaan / Organisasi (Opsional)') }}
                        </label>
                        <div class="relative">
                            <i data-lucide="building-2" class="w-4 h-4 text-[#7A736A] absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}"
                                placeholder="PT IndoNusa Logistics"
                                class="input-warm w-full pl-10 pr-3.5 py-2.5 rounded-xl text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-[#0F382B] mb-1">
                                {{ __('Kata Sandi') }} <span class="text-[#9E3F22]">*</span>
                            </label>
                            <input id="password" type="password" name="password" required
                                placeholder="••••••••"
                                class="input-warm w-full px-3.5 py-2.5 rounded-xl text-sm">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-[#0F382B] mb-1">
                                {{ __('Ulangi Sandi') }} <span class="text-[#9E3F22]">*</span>
                            </label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                placeholder="••••••••"
                                class="input-warm w-full px-3.5 py-2.5 rounded-xl text-sm">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-[#0F382B] hover:bg-[#144736] text-[#FCF9F4] font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>{{ __('Daftar') }}</span>
                    </button>
                </form>

                <p class="text-center text-xs text-[#5C544B] mt-4">
                    {{ __('Sudah punya akun?') }}
                    <a href="{{ route('login') }}" class="font-bold text-[#9E3F22] hover:underline">
                        {{ __('Masuk sekarang') }}
                    </a>
                </p>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
