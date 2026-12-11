<section>
    <header>
        <h2 class="font-display text-xl font-bold text-masjid-900">Informasi Profil</h2>

        <p class="mt-1 text-sm leading-relaxed text-slate-500">Perbarui nama dan alamat email yang digunakan pada akun Anda.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama lengkap" class="text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-2 block min-h-12 w-full rounded-xl border-slate-300 px-4 shadow-sm focus:border-masjid-700 focus:ring-masjid-700" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat email" class="text-slate-700" />
            <x-text-input id="email" name="email" type="email" class="mt-2 block min-h-12 w-full rounded-xl border-slate-300 px-4 shadow-sm focus:border-masjid-700 focus:ring-masjid-700" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-3 text-sm leading-relaxed text-amber-800">
                        Email Anda belum diverifikasi.

                        <button form="send-verification" class="mt-1 font-semibold text-masjid-800 underline underline-offset-4 hover:text-masjid-900 focus:outline-none focus:ring-2 focus:ring-gold-400">
                            Kirim ulang tautan verifikasi
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-700">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-masjid-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-masjid-900 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:ring-offset-2">
                Simpan perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-masjid-700"
                >Perubahan profil tersimpan.</p>
            @endif
        </div>
    </form>
</section>
