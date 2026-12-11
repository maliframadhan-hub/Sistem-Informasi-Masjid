<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/masjid-ar-raudhah.png') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <title>Masjid Ar Raudhah - Sistem Informasi Masjid</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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
                            200: '#b5dcc5',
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

        /* =========================================================
           POLA ISLAMI
        ========================================================= */

        .islamic-pattern {
            background-color: #0b3d2e;

            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='72' height='72' viewBox='0 0 72 72'%3E%3Cg fill='none' stroke='%23c9a24b' stroke-opacity='.16' stroke-width='1'%3E%3Cpath d='M36 2L47 13L60 12L59 25L70 36L59 47L60 60L47 59L36 70L25 59L12 60L13 47L2 36L13 25L12 12L25 13Z'/%3E%3Crect x='23' y='23' width='26' height='26' transform='rotate(45 36 36)'/%3E%3Ccircle cx='36' cy='36' r='7'/%3E%3C/g%3E%3C/svg%3E");

            background-repeat: repeat;
        }


        /* =========================================================
           PANEL KIRI
        ========================================================= */

        .hero-brand {
            background-color: #0b3d2e;
        }


        /* =========================================================
           MIHRAB
        ========================================================= */

        .mihrab {
            position: relative;

            border-radius:
                999px
                999px
                10px
                10px;
        }


        /* =========================================================
           KARTU KANAN
        ========================================================= */

        .info-card {
            transition:
                transform .2s ease,
                border-color .2s ease,
                box-shadow .2s ease;
        }

        .info-card:hover {
            transform: translateY(-2px);

            border-color: #c9a24b;

            box-shadow:
                0 14px 30px rgba(11, 61, 46, .08);
        }


        /* =========================================================
           ARROW
        ========================================================= */

        .card-arrow {
            transition:
                transform .2s ease,
                background-color .2s ease;
        }

        .info-card:hover .card-arrow {
            transform: translateX(4px);
        }


        /* =========================================================
           FOCUS
        ========================================================= */

        a:focus-visible {
            outline: 2px solid #c9a24b;
            outline-offset: 3px;
        }


        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 767px) {

            .arabic-greeting {
                flex-direction: column !important;
                align-items: flex-start !important;
            }

        }


        /* =========================================================
           REDUCED MOTION
        ========================================================= */

        @media (prefers-reduced-motion: reduce) {

            * {
                transition: none !important;
            }

        }

    </style>
</head>


<body class="welcome-page min-h-screen flex flex-col bg-ivory font-sans text-slate-800">

@php

    /*
    |--------------------------------------------------------------------------
    | Icon Masjid
    |--------------------------------------------------------------------------
    */

    $mosque = 'M12 2.5c-2.6 2-4.2 4.2-4.2 6.7h8.4c0-2.5-1.6-4.7-4.2-6.7ZM4 21v-8.5h16V21M2 21h20M10 21v-4a2 2 0 0 1 4 0v4';


    /*
    |--------------------------------------------------------------------------
    | Icon User
    |--------------------------------------------------------------------------
    */

    $userIcon = '
        M20 21a8 8 0 0 0-16 0
        M12 11
        a4 4 0 1 0 0-8
        a4 4 0 0 0 0 8Z
    ';

    $adminIcon = '
        M6 11
        V8
        a6 6 0 0 1 12 0
        v3
        M5 11
        h14
        v10
        H5
        z
    ';


    /*
    |--------------------------------------------------------------------------
    | Cards
    |--------------------------------------------------------------------------
    */

    $cards = [

        [
            'title' => 'Portal Jamaah',
            'text' => 'Masuk untuk melihat profil dan riwayat infaq Anda.',
            'icon' => $userIcon,
            'color' => 'green',
        ],

        [
            'title' => 'Portal Pengurus',
            'text' => 'Akses khusus pengurus untuk mengelola infaq dan administrasi masjid.',
            'icon' => $adminIcon,
            'color' => 'gold',
        ],

    ];

@endphp


<nav class="mobile-landing-nav lg:hidden" aria-label="Navigasi utama">
    <a href="{{ url('/') }}" class="mobile-landing-brand">
        <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="" class="h-10 w-10 rounded-md object-contain">
        <span>
            <span class="block font-display text-base font-bold leading-tight">Masjid Ar-Raudhah</span>
            <span class="block text-[11px] text-amber-200">Sistem Informasi Masjid</span>
        </span>
    </a>
</nav>

<div class="min-h-screen flex flex-col lg:flex-row">


    <!-- =========================================================
         PANEL KIRI
    ========================================================== -->

    <section
        id="beranda"
        class="
            hero-brand
            islamic-pattern
            relative
            text-white

            w-full
            lg:w-1/2

            min-h-0
            lg:min-h-screen
            flex
        "
    >

        <div
            class="
                relative
                z-10
                w-full

                flex
                flex-col
                justify-between

                px-5
                py-8

                md:px-10
                md:py-12

                lg:px-16
                lg:py-12
            "
        >


            <!-- =================================================
                 LOGO / BRAND
            ================================================== -->

            <div class="hidden items-center gap-5 lg:flex">
                <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-20 w-20 shrink-0 rounded bg-white p-1 object-contain">
                <!-- Brand Text -->
                <div>

                    <h1
                        class="
                            font-display
                            text-3xl
                            md:text-4xl
                            font-bold
                            leading-none
                        "
                    >
                        Masjid Ar Raudhah
                    </h1>

                    <p
                        class="
                            text-gold-300
                            text-sm
                            md:text-base
                            mt-2
                        "
                    >
                        Sistem Informasi Masjid
                    </p>

                </div>

            </div>


            <!-- =================================================
                 KONTEN UTAMA KIRI
            ================================================== -->

            <div class="max-w-2xl mt-12 md:mt-0">


                <!-- =================================================
                     LAFaz ARAB
                     BISMILLAH + ASSALAMUALAIKUM
                ================================================== -->

                <div
                    class="
                        arabic-greeting

                        flex
                        items-center
                        gap-5

                        mb-5

                        text-gold-400
                    "
                >

                    <!-- Bismillah -->
                    <p
                        class="
                            font-display
                            text-2xl
                            md:text-3xl
                            leading-relaxed
                            max-w-full
                        "
                        dir="rtl"
                        lang="ar"
                    >
                        بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                    </p>


                    <!-- Separator -->
                    <span
                        class="
                            hidden
                            md:block

                            h-10
                            w-px

                            bg-gold-500/60
                        "
                    ></span>


                    <!-- Assalamu'alaikum -->
                    <p
                        class="
                            font-display
                            text-2xl
                            md:text-3xl
                            leading-relaxed
                            max-w-full
                        "
                        dir="rtl"
                        lang="ar"
                    >
                        السَّلَامُ عَلَيْكُمْ وَرَحْمَةُ اللّٰهِ وَبَرَكَاتُهُ
                    </p>

                </div>


                <!-- =================================================
                     JUDUL
                ================================================== -->

                <h2
                    class="
                        font-display

                        text-4xl
                        md:text-5xl
                        lg:text-5xl

                        font-bold

                        leading-tight

                        max-w-2xl
                    "
                >
                    Memakmurkan masjid dengan keikhlasan dan kebersamaan.
                </h2>


                <!-- =================================================
                     DESKRIPSI
                ================================================== -->

                <p
                    class="
                        mt-5

                        text-masjid-100

                        text-base
                        md:text-lg

                        leading-relaxed

                        max-w-2xl
                    "
                >
                    Akses informasi kegiatan, infaq,
                    dan administrasi masjid dalam satu tempat.
                </p>


                <!-- =================================================
                     FEATURE LIST
                ================================================== -->

                <ul
                    class="
                        mt-8

                        space-y-4

                        text-sm
                        md:text-base

                        text-masjid-100
                    "
                >

                    <li class="flex items-center gap-4">

                        <span
                            class="
                                w-3
                                h-3

                                rotate-45

                                bg-gold-500

                                flex-shrink-0
                            "
                        ></span>

                        <span>
                            Informasi masjid lebih mudah diakses
                        </span>

                    </li>


                    <li class="flex items-center gap-4">

                        <span
                            class="
                                w-3
                                h-3

                                rotate-45

                                bg-gold-500

                                flex-shrink-0
                            "
                        ></span>

                        <span>
                            Pengelolaan infaq dan sedekah lebih transparan
                        </span>

                    </li>


                    <li class="flex items-center gap-4">

                        <span
                            class="
                                w-3
                                h-3

                                rotate-45

                                bg-gold-500

                                flex-shrink-0
                            "
                        ></span>

                        <span>
                            Akses jadwal sholat harian sesuai lokasi Anda
                        </span>

                    </li>

                </ul>

                <div class="mt-8 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('login') }}" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-gold-500 px-5 py-3 text-sm font-semibold text-masjid-900 shadow-md transition hover:bg-gold-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:w-auto">
                        Login Jamaah
                    </a>
                    <a href="{{ route('admin.login') }}" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg border border-white/50 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:w-auto">
                        Login Pengurus
                    </a>
                </div>

            </div>

            <div class="mt-10">
                <div class="mb-4 h-0.5 w-64 max-w-full bg-gold-500"></div>
                <p class="text-sm text-gold-300">
                    &copy; {{ now()->year }} Masjid Ar-Raudhah. Hak cipta dilindungi.
                </p>
            </div>

        </div>

    </section>



    <!-- =========================================================
         PANEL KANAN
    ========================================================== -->

    <main
        id="layanan"
        class="
            flex-1

            bg-ivory

            flex
            flex-col
            items-center
            justify-center
            min-h-0
            lg:min-h-screen

            px-5
            py-9

            md:px-10
            lg:px-16
            xl:px-20
        "
    >

        <div
            class="
                w-full
                max-w-xl
                flex-1
                flex
                flex-col
                justify-center
            "
        >


            <!-- =================================================
                 MOBILE BRAND
            ================================================== -->

            <div
                class="
                    md:hidden

                    mb-10

                    flex
                    items-center
                    gap-4
                "
            >

                <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-12 w-12 shrink-0 rounded-lg object-contain">


                <div>

                    <h1
                        class="
                            font-display
                            font-bold
                            text-masjid-900
                            text-2xl
                            leading-none
                        "
                    >
                        Masjid Ar-Raudhah
                    </h1>

                    <p
                        class="
                            text-sm
                            text-slate-500
                            mt-1
                        "
                    >
                        Sistem Informasi Masjid Ar - Raudhah
                    </p>

                </div>

            </div>



            <!-- =================================================
                 HEADER KANAN
            ================================================== -->

            <div class="            mb-7 sm:mb-9">

                <!-- Arab -->
                <p
                    class="
                        font-display

                        text-3xl
                        md:text-4xl

                        text-gold-600

                        mb-3
                    "
                    dir="rtl"
                    lang="ar"
                >
                    أَهْلًا وَسَهْلًا
                </p>


                <!-- Title -->
                <h2
                    class="
                        font-display

                        text-3xl
                        sm:text-4xl
                        md:text-5xl

                        font-bold

                        leading-tight

                        text-masjid-900
                    "
                >
                    Satu sistem untuk pelayanan masjid.
                </h2>


                <!-- Description -->
                <p
                    class="
                        text-slate-500

                        mt-5

                        text-base
                        md:text-lg

                        leading-relaxed

                        max-w-lg
                    "
                >
                    Gunakan portal ini untuk mengakses layanan dan
                    informasi masjid sesuai kebutuhan Anda.
                </p>

            </div>



            <!-- =================================================
                 CARDS
            ================================================== -->

            <div class="space-y-4 sm:space-y-5">

                @foreach($cards as $c)

                    <article
                        class="
                            bg-white

                            border
                            border-slate-200

                            rounded-xl

                            p-4
                            sm:p-5
                            md:p-6
                        "
                    >

                        <div
                            class="
                                flex
                                items-center

                                gap-4
                                sm:gap-5
                            "
                        >


                            <!-- ICON -->
                            <div
                                class="
                                    w-14
                                    h-14
                                    sm:w-20
                                    sm:h-20

                                    rotate-45

                                    rounded-xl

                                    flex
                                    items-center
                                    justify-center

                                    flex-shrink-0

                                    {{
                                        $c['color'] === 'gold'
                                            ? 'bg-[#f8edcf] border border-[#ead49d] text-[#b18420]'
                                            : 'bg-[#e4f3e9] border border-[#cce5d4] text-masjid-700'
                                    }}
                                "
                            >

                                <svg
                                    class="
                                        w-7
                                        h-7
                                        sm:w-9
                                        sm:h-9

                                        -rotate-45
                                    "

                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"

                                    viewBox="0 0 24 24"

                                    aria-hidden="true"
                                >
                                    <path d="{{ $c['icon'] }}" />
                                </svg>

                            </div>


                            <!-- TEXT -->
                            <div class="flex-1 min-w-0">

                                <h3
                                    class="
                                        font-display

                                        text-xl
                                        md:text-2xl

                                        font-bold

                                        text-masjid-900
                                    "
                                >
                                    {{ $c['title'] }}
                                </h3>


                                <p
                                    class="
                                        text-sm
                                        md:text-base

                                        text-slate-500

                                        mt-1

                                        leading-relaxed

                                        max-w-md
                                    "
                                >
                                    {{ $c['text'] }}
                                </p>

                            </div>


                        </div>

                    </article>

                @endforeach

            </div>

            <article id="jadwal" class="mt-4 rounded-xl border border-slate-200 bg-white p-4 sm:mt-5 sm:p-5 md:p-6" aria-labelledby="prayer-schedule-title">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="flex min-w-0 flex-1 items-center gap-4 sm:gap-5">
                        <div class="flex h-14 w-14 shrink-0 rotate-45 items-center justify-center rounded-xl border border-[#ead49d] bg-[#f8edcf] text-[#b18420] sm:h-20 sm:w-20">
                            <svg class="h-7 w-7 -rotate-45 sm:h-9 sm:w-9" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 id="prayer-schedule-title" class="font-display text-xl font-bold text-masjid-900 md:text-2xl">
                                Jadwal Sholat
                            </h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-500 md:text-base">
                                Lihat waktu sholat hari ini berdasarkan lokasi Anda.
                            </p>
                        </div>
                    </div>
                    <button
                        id="load-prayer-schedule"
                        type="button"
                        class="inline-flex min-h-12 w-full shrink-0 items-center justify-center rounded-lg bg-masjid-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-masjid-900 focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 sm:w-auto"
                        aria-controls="prayer-schedule-results"
                    >
                        Tampilkan Jadwal
                    </button>
                </div>
            </article>

            <section id="prayer-schedule-results" class="mt-4 hidden rounded-xl border border-masjid-100 bg-white p-5 md:p-6" aria-labelledby="prayer-times-heading">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 id="prayer-times-heading" class="font-display text-xl font-bold text-masjid-900">
                            Waktu Sholat Hari Ini
                        </h3>
                        <p id="prayer-schedule-date" class="mt-1 text-sm text-slate-500"></p>
                    </div>
                    <p id="prayer-schedule-location" class="text-xs text-slate-500 sm:text-right"></p>
                </div>

                <p id="prayer-schedule-status" class="mt-4 text-sm text-slate-600" role="status" aria-live="polite">
                    Jadwal sholat akan ditampilkan di sini.
                </p>

                <dl id="prayer-times" class="mt-4 hidden grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    <div class="rounded-lg bg-masjid-50 p-3 text-center">
                        <dt class="text-sm text-slate-600">Subuh</dt>
                        <dd><time data-prayer-time="Fajr" class="mt-1 block text-lg font-bold text-masjid-900">--:--</time></dd>
                    </div>
                    <div class="rounded-lg bg-masjid-50 p-3 text-center">
                        <dt class="text-sm text-slate-600">Zuhur</dt>
                        <dd><time data-prayer-time="Dhuhr" class="mt-1 block text-lg font-bold text-masjid-900">--:--</time></dd>
                    </div>
                    <div class="rounded-lg bg-masjid-50 p-3 text-center">
                        <dt class="text-sm text-slate-600">Asar</dt>
                        <dd><time data-prayer-time="Asr" class="mt-1 block text-lg font-bold text-masjid-900">--:--</time></dd>
                    </div>
                    <div class="rounded-lg bg-masjid-50 p-3 text-center">
                        <dt class="text-sm text-slate-600">Magrib</dt>
                        <dd><time data-prayer-time="Maghrib" class="mt-1 block text-lg font-bold text-masjid-900">--:--</time></dd>
                    </div>
                    <div class="rounded-lg bg-masjid-50 p-3 text-center">
                        <dt class="text-sm text-slate-600">Isya</dt>
                        <dd><time data-prayer-time="Isha" class="mt-1 block text-lg font-bold text-masjid-900">--:--</time></dd>
                    </div>
                </dl>
                <p class="mt-4 text-xs leading-relaxed text-slate-500">
                    Jadwal dihitung untuk lokasi Anda menggunakan metode Kementerian Agama Republik Indonesia.
                </p>
            </section>



            <!-- =================================================
                 REGISTER
            ================================================== -->

            <div
                class="
                    mt-8

                    flex
                    flex-col
                    sm:flex-row
                    items-center
                    gap-3
                    sm:gap-5
                "
            >

                <div
                    class="
                        hidden
                        sm:block
                        h-px
                        bg-slate-300
                        flex-1
                    "
                ></div>


                <p
                    class="
                        text-sm

                        text-slate-500

                        text-center
                    "
                >

                    Belum memiliki akun jamaah?

                    <a
                        href="{{ route('register') }}"

                        class="
                            font-semibold

                            text-masjid-600

                            hover:text-masjid-800

                            underline
                            underline-offset-4

                            ml-1
                        "
                    >
                        Daftar sekarang
                    </a>

                </p>


                <div
                    class="
                        hidden
                        sm:block
                        h-px
                        bg-slate-300
                        flex-1
                    "
                ></div>

            </div>



            <!-- =================================================
                 SECURITY FOOTER
            ================================================== -->

            <div
                class="
                    mt-9

                    flex
                    items-center
                    justify-center

                    gap-3

                    text-slate-400
                "
            >

                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z"/>
                    <path d="M9.5 12l1.7 1.7 3.5-3.5"/>
                </svg>

                <span class="text-sm">
                    Sistem aman dan terlindungi
                </span>

            </div>

        </div>

        <div class="w-full max-w-xl pt-5 text-center text-xs text-slate-500">
            <p id="current-date">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            <time id="current-time" datetime="{{ now()->toIso8601String() }}" class="mt-1 block font-semibold tabular-nums">
                {{ now()->format('H:i:s') }}
            </time>
        </div>

    </main>

</div>

<script>
    const dateElement = document.getElementById('current-date');
    const timeElement = document.getElementById('current-time');

    function updateClock() {
        const now = new Date();
        dateElement.textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        }).format(now);
        timeElement.dateTime = now.toISOString();
        timeElement.textContent = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hourCycle: 'h23',
        }).format(now);
    }

    updateClock();
    window.setInterval(updateClock, 1000);

    const prayerButton = document.getElementById('load-prayer-schedule');
    const prayerResults = document.getElementById('prayer-schedule-results');
    const prayerStatus = document.getElementById('prayer-schedule-status');
    const prayerTimes = document.getElementById('prayer-times');
    const prayerDate = document.getElementById('prayer-schedule-date');
    const prayerLocation = document.getElementById('prayer-schedule-location');

    prayerButton.addEventListener('click', async () => {
        prayerButton.disabled = true;
        prayerButton.textContent = 'Memuat jadwal...';
        prayerResults.classList.remove('hidden');
        prayerTimes.classList.add('hidden');
        prayerStatus.textContent = 'Meminta izin lokasi untuk mencari jadwal sholat...';

        try {
            if (!navigator.geolocation) {
                throw new Error('Browser ini tidak mendukung akses lokasi. Coba gunakan browser lain.');
            }

            const position = await new Promise((resolve, reject) => {
                navigator.geolocation.getCurrentPosition(resolve, reject, {
                    enableHighAccuracy: false,
                    maximumAge: 300000,
                    timeout: 15000,
                });
            });

            const now = new Date();
            const date = [
                String(now.getDate()).padStart(2, '0'),
                String(now.getMonth() + 1).padStart(2, '0'),
                now.getFullYear(),
            ].join('-');
            const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || 'Asia/Jakarta';
            const query = new URLSearchParams({
                latitude: position.coords.latitude,
                longitude: position.coords.longitude,
                method: '20',
                timezonestring: timezone,
            });
            const controller = new AbortController();
            const timeoutId = window.setTimeout(() => controller.abort(), 15000);
            let response;

            try {
                response = await fetch(`https://api.aladhan.com/v1/timings/${date}?${query}`, {
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
            } finally {
                window.clearTimeout(timeoutId);
            }

            if (!response.ok) {
                throw new Error('Layanan jadwal sholat sedang tidak tersedia. Silakan coba lagi nanti.');
            }

            const result = await response.json();
            const timings = result?.data?.timings;
            const prayerNames = ['Fajr', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];

            if (result?.code !== 200 || !timings || prayerNames.some(name => typeof timings[name] !== 'string')) {
                throw new Error('Jadwal sholat tidak dapat dibaca. Silakan coba lagi nanti.');
            }

            prayerNames.forEach(name => {
                const time = document.querySelector(`[data-prayer-time="${name}"]`);
                const value = timings[name].split(' ')[0];
                time.textContent = value;
                time.dateTime = value;
            });

            prayerDate.textContent = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            }).format(now);
            prayerLocation.textContent = `Lokasi Anda · ${result.data.meta?.timezone || timezone}`;
            prayerStatus.textContent = 'Jadwal sholat berhasil dimuat.';
            prayerTimes.classList.remove('hidden');
            prayerButton.textContent = 'Perbarui Jadwal';
        } catch (error) {
            const locationMessages = {
                1: 'Izin lokasi ditolak. Izinkan akses lokasi pada browser untuk melihat jadwal sholat.',
                2: 'Lokasi tidak dapat ditemukan. Periksa pengaturan lokasi perangkat lalu coba lagi.',
                3: 'Pencarian lokasi terlalu lama. Silakan coba lagi.',
            };

            if (error && typeof error.code === 'number' && locationMessages[error.code]) {
                prayerStatus.textContent = locationMessages[error.code];
            } else if (error.name === 'AbortError') {
                prayerStatus.textContent = 'Permintaan jadwal terlalu lama. Periksa koneksi internet lalu coba lagi.';
            } else {
                prayerStatus.textContent = error.message || 'Jadwal sholat gagal dimuat. Silakan coba lagi.';
            }

            prayerButton.textContent = 'Coba Lagi';
        } finally {
            prayerButton.disabled = false;
        }
    });
</script>

</body>
</html>