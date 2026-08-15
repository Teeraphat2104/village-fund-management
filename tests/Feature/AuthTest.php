<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login page is accessible', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertSee('เข้าสู่ระบบ');
});

test('user can login with valid credentials', function () {
    $user = User::factory()->create([
        'status' => 'active',
        'password' => 'password',
    ]);

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('member.dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('user cannot login with invalid credentials', function () {
    $user = User::factory()->create([
        'status' => 'active',
        'password' => 'password',
    ]);

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('pending user cannot login', function () {
    $user = User::factory()->pending()->create([
        'password' => 'password',
    ]);

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('user can register', function () {
    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'phone' => '0812345678',
        'id_card' => '1234567890123',
        'address' => 'Test Address',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'role' => 'member',
        'status' => 'pending',
    ]);
});

test('user can logout', function () {
    $user = User::factory()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect('/');
    $this->assertGuest();
});
