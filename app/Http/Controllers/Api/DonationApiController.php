<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DonationCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DonationApiController extends Controller
{
    public function categories(): JsonResponse
    {
        return response()->json([
            'data' => DonationCategory::query()
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'description']),
        ]);
    }

    public function index(): LengthAwarePaginator
    {
        return Donation::query()
            ->with('category:id,name,slug')
            ->latest('donated_at')
            ->paginate(15);
    }

    public function show(Donation $donation): JsonResponse
    {
        return response()->json([
            'data' => $donation->load('category:id,name,slug'),
        ]);
    }

    public function destroy(Donation $donation): JsonResponse
    {
        $donation->delete();

        return response()->json([
            'message' => 'Infaq berhasil dihapus.',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'donation_category_id' => ['required', 'integer', 'exists:donation_categories,id'],
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_email' => ['required', 'email', 'max:255'],
            'donor_phone' => ['required', 'string', 'max:20', 'regex:/^(?=.*\d)[+0-9().\-\s]+$/'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:cash,transfer,qris,other'],
            'receipt_code' => ['nullable', 'string', 'max:255', 'unique:donations,receipt_code'],
            'notes' => ['nullable', 'string'],
        ]);

        $donation = Donation::create($validated)->load('category:id,name,slug');

        return response()->json([
            'message' => 'Infaq berhasil dikirim dan menunggu verifikasi.',
            'data' => $donation,
        ], 201);
    }
}
