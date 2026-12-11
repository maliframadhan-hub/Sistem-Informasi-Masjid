<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/masjid-ar-raudhah.png') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <title>Login Pengurus - Masjid Ar-Raudhah</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Tailwind CSS -->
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

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }


        /* =====================================================
           PANEL HIJAU
        ====================================================== */

        .hero-brand {
            background-color: #0b3d2e;
        }


        /* =====================================================
           POLA GEOMETRIS ISLAM
        ====================================================== */

        .islamic-pattern {
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Cg fill='none' stroke='%23c9a24b' stroke-opacity='.22'%3E%3Crect x='14' y='14' width='32' height='32'/%3E%3Crect x='14' y='14' width='32' height='32' transform='rotate(45 30 30)'/%3E%3Ccircle cx='30' cy='30' r='7'/%3E%3C/g%3E%3C/svg%3E");
        }


        /* =====================================================
           MIHRAB
        ====================================================== */

        .mihrab {
            border-radius: 999px 999px 18px 18px;
        }


        /* =====================================================
           INPUT
        ====================================================== */

        .input-field {
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background-color .2s ease;
        }

        .input-field:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, .10);
            background-color: #ffffff;
        }


        /* =====================================================
           BUTTON
        ====================================================== */

        .login-button {
            transition:
                background-color .2s ease,
                transform .2s ease,
                box-shadow .2s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(11, 61, 46, .18);
        }

        .login-button:active {
            transform: translateY(0);
        }


        /* =====================================================
           LINK
        ====================================================== */

        a {
            transition: color .2s ease;
        }


        /* =====================================================
           FOCUS ACCESSIBILITY
        ====================================================== */

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 2px solid #c9a24b;
            outline-offset: 3px;
        }


        /* =====================================================
           REDUCED MOTION
        ====================================================== */

        @media (prefers-reduced-motion: reduce) {

            * {
                transition: none !important;
                scroll-behavior: auto !important;
            }

        }

    </style>
</head>


<body class="min-h-dvh bg-white font-sans text-slate-800">


<div class="min-h-dvh flex flex-col lg:flex-row">


    <!-- =====================================================
         PANEL KIRI
         HIJAU SEPERTI LANDING PAGE
    ====================================================== -->

    <section
        class="hidden lg:flex lg:w-[55%] xl:w-[52%] hero-brand islamic-pattern relative text-white"
    >

        <div
            class="relative z-10 w-full min-h-dvh flex flex-col justify-between p-10 xl:p-16"
        >


            <!-- =================================================
                 BRAND
            ================================================== -->

            <div class="flex items-center gap-4">
                <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-12 w-12 shrink-0 rounded-lg object-contain">

                <div>

                    <h1
                        class="font-display text-2xl font-bold leading-none"
                    >
                        Masjid Ar-Raudhah
                    </h1>

                    <p class="text-sm text-gold-300 mt-1">
                        Sistem Informasi Masjid
                    </p>

                </div>

            </div>



            <!-- =================================================
                 INFORMASI PENGURUS
            ================================================== -->

            <div class="max-w-xl">


                <!-- ARABIC -->

                <p
                    class="font-display text-3xl text-gold-400 mb-4"
                    dir="rtl"
                    lang="ar"
                >
                    بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                </p>



                <!-- TITLE -->

                <p
                    class="text-sm font-semibold text-gold-300 uppercase tracking-[0.18em] mb-3"
                >
                    Portal Pengurus
                </p>


                <h2
                    class="font-display text-4xl xl:text-5xl font-bold leading-tight"
                >

                    Kelola administrasi

                    <span class="text-gold-400">
                        masjid
                    </span>

                    dengan lebih mudah.

                </h2>



                <!-- DESCRIPTION -->

                <p
                    class="mt-5 text-masjid-100 text-base xl:text-lg leading-relaxed max-w-lg"
                >

                    Akses dashboard pengurus untuk mengelola data infaq,
                    memverifikasi transaksi, memantau aktivitas,
                    dan mengelola administrasi masjid.

                </p>



                <!-- =================================================
                     FEATURES
                ================================================== -->

                <div class="mt-8 space-y-3">


                    <div class="flex items-center gap-3">

                        <span
                            class="w-2 h-2 rotate-45 bg-gold-500 shrink-0"
                        ></span>

                        <p class="text-sm text-masjid-100">
                            Pengelolaan data infaq terpusat
                        </p>

                    </div>


                    <div class="flex items-center gap-3">

                        <span
                            class="w-2 h-2 rotate-45 bg-gold-500 shrink-0"
                        ></span>

                        <p class="text-sm text-masjid-100">
                            Verifikasi transaksi lebih terorganisir
                        </p>

                    </div>


                    <div class="flex items-center gap-3">

                        <span
                            class="w-2 h-2 rotate-45 bg-gold-500 shrink-0"
                        ></span>

                        <p class="text-sm text-masjid-100">
                            Administrasi masjid lebih mudah dipantau
                        </p>

                    </div>


                    <div class="flex items-center gap-3">

                        <span
                            class="w-2 h-2 rotate-45 bg-gold-500 shrink-0"
                        ></span>

                        <p class="text-sm text-masjid-100">
                            Data jamaah dan kegiatan terkelola
                        </p>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 FOOTER PANEL KIRI
            ================================================== -->

            <div>

                <div
                    class="h-px bg-gold-500/30 mb-5"
                ></div>

                <p class="text-xs text-gold-300">
                    Sistem Informasi Masjid
                </p>

            </div>

        </div>

    </section>



    <!-- =====================================================
         PANEL KANAN
         PUTIH
    ====================================================== -->

    <main
        class="flex-1 min-h-dvh bg-white flex items-center justify-center px-5 py-8 sm:px-8 sm:py-10 lg:px-12"
    >

        <div class="w-full max-w-md">


            <!-- =================================================
                 MOBILE BRAND
            ================================================== -->

            <div
                class="lg:hidden mb-9 flex items-center gap-3"
            >
                <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-11 w-11 shrink-0 rounded-lg object-contain">

                <div>

                    <h1
                        class="font-display font-bold text-masjid-900 text-xl leading-none"
                    >
                        Masjid Ar-Raudhah
                    </h1>

                    <p class="text-xs text-slate-500 mt-1">
                        Sistem Informasi Masjid
                    </p>

                </div>

            </div>



            <!-- =================================================
                 HEADER LOGIN
            ================================================== -->

            <div class="mb-8">


                <p
                    class="font-display text-2xl text-gold-600 mb-1"
                    dir="rtl"
                    lang="ar"
                >
                    أَهْلًا وَسَهْلًا
                </p>


                <p
                    class="text-sm font-semibold text-masjid-700 uppercase tracking-wider mb-2"
                >
                    Portal Pengurus
                </p>


                <h2
                    class="font-display text-3xl sm:text-4xl font-bold text-masjid-900 leading-tight"
                >
                    Login Pengurus Masjid
                </h2>


                <p
                    class="text-slate-500 mt-3 text-sm leading-relaxed"
                >
                    Gunakan akun pengurus untuk mengakses
                    dashboard administrasi masjid.
                </p>

            </div>



            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            @if ($errors->any())

                <div
                    class="mb-6 p-4 rounded-xl border border-red-200 bg-red-50"
                >

                    <div class="flex items-start gap-3">

                        <div
                            class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0"
                        >

                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 8v4m0 4h.01"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                    stroke-width="1.8"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-sm font-semibold text-red-800">
                                Login gagal
                            </p>

                            <p class="text-sm text-red-600 mt-0.5">
                                {{ $errors->first() }}
                            </p>

                        </div>

                    </div>

                </div>

            @endif



            <!-- =================================================
                 ADMIN LOGIN FORM
                 BACKEND TETAP SAMA
            ================================================== -->

            <form
                method="POST"
                action="{{ route('admin.login.store') }}"
                class="space-y-5"
            >

                @csrf


                <!-- =================================================
                     EMAIL
                ================================================== -->

                <div>

                    <label
                        for="email"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Email Pengurus
                    </label>


                    <div class="relative">

                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                        >

                            <svg
                                class="w-5 h-5 text-slate-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >

                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="14"
                                    rx="2"
                                    stroke-width="1.8"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M3 7l9 6 9-6"
                                />

                            </svg>

                        </div>


                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            class="input-field w-full pl-12 pr-4 py-3.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 outline-none text-sm"
                            required
                            autofocus
                        >

                    </div>

                </div>



                <!-- =================================================
                     PASSWORD
                ================================================== -->

                <div>

                    <label
                        for="password"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Password
                    </label>


                    <div class="relative">

                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                        >

                            <svg
                                class="w-5 h-5 text-slate-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >

                                <rect
                                    x="5"
                                    y="10"
                                    width="14"
                                    height="10"
                                    rx="2"
                                    stroke-width="1.8"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M8 10V7a4 4 0 018 0v3"
                                />

                            </svg>

                        </div>


                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            class="input-field w-full pl-12 pr-4 py-3.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 outline-none text-sm"
                            required
                        >

                    </div>

                </div>



                <!-- =================================================
                     LOGIN BUTTON
                ================================================== -->

                <button
                    type="submit"
                    class="login-button w-full flex items-center justify-center gap-2 py-3.5 px-5 bg-masjid-700 hover:bg-masjid-800 text-white rounded-xl font-semibold text-sm shadow-sm"
                >

                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M15 12H3m8-5l-5 5 5 5M21 19V5a2 2 0 00-2-2h-5"
                        />

                    </svg>

                    Masuk sebagai Pengurus

                </button>

            </form>



            <!-- =================================================
                 SECURITY
            ================================================== -->

            <div
                class="mt-8 flex items-center justify-center gap-2 text-xs text-slate-400"
            >

                <svg
                    class="w-4 h-4 text-masjid-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M9 12l2 2 4-4"
                    />

                </svg>

                <span>
                    Akses pengurus terlindungi
                </span>

            </div>



            <!-- =================================================
                 KEMBALI KE LOGIN JAMAAH
            ================================================== -->

            <div class="mt-7 text-center">

                <p class="text-xs text-slate-400 mb-2">
                    Bukan pengurus masjid?
                </p>


                <a
                    href="{{ route('login') }}"
                    class="text-sm font-semibold text-masjid-700 hover:text-masjid-900 underline underline-offset-4"
                >
                    Login sebagai Jamaah
                </a>

            </div>



            <!-- =================================================
                 FOOTER
            ================================================== -->

            <div class="mt-8">

                <div class="flex items-center gap-3">

                    <div class="h-px flex-1 bg-masjid-100"></div>

                    <span
                        class="text-[10px] text-slate-400 uppercase tracking-widest"
                    >
                        Masjid Ar-Raudhah
                    </span>

                    <div class="h-px flex-1 bg-masjid-100"></div>

                </div>


                <p
                    class="mt-4 text-center text-[11px] text-slate-400"
                >
                    Sistem Informasi Masjid · {{ date('Y') }}
                </p>

            </div>

        </div>

    </main>

</div>


@include('layouts.password-visibility')
</body>
</html>