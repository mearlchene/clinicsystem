<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the login page', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Log in to your clinic account')
        ->assertDontSee('Google')
        ->assertDontSee('Facebook');
});

it('logs in an active user and redirects to the dashboard', function () {
    $user = User::factory()->create([
        'email' => 'nurse@example.com',
        'password' => 'password123',
        'status' => 'active',
    ]);

    $this->post('/login', [
        'email' => 'nurse@example.com',
        'password' => 'password123',
    ])
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('rejects inactive users', function () {
    User::factory()->create([
        'email' => 'inactive@example.com',
        'password' => 'password123',
        'status' => 'inactive',
    ]);

    $this->from('/login')->post('/login', [
        'email' => 'inactive@example.com',
        'password' => 'password123',
    ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
