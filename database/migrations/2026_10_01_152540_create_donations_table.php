<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
    $table->id();
    $table->foreignIdFor(\App\Models\DonationCategory::class)->constrained()->cascadeOnDelete();
    $table->string('donor_name'); // Nama donatur
    $table->string('donor_email')->nullable();
    $table->string('donor_phone')->nullable();
    $table->decimal('amount', 12, 2); // Nominal sumbangan
    $table->enum('payment_method', ['cash', 'transfer', 'qris', 'other']); // Cara bayar
    $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending'); // Status
    $table->string('receipt_code')->nullable()->unique(); // No bukti transfer
    $table->text('notes')->nullable();
    $table->timestamp('donated_at')->useCurrent(); // Waktu sumbangan
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
