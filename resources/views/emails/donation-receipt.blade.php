<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Infaq - Masjid Ar-Raudhah</title>
</head>
<body style="margin:0;background-color:#f8f5ec;padding:24px;font-family:Arial,sans-serif;color:#1e293b;">
    <table role="presentation" style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse;background:#ffffff;">
        <tr>
            <td style="padding:24px;border-bottom:3px solid #146c43;">
                <h1 style="margin:0;font-size:20px;color:#0b3d2e;">Masjid Ar-Raudhah</h1>
                <p style="margin:6px 0 0;color:#64748b;font-size:14px;">Kwitansi Infaq Digital</p>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0;color:#146c43;font-size:13px;font-weight:bold;text-transform:uppercase;">Infaq terverifikasi</p>
                <h2 style="margin:8px 0 0;font-size:22px;color:#0b3d2e;">Terima kasih, {{ $donation->donor_name }}</h2>
                <p style="margin:8px 0 20px;color:#64748b;font-size:14px;">
                    Nomor kwitansi: <strong style="color:#1e293b;">{{ $donation->receipt_number }}</strong>
                </p>
                <p style="margin:0 0 16px;color:#475569;font-size:14px;">
                    Lampiran email ini berisi kwitansi dalam format PDF.
                </p>

                <table role="presentation" style="width:100%;border-collapse:collapse;font-size:14px;">
                    <tr>
                        <td style="padding:10px 0;border-top:1px solid #d3ebdc;color:#64748b;">Kategori</td>
                        <td style="padding:10px 0;border-top:1px solid #e5e7eb;text-align:right;font-weight:bold;">{{ $donation->category->name ?? 'Infaq' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;border-top:1px solid #d3ebdc;color:#64748b;">Nominal</td>
                        <td style="padding:10px 0;border-top:1px solid #e5e7eb;text-align:right;font-weight:bold;">Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;border-top:1px solid #d3ebdc;color:#64748b;">Metode pembayaran</td>
                        <td style="padding:10px 0;border-top:1px solid #e5e7eb;text-align:right;">{{ match ($donation->payment_method) {
                            'cash' => 'Tunai',
                            'transfer' => 'Transfer bank',
                            'qris' => 'QRIS',
                            default => 'Lainnya',
                        } }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;border-top:1px solid #d3ebdc;color:#64748b;">Tanggal infaq</td>
                        <td style="padding:10px 0;border-top:1px solid #e5e7eb;text-align:right;">{{ $donation->donated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>

                <p style="margin:24px 0;text-align:center;">
                    <a href="{{ $receiptUrl }}" style="display:inline-block;padding:12px 20px;background:#0f5132;color:#ffffff;text-decoration:none;font-weight:bold;">
                        Buka / cetak kwitansi
                    </a>
                </p>
                <p style="margin:0;color:#64748b;font-size:13px;line-height:1.6;">
                    Tautan kwitansi berlaku selama satu tahun. Semoga Allah membalas kebaikan Anda.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
