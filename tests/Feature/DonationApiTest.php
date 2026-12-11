<?php

use App\Models\Donation;
use App\Models\DonationCategory;
use App\Models\User;

it('lists the available API endpoints in a readable format', function () {
    $response = $this->getJson('/api')
        ->assertOk()
        ->assertJsonPath('nama', 'API Masjid - Infaq')
        ->assertJsonPath('versi', '1.0')
        ->assertJsonFragment(['GET /api'])
        ->assertJsonFragment(['DELETE /api/donations/{donation}']);

    expect($response->getContent())->toContain("\n    \"endpoint\": [");
});

it('accepts a valid public donation and keeps it pending', function () {
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);

    $this->postJson('/api/donations', [
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah API',
        'donor_email' => 'jamaah@example.test',
        'donor_phone' => '08123456789',
        'amount' => 50000,
        'payment_method' => 'qris',
        'status' => 'verified',
    ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.donor_name', 'Jamaah API');

    $this->assertDatabaseHas('donations', [
        'donor_name' => 'Jamaah API',
        'status' => 'pending',
    ]);
});

it('requires valid donation fields', function () {
    $this->postJson('/api/donations', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'donation_category_id',
            'donor_name',
            'donor_email',
            'donor_phone',
            'amount',
            'payment_method',
        ]);
});

it('allows only an authenticated admin to read donations', function () {
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah API',
        'donor_phone' => '08123456789',
        'amount' => 50000,
        'payment_method' => 'qris',
    ]);
    $admin = User::factory()->create(['role' => 'admin']);
    $jamaah = User::factory()->create(['role' => 'user']);
    $adminToken = $admin->createToken('test')->plainTextToken;
    $jamaahToken = $jamaah->createToken('test')->plainTextToken;

    $this->getJson('/api/donations')
        ->assertUnauthorized();

    $this->withToken($jamaahToken)
        ->getJson('/api/donations')
        ->assertForbidden();

    $this->withToken($adminToken)
        ->getJson('/api/donations/'.$donation->id)
        ->assertOk()
        ->assertJsonPath('data.id', $donation->id);
});

it('rejects unauthenticated and non-admin donation deletion requests', function () {
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah API',
        'donor_phone' => '08123456789',
        'amount' => 50000,
        'payment_method' => 'qris',
    ]);
    $jamaahToken = User::factory()->create(['role' => 'user'])
        ->createToken('test')->plainTextToken;

    $this->deleteJson('/api/donations/'.$donation->id)
        ->assertUnauthorized();

    $this->withToken($jamaahToken)
        ->deleteJson('/api/donations/'.$donation->id)
        ->assertForbidden();
});

it('allows an authenticated admin to delete donations', function () {
    $category = DonationCategory::create([
        'name' => 'Infaq',
        'slug' => 'infaq',
    ]);
    $donation = Donation::create([
        'donation_category_id' => $category->id,
        'donor_name' => 'Jamaah API',
        'donor_phone' => '08123456789',
        'amount' => 50000,
        'payment_method' => 'qris',
    ]);
    $adminToken = User::factory()->create(['role' => 'admin'])
        ->createToken('test')->plainTextToken;

    $this->withToken($adminToken)
        ->deleteJson('/api/donations/'.$donation->id)
        ->assertOk()
        ->assertJsonPath('message', 'Infaq berhasil dihapus.');

    $this->assertDatabaseMissing('donations', ['id' => $donation->id]);
});

it('issues a Sanctum token that can be used to log out', function () {
    $user = User::factory()->create([
        'email' => 'jamaah@example.test',
        'password' => bcrypt('secret-password'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'jamaah@example.test',
        'password' => 'secret-password',
    ])->assertOk()
        ->assertJsonPath('token_type', 'Bearer');

    $token = $response->json('access_token');

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('data.id', $user->id);

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertOk();

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertUnauthorized();
});
