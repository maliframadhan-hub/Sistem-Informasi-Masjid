<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/masjid-ar-raudhah.png') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Dashboard Jamaah - Masjid Ar-Raudhah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: {
                    display: ['Amiri', 'Georgia', 'serif'],
                    sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                },
                colors: {
                    masjid: { 50: '#ecf6f0', 100: '#d3ebdc', 600: '#198754', 700: '#146c43', 800: '#0f5132', 900: '#0b3d2e' },
                    gold: { 300: '#e6d29a', 400: '#d9b866', 500: '#c9a24b', 600: '#a8842f' },
                    ivory: '#f8f5ec',
                }
            } }
        }
    </script>
    <style>
        .islamic-pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Cg fill='none' stroke='%23c9a24b' stroke-opacity='.22'%3E%3Crect x='14' y='14' width='32' height='32'/%3E%3Crect x='14' y='14' width='32' height='32' transform='rotate(45 30 30)'/%3E%3Ccircle cx='30' cy='30' r='7'/%3E%3C/g%3E%3C/svg%3E");
        }
        a:focus-visible, button:focus-visible { outline: 2px solid #c9a24b; outline-offset: 2px; }
        html { scroll-behavior: smooth; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } * { transition: none !important; } }
    </style>
</head>

<body class="bg-ivory font-sans text-slate-800 min-h-screen">

@php
    $user = Auth::user();
    $base = \App\Models\Donation::where('donor_email', $user->email);

    $myDonations = \App\Models\Donation::with('category')
        ->where('donor_email', $user->email)
        ->latest('donated_at')->take(10)->get();

    $totalDonations    = (clone $base)->count();
    $pendingDonations  = (clone $base)->where('status', 'pending')->count();
    $verifiedDonations = (clone $base)->where('status', 'verified')->count();
    $rejectedDonations = (clone $base)->where('status', 'rejected')->count();
    $totalAmount       = (clone $base)->sum('amount');
    $verifiedAmount    = (clone $base)->where('status', 'verified')->sum('amount');

    $mosque = 'M12 2.5c-2.6 2-4.2 4.2-4.2 6.7h8.4c0-2.5-1.6-4.7-4.2-6.7ZM4 21v-8.5h16V21M2 21h20M10 21v-4a2 2 0 0 1 4 0v4';
    $plus   = 'M12 6v12m6-6H6';

    $stats = [
        ['Total Infaq', $totalDonations, 'Seluruh transaksi Anda', 'bg-masjid-50 text-masjid-700', $plus],
        ['Terverifikasi', $verifiedDonations, 'Infaq telah diverifikasi', 'bg-green-100 text-green-700', 'm4.5 12.75 6 6 9-13.5'],
        ['Menunggu', $pendingDonations, 'Menunggu verifikasi pengurus', 'bg-amber-100 text-amber-700', 'M12 6v6l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    ];
@endphp

<!-- Sidebar -->
<aside class="fixed inset-y-0 left-0 z-40 w-64 bg-masjid-900 islamic-pattern text-white hidden lg:flex flex-col">

    <div class="h-20 px-6 flex items-center border-b border-gold-500/30">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-10 w-10 shrink-0 rounded-md object-contain">
            <div>
                <h1 class="font-display font-bold text-xl leading-none">Masjid Ar-Raudhah</h1>
                <p class="text-gold-300 text-xs mt-1">Sistem Informasi Masjid</p>
            </div>
        </div>
    </div>

    <div class="flex-1 px-4 py-6">
        <p class="px-3 text-xs font-semibold text-gold-400 mb-3">Menu Utama</p>
        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-white/10 border-l-2 border-gold-500 font-semibold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10"/></svg>
                Dashboard
            </a>
            <a href="{{ route('donations.create') }}" class="flex items-center gap-3 px-3 py-3 rounded-lg text-masjid-100 hover:bg-white/10 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $plus }}"/></svg>
                Tunaikan Infaq
            </a>
            <a href="#riwayat" class="flex items-center gap-3 px-3 py-3 rounded-lg text-masjid-100 hover:bg-white/10 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0Z"/></svg>
                Riwayat Infaq
            </a>
        </nav>

        <p class="px-3 text-xs font-semibold text-gold-400 mb-3 mt-8">Akun</p>
        <nav>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-3 rounded-lg text-masjid-100 hover:bg-white/10 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0ZM4.5 20.25a7.5 7.5 0 0115 0"/></svg>
                Profil Saya
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-gold-500/30">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-gold-500 text-masjid-900 flex items-center justify-center font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold truncate">{{ $user->name }}</p>
                <p class="text-xs text-gold-300">Jamaah</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full px-3 py-2.5 rounded-lg bg-white/10 hover:bg-white/20 text-sm transition">Keluar</button>
        </form>
    </div>
</aside>

<!-- Header mobile -->
<header class="lg:hidden bg-masjid-900 text-white px-4 py-4 flex items-center justify-between">
    <div class="flex min-w-0 items-center gap-3">
        <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-10 w-10 shrink-0 rounded-md object-contain">
        <div class="min-w-0">
            <h1 class="font-display truncate font-bold text-lg leading-none">Masjid Ar-Raudhah</h1>
            <p class="text-gold-300 text-xs mt-1">Sistem Informasi Masjid</p>
        </div>
    </div>
</header>

@include('layouts.mobile-bottom-navigation')

<main class="lg:ml-64 min-h-screen pb-24 lg:pb-0">

    <!-- Header atas -->
    <div class="bg-white border-b border-masjid-100">
        <div class="px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Portal Jamaah</p>
                <h2 class="font-display text-3xl font-bold text-masjid-900">Dashboard</h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold">{{ $user->name }}</p>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-masjid-50 border border-gold-500/60 text-masjid-700 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 sm:px-6 lg:px-8 py-8">

        <!-- Sambutan -->
        <div class="bg-masjid-900 islamic-pattern border border-gold-500/40 rounded-xl p-6 sm:p-8 text-white mb-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-display text-2xl text-gold-400" dir="rtl" lang="ar">السَّلَامُ عَلَيْكُمْ وَرَحْمَةُ اللّٰهِ</p>
                    <h1 class="font-display text-3xl font-bold mt-2">Assalamu'alaikum, {{ $user->name }}</h1>
                    <p class="text-masjid-100 mt-2 max-w-xl">
                        Pantau infaq Anda dan kelola informasi akun melalui portal jamaah.
                    </p>
                </div>
                <a href="{{ route('donations.create') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-gold-500 px-5 py-3 font-semibold text-masjid-900 transition hover:bg-gold-400">
                    Tunaikan Infaq
                </a>
            </div>
        </div>

            <!-- Statistik -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

    @foreach($stats as [$label, $value, $note, $tone, $icon])

        <div class="bg-white border border-masjid-100 rounded-xl p-6 w-full">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        {{ $label }}
                    </p>

                    <p class="text-2xl md:text-3xl font-bold text-masjid-900 mt-2">
                        {{ $value }}
                    </p>
                </div>

                <div
                    class="w-12 h-12 rounded-full flex items-center justify-center {{ $tone }}"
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
                        <path d="{{ $icon }}"/>
                    </svg>
                </div>

            </div>

            <p class="text-xs text-slate-400 mt-3">
                {{ $note }}
            </p>

        </div>

    @endforeach

</div>

        <!-- Ringkasan & Akses Cepat -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
            <div class="bg-white border border-masjid-100 rounded-xl p-6">
                <h3 class="font-display text-xl font-bold text-masjid-900">Ringkasan Nominal</h3>
                <p class="text-xs text-slate-500 mt-1 mb-6">Berdasarkan transaksi Anda</p>

                <p class="text-sm text-slate-500">Total Nominal</p>
                <p class="text-2xl font-bold text-masjid-900 mt-1">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>

                <div class="border-t border-masjid-100 mt-5 pt-5">
                    <p class="text-sm text-slate-500">Nominal Terverifikasi</p>
                    <p class="text-xl font-bold text-masjid-600 mt-1">Rp {{ number_format($verifiedAmount, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="xl:col-span-2 bg-white border border-masjid-100 rounded-xl p-6">
                <h3 class="font-display text-xl font-bold text-masjid-900">Akses Cepat</h3>
                <p class="text-xs text-slate-500 mt-1 mb-6">Kelola aktivitas akun Anda</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('donations.create') }}" class="border border-gold-500/50 rounded-lg p-5 hover:border-gold-500 hover:bg-masjid-50/60 transition">
                        <h4 class="font-semibold text-masjid-900">Tunaikan Infaq</h4>
                        <p class="text-xs text-slate-500 mt-1">Isi formulir infaq dan gunakan QRIS untuk pembayaran.</p>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="border border-masjid-100 rounded-lg p-5 hover:border-gold-500 hover:bg-masjid-50/60 transition">
                        <h4 class="font-semibold text-masjid-900">Profil Saya</h4>
                        <p class="text-xs text-slate-500 mt-1">Kelola informasi akun jamaah.</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Riwayat -->
        <div id="riwayat" class="bg-white border border-masjid-100 rounded-xl overflow-hidden">

            <div class="px-6 py-5 border-b border-masjid-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="font-display text-xl font-bold text-masjid-900">Riwayat Infaq</h3>
                    <p class="text-sm text-slate-500 mt-1">Daftar infaq dan sedekah yang pernah Anda tunaikan.</p>
                </div>
            </div>

            @if($myDonations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-masjid-50">
                            <tr>
                                @foreach(['Kategori', 'Nominal', 'Metode', 'Tanggal', 'Status', 'Bukti / Kwitansi'] as $h)
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-masjid-800">{{ $h }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-masjid-100">
                            @foreach($myDonations as $donation)
                                <tr class="hover:bg-masjid-50/50 transition">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">{{ $donation->category->name ?? 'Infaq' }}</p>
                                        @if($donation->receipt_code)
                                            <p class="text-xs text-slate-400 mt-1">{{ $donation->receipt_code }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-800">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600 capitalize">{{ $donation->payment_method }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ \Carbon\Carbon::parse($donation->donated_at)->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        @if($donation->status === 'verified')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>Terverifikasi</span>
                                        @elseif($donation->status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Menunggu</span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-100 text-red-800 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($donation->status === 'verified')
                                            <a
                                                href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('donations.receipt', now()->addYear(), ['donation' => $donation]) }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="inline-flex items-center rounded-lg bg-masjid-800 px-3 py-2 text-xs font-semibold text-white transition hover:bg-masjid-900"
                                            >
                                                Lihat kwitansi
                                            </a>
                                        @elseif($donation->receipt_code)
                                            <span class="text-sm text-slate-600">Bukti: {{ $donation->receipt_code }}</span>
                                        @else
                                            <span class="text-xs text-slate-500">Kwitansi tersedia setelah verifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-14 text-center islamic-pattern">
                    <div class="w-14 h-14 mx-auto rounded-full bg-masjid-50 border border-gold-500/60 text-masjid-700 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $mosque }}"/></svg>
                    </div>
                    <h4 class="font-display text-xl font-bold text-masjid-900">Belum ada infaq</h4>
                    <p class="text-sm text-slate-600 mt-1 max-w-md mx-auto">
                        Riwayat infaq Anda akan muncul di halaman ini setelah Anda menunaikan infaq.
                    </p>
                </div>
            @endif
        </div>

    </div>
</main>

</body>
</html>