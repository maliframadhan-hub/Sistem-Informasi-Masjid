<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 36px; }
        body { color: #1e293b; font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .receipt { border: 1px solid #d3ebdc; padding: 28px; }
        .header { border-bottom: 3px solid #146c43; padding-bottom: 18px; }
        .brand { color: #0b3d2e; font-size: 20px; font-weight: bold; margin: 0; }
        .subtitle { color: #64748b; font-size: 11px; margin: 5px 0 0; }
        .label { color: #146c43; font-size: 10px; font-weight: bold; letter-spacing: 1px; margin: 24px 0 8px; text-transform: uppercase; }
        .title { color: #0b3d2e; font-size: 20px; margin: 0 0 6px; }
        .number { color: #64748b; margin: 0 0 20px; }
        table { border-collapse: collapse; width: 100%; }
        td { border-top: 1px solid #d3ebdc; padding: 12px 0; }
        td:first-child { color: #64748b; width: 42%; }
        td:last-child { color: #1e293b; font-weight: bold; text-align: right; }
        .amount { background: #ecf6f0; border-left: 3px solid #c9a24b; margin-top: 22px; padding: 14px; }
        .amount-label { color: #64748b; font-size: 10px; margin: 0 0 5px; }
        .amount-value { color: #0b3d2e; font-size: 18px; font-weight: bold; margin: 0; }
        .footer { border-top: 1px solid #d3ebdc; color: #64748b; font-size: 10px; line-height: 1.6; margin-top: 28px; padding-top: 14px; }
    </style>
</head>
<body>
    <main class="receipt">
        <header class="header">
            <h1 class="brand">Masjid Ar-Raudhah</h1>
            <p class="subtitle">Kwitansi Infaq Digital</p>
        </header>

        <p class="label">Infaq terverifikasi</p>
        <h2 class="title">Terima kasih, {{ $donation->donor_name }}</h2>
        <p class="number">Nomor kwitansi: <strong>{{ $donation->receipt_number }}</strong></p>

        <table>
            <tr>
                <td>Kategori</td>
                <td>{{ $donation->category->name ?? 'Infaq' }}</td>
            </tr>
            <tr>
                <td>Metode pembayaran</td>
                <td>{{ match ($donation->payment_method) {
                    'cash' => 'Tunai',
                    'transfer' => 'Transfer bank',
                    'qris' => 'QRIS',
                    default => 'Lainnya',
                } }}</td>
            </tr>
            <tr>
                <td>Tanggal infaq</td>
                <td>{{ $donation->donated_at->format('d-m-Y H:i') }}</td>
            </tr>
        </table>

        <div class="amount">
            <p class="amount-label">Nominal infaq</p>
            <p class="amount-value">Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</p>
        </div>

        <footer class="footer">
            Kwitansi ini diterbitkan secara digital oleh Masjid Ar-Raudhah.
            Semoga Allah membalas kebaikan dan menjadikan infaq ini bermanfaat.
        </footer>
    </main>
</body>
</html>
