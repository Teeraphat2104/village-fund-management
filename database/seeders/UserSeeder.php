<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@villagefund.com',
            'phone' => '0812345678',
            'id_card' => '1234567890123',
            'address' => '123 หมู่ 1 ตำบล sample อำเภอ sample จังหวัด sample',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Members
        $members = [
            [
                'name' => 'สมชาย ใจดี',
                'email' => 'somchai@example.com',
                'phone' => '0834567890',
                'id_card' => '3456789012345',
                'address' => '789 หมู่ 3 ตำบล sample อำเภอ sample จังหวัด sample',
            ],
            [
                'name' => 'สมหญิง รักสุข',
                'email' => 'somying@example.com',
                'phone' => '0845678901',
                'id_card' => '4567890123456',
                'address' => '101 หมู่ 4 ตำบล sample อำเภอ sample จังหวัด sample',
            ],
            [
                'name' => 'วิชัย เก่งงาน',
                'email' => 'wichai@example.com',
                'phone' => '0856789012',
                'id_card' => '5678901234567',
                'address' => '202 หมู่ 5 ตำบล sample อำเภอ sample จังหวัด sample',
            ],
        ];

        foreach ($members as $member) {
            User::create([
                ...$member,
                'role' => 'member',
                'status' => 'active',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        // Pending member
        User::create([
            'name' => 'รอ อนุมัติ',
            'email' => 'pending@example.com',
            'phone' => '0867890123',
            'id_card' => '6789012345678',
            'address' => '303 หมู่ 6 ตำบล sample อำเภอ sample จังหวัด sample',
            'role' => 'member',
            'status' => 'pending',
            'password' => Hash::make('password'),
        ]);
    }
}
