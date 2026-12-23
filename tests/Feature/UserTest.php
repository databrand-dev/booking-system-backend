<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('the user endpoint returns the authenticated user inside the response envelope', function () {
    $user = (new User)->forceFill([
        'id' => 1,
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'role' => 'customer',
    ]);

    Sanctum::actingAs($user);

    $this->getJson('/api/v1/user')
        ->assertOk()
        ->assertJsonPath('data.email', 'test@example.com')
        ->assertJsonPath('data.role', 'customer')
        ->assertJsonMissingPath('data.password');
});

test('the user endpoint rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/user')->assertUnauthorized();
});
