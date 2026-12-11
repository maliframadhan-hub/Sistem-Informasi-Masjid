<?php

namespace App\Http\Controllers;

use App\Mail\DonationReceiptMail;
use App\Models\Donation;
use App\Models\DonationCategory;
use Carbon\Carbon;
use Dompdf\Exception as DomPdfException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class DonationController extends Controller
{
    // Halaman form sumbangan
    public function create()
    {
        $categories = DonationCategory::all();

        return view('donations.create', compact('categories'));
    }

    // Simpan sumbangan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'donation_category_id' => 'required|exists:donation_categories,id',
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email|max:255',
            'donor_phone' => ['required', 'string', 'max:20', 'regex:/^(?=.*\d)[+0-9().\-\s]+$/'],
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer,qris,other',
            'receipt_code' => 'nullable|string|max:255|unique:donations',
            'notes' => 'nullable|string',
        ]);

        Donation::create($validated);

        return redirect()->route('donations.create')
            ->with('success', 'Terima kasih! Sumbangan Anda telah diterima.');
    }

    // Daftar sumbangan untuk admin
    public function index()
    {
        $donations = Donation::with('category')
            ->latest('donated_at')
            ->paginate(15);

        return view('donations.index', compact('donations'));
    }

    // Detail sumbangan untuk admin
    public function show(Donation $donation)
    {
        $receiptUrl = $donation->status === 'verified'
            ? URL::temporarySignedRoute(
                'donations.receipt',
                now()->addYear(),
                ['donation' => $donation]
            )
            : null;

        return view('donations.show', compact('donation', 'receiptUrl'));
    }

    // Update status sumbangan untuk admin
    public function updateStatus(Request $request, Donation $donation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,verified,rejected',
        ]);

        $wasVerified = $donation->status === 'verified';
        $donation->update($validated);

        if ($validated['status'] === 'verified' && ! $wasVerified) {
            return $this->deliverReceipt($donation);
        }

        return redirect()->back()->with(
            'success',
            'Status sumbangan diperbarui.'
        );
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('donations.index')
            ->with('success', 'Riwayat infaq jamaah berhasil dihapus.');
    }

    public function sendReceipt(Donation $donation)
    {
        abort_unless($donation->status === 'verified', 404);

        return $this->deliverReceipt($donation);
    }

    public function receipt(Donation $donation)
    {
        abort_unless($donation->status === 'verified', 404);

        $donation->loadMissing('category');

        return view('donations.receipt', compact('donation'));
    }

    private function deliverReceipt(Donation $donation)
    {
        $donation->loadMissing('category');

        $receiptUrl = URL::temporarySignedRoute(
            'donations.receipt',
            now()->addYear(),
            ['donation' => $donation]
        );
        $accountSid = config('services.twilio.account_sid');
        $authToken = config('services.twilio.auth_token');
        $whatsappFrom = config('services.twilio.whatsapp_from');
        $contentSid = config('services.twilio.whatsapp_content_sid');
        $sentChannels = [];
        $deliveryErrors = [];

        if (! $donation->donor_email) {
            $deliveryErrors[] = 'Alamat email jamaah belum tersedia.';
        } elseif (config('mail.default') === 'log') {
            $deliveryErrors[] = 'Email belum dikirim karena MAIL_MAILER masih menggunakan log. Konfigurasikan SMTP terlebih dahulu.';
        } else {
            try {
                Mail::to($donation->donor_email)->send(new DonationReceiptMail($donation, $receiptUrl));

                if (Schema::hasColumn('donations', 'receipt_email_sent_at')) {
                    $donation->forceFill(['receipt_email_sent_at' => now()])->save();
                }

                $sentChannels[] = 'Gmail';
            } catch (DomPdfException|TransportExceptionInterface|\InvalidArgumentException $exception) {
                Log::error('Email receipt delivery failed.', [
                    'donation_id' => $donation->id,
                    'exception' => $exception,
                ]);

                $deliveryErrors[] = 'Email gagal dikirim. Periksa konfigurasi SMTP.';
            }
        }

        if (! $donation->donor_phone) {
            $deliveryErrors[] = 'Nomor WhatsApp jamaah belum tersedia.';
        } elseif (! $accountSid || ! $authToken || ! $whatsappFrom || ! $contentSid) {
            $deliveryErrors[] = 'WhatsApp belum dikirim karena konfigurasi Twilio belum lengkap.';
        } else {
            try {
                $recipient = $this->whatsappRecipient($donation->donor_phone);

                Http::asForm()
                    ->withBasicAuth($accountSid, $authToken)
                    ->timeout(15)
                    ->post("https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json", [
                        'From' => $whatsappFrom,
                        'To' => $recipient,
                        'ContentSid' => $contentSid,
                        'ContentVariables' => json_encode([
                            '1' => $donation->donor_name,
                            '2' => $donation->receipt_number,
                            '3' => 'Rp '.number_format((float) $donation->amount, 0, ',', '.'),
                            '4' => $donation->category->name ?? 'Infaq',
                            '5' => $donation->donated_at->format('d-m-Y H:i'),
                            '6' => $receiptUrl,
                        ], JSON_THROW_ON_ERROR),
                    ])
                    ->throw();

                if (Schema::hasColumn('donations', 'receipt_sent_at')) {
                    $donation->forceFill(['receipt_sent_at' => now()])->save();
                }

                $sentChannels[] = 'WhatsApp';
            } catch (ConnectionException|RequestException|\InvalidArgumentException|\JsonException $exception) {
                Log::error('WhatsApp receipt delivery failed.', [
                    'donation_id' => $donation->id,
                    'exception' => $exception,
                ]);

                $deliveryErrors[] = 'WhatsApp gagal dikirim. Periksa konfigurasi atau koneksi Twilio.';
            }
        }

        if ($sentChannels && $deliveryErrors) {
            return redirect()->back()->with(
                'warning',
                'Kwitansi berhasil dikirim ke '.implode(' dan ', $sentChannels).', tetapi '.implode(' ', $deliveryErrors)
            );
        }

        if ($sentChannels) {
            return redirect()->back()->with('success', 'Kwitansi berhasil dikirim ke '.implode(' dan ', $sentChannels).'.');
        }

        return redirect()->back()->with('error', 'Kwitansi belum berhasil dikirim. '.implode(' ', $deliveryErrors));
    }

    private function whatsappRecipient(string $phone): string
    {
        if (preg_match('/^[+\d\s().-]+$/', $phone) !== 1) {
            throw new \InvalidArgumentException('Nomor WhatsApp donatur tidak valid.');
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        if (preg_match('/^[1-9]\d{7,14}$/', $digits) !== 1) {
            throw new \InvalidArgumentException('Nomor WhatsApp donatur tidak valid.');
        }

        return 'whatsapp:+'.$digits;
    }

    // Dashboard Admin
    public function adminDashboard(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));
        $monthValidator = validator(['month' => $month], [
            'month' => ['required', 'date_format:Y-m'],
        ]);

        if ($monthValidator->fails()) {
            return redirect()->route('admin.dashboard')
                ->withErrors($monthValidator);
        }

        [$monthStart, $monthEnd] = $this->monthBounds($month);
        $monthlyRecap = $this->monthlyRecap($monthStart, $monthEnd);
        $monthlySummary = [
            'transactions' => $monthlyRecap->sum('transaction_count'),
            'amount' => $monthlyRecap->sum(fn (DonationCategory $category) => (float) $category->total_amount),
            'verified_amount' => $monthlyRecap->sum(fn (DonationCategory $category) => (float) $category->verified_amount),
            'pending_amount' => $monthlyRecap->sum(fn (DonationCategory $category) => (float) $category->pending_amount),
            'rejected_amount' => $monthlyRecap->sum(fn (DonationCategory $category) => (float) $category->rejected_amount),
        ];

        // Jumlah seluruh transaksi
        $totalDonations = Donation::count();

        // Jumlah berdasarkan status
        $pendingDonations = Donation::where('status', 'pending')->count();

        $verifiedDonations = Donation::where('status', 'verified')->count();

        $rejectedDonations = Donation::where('status', 'rejected')->count();

        // Total nominal seluruh sumbangan
        $totalAmount = Donation::sum('amount');

        // Total nominal sumbangan yang sudah diverifikasi
        $verifiedAmount = Donation::where('status', 'verified')
            ->sum('amount');

        // Jumlah berdasarkan metode pembayaran
        $cashDonations = Donation::where('payment_method', 'cash')->count();

        $transferDonations = Donation::where('payment_method', 'transfer')->count();

        $qrisDonations = Donation::where('payment_method', 'qris')->count();

        $otherDonations = Donation::where('payment_method', 'other')->count();

        // Sumbangan terbaru
        $latestDonations = Donation::with('category')
            ->latest('donated_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalDonations',
            'pendingDonations',
            'verifiedDonations',
            'rejectedDonations',
            'totalAmount',
            'verifiedAmount',
            'cashDonations',
            'transferDonations',
            'qrisDonations',
            'otherDonations',
            'latestDonations',
            'month',
            'monthlyRecap',
            'monthlySummary'
        ));
    }

    public function exportMonthlyRecap(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);
        [$monthStart, $monthEnd] = $this->monthBounds($validated['month']);
        $monthlyRecap = $this->monthlyRecap($monthStart, $monthEnd);

        return response()->streamDownload(function () use ($monthlyRecap, $validated): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuat file rekap.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Rekap Infaq dan Sedekah', $validated['month']], ';', '"', '\\');
            fputcsv($output, [
                'Kategori',
                'Jumlah Transaksi',
                'Total Nominal',
                'Nominal Terverifikasi',
                'Nominal Menunggu',
                'Nominal Ditolak',
            ], ';', '"', '\\');

            foreach ($monthlyRecap as $category) {
                $name = $category->name;

                if (preg_match('/^[=+\-@]/u', $name) === 1) {
                    $name = "'".$name;
                }

                fputcsv($output, [
                    $name,
                    $category->transaction_count,
                    (float) $category->total_amount,
                    (float) $category->verified_amount,
                    (float) $category->pending_amount,
                    (float) $category->rejected_amount,
                ], ';', '"', '\\');
            }

            fclose($output);
        }, "rekap-infaq-sedekah-{$validated['month']}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function resetMonthlyDonations(Request $request)
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);
        [$monthStart, $monthEnd] = $this->monthBounds($validated['month']);

        $deletedCount = DB::transaction(fn () => Donation::query()
            ->whereBetween('donated_at', [$monthStart, $monthEnd])
            ->delete());

        return redirect()->route('admin.dashboard', ['month' => $validated['month']])
            ->with('success', "{$deletedCount} transaksi bulan {$validated['month']} berhasil dihapus.");
    }

    /**
     * @return array{Carbon, Carbon}
     */
    private function monthBounds(string $month): array
    {
        $start = Carbon::createFromFormat('!Y-m', $month);

        return [$start, $start->copy()->endOfMonth()];
    }

    private function monthlyRecap(Carbon $monthStart, Carbon $monthEnd): Collection
    {
        $inMonth = static fn (Builder $query): Builder => $query->whereBetween(
            'donated_at',
            [$monthStart, $monthEnd]
        );

        return DonationCategory::query()
            ->withCount(['donations as transaction_count' => $inMonth])
            ->withSum(['donations as total_amount' => $inMonth], 'amount')
            ->withSum([
                'donations as verified_amount' => static fn (Builder $query): Builder => $inMonth($query)
                    ->where('status', 'verified'),
            ], 'amount')
            ->withSum([
                'donations as pending_amount' => static fn (Builder $query): Builder => $inMonth($query)
                    ->where('status', 'pending'),
            ], 'amount')
            ->withSum([
                'donations as rejected_amount' => static fn (Builder $query): Builder => $inMonth($query)
                    ->where('status', 'rejected'),
            ], 'amount')
            ->orderBy('name')
            ->get();
    }
}
