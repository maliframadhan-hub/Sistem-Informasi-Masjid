<?php

use App\Models\Donation;
use App\Models\DonationCategory;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

it('shows portal descriptions and login buttons below the feature list', function () {
    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('Portal Jamaah')
        ->assertSee('Masuk untuk melihat profil dan riwayat infaq Anda.')
        ->assertSee('Portal Pengurus')
        ->assertSee('Akses khusus pengurus untuk mengelola infaq dan administrasi masjid.')
        ->assertSee('Login Jamaah')
        ->assertSee('Login Pengurus')
        ->assertSee('href="'.route('login').'"')
        ->assertSee('href="'.route('admin.login').'"')
        ->assertSee('bg-masjid-900')
        ->assertSee('bg-gold-500');
});

it('makes the receipt available in the jamaah dashboard without sending email or WhatsApp', function () {
    Mail::fake();
    Http::fake();

    $admin = User::factory()->create(['role' => 'admin']);
    $jamaah = User::factory()->create(['email' => 'jamaah@example.test']);
    $category = DonationCategory::create(['name' => 'Infaq', 'slug' => 'infaq']);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah Test',
        'donor_email' => 'jamaah@example.test',
        'donor_phone' => '08123456789',
        'amount' => 50000,
        'payment_method' => 'qris',
    ]);

    $this->actingAs($admin)
        ->patch(route('donations.updateStatus', $donation), ['status' => 'verified'])
        ->assertRedirect()
        ->assertSessionHas('success', 'Status infaq diperbarui. Kwitansi tersedia di dashboard jamaah dengan email yang sama.');

    $donation->refresh();
    expect($donation->status)->toBe('verified')
        ->and($donation->receipt_number)->toMatch('/^INF-/');
    Mail::assertNothingOutgoing();
    Http::assertNothingSent();

    $this->actingAs($jamaah)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Lihat kwitansi')
        ->assertSee(route('donations.receipt', $donation), false);
});

it('only displays a verified donation receipt through a valid signed URL', function () {
    $category = DonationCategory::create(['name' => 'Infaq', 'slug' => 'infaq']);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah Test',
        'amount' => 50000,
        'payment_method' => 'cash',
        'status' => 'verified',
    ]);
    $receiptNumber = $donation->receipt_number;
    $url = URL::temporarySignedRoute(
        'donations.receipt',
        now()->addMinute(),
        ['donation' => $donation]
    );

    $this->get($url)->assertOk()->assertSee($receiptNumber);
    $this->get(route('donations.receipt', $donation))->assertForbidden();
});

it('lets jamaah open a receipt from their donation history after verification', function () {
    $jamaah = User::factory()->create();
    $category = DonationCategory::create(['name' => 'Infaq', 'slug' => 'infaq']);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => $jamaah->name,
        'donor_email' => $jamaah->email,
        'amount' => 75000,
        'payment_method' => 'qris',
        'status' => 'verified',
        'receipt_number' => 'INF-20261022-000002',
    ]);

    $this->actingAs($jamaah)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Bukti / Kwitansi')
        ->assertSee('Lihat kwitansi')
        ->assertSee(route('donations.receipt', $donation), false);
});

it('shows jamaah the infaq form with QRIS access from the dashboard', function () {
    $jamaah = User::factory()->create();

    $this->actingAs($jamaah)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Tunaikan Infaq')
        ->assertSee(route('donations.create'), false);

    $this->actingAs($jamaah)
        ->get(route('donations.create'))
        ->assertOk()
        ->assertSee('QRIS untuk pembayaran infaq Masjid Ar-Raudhah')
        ->assertSee('qris-masjid-ar-raudhah.png');
});
