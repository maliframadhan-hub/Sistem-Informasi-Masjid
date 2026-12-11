<x-app-layout>
    <x-slot name="title">Profil - Sistem Informasi Masjid</x-slot>

    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-masjid-700">Portal {{ $user->role === 'admin' ? 'Pengurus' : 'Jamaah' }}</p>
            <h2 class="mt-1 font-display text-2xl font-bold leading-tight text-masjid-900 sm:text-3xl">Profil Saya</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola informasi akun dan keamanan Anda.</p>
        </div>
    </x-slot>

    <div class="min-h-[calc(100vh-4rem)] bg-gradient-to-b from-ivory via-white to-masjid-50 px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <div class="mx-auto max-w-5xl space-y-6 sm:space-y-8">
            <section class="overflow-hidden rounded-2xl border border-masjid-900/10 bg-gradient-to-br from-masjid-900 via-masjid-800 to-masjid-900 text-white shadow-lg">
                <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:p-8">
                    <div aria-hidden="true" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-gold-300/60 bg-gold-300 text-2xl font-bold text-masjid-900 ring-4 ring-white/10 sm:h-20 sm:w-20 sm:text-3xl">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-gold-300">Akun {{ $user->role === 'admin' ? 'pengurus' : 'jamaah' }}</p>
                        <h3 class="mt-1 break-words font-display text-2xl font-bold sm:text-3xl">{{ $user->name }}</h3>
                        <p class="mt-2 break-all text-sm text-masjid-100">{{ $user->email }}</p>
                    </div>
                    <div class="sm:ml-auto sm:self-start">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-masjid-50">
                            <span aria-hidden="true" @class([
                                'h-2 w-2 rounded-full',
                                'bg-emerald-300' => $user->email_verified_at,
                                'bg-gold-300' => ! $user->email_verified_at,
                            ])></span>
                            {{ $user->email_verified_at ? 'Email terverifikasi' : 'Email belum terverifikasi' }}
                        </span>
                    </div>
                </div>
            </section>

            <div class="grid items-start gap-5 lg:grid-cols-2 lg:gap-6">
                <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-shadow hover:shadow-md sm:p-7">
                    @include('profile.partials.update-profile-information-form')
                </section>

                <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-shadow hover:shadow-md sm:p-7">
                    @include('profile.partials.update-password-form')
                </section>
            </div>

            <section class="rounded-2xl border border-red-200 bg-red-50/40 p-5 shadow-sm sm:p-7">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>
