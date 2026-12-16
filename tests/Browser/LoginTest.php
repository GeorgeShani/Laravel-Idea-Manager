<?php

declare(strict_types=1);

use App\Models\User;

it('logs a user in', function (): void {
    User::factory()->create([
        'email' => 'john@example.com',
        'password' => 'password123',
    ]);

    visit('/login')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password123')
        ->click('@login-button')
        ->assertRoute('idea.index');

    $this->assertAuthenticated();
});

it('logs a user out', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user);

    visit('/')
        ->click('Log Out')
        ->assertRoute('login');

    $this->assertGuest();
});
