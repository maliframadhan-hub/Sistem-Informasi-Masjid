<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'donation_category_id',
        'donor_name',
        'donor_email',
        'donor_phone',
        'amount',
        'payment_method',
        'status',
        'receipt_code',
        'receipt_number',
        'receipt_sent_at',
        'receipt_email_sent_at',
        'notes',
        'donated_at',
    ];

    protected $casts = [
        'donated_at' => 'datetime',
        'receipt_sent_at' => 'datetime',
        'receipt_email_sent_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DonationCategory::class, 'donation_category_id');
    }

    public function getReceiptNumberAttribute(?string $value): string
    {
        if ($value !== null) {
            return $value;
        }

        $donatedAt = $this->donated_at;

        return $donatedAt
            ? sprintf('INF-%s-%06d', $donatedAt->format('Ymd'), $this->id)
            : '';
    }
}
