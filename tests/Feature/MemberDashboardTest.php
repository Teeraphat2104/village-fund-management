<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('member can access dashboard', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('member.dashboard'));

    $response->assertStatus(200);
    $response->assertSee('แดชบอร์ด');
});

test('pending member cannot access dashboard', function () {
    $user = User::factory()->pending()->create([
        'role' => 'member',
    ]);

    $response = $this->actingAs($user)->get(route('member.dashboard'));

    $response->assertStatus(403);
});

test('member can view profile', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('member.profile'));

    $response->assertStatus(200);
    $response->assertSee('ข้อมูลส่วนตัว');
});

test('member can update profile', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->put(route('member.profile.update'), [
        'name' => 'Updated Name',
        'phone' => '0999999999',
        'address' => 'Updated Address',
    ]);

    $response->assertRedirect(route('member.profile'));
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Name',
    ]);
});

test('member can view savings', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('member.savings.index'));

    $response->assertStatus(200);
    $response->assertSee('เงินสัจจะสะสม');
});

test('member can view loans', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('member.loans.index'));

    $response->assertStatus(200);
    $response->assertSee('รายการขอกู้เงิน');
});

test('member can view payments', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('member.payments.index'));

    $response->assertStatus(200);
    $response->assertSee('รายการชำระหนี้');
});

test('member can view notifications', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('member.notifications.index'));

    $response->assertStatus(200);
    $response->assertSee('แจ้งเตือน');
});
