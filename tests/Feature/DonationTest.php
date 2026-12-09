<?php

it('saves a donation and shows its details on the thank-you page', function () {
    $response = $this->post(route('donations.store'), [
        'amount' => 25,
        'frequency' => 'one-time',
        'area' => 'habitats',
        'first_name' => 'Jamie',
        'last_name' => 'Doe',
        'email' => 'jamie@example.com',
    ]);

    $response->assertRedirect(route('thank-you'));

    $this->assertDatabaseHas('donations', [
        'amount' => 25,
        'purpose' => 'habitats',
        'status' => 'pending',
        'is_anonymous' => false,
    ]);

    $this->get(route('thank-you'))
        ->assertOk()
        ->assertSee('Jamie Doe')
        ->assertSee('Restoring marine habitats')
        ->assertSee('No payment was made.');
});

it('keeps anonymous donor details private on the thank-you page', function () {
    $response = $this->post(route('donations.store'), [
        'amount' => 10,
        'frequency' => 'monthly',
        'area' => 'wildlife',
        'anonymous' => '1',
    ]);

    $response->assertRedirect(route('thank-you'));

    $this->assertDatabaseHas('donations', [
        'amount' => 10,
        'purpose' => 'wildlife',
        'is_anonymous' => true,
        'donor_first_name' => null,
        'donor_last_name' => null,
        'donor_email' => null,
    ]);

    $this->get(route('thank-you'))
        ->assertOk()
        ->assertSee('Anonymous donor')
        ->assertSee('Monthly')
        ->assertDontSee('guest@example.com');
});
