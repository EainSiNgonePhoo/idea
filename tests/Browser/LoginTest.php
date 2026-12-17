<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('logs in a user', function () {
    visit('/login')
        ->fill('name', 'john')
        ->fill('john@example.com')
        ->fill('password', 'password123')
        ->click('@login-button')
        ->assertPathIs('/');

    expect(Auth::check())->toBeTrue();

    expect(Auth::user())->toMatchArray([
        'name' => 'john',
        'email' => 'john@example.com'
    ]);
});


it('logs out a user', function () {
    $user = User::factory()->create();

    //$this->actingAs($user);

    visit('/')
        ->click('Log Out');

    //$this->assertGuest();
});

