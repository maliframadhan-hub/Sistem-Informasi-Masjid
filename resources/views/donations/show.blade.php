<x-app-layout>
    <x-slot name="title">Detail Infaq - Sistem Informasi Masjid</x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-500">Kelola Infaq</p>
                <h1 class="mt-1 text-xl font-semibold leading-tight text-gray-800">Detail Infaq</h1>
            </div>
            <a href="{{ route('donations.index') }}" class="text-sm font-medium text-masjid-700 hover:text-masjid-900">
                Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="admin-page-background min-h-[calc(100vh-8rem)] py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status" class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('warning'))
                <div role="status" class="rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    {{ session('warning') }}
                </div>
            @endif

            @php
                [$statusLabel, $statusClasses] = match ($donation->status) {
                    'verified' => ['Terverifikasi', 'bg-green-100 text-green-800'],
                    'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
                    default => ['Menunggu verifikasi', 'bg-amber-100 text-amber-800'],
                };
            @endphp

            <section class="overflow-hidden border border-slate-200 border-t-4 border-t-masjid-800 bg-white shadow-sm sm:rounded-lg">
                <div class="flex flex-col gap-3 border-b border-gray-200 px-4 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
                    <div class="min-w-0">
                        <p class="text-sm text-gray-500">{{ $donation->donated_at->format('d M Y, H:i') }}</p>
                        <h2 class="mt-1 break-words text-lg font-medium text-gray-900">{{ $donation->donor_name }}</h2>
                    </div>
                    <span class="inline-flex w-fit shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="border-b border-gray-200 bg-gray-50 px-4 py-4 sm:px-6">
                    <p class="text-sm text-gray-500">Nominal infaq</p>
                    <p class="mt-1 text-xl font-semibold tabular-nums text-gray-900">
                        Rp {{ number_format($donation->amount, 0, ',', '.') }}
                    </p>
                </div>

                <dl class="grid grid-cols-1 divide-y divide-gray-200 px-4 sm:grid-cols-2 sm:divide-y-0 sm:gap-x-8 sm:px-6">
                    <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                        <dt class="text-sm text-gray-500">Kategori</dt>
                        <dd class="mt-1 break-words text-sm font-medium text-gray-900">{{ $donation->category->name ?? 'Infaq' }}</dd>
                    </div>
                    <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                        <dt class="text-sm text-gray-500">Metode pembayaran</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">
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
                    <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                        <dt class="text-sm text-gray-500">Email</dt>
                        <dd class="mt-1 break-all text-sm text-gray-900">{{ $donation->donor_email ?: '-' }}</dd>
                    </div>
                    <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                        <dt class="text-sm text-gray-500">Telepon</dt>
                        <dd class="mt-1 break-words text-sm text-gray-900">{{ $donation->donor_phone ?: '-' }}</dd>
                    </div>
                    <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                        <dt class="text-sm text-gray-500">Kode bukti</dt>
                        <dd class="mt-1 break-words text-sm text-gray-900">{{ $donation->receipt_code ?: '-' }}</dd>
                    </div>
                    @if ($donation->status === 'verified')
                        <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                            <dt class="text-sm text-gray-500">Nomor kwitansi</dt>
                            <dd class="mt-1 break-words text-sm text-gray-900">{{ $donation->receipt_number ?: '-' }}</dd>
                        </div>
                        <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                            <dt class="text-sm text-gray-500">Status email</dt>
                            <dd class="mt-1 break-words text-sm text-gray-900">
                                {{ $donation->receipt_email_sent_at ? 'Email dikirim pada '.$donation->receipt_email_sent_at->format('d M Y, H:i') : 'Belum terkirim' }}
                            </dd>
                        </div>
                        <div class="min-w-0 py-4 sm:border-b sm:border-gray-200">
                            <dt class="text-sm text-gray-500">Status WhatsApp</dt>
                            <dd class="mt-1 break-words text-sm text-gray-900">
                                {{ $donation->receipt_sent_at ? 'Pengiriman diterima Twilio pada '.$donation->receipt_sent_at->format('d M Y, H:i') : 'Belum terkirim' }}
                            </dd>
                        </div>
                    @endif
                    <div class="min-w-0 py-4 sm:col-span-2">
                        <dt class="text-sm text-gray-500">Catatan</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm leading-relaxed text-gray-900">{{ $donation->notes ?: '-' }}</dd>
                    </div>
                </dl>

                @if ($donation->status === 'verified')
                    <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <a href="{{ $receiptUrl }}" target="_blank" rel="noopener" class="text-sm font-medium text-masjid-700 hover:text-masjid-900">
                            Lihat / cetak kwitansi digital
                        </a>
                        <form method="POST" action="{{ route('donations.sendReceipt', $donation) }}">
                            @csrf
                            <button type="submit" class="inline-flex min-h-10 w-full items-center justify-center rounded-md bg-masjid-700 px-4 py-2 text-sm font-medium text-white hover:bg-masjid-800 focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 sm:w-auto">
                                {{ $donation->receipt_email_sent_at || $donation->receipt_sent_at ? 'Kirim ulang kwitansi' : 'Kirim kwitansi' }} ke Gmail & WhatsApp
                            </button>
                        </form>
                    </div>
                @endif

                @if ($donation->status === 'pending')
                    <div class="flex flex-col gap-4 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <p class="text-sm text-gray-600">Pastikan data transaksi sudah sesuai sebelum mengubah status.</p>
                        <div class="flex flex-col-reverse gap-2 sm:flex-row">
                            <button type="button" x-data x-on:click="$dispatch('open-modal', 'reject-infaq')" class="inline-flex min-h-10 items-center justify-center rounded-md border border-red-300 bg-white px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                Tolak infaq
                            </button>
                            <button type="button" x-data x-on:click="$dispatch('open-modal', 'verify-infaq')" class="inline-flex min-h-10 items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                Verifikasi infaq
                            </button>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>

    @if ($donation->status === 'pending')
        <x-modal name="verify-infaq" maxWidth="md" focusable>
            <form method="POST" action="{{ route('donations.updateStatus', $donation) }}" class="p-6 sm:p-7">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="verified">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Konfirmasi verifikasi</p>
                <h2 class="mt-2 text-lg font-medium text-gray-900">Verifikasi infaq ini?</h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Status transaksi atas nama <span class="font-medium text-gray-900">{{ $donation->donor_name }}</span>
                    dengan nominal <span class="font-medium text-gray-900">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                    akan diubah menjadi terverifikasi.
                </p>
                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" x-on:click="$dispatch('close')" class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-md bg-masjid-700 px-4 py-2 text-sm font-medium text-white hover:bg-masjid-800">Ya, verifikasi</button>
                </div>
            </form>
        </x-modal>

        <x-modal name="reject-infaq" maxWidth="md" focusable>
            <form method="POST" action="{{ route('donations.updateStatus', $donation) }}" class="p-6 sm:p-7">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="rejected">
                <p class="text-xs font-semibold uppercase tracking-wide text-red-700">Konfirmasi penolakan</p>
                <h2 class="mt-2 text-lg font-medium text-gray-900">Tolak infaq ini?</h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Status transaksi atas nama <span class="font-medium text-gray-900">{{ $donation->donor_name }}</span>
                    dengan nominal <span class="font-medium text-gray-900">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                    akan diubah menjadi ditolak.
                </p>
                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" x-on:click="$dispatch('close')" class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-md bg-red-700 px-4 py-2 text-sm font-medium text-white hover:bg-red-800">Ya, tolak infaq</button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
