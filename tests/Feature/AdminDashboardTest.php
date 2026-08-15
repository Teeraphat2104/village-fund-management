<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can access dashboard', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertSee('แดชบอร์ดผู้ดูแลระบบ');
});

test('member cannot access admin dashboard', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertStatus(403);
});

test('admin can view members', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.members.index'));

    $response->assertStatus(200);
    $response->assertSee('จัดการสมาชิก');
});

test('admin can approve member', function () {
    $admin = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $member = User::factory()->pending()->create([
        'role' => 'member',
    ]);

    $response = $this->actingAs($admin)->post(route('admin.members.approve', $member));

    $response->assertRedirect();
    $this->assertDatabaseHas('users', [
        'id' => $member->id,
        'status' => 'active',
    ]);
});

test('admin can view loans', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.loans.index'));

    $response->assertStatus(200);
    $response->assertSee('ตรวจสอบคำขอกู้เงิน');
});

test('admin can view payments', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.payments.index'));

    $response->assertStatus(200);
    $response->assertSee('ตรวจสอบสลิปการชำระหนี้');
});

test('admin can view savings', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.savings.index'));

    $response->assertStatus(200);
    $response->assertSee('ตรวจสอบสลิปเงินสัจจะ');
});

test('admin can view finance', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.finance.index'));

    $response->assertStatus(200);
    $response->assertSee('จัดการบัญชีกองทุน');
});

test('admin can view reports', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.reports.index'));

    $response->assertStatus(200);
    $response->assertSee('รายงานภาพรวม');
});

test('admin can manage announcements', function () {
    $user = User::factory()->admin()->create([
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->get(route('admin.announcements.index'));

    $response->assertStatus(200);
    $response->assertSee('จัดการประกาศ');
});
