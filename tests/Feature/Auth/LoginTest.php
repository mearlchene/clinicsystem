<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('shows the login page', function () {
    /** @var \Tests\TestCase $this */
    $this->get('/login')
        ->assertOk()
        ->assertSee('Log in to your clinic account')
        ->assertDontSee('Google')
        ->assertDontSee('Facebook');
});

it('logs in an active user and redirects to the dashboard', function () {
    /** @var \Tests\TestCase $this */
    $user = User::factory()->create([
        'username' => 'nurseuser',
        'email' => 'nurse@example.com',
        'password' => 'password123',
        'status' => 'active',
    ]);

    $this->post('/login', [
        'login' => 'nurseuser',
        'password' => 'password123',
    ])
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('rejects inactive users', function () {
    /** @var \Tests\TestCase $this */
    User::factory()->create([
        'username' => 'inactiveuser',
        'email' => 'inactive@example.com',
        'password' => 'password123',
        'status' => 'inactive',
    ]);

    $this->from('/login')->post('/login', [
        'login' => 'inactive@example.com',
        'password' => 'password123',
    ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('login');

    $this->assertGuest();
});
