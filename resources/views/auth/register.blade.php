<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/masjid-ar-raudhah.png') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Daftar Jamaah - Masjid Ar-Raudhah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Amiri', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        masjid: {
                            50: '#ecf6f0',
                            100: '#d3ebdc',
                            600: '#198754',
                            700: '#146c43',
                            800: '#0f5132',
                            900: '#0b3d2e',
                        },
                        gold: {
                            300: '#e6d29a',
                            400: '#d9b866',
                            500: '#c9a24b',
                            600: '#a8842f',
                        },
                        ivory: '#f8f5ec',
                    }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { overflow-x: hidden; }
        .hero-brand { background-color: #0b3d2e; }
        .islamic-pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Cg fill='none' stroke='%23c9a24b' stroke-opacity='.22'%3E%3Crect x='14' y='14' width='32' height='32'/%3E%3Crect x='14' y='14' width='32' height='32' transform='rotate(45 30 30)'/%3E%3Ccircle cx='30' cy='30' r='7'/%3E%3C/g%3E%3C/svg%3E");
        }
        .input-field { transition: border-color .2s ease, box-shadow .2s ease; }
        .input-field:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, .10);
        }
        .register-button { transition: background-color .2s ease, transform .2s ease, box-shadow .2s ease; }
        .register-button:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(11, 61, 46, .15); }
        .register-button:active { transform: translateY(0); }
        a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 2px solid #c9a24b;
            outline-offset: 3px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="min-h-dvh bg-ivory font-sans text-slate-800">
<div class="min-h-dvh flex flex-col lg:flex-row">
    <section class="hidden lg:flex lg:w-[55%] xl:w-[52%] hero-brand islamic-pattern relative text-white">
        <div class="relative z-10 flex w-full flex-col justify-between p-10 xl:p-16">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-12 w-12 shrink-0 rounded-lg object-contain">
                <div>
                    <h1 class="font-display text-2xl font-bold leading-none">Masjid Ar-Raudhah</h1>
                    <p class="mt-1 text-sm text-gold-300">Sistem Informasi Masjid</p>
                </div>
            </div>

            <div class="max-w-xl">
                <p class="mb-4 font-display text-3xl text-gold-400" dir="rtl" lang="ar">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                <h2 class="font-display text-4xl font-bold leading-tight xl:text-5xl">
                    Bergabung bersama jamaah
                    <span class="text-gold-400">Masjid Ar-Raudhah</span>
                </h2>
                <p class="mt-5 max-w-lg text-base leading-relaxed text-masjid-100 xl:text-lg">
                    Buat akun untuk mengakses layanan jamaah, memperbarui profil, dan memantau riwayat infaq Anda.
                </p>
                <div class="mt-8 space-y-3">
                    <p class="flex items-center gap-3 text-sm text-masjid-100">
                        <span class="h-2 w-2 shrink-0 rotate-45 bg-gold-500"></span>
                        Kelola informasi akun jamaah
                    </p>
                    <p class="flex items-center gap-3 text-sm text-masjid-100">
                        <span class="h-2 w-2 shrink-0 rotate-45 bg-gold-500"></span>
                        Pantau riwayat infaq dengan mudah
                    </p>
                    <p class="flex items-center gap-3 text-sm text-masjid-100">
                        <span class="h-2 w-2 shrink-0 rotate-45 bg-gold-500"></span>
                        Akses layanan masjid dalam satu portal
                    </p>
                </div>
            </div>

            <div>
                <div class="mb-5 h-px bg-gold-500/30"></div>
                <p class="text-xs text-gold-300">Sistem Informasi Masjid</p>
            </div>
        </div>
    </section>

    <main class="flex min-h-dvh flex-1 items-center justify-center bg-white px-5 py-8 sm:px-8 sm:py-10">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-11 w-11 shrink-0 rounded-lg object-contain">
                <div>
                    <p class="font-display text-xl font-bold leading-none text-masjid-900">Masjid Ar-Raudhah</p>
                    <p class="mt-1 text-xs text-slate-500">Sistem Informasi Masjid</p>
                </div>
            </div>

            <header class="mb-7">
                <p class="mb-1 font-display text-2xl text-gold-600" dir="rtl" lang="ar">أَهْلًا وَسَهْلًا</p>
                <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-masjid-700">Portal Jamaah</p>
                <h2 class="font-display text-3xl font-bold leading-tight text-masjid-900 sm:text-4xl">Buat akun jamaah</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-500">
                    Daftarkan diri untuk mengakses informasi dan layanan Masjid Ar-Raudhah.
                </p>
            </header>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4" role="alert">
                    <p class="text-sm font-semibold text-red-800">Pendaftaran belum berhasil</p>
                    <ul class="mt-1 list-inside list-disc text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nama lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        class="input-field w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none"
                        required
                        autofocus
                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                        aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}"
                    >
                    @error('name')
                        <p id="name-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        class="input-field w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none"
                        required
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                        aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}"
                    >
                    @error('email')
                        <p id="email-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Buat password"
                        autocomplete="new-password"
                        class="input-field w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none"
                        required
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}"
                    >
                    @error('password')
                        <p id="password-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Konfirmasi password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        class="input-field w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none"
                        required
                    >
                </div>

                <button type="submit" class="register-button flex w-full items-center justify-center gap-2 rounded-xl bg-masjid-700 px-5 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-masjid-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14"/>
                    </svg>
                    Daftar sebagai Jamaah
                </button>
            </form>

            <div class="mt-7 border-t border-masjid-100 pt-6 text-center">
                <p class="text-sm text-slate-600">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="ml-1 font-semibold text-masjid-700 underline underline-offset-4 hover:text-masjid-900">
                        Masuk sekarang
                    </a>
                </p>
            </div>

            <div class="mt-8 flex items-center justify-center gap-2 text-xs text-slate-400">
                <svg class="h-4 w-4 text-masjid-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4"/>
                </svg>
                <span>Akun jamaah terlindungi</span>
            </div>

            <p class="mt-8 text-center text-[11px] text-slate-400">
                Sistem Informasi Masjid · {{ date('Y') }}
            </p>
        </div>
    </main>
</div>
@include('layouts.password-visibility')
</body>
</html>
