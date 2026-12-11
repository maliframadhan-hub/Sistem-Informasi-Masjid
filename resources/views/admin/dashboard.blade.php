<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/masjid-ar-raudhah.png') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <title>Dashboard Pengurus - Masjid Ar-Raudhah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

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
                            200: '#a8d5ba',
                            300: '#7cbd98',
                            400: '#4fa775',
                            500: '#2d9660',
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
        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        .islamic-pattern {
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Cg fill='none' stroke='%23c9a24b' stroke-opacity='.22'%3E%3Crect x='14' y='14' width='32' height='32'/%3E%3Crect x='14' y='14' width='32' height='32' transform='rotate(45 30 30)'/%3E%3Ccircle cx='30' cy='30' r='7'/%3E%3C/g%3E%3C/svg%3E");
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid #c9a24b;
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            * {
                transition: none !important;
            }
        }
    </style>
</head>


<body class="bg-ivory font-sans text-slate-800 min-h-screen">

@php

    $verifiedDonations = \App\Models\Donation::where('status', 'verified')->count();

    $pendingDonations = \App\Models\Donation::where('status', 'pending')->count();

    $verifiedAmount = \App\Models\Donation::where('status', 'verified')->sum('amount');

    $totalDonors = \App\Models\Donation::distinct('donor_name')
        ->count('donor_name');

    $recentDonations = \App\Models\Donation::with('category')
        ->whereIn('status', ['verified', 'pending'])
        ->latest('donated_at')
        ->take(10)
        ->get();

    $mosque = 'M12 2.5c-2.6 2-4.2 4.2-4.2 6.7h8.4c0-2.5-1.6-4.7-4.2-6.7ZM4 21v-8.5h16V21M2 21h20M10 21v-4a2 2 0 0 1 4 0v4';

@endphp


<!-- ========================================================= -->
<!-- SIDEBAR -->
<!-- ========================================================= -->

<aside
    class="fixed inset-y-0 left-0 z-40 w-64 bg-masjid-900 islamic-pattern text-white hidden lg:flex flex-col"
>

    <!-- LOGO -->

    <div class="h-20 px-6 flex items-center border-b border-gold-500/30">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-10 w-10 shrink-0 rounded-md object-contain">
            <div>

                <h1 class="font-display font-bold text-xl leading-none">
                    Masjid Ar-Raudhah
                </h1>

                <p class="text-gold-300 text-xs mt-1">
                    Sistem Informasi Masjid
                </p>

            </div>

        </div>

    </div>


    <!-- MENU -->

    <div class="flex-1 px-4 py-6">

        <p class="px-3 text-xs font-semibold text-gold-400 mb-3">
            Menu Utama
        </p>


        <nav class="space-y-1">

            <!-- DASHBOARD -->

            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg bg-white/10 border-l-2 border-gold-500 font-semibold"
            >

                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24"
                >
                    <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10"/>
                </svg>

                Dashboard

            </a>


            <!-- KELOLA INFAQ -->

            <a
                href="{{ route('donations.index') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-masjid-100 hover:bg-white/10 hover:text-white transition"
            >

                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24"
                >
                    <path d="M7 3h8l4 4v14H7a2 2 0 01-2-2V5a2 2 0 012-2Z"/>
                    <path d="M15 3v5h4M9 13h6M9 17h4"/>
                </svg>

                Kelola Infaq

            </a>


            <a
                href="{{ route('profile.edit') }}"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-masjid-100 hover:bg-white/10 hover:text-white transition"
            >

                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M5 21a7 7 0 0 1 14 0"/>
                </svg>

                Profil Saya

            </a>

        </nav>


        <!-- INFORMASI -->

        <p class="px-3 text-xs font-semibold text-gold-400 mb-3 mt-8">
            Informasi
        </p>

        <div class="px-3">

            <div class="rounded-lg bg-white/10 border border-white/10 p-4">

                <p class="text-sm font-semibold">
                    Portal Pengurus
                </p>

                <p class="text-xs text-masjid-100 mt-1 leading-relaxed">
                    Kelola data infaq dan zakat serta verifikasi transaksi jamaah melalui sistem.
                </p>

            </div>

        </div>

    </div>


    <!-- USER -->

    <div class="p-4 border-t border-gold-500/30">

        <div class="flex items-center gap-3 mb-4">

            <div
                class="w-10 h-10 rounded-full bg-gold-500 text-masjid-900 flex items-center justify-center font-bold"
            >
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>


            <div class="min-w-0">

                <p class="text-sm font-semibold truncate">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-xs text-gold-300">
                    Pengurus
                </p>

            </div>

        </div>


        <!-- LOGOUT -->

        <form
            method="POST"
            action="{{ route('logout') }}"
        >

            @csrf

            <button
                type="submit"
                class="w-full px-3 py-2.5 rounded-lg bg-white/10 hover:bg-white/20 text-sm transition"
            >
                Keluar
            </button>

        </form>

    </div>

</aside>



<!-- ========================================================= -->
<!-- MOBILE HEADER -->
<!-- ========================================================= -->

<header
    class="relative flex items-center justify-start bg-masjid-900 px-4 py-4 text-white lg:hidden"
>
    <div class="flex min-w-0 max-w-[calc(100%-5rem)] items-center gap-3">
        <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-10 w-10 shrink-0 rounded-md object-contain">
        <div class="min-w-0 text-left">
            <h1 class="truncate font-display text-lg font-bold leading-none">
                Masjid Ar-Raudhah
            </h1>
            <p class="mt-1 truncate text-xs text-gold-300">
                Sistem Informasi Masjid
            </p>
        </div>
    </div>

</header>

@include('layouts.mobile-bottom-navigation')



<!-- ========================================================= -->
<!-- MAIN -->
<!-- ========================================================= -->

<main class="lg:ml-64 min-h-screen pb-24 lg:pb-0">


    <!-- HEADER ATAS -->

    <div class="bg-white border-b border-masjid-100">

        <div
            class="px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between gap-4"
        >

            <div>

                <p class="text-sm text-slate-500">
                    Portal Pengurus
                </p>

                <h2 class="font-display text-3xl font-bold text-masjid-900">
                    Dashboard
                </h2>

            </div>


            <div class="flex items-center gap-3">

                <div class="text-right hidden sm:block">

                    <p class="text-sm font-semibold">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Pengurus Masjid
                    </p>

                </div>


                <div
                    class="w-10 h-10 rounded-full bg-masjid-50 border border-gold-500/60 text-masjid-700 flex items-center justify-center font-bold"
                >
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

            </div>

        </div>

    </div>



    <!-- ========================================================= -->
    <!-- CONTENT -->
    <!-- ========================================================= -->

    <div class="px-4 sm:px-6 lg:px-8 py-8">

        @if (session('success'))
            <div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('month'))
            <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ $errors->first('month') }}
            </div>
        @endif

        <!-- ===================================================== -->
        <!-- HERO / SAMBUTAN -->
        <!-- ===================================================== -->

        <div
            class="bg-masjid-900 islamic-pattern border border-gold-500/40 rounded-xl p-6 sm:p-8 text-white mb-8"
        >

            <div
                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6"
            >

                <div>

                    <p
                        class="font-display text-2xl text-gold-400"
                        dir="rtl"
                        lang="ar"
                    >
                        أَهْلًا وَسَهْلًا
                    </p>


                    <h1 class="font-display text-3xl font-bold mt-2">
                        Assalamu'alaikum, {{ Auth::user()->name }}
                    </h1>


                    <p class="text-masjid-100 mt-2 max-w-xl">
                        Kelola data infaq, verifikasi transaksi,
                        dan pantau aktivitas jamaah melalui portal pengurus.
                    </p>

                </div>


            </div>

        </div>



        <!-- ===================================================== -->
        <!-- STATISTIK -->
        <!-- ===================================================== -->

        <div
            class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8"
        >


            <!-- TOTAL TERVERIFIKASI -->

            <div
                class="bg-white border border-masjid-100 rounded-xl p-5"
            >

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Infaq Terverifikasi
                        </p>

                        <p class="text-2xl font-bold text-masjid-900 mt-2">
                            Rp {{ number_format($verifiedAmount, 0, ',', '.') }}
                        </p>

                    </div>


                    <div
                        class="w-11 h-11 rounded-full bg-masjid-50 text-masjid-700 flex items-center justify-center"
                    >

                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            viewBox="0 0 24 24"
                        >
                            <path d="M5 13l4 4L19 7"/>
                        </svg>

                    </div>

                </div>


                <p class="text-xs text-slate-400 mt-3">
                    {{ $verifiedDonations }} transaksi terverifikasi
                </p>

            </div>



            <!-- MENUNGGU -->

            <div
                class="bg-white border border-masjid-100 rounded-xl p-5"
            >

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Menunggu Verifikasi
                        </p>

                        <p class="text-2xl font-bold text-masjid-900 mt-2">
                            {{ $pendingDonations }}
                        </p>

                    </div>


                    <div
                        class="w-11 h-11 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center"
                    >

                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            viewBox="0 0 24 24"
                        >
                            <path d="M12 6v6l3 2"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>

                    </div>

                </div>


                <p class="text-xs text-slate-400 mt-3">
                    Memerlukan verifikasi pengurus
                </p>

            </div>



            <!-- TOTAL DONATUR -->

            <div
                class="bg-white border border-masjid-100 rounded-xl p-5"
            >

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Donatur
                        </p>

                        <p class="text-2xl font-bold text-masjid-900 mt-2">
                            {{ $totalDonors }}
                        </p>

                    </div>


                    <div
                        class="w-11 h-11 rounded-full bg-masjid-50 text-masjid-700 flex items-center justify-center"
                    >

                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            viewBox="0 0 24 24"
                        >
                            <path d="M16 20v-1.5a4.5 4.5 0 00-9 0V20"/>
                            <circle cx="12" cy="7" r="3.5"/>
                            <path d="M18 11a3 3 0 00-2.5-4.8"/>
                            <path d="M19 20v-1.5a4.5 4.5 0 00-2.5-4.1"/>
                        </svg>

                    </div>

                </div>


                <p class="text-xs text-slate-400 mt-3">
                    Donatur tercatat dalam sistem
                </p>

            </div>

        </div>


        <!-- ===================================================== -->
        <!-- REKAP BULANAN -->
        <!-- ===================================================== -->

        <section class="mb-8 overflow-hidden rounded-xl border border-masjid-100 bg-white">
            <div class="flex flex-col gap-5 border-b border-masjid-100 px-5 py-5 sm:px-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h3 class="font-display text-xl font-bold text-masjid-900">
                        Rekap Infaq dan Sedekah Bulanan
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Ringkasan transaksi berdasarkan kategori untuk bulan {{ $month }}.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div>
                        <label for="recap-month" class="mb-1 block text-xs font-semibold text-slate-600">Pilih bulan</label>
                        <input
                            id="recap-month"
                            name="month"
                            type="month"
                            value="{{ $month }}"
                            required
                            class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-masjid-600 focus:outline-none focus:ring-2 focus:ring-masjid-200"
                        >
                    </div>
                    <button type="submit" class="rounded-lg bg-masjid-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-masjid-900">
                        Tampilkan
                    </button>
                </form>
            </div>

            <div class="p-5 sm:p-6">
                <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="rounded-lg bg-masjid-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Jumlah transaksi</p>
                        <p class="mt-1 text-xl font-bold text-masjid-900">{{ number_format($monthlySummary['transactions'], 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-lg bg-masjid-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Total infaq dan sedekah</p>
                        <p class="mt-1 text-xl font-bold text-masjid-900">Rp {{ number_format($monthlySummary['amount'], 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-lg bg-masjid-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Nominal terverifikasi</p>
                        <p class="mt-1 text-xl font-bold text-masjid-900">Rp {{ number_format($monthlySummary['verified_amount'], 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <a
                        href="{{ route('admin.donations.recap.export', ['month' => $month]) }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-masjid-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-masjid-900"
                    >
                        Unduh rekap untuk Excel (CSV)
                    </a>

                    <form
                        method="POST"
                        action="{{ route('admin.donations.recap.reset') }}"
                        onsubmit="return confirm('Hapus permanen seluruh transaksi pada bulan {{ $month }}? Data bulan lain tidak akan terhapus.')"
                    >
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="month" value="{{ $month }}">
                        <button
                            type="submit"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50"
                        >
                            Reset data bulan ini
                        </button>
                    </form>
                </div>

                <p class="mb-4 text-xs text-red-700">
                    Reset menghapus permanen semua transaksi pada bulan {{ $month }}. Unduh rekap terlebih dahulu jika perlu menyimpan salinannya.
                </p>

                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-600">
                            <tr>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3 text-right">Transaksi</th>
                                <th scope="col" class="px-4 py-3 text-right">Total nominal</th>
                                <th scope="col" class="px-4 py-3 text-right">Terverifikasi</th>
                                <th scope="col" class="px-4 py-3 text-right">Menunggu</th>
                                <th scope="col" class="px-4 py-3 text-right">Ditolak</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($monthlyRecap as $category)
                                <tr>
                                    <th scope="row" class="px-4 py-3 font-semibold text-slate-800">{{ $category->name }}</th>
                                    <td class="px-4 py-3 text-right tabular-nums">{{ number_format($category->transaction_count, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($category->total_amount ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($category->verified_amount ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($category->pending_amount ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($category->rejected_amount ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada kategori donasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="border-t-2 border-masjid-100 bg-masjid-50 font-bold text-masjid-900">
                            <tr>
                                <th scope="row" class="px-4 py-3">Total bulan ini</th>
                                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($monthlySummary['transactions'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($monthlySummary['amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($monthlySummary['verified_amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($monthlySummary['pending_amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($monthlySummary['rejected_amount'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>


        <!-- ===================================================== -->
        <!-- RINGKASAN & AKSES CEPAT -->
        <!-- ===================================================== -->

        <div
            class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8"
        >


            <!-- RINGKASAN -->

            <div
                class="bg-white border border-masjid-100 rounded-xl p-6"
            >

                <h3 class="font-display text-xl font-bold text-masjid-900">
                    Ringkasan Infaq
                </h3>

                <p class="text-xs text-slate-500 mt-1 mb-6">
                    Data transaksi terverifikasi
                </p>


                <p class="text-sm text-slate-500">
                    Total Transaksi Terverifikasi
                </p>

                <p class="text-2xl font-bold text-masjid-900 mt-1">
                    {{ $verifiedDonations }}
                </p>


                <div class="border-t border-masjid-100 mt-5 pt-5">

                    <p class="text-sm text-slate-500">
                        Total Nominal Terverifikasi
                    </p>

                    <p class="text-xl font-bold text-masjid-600 mt-1">
                        Rp {{ number_format($verifiedAmount, 0, ',', '.') }}
                    </p>

                </div>

            </div>



            <!-- AKSES CEPAT -->

            <div
                class="xl:col-span-2 bg-white border border-masjid-100 rounded-xl p-6"
            >

                <h3 class="font-display text-xl font-bold text-masjid-900">
                    Akses Cepat
                </h3>

                <p class="text-xs text-slate-500 mt-1 mb-6">
                    Kelola aktivitas pengurus
                </p>


                <div class="grid grid-cols-1 gap-4">


                    <!-- KELOLA -->

                    <a
                        href="{{ route('donations.index') }}"
                        class="border border-masjid-100 rounded-lg p-5 hover:border-gold-500 hover:bg-masjid-50/60 transition"
                    >

                        <h4 class="font-semibold text-masjid-900">
                            Kelola Infaq
                        </h4>

                        <p class="text-xs text-slate-500 mt-1">
                            Lihat, periksa, dan verifikasi data infaq jamaah.
                        </p>

                    </a>


                </div>

                <div class="mt-4 rounded-lg border border-masjid-100 bg-masjid-50/60 p-5 sm:flex sm:items-center sm:justify-between sm:gap-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gold-500 font-bold text-masjid-900">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-semibold text-masjid-900">Profil Pengurus</h4>
                            <p class="truncate text-sm text-slate-600">{{ Auth::user()->name }} · {{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <a
                        href="{{ route('profile.edit') }}"
                        class="mt-4 inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-masjid-700 px-4 py-2.5 text-sm font-semibold text-masjid-800 hover:bg-white sm:mt-0 sm:w-auto"
                    >
                        Kelola Profil
                    </a>
                </div>

            </div>

        </div>



        <!-- ===================================================== -->
        <!-- RIWAYAT / INFAQ TERBARU -->
        <!-- ===================================================== -->

        <div
            id="riwayat"
            class="bg-white border border-masjid-100 rounded-xl overflow-hidden"
        >


            <!-- HEADER -->

            <div
                class="px-6 py-5 border-b border-masjid-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
            >

                <div>

                    <h3 class="font-display text-xl font-bold text-masjid-900">
                        Infaq Terbaru
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Daftar transaksi infaq terbaru dari jamaah.
                    </p>

                </div>


                <a
                    href="{{ route('donations.index') }}"
                    class="inline-flex items-center justify-center bg-masjid-800 hover:bg-masjid-900 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition"
                >
                    Lihat Semua
                </a>

            </div>



            @if($recentDonations->count() > 0)

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-masjid-50">

                            <tr>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-masjid-800">
                                    Donatur
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-masjid-800">
                                    Kategori
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-masjid-800">
                                    Nominal
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-masjid-800">
                                    Metode
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-masjid-800">
                                    Tanggal
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold text-masjid-800">
                                    Status
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-masjid-100">

                            @foreach($recentDonations as $donation)

                                <tr class="hover:bg-masjid-50/50 transition">


                                    <!-- DONATUR -->

                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-3">

                                            <div
                                                class="w-9 h-9 rounded-full bg-masjid-50 border border-gold-500/40 text-masjid-700 flex items-center justify-center font-bold text-sm"
                                            >
                                                {{ strtoupper(substr($donation->donor_name, 0, 1)) }}
                                            </div>


                                            <div>

                                                <p class="text-sm font-semibold text-slate-800">
                                                    {{ $donation->donor_name }}
                                                </p>

                                                <p class="text-xs text-slate-400 mt-1">
                                                    {{ $donation->donor_email ?? '-' }}
                                                </p>

                                            </div>

                                        </div>

                                    </td>



                                    <!-- KATEGORI -->

                                    <td class="px-6 py-4">

                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $donation->category->name ?? 'Infaq' }}
                                        </p>

                                        @if($donation->receipt_code)

                                            <p class="text-xs text-slate-400 mt-1">
                                                {{ $donation->receipt_code }}
                                            </p>

                                        @endif

                                    </td>



                                    <!-- NOMINAL -->

                                    <td class="px-6 py-4 text-sm font-semibold text-slate-800">

                                        Rp {{ number_format($donation->amount, 0, ',', '.') }}

                                    </td>



                                    <!-- METODE -->

                                    <td class="px-6 py-4 text-sm text-slate-600 capitalize">

                                        {{ $donation->payment_method }}

                                    </td>



                                    <!-- TANGGAL -->

                                    <td class="px-6 py-4 text-sm text-slate-600">

                                        {{ \Carbon\Carbon::parse($donation->donated_at)->format('d M Y') }}

                                    </td>



                                    <!-- STATUS -->

                                    <td class="px-6 py-4">

                                        @if($donation->status === 'verified')

                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold"
                                            >

                                                <span
                                                    class="w-1.5 h-1.5 rounded-full bg-green-600"
                                                ></span>

                                                Terverifikasi

                                            </span>

                                        @elseif($donation->status === 'pending')

                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold"
                                            >

                                                <span
                                                    class="w-1.5 h-1.5 rounded-full bg-amber-500"
                                                ></span>

                                                Menunggu

                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


            @else

                <!-- EMPTY -->

                <div
                    class="px-6 py-14 text-center islamic-pattern"
                >

                    <div
                        class="w-14 h-14 mx-auto rounded-full bg-masjid-50 border border-gold-500/60 text-masjid-700 flex items-center justify-center mb-4"
                    >

                        <svg
                            class="w-7 h-7"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.6"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            viewBox="0 0 24 24"
                        >

                            <path d="{{ $mosque }}"/>

                        </svg>

                    </div>


                    <h4 class="font-display text-xl font-bold text-masjid-900">
                        Belum ada infaq
                    </h4>


                    <p class="text-sm text-slate-600 mt-1 max-w-md mx-auto">
                        Data infaq terbaru akan muncul di halaman ini
                        setelah jamaah mengirimkan transaksi.
                    </p>

                </div>

            @endif

        </div>


    </div>

</main>

</body>
</html>