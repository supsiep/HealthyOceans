<?php

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Role;
use App\Models\User;

beforeEach(function () {
    Role::query()->firstOrCreate(
        ['name' => 'user'],
        ['description' => 'Regular user']
    );
});

test('dashboard shows campaigns created by or joined by the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $createdCampaign = Campaign::query()->create([
        'user_id' => $user->id,
        'title' => 'My campaign',
        'goal_amount' => 100,
        'status' => 'pending_review',
    ]);

    $joinedCampaign = Campaign::query()->create([
        'user_id' => $otherUser->id,
        'title' => 'Joined campaign',
        'goal_amount' => 100,
        'status' => 'pending_review',
    ]);

    $unrelatedCampaign = Campaign::query()->create([
        'user_id' => $otherUser->id,
        'title' => 'Unrelated campaign',
        'goal_amount' => 100,
        'status' => 'pending_review',
    ]);

    Donation::query()->create([
        'user_id' => $user->id,
        'campaign_id' => $joinedCampaign->id,
        'amount' => 10,
    ]);

    Donation::query()->create([
        'user_id' => $user->id,
        'campaign_id' => $createdCampaign->id,
        'amount' => 10,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('My campaign')
        ->assertSee('Joined campaign')
        ->assertDontSee('Unrelated campaign')
        ->assertSee('Created by you')
        ->assertSee('Joined');

    expect(substr_count($response->getContent(), 'My campaign'))->toBe(1);

    $this->get(route('campaigns.show', $joinedCampaign))
        ->assertOk();

    $this->get(route('campaigns.show', $unrelatedCampaign))
        ->assertNotFound();
});

test('dashboard is only available to authenticated users', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});
