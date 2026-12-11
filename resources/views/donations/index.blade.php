<x-app-layout>
    <x-slot name="title">Kelola Infaq - Sistem Informasi Masjid</x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-500">Portal Pengurus</p>
                <h1 class="mt-1 text-xl font-semibold leading-tight text-gray-800">Kelola Infaq</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-masjid-700 hover:text-masjid-900">
                Kembali ke dashboard
            </a>
        </div>
    </x-slot>

    <div class="admin-page-background min-h-[calc(100vh-8rem)] py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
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

            <section class="overflow-hidden border border-slate-200 border-t-4 border-t-masjid-800 bg-white shadow-sm sm:rounded-lg">
                <div class="flex flex-col gap-1 border-b border-gray-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="text-base font-medium text-gray-900">Daftar transaksi</h2>
                        <p class="mt-1 text-sm text-gray-500">Infaq yang tercatat dalam sistem.</p>
                    </div>
                    <p class="text-sm text-gray-500">
                        {{ number_format($donations->total(), 0, ',', '.') }} transaksi
                    </p>
                </div>

                @if ($donations->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-500 sm:px-6">Donatur</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-500 sm:px-6">Kategori</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500 sm:px-6">Nominal</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-500 sm:px-6">Metode</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-500 sm:px-6">Tanggal</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-500 sm:px-6">Status</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500 sm:px-6">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($donations as $donation)
                                    @php
                                        [$statusLabel, $statusClasses] = match ($donation->status) {
                                            'verified' => ['Terverifikasi', 'bg-green-100 text-green-800'],
                                            'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
                                            default => ['Menunggu', 'bg-amber-100 text-amber-800'],
                                        };
                                    @endphp
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-gray-900 sm:px-6">{{ $donation->donor_name }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600 sm:px-6">{{ $donation->category->name ?? 'Infaq' }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right text-sm tabular-nums text-gray-900 sm:px-6">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600 sm:px-6">{{ ucfirst($donation->payment_method) }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600 sm:px-6">{{ $donation->donated_at->format('d M Y, H:i') }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 sm:px-6">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses }}">{{ $statusLabel }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right text-sm sm:px-6">
                                            <div class="flex items-center justify-end gap-3">
                                                <a href="{{ route('donations.show', $donation) }}" class="font-medium text-masjid-700 hover:text-masjid-900">
                                                    Detail
                                                </a>
                                                <form method="POST" action="{{ route('donations.destroy', $donation) }}" onsubmit="return confirm('Yakin ingin menghapus riwayat infaq ini? Tindakan ini tidak dapat dibatalkan.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="font-medium text-red-700 hover:text-red-900">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-4 py-10 text-center sm:px-6">
                        <h3 class="text-sm font-medium text-gray-900">Belum ada transaksi infaq</h3>
                        <p class="mt-1 text-sm text-gray-500">Data transaksi akan tampil di sini.</p>
                    </div>
                @endif

                @if ($donations->hasPages())
                    <div class="border-t border-gray-200 px-4 py-3 sm:px-6">
                        {{ $donations->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
