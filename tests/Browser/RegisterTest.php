<?php

use Illuminate\Support\Facades\Auth;

it('register a user', function () {
    visit('/login')
        ->fill('name', 'john')
        ->fill('john@example.com')
        ->fill('password', 'password123')
        ->click('Create account')
        ->assertPathIs('/');

    //$this->assertAuthenticated();

    expect(Auth::user())->toMatchArray([
        'name' => 'john',
        'email' => 'john@example.com'
    ]);
});

it('require a valid email', function () {
    visit('/login')
        ->fill('name', 'john')
        ->fill('email','john@example.com')
        ->fill('password', 'password123')
        ->click('Create account')
        ->assertPathIs('/register');
});

    