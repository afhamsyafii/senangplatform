<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->withSession(['private_marker' => true]);
    $id = session()->getId();
    $token = session()->token();
    $response = $this->post('/logout');

    $response->assertSessionMissing('private_marker');
    expect(session()->getId())->not->toBe($id);
    expect(session()->token())->not->toBe($token);

    $this->assertGuest();
    $response->assertRedirect('/');
});
