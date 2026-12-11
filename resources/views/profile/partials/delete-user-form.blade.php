<section class="space-y-5">
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-700">Zona tindakan</p>
        <h2 class="mt-1 text-lg font-bold text-red-950">
            Hapus Akun
        </h2>

        <p class="mt-1 max-w-2xl text-sm leading-relaxed text-slate-600">
            Penghapusan akun bersifat permanen. Pastikan Anda sudah menyimpan informasi yang masih diperlukan sebelum melanjutkan.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Hapus akun') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-slate-900">
                Apakah Anda yakin ingin menghapus akun?
            </h2>

            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                Semua data akun akan dihapus secara permanen. Masukkan kata sandi untuk mengonfirmasi tindakan ini.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Kata sandi" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block min-h-12 w-full rounded-xl border-slate-300 px-4 shadow-sm focus:border-masjid-700 focus:ring-masjid-700"
                    placeholder="Masukkan kata sandi"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')" class="rounded-lg border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-masjid-50 focus:ring-gold-400">
                    Batal
                </x-secondary-button>

                <x-danger-button class="ms-3 rounded-lg px-4 py-2.5 text-xs font-semibold focus:ring-red-400">
                    Hapus akun
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
