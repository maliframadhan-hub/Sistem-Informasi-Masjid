<?php

namespace App\Mail;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class DonationReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Donation $donation,
        public string $receiptUrl,
    ) {
        $this->donation->loadMissing('category');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kwitansi Infaq '.$this->donation->receipt_number.' - Masjid Ar-Raudhah',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.donation-receipt',
        );
    }

    public function attachments(): array
    {
        $donation = $this->donation;
        $filename = 'kwitansi-'.Str::slug($donation->receipt_number ?: 'infaq-'.$donation->getKey()).'.pdf';

        return [
            Attachment::fromData(
                fn (): string => Pdf::loadView('emails.donation-receipt-pdf', ['donation' => $donation])
                    ->setPaper('a4', 'portrait')
                    ->output(),
                $filename
            )->withMime('application/pdf'),
        ];
    }
}
