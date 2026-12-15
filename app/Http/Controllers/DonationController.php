<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationCategory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $donation->update($validated);

        $message = $validated['status'] === 'verified'
            ? 'Status infaq diperbarui. Kwitansi tersedia di dashboard jamaah dengan email yang sama.'
            : 'Status sumbangan diperbarui.';

        return redirect()->back()->with('success', $message);
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('donations.index')
            ->with('success', 'Riwayat infaq jamaah berhasil dihapus.');
    }

    public function receipt(Donation $donation)
    {
        abort_unless($donation->status === 'verified', 404);

        $donation->loadMissing('category');

        return view('donations.receipt', compact('donation'));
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
