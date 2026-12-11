<?php

use App\Models\Donation;
use App\Models\DonationCategory;
use App\Models\User;

function createMonthlyDonation(
    DonationCategory $category,
    string $name,
    string $amount,
    string $status,
    string $donatedAt
): Donation {
    return Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => $name,
        'amount' => $amount,
        'payment_method' => 'cash',
        'status' => $status,
        'donated_at' => $donatedAt,
    ]);
}

it('shows the selected month recap and exports it for Excel', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $infaq = DonationCategory::create(['name' => 'Infaq', 'slug' => 'infaq']);
    DonationCategory::create(['name' => 'Sedekah', 'slug' => 'sedekah']);
    createMonthlyDonation($infaq, 'Donatur Oktober', '1500000', 'verified', '2026-10-10 12:00:00');
    createMonthlyDonation($infaq, 'Donatur Menunggu', '250000', 'pending', '2026-10-20 12:00:00');
    createMonthlyDonation($infaq, 'Donatur November', '900000', 'verified', '2026-11-01 00:00:00');

    $this->actingAs($admin)
        ->get(route('admin.dashboard', ['month' => '2026-10']))
        ->assertOk()
        ->assertSee('Rekap Infaq dan Sedekah Bulanan')
        ->assertSee('1.750.000');

    $response = $this->actingAs($admin)
        ->get(route('admin.donations.recap.export', ['month' => '2026-10']));

    $response->assertOk()
        ->assertDownload('rekap-infaq-sedekah-2026-10.csv');

    expect($response->streamedContent())
        ->toContain('Infaq')
        ->toContain('1500000')
        ->not->toContain('Donatur November');
});

it('resets only donations from the selected month and restricts the feature to admins', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);
    $category = DonationCategory::create(['name' => 'Infaq', 'slug' => 'infaq']);
    $octoberDonation = createMonthlyDonation($category, 'Donatur Oktober', '100000', 'pending', '2026-10-31 23:59:59');
    $novemberDonation = createMonthlyDonation($category, 'Donatur November', '200000', 'verified', '2026-11-01 00:00:00');

    $this->actingAs($admin)
        ->delete(route('admin.donations.recap.reset'), ['month' => '2026-10'])
        ->assertRedirect(route('admin.dashboard', ['month' => '2026-10']));

    $this->assertDatabaseMissing('donations', ['id' => $octoberDonation->id]);
    $this->assertDatabaseHas('donations', ['id' => $novemberDonation->id]);
    $this->assertDatabaseHas('donation_categories', ['id' => $category->id]);

    $this->actingAs($user)
        ->delete(route('admin.donations.recap.reset'), ['month' => '2026-11'])
        ->assertForbidden();

    $this->assertDatabaseHas('donations', ['id' => $novemberDonation->id]);
});
