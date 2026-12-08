<?php

use App\Models\Badge;
use App\Models\User;
use Database\Seeders\RoleSeeder;

beforeEach(function () {
    $this->seed(RoleSeeder::class);
});

test('history requires authentication', function () {
    $this->get(route('history.index'))
        ->assertRedirect(route('login'));
});

test('user can see only their own activity history', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $campaign = $user->campaigns()->create([
        'title' => 'Beach cleanup',
        'goal_amount' => 100,
        'status' => 'pending_review',
    ]);
    $user->donations()->create([
        'campaign_id' => $campaign->id,
        'amount' => 25,
        'status' => 'paid',
        'paid_at' => now(),
    ]);
    $badge = Badge::query()->create([
        'code' => 'first_donation',
        'name' => 'Ocean supporter',
    ]);
    $user->badges()->attach($badge, ['awarded_at' => now()]);

    $otherUser->campaigns()->create([
        'title' => 'Private beach cleanup',
        'goal_amount' => 100,
        'status' => 'pending_review',
    ]);
    $otherUser->donations()->create([
        'amount' => 75,
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    $this->actingAs($user)
        ->get(route('history.index'))
        ->assertOk()
        ->assertSee('Mijn donaties')
        ->assertSee('Mijn acties')
        ->assertSee('Mijn badges')
        ->assertSee('Beach cleanup')
        ->assertSee('Ocean supporter')
        ->assertSee('25,00')
        ->assertDontSee('Private beach cleanup')
        ->assertDontSee('75,00');
});

test('empty history shows helpful messages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('history.index'))
        ->assertOk()
        ->assertSee('Je hebt nog geen donaties gedaan.')
        ->assertSee('Je hebt nog geen acties aangemaakt.')
        ->assertSee('Je hebt nog geen badges verdiend.');
});
