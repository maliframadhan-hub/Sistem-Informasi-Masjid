@php
    $authenticatedUser = Auth::user();
    $portalRoute = $authenticatedUser && $authenticatedUser->role === 'admin'
        ? route('admin.dashboard')
        : route('dashboard');
@endphp

<nav x-data="{ open: false }" @class([
    'sticky top-0 z-30 border-b border-masjid-900 bg-masjid-900 text-white shadow-sm',
    'hidden lg:block' => Auth::check(),
])>
    <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ $portalRoute }}" class="flex min-w-0 items-center gap-3">
            <x-application-logo class="h-10 w-10 shrink-0 rounded-md" />
            <span class="min-w-0">
                <span class="block truncate font-display text-lg font-bold leading-none text-white sm:text-xl">Masjid Ar-Raudhah</span>
                <span class="mt-1 block truncate text-xs leading-tight text-gold-300">Sistem Informasi Masjid</span>
            </span>
        </a>

        @auth
            <div class="hidden items-center gap-3 lg:flex">
                <a href="{{ $portalRoute }}" @class([
                    'rounded-lg px-3 py-2 text-sm font-semibold transition',
                    'bg-white/10 text-gold-300' => request()->routeIs('dashboard', 'admin.dashboard'),
                    'text-white hover:bg-white/10 hover:text-gold-300' => ! request()->routeIs('dashboard', 'admin.dashboard'),
                ])>Dashboard</a>
                <a href="{{ route('profile.edit') }}" @class([
                    'rounded-lg px-3 py-2 text-sm font-semibold transition',
                    'bg-white/10 text-gold-300' => request()->routeIs('profile.*'),
                    'text-white hover:bg-white/10 hover:text-gold-300' => ! request()->routeIs('profile.*'),
                ])>Profil Saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-white/10 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-gold-400">Keluar</button>
                </form>
            </div>
            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                aria-controls="primary-navigation"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/25 text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-gold-400 lg:hidden"
            >
                <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        @else
            <div class="hidden items-center gap-3 lg:flex">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-white hover:text-gold-300">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-gold-500 px-4 py-2 text-sm font-semibold text-masjid-900 hover:bg-gold-400">Daftar</a>
            </div>
            <div class="flex items-center gap-2 lg:hidden">
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-gold-500 px-4 text-sm font-semibold text-masjid-900 hover:bg-gold-400">Masuk</a>
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    aria-controls="primary-navigation"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/25 text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-gold-400"
                >
                    <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>
        @endauth
    </div>

    <div id="primary-navigation" x-show="open" x-cloak x-transition class="absolute left-3 right-3 top-full z-50 rounded-b-xl border border-t-0 border-masjid-900/10 bg-white p-3 shadow-lg sm:left-auto sm:right-6 sm:w-[min(20rem,calc(100vw-3rem))] lg:hidden">
        @auth
            <p class="mb-2 truncate px-3 py-1 text-xs font-semibold text-slate-500">{{ $authenticatedUser->name }}</p>
            <div class="grid gap-1">
                <a href="{{ $portalRoute }}" @click="open = false" @class([
                    'rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                    'bg-masjid-50 text-masjid-900' => request()->routeIs('dashboard', 'admin.dashboard'),
                    'text-slate-600 hover:bg-masjid-50 hover:text-masjid-900' => ! request()->routeIs('dashboard', 'admin.dashboard'),
                ])>Dashboard</a>
                <a href="{{ route('profile.edit') }}" @click="open = false" @class([
                    'rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                    'bg-masjid-50 text-masjid-900' => request()->routeIs('profile.*'),
                    'text-slate-600 hover:bg-masjid-50 hover:text-masjid-900' => ! request()->routeIs('profile.*'),
                ])>Profil Saya</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-masjid-900 px-3 py-2.5 text-left text-sm font-semibold text-white transition hover:bg-masjid-800 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:ring-offset-2">Keluar</button>
                </form>
            </div>
        @else
            <div class="grid gap-1">
                <a href="{{ route('admin.login') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-masjid-50 hover:text-masjid-900">Login Pengurus</a>
                <a href="{{ route('register') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-masjid-50 hover:text-masjid-900">Daftar Jamaah</a>
            </div>
        @endauth
    </div>
</nav>

@auth
    @include('layouts.mobile-bottom-navigation')
@endauth
