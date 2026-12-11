<section>
    <header>
        <h2 class="font-display text-xl font-bold text-masjid-900">Keamanan Akun</h2>

        <p class="mt-1 text-sm leading-relaxed text-slate-500">Gunakan kata sandi yang kuat dan tidak digunakan pada akun lain.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Kata sandi saat ini" class="text-slate-700" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-2 block min-h-12 w-full rounded-xl border-slate-300 px-4 shadow-sm focus:border-masjid-700 focus:ring-masjid-700" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="Kata sandi baru" class="text-slate-700" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-2 block min-h-12 w-full rounded-xl border-slate-300 px-4 shadow-sm focus:border-masjid-700 focus:ring-masjid-700" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Konfirmasi kata sandi baru" class="text-slate-700" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-2 block min-h-12 w-full rounded-xl border-slate-300 px-4 shadow-sm focus:border-masjid-700 focus:ring-masjid-700" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-masjid-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-masjid-900 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:ring-offset-2">
                Perbarui kata sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-masjid-700"
                >Kata sandi berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
