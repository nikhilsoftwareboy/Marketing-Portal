<?php

use App\Models\User;
use App\Models\Campaign;

test('admin can create a campaign', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->post('/admin/campaigns', [
            'name' => 'New Summer Promo',
            'description' => 'Up to 50% discount codes',
            'target_url' => 'https://example.com/summer',
            'commission_amount' => 15.50,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/admin/dashboard');

    $this->assertDatabaseHas('campaigns', [
        'name' => 'New Summer Promo',
        'target_url' => 'https://example.com/summer',
        'commission_amount' => 15.50,
    ]);
});

test('non-admin cannot create a campaign', function () {
    $affiliate = User::factory()->create(['role' => 'affiliate']);

    $response = $this
        ->actingAs($affiliate)
        ->post('/admin/campaigns', [
            'name' => 'Should Fail',
            'description' => 'Fails',
            'target_url' => 'https://example.com/fail',
            'commission_amount' => 10.00,
        ]);

    $response->assertStatus(403);
    $this->assertDatabaseMissing('campaigns', ['name' => 'Should Fail']);
});

test('admin can update a campaign', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $campaign = Campaign::create([
        'name' => 'Original Promo',
        'description' => 'Original description',
        'target_url' => 'https://example.com/original',
        'commission_amount' => 5.00,
        'status' => true,
    ]);

    $response = $this
        ->actingAs($admin)
        ->patch("/admin/campaigns/{$campaign->id}", [
            'name' => 'Updated Promo Name',
            'description' => 'Updated description',
            'target_url' => 'https://example.com/updated',
            'commission_amount' => 12.75,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/admin/dashboard');

    $campaign->refresh();
    $this->assertSame('Updated Promo Name', $campaign->name);
    $this->assertSame('Updated description', $campaign->description);
    $this->assertSame('https://example.com/updated', $campaign->target_url);
    $this->assertEquals(12.75, $campaign->commission_amount);
});

test('non-admin cannot update a campaign', function () {
    $affiliate = User::factory()->create(['role' => 'affiliate']);
    $campaign = Campaign::create([
        'name' => 'Protected Promo',
        'description' => 'Protected description',
        'target_url' => 'https://example.com/protected',
        'commission_amount' => 5.00,
        'status' => true,
    ]);

    $response = $this
        ->actingAs($affiliate)
        ->patch("/admin/campaigns/{$campaign->id}", [
            'name' => 'Hacked Promo Name',
            'description' => 'Hacked description',
            'target_url' => 'https://example.com/hacked',
            'commission_amount' => 100.00,
        ]);

    $response->assertStatus(403);
    $campaign->refresh();
    $this->assertSame('Protected Promo', $campaign->name); // ensure unchanged
});

test('admin can delete a campaign', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $campaign = Campaign::create([
        'name' => 'Delete Me Promo',
        'description' => 'Will be deleted',
        'target_url' => 'https://example.com/delete',
        'commission_amount' => 1.00,
        'status' => true,
    ]);

    $response = $this
        ->actingAs($admin)
        ->delete("/admin/campaigns/{$campaign->id}");

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/admin/dashboard');

    $this->assertSoftDeleted('campaigns', ['id' => $campaign->id]);
});

test('non-admin cannot delete a campaign', function () {
    $affiliate = User::factory()->create(['role' => 'affiliate']);
    $campaign = Campaign::create([
        'name' => 'Safe Promo',
        'description' => 'Safe description',
        'target_url' => 'https://example.com/safe',
        'commission_amount' => 2.00,
        'status' => true,
    ]);

    $response = $this
        ->actingAs($affiliate)
        ->delete("/admin/campaigns/{$campaign->id}");

    $response->assertStatus(403);
    $this->assertDatabaseHas('campaigns', ['id' => $campaign->id]);
});

test('deleting a campaign does not drop historical affiliate earnings', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $affiliate = User::factory()->create(['role' => 'affiliate']);
    
    $campaign = Campaign::create([
        'name' => 'Legacy Promo',
        'target_url' => 'https://example.com/legacy',
        'commission_amount' => 20.00,
        'status' => true,
    ]);

    // Generate affiliate link
    $link = \App\Models\AffiliateLink::create([
        'user_id' => $affiliate->id,
        'campaign_id' => $campaign->id,
        'unique_code' => 'legacycode',
    ]);

    // Create 3 valid clicks
    $link->clicks()->createMany([
        ['ip_address' => '1.1.1.1', 'is_suspicious' => false],
        ['ip_address' => '2.2.2.2', 'is_suspicious' => false],
        ['ip_address' => '3.3.3.3', 'is_suspicious' => false],
    ]);

    // Check affiliate earnings (should be 3 * 20.00 = 60.00)
    $this->assertEquals(60.00, $affiliate->fresh()->total_earnings);

    // Delete campaign as admin
    $response = $this
        ->actingAs($admin)
        ->delete("/admin/campaigns/{$campaign->id}");

    $response->assertRedirect('/admin/dashboard');

    // Verify campaign is soft-deleted
    $this->assertSoftDeleted('campaigns', ['id' => $campaign->id]);

    // Verify affiliate link and click logs are STILL in the database (not hard deleted)
    $this->assertDatabaseHas('affiliate_links', ['id' => $link->id]);
    $this->assertEquals(3, $link->clicks()->count());

    // CRITICAL ASSERTION: Verify affiliate earnings are STILL 60.00 (not dropped to 0!)
    $this->assertEquals(60.00, $affiliate->fresh()->total_earnings);

    // Verify visiting the old link returns 404
    $visitResponse = $this->get("/go/legacycode");
    $visitResponse->assertStatus(404);
});
