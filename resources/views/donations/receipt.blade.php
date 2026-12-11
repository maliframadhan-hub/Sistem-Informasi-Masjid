<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Kwitansi {{ $donation->receipt_number }} - Masjid Ar-Raudhah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .print-hidden { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body @class([
    'min-h-screen bg-ivory px-4 py-8 text-slate-800 sm:py-12',
    'pb-28 lg:pb-12' => auth()->check(),
])>
    <main class="mx-auto max-w-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
        <header class="flex items-center gap-4 border-b border-masjid-100 pb-6">
            <img src="{{ asset('images/masjid-ar-raudhah.png') }}" alt="Logo Masjid Ar-Raudhah" class="h-14 w-14 object-contain">
            <div>
                <h1 class="font-semibold text-masjid-900">Masjid Ar-Raudhah</h1>
                <p class="text-sm text-slate-500">Kwitansi Infaq Digital</p>
            </div>
        </header>

        <section class="py-7">
            <p class="text-sm font-semibold uppercase tracking-wider text-masjid-700">Kwitansi terverifikasi</p>
            <h2 class="mt-2 text-2xl font-bold text-masjid-900">Terima kasih atas infaq Anda</h2>
            <p class="mt-2 text-sm text-slate-500">Nomor kwitansi: <span class="font-semibold text-slate-800">{{ $donation->receipt_number }}</span></p>

            <dl class="mt-7 divide-y divide-slate-100 border-y border-slate-100">
                <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 py-4">
                    <dt class="text-sm text-slate-500">Nama jamaah</dt>
                    <dd class="min-w-0 max-w-[65%] break-words text-right text-sm font-semibold">{{ $donation->donor_name }}</dd>
                </div>
                <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 py-4">
                    <dt class="text-sm text-slate-500">Kategori</dt>
                    <dd class="min-w-0 max-w-[65%] break-words text-right text-sm font-semibold">{{ $donation->category->name ?? 'Infaq' }}</dd>
                </div>
                <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 py-4">
                    <dt class="text-sm text-slate-500">Nominal</dt>
                    <dd class="min-w-0 max-w-[65%] break-words text-right text-sm font-semibold">Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</dd>
                </div>
                <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 py-4">
                    <dt class="text-sm text-slate-500">Metode pembayaran</dt>
                    <dd class="min-w-0 max-w-[65%] break-words text-right text-sm font-semibold">
                        @if ($donation->payment_method === 'cash')
                            Tunai
                        @elseif ($donation->payment_method === 'transfer')
                            Transfer bank
                        @elseif ($donation->payment_method === 'qris')
                            QRIS
                        @else
                            Lainnya
                        @endif
                    </dd>
                </div>
                <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 py-4">
                    <dt class="text-sm text-slate-500">Tanggal infaq</dt>
                    <dd class="min-w-0 max-w-[65%] break-words text-right text-sm font-semibold">{{ $donation->donated_at->format('d-m-Y H:i') }}</dd>
                </div>
            </dl>
        </section>

        <footer class="border-t border-masjid-100 pt-5 text-sm leading-relaxed text-slate-500">
            Semoga Allah membalas kebaikan dan menjadikan infaq ini bermanfaat. Kwitansi ini diterbitkan secara digital oleh Masjid Ar-Raudhah.
        </footer>

        <button type="button" onclick="window.print()" class="print-hidden mt-6 rounded-lg bg-masjid-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-masjid-900">
            Cetak / Simpan PDF
        </button>
    </main>
    @include('layouts.mobile-bottom-navigation')
</body>
</html>
