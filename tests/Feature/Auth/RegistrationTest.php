<?php

beforeEach(function () {
    config(['platform.registration' => true, 'platform.registration_ready' => true, 'platform.terms_version' => 'fixture']);
});

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'version' => 'fixture', 'terms' => 'yes', 'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'a long passphrase',
        'password_confirmation' => 'a long passphrase',
    ]);

    $this->assertGuest();
    $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'email_verified_at' => null]);
    $response->assertRedirect(route('login', absolute: false));
});
