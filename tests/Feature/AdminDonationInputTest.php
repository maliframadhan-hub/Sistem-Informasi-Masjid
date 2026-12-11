<?php

use App\Models\Donation;
use App\Models\DonationCategory;
use App\Models\User;

it('keeps donation input out of the admin dashboard', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertDontSee('Input Infaq')
        ->assertDontSee(route('donations.create'));
});

it('allows jamaah to submit an infaq through the public form', function () {
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);

    $this->get(route('donations.create'))
        ->assertOk()
        ->assertSee('Tunaikan Infaq');

    $this->post(route('donations.store'), [
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah Test',
        'donor_email' => 'jamaah@example.test',
        'donor_phone' => '08123456789',
        'amount' => 50000,
        'payment_method' => 'qris',
    ])
        ->assertRedirect(route('donations.create'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('donations', [
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah Test',
        'amount' => 50000,
        'status' => 'pending',
    ]);

    expect(Donation::count())->toBe(1);
});

it('requires an email address so the receipt can be sent', function () {
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);

    $this->from(route('donations.create'))
        ->post(route('donations.store'), [
            'donation_category_id' => $category->id,
            'donor_name' => 'Jamaah Test',
            'donor_phone' => '08123456789',
            'amount' => 50000,
            'payment_method' => 'qris',
        ])
        ->assertRedirect(route('donations.create'))
        ->assertSessionHasErrors('donor_email');

    expect(Donation::count())->toBe(0);
});

it('allows an admin to delete one donation history entry', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah Test',
        'donor_email' => 'jamaah@example.test',
        'donor_phone' => '08123456789',
        'amount' => 50000,
        'payment_method' => 'qris',
        'status' => 'verified',
    ]);

    $this->actingAs($admin)
        ->delete(route('donations.destroy', $donation))
        ->assertRedirect(route('donations.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('donations', ['id' => $donation->id]);
});

it('prevents jamaah from deleting donation history', function () {
    $jamaah = User::factory()->create(['role' => 'user']);
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah Test',
        'amount' => 50000,
        'payment_method' => 'qris',
    ]);

    $this->actingAs($jamaah)
        ->delete(route('donations.destroy', $donation))
        ->assertForbidden();

    $this->assertDatabaseHas('donations', ['id' => $donation->id]);
});
