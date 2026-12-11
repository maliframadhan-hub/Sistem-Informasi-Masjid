<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/masjid-ar-raudhah.png') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Tunaikan Infaq - Masjid Ar-Raudhah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
                        masjid: { 50: '#ecf6f0', 100: '#d3ebdc', 600: '#198754', 700: '#146c43', 800: '#0f5132', 900: '#0b3d2e' },
                        gold: { 300: '#e6d29a', 400: '#d9b866', 500: '#c9a24b', 600: '#a8842f' },
                        ivory: '#f8f5ec',
                    },
                },
            },
        };
    </script>
    <style>
        .islamic-pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Cg fill='none' stroke='%23c9a24b' stroke-opacity='.22'%3E%3Crect x='14' y='14' width='32' height='32'/%3E%3Crect x='14' y='14' width='32' height='32' transform='rotate(45 30 30)'/%3E%3Ccircle cx='30' cy='30' r='7'/%3E%3C/g%3E%3C/svg%3E");
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid #c9a24b;
            outline-offset: 2px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-ivory font-sans text-slate-800">
    @php($currentUser = auth()->user())
    @php($dashboardUrl = $currentUser && $currentUser->role === 'admin' ? route('admin.dashboard') : route('dashboard'))

    <header @class([
        'border-b border-masjid-900 bg-masjid-900 text-white',
        'hidden lg:block' => auth()->check(),
    ])>
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ $currentUser ? $dashboardUrl : route('login') }}" class="flex min-w-0 items-center gap-3">
                <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-12 w-12 shrink-0 object-contain">
                <span class="min-w-0">
                    <span class="block truncate font-display text-lg font-bold leading-tight text-white sm:text-xl">Masjid Ar-Raudhah</span>
                    <span class="block text-xs text-gold-300">Sistem Informasi Masjid</span>
                </span>
            </a>
            <a href="{{ $dashboardUrl }}" class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-lg border border-white/30 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white/10 sm:px-4">
                <span class="hidden sm:inline">Kembali ke portal</span>
                <span class="sm:hidden">Kembali</span>
            </a>
        </div>
    </header>

    <main @class([
        'mx-auto grid w-full max-w-7xl gap-8 px-4 py-8 sm:px-6 sm:py-12 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:px-8',
        'pb-28 lg:pb-12' => auth()->check(),
    ])>
        <section class="flex flex-col justify-between rounded-2xl bg-masjid-900 p-6 text-white shadow-lg islamic-pattern sm:p-8 lg:min-h-[620px]">
            <div>
                <p class="font-display text-2xl text-gold-300" dir="rtl" lang="ar">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                <p class="mt-8 text-sm font-semibold uppercase tracking-[0.16em] text-gold-300">Berbagi untuk sesama</p>
                <h1 class="mt-3 font-display text-4xl font-bold leading-tight sm:text-5xl">Tunaikan Infaq</h1>
                <p class="mt-4 max-w-lg leading-relaxed text-masjid-100">
                    Salurkan infaq untuk mendukung kegiatan dan pelayanan Masjid Ar-Raudhah. Setiap kontribusi Anda sangat berarti.
                </p>
                <div class="mt-6 text-center">
                    <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-gold-300">MASJID AR RAUDHAH</h2>
                    <figure class="mx-auto mt-3 w-full max-w-[280px] overflow-hidden rounded-2xl bg-white p-2 shadow-xl">
                        <img
                            src="{{ asset('images/qris-masjid-ar-raudhah.png') }}"
                            alt="QRIS untuk pembayaran infaq Masjid Ar-Raudhah"
                            class="block h-auto w-full rounded-xl"
                        >
                    </figure>
                    <p class="mx-auto mt-3 max-w-sm text-xs leading-relaxed text-masjid-100">
                        Gunakan kode ini jika memilih metode QRIS. Nama penerima yang tampil pada aplikasi pembayaran mengikuti data merchant QRIS.
                    </p>
                </div>
            </div>

            <div class="mt-10 rounded-xl border border-white/15 bg-white/5 p-5">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-6 w-6 shrink-0 text-gold-300" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3 19 6v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <div>
                        <p class="font-semibold">Aman dan tercatat</p>
                        <p class="mt-1 text-sm leading-relaxed text-masjid-100">Informasi infaq Anda akan tersimpan untuk membantu pengurus mengelola dan memverifikasi transaksi.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-masjid-100 bg-white p-5 shadow-sm sm:p-8">
            <div class="mb-6">
                <p class="text-sm font-semibold text-masjid-700">Formulir infaq</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-masjid-900 sm:text-3xl">Lengkapi informasi</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Isi data berikut untuk mencatat infaq Anda.</p>
            </div>

            @if (session('success'))
                <div role="status" class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    Mohon periksa kembali data yang Anda masukkan.
                </div>
            @endif

            <form method="POST" action="{{ route('donations.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="donation_category_id" class="mb-2 block text-sm font-semibold text-slate-700">Kategori infaq <span class="text-red-600">*</span></label>
                    <select id="donation_category_id" name="donation_category_id" required aria-invalid="{{ $errors->has('donation_category_id') ? 'true' : 'false' }}" class="block min-h-12 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-masjid-600 focus:ring-masjid-600">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('donation_category_id') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('donation_category_id') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="donor_name" class="mb-2 block text-sm font-semibold text-slate-700">Nama lengkap <span class="text-red-600">*</span></label>
                    <input id="donor_name" type="text" name="donor_name" value="{{ old('donor_name', optional($currentUser)->name) }}" autocomplete="name" maxlength="255" required aria-invalid="{{ $errors->has('donor_name') ? 'true' : 'false' }}" class="block min-h-12 w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-masjid-600 focus:ring-masjid-600">
                    @error('donor_name') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="donor_email" class="mb-2 block text-sm font-semibold text-slate-700">Email untuk kwitansi <span class="text-red-600">*</span></label>
                        <input id="donor_email" type="email" name="donor_email" value="{{ old('donor_email', optional($currentUser)->email) }}" autocomplete="email" required aria-invalid="{{ $errors->has('donor_email') ? 'true' : 'false' }}" class="block min-h-12 w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-masjid-600 focus:ring-masjid-600">
                        <p class="mt-1.5 text-xs text-slate-500">Kwitansi akan dikirim ke alamat email ini setelah infaq diverifikasi.</p>
                        @error('donor_email') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="donor_phone" class="mb-2 block text-sm font-semibold text-slate-700">Nomor WhatsApp <span class="text-red-600">*</span></label>
                        <input id="donor_phone" type="tel" name="donor_phone" value="{{ old('donor_phone') }}" autocomplete="tel" maxlength="20" required aria-invalid="{{ $errors->has('donor_phone') ? 'true' : 'false' }}" class="block min-h-12 w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-masjid-600 focus:ring-masjid-600">
                        @error('donor_phone') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="amount" class="mb-2 block text-sm font-semibold text-slate-700">Nominal (Rp) <span class="text-red-600">*</span></label>
                        <div class="flex min-h-12 overflow-hidden rounded-xl border border-slate-300 shadow-sm focus-within:border-masjid-600 focus-within:ring-1 focus-within:ring-masjid-600">
                            <span class="flex items-center border-r border-slate-200 bg-slate-50 px-3 text-sm font-semibold text-slate-500">Rp</span>
                            <input id="amount" type="number" name="amount" value="{{ old('amount') }}" min="1" step="1" inputmode="numeric" required aria-invalid="{{ $errors->has('amount') ? 'true' : 'false' }}" class="min-w-0 flex-1 border-0 px-3 py-3 text-sm shadow-none focus:ring-0">
                        </div>
                        @error('amount') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="payment_method" class="mb-2 block text-sm font-semibold text-slate-700">Metode pembayaran <span class="text-red-600">*</span></label>
                        <select id="payment_method" name="payment_method" required aria-invalid="{{ $errors->has('payment_method') ? 'true' : 'false' }}" class="block min-h-12 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-masjid-600 focus:ring-masjid-600">
                            <option value="">Pilih metode</option>
                            @foreach (['cash' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('payment_method') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">Catatan <span class="text-slate-400">(opsional)</span></label>
                    <textarea id="notes" name="notes" rows="3" aria-invalid="{{ $errors->has('notes') ? 'true' : 'false' }}" class="block w-full resize-y rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-masjid-600 focus:ring-masjid-600">{{ old('notes') }}</textarea>
                    @error('notes') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-masjid-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-masjid-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14m-7-7h14"/>
                    </svg>
                    Kirim data
                </button>
                <p class="text-center text-xs leading-relaxed text-slate-500">Pastikan nominal dan metode pembayaran sudah sesuai sebelum mengirim.</p>
            </form>
        </section>
    </main>
    @include('layouts.mobile-bottom-navigation')
</body>
</html>
