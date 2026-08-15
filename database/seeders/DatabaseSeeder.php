<?php

namespace Database\Seeders;

use App\Models\FundTransaction;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\LoanType;
use App\Models\MemberSaving;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Check if data already exists
        if (User::count() > 0) {
            return;
        }

        // Seed loan types if not exists
        if (LoanType::count() === 0) {
            $this->call([
                LoanTypeSeeder::class,
            ]);
        }

        $admin = User::create([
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

        $members = collect();
        $memberData = [
            ['name' => 'สมชาย ใจดี', 'email' => 'somchai@example.com', 'phone' => '0834567890', 'id_card' => '3456789012345', 'address' => '789 หมู่ 3 ตำบล sample อำเภอ sample จังหวัด sample'],
            ['name' => 'สมหญิง รักสุข', 'email' => 'somying@example.com', 'phone' => '0845678901', 'id_card' => '4567890123456', 'address' => '101 หมู่ 4 ตำบล sample อำเภอ sample จังหวัด sample'],
            ['name' => 'วิชัย เก่งงาน', 'email' => 'wichai@example.com', 'phone' => '0856789012', 'id_card' => '5678901234567', 'address' => '202 หมู่ 5 ตำบล sample อำเภอ sample จังหวัด sample'],
            ['name' => 'นภา สดใส', 'email' => 'napa@example.com', 'phone' => '0867890123', 'id_card' => '6789012345678', 'address' => '303 หมู่ 6 ตำบล sample อำเภอ sample จังหวัด sample'],
            ['name' => 'พิชัย ชนะ', 'email' => 'pichai@example.com', 'phone' => '0878901234', 'id_card' => '7890123456789', 'address' => '404 หมู่ 7 ตำบล sample อำเภอ sample จังหวัด sample'],
        ];

        foreach ($memberData as $data) {
            $members->push(User::create([
                ...$data,
                'role' => 'member',
                'status' => 'active',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]));
        }

        User::create([
            'name' => 'รอ อนุมัติ',
            'email' => 'pending@example.com',
            'phone' => '0889012345',
            'id_card' => '8901234567890',
            'address' => '505 หมู่ 8 ตำบล sample อำเภอ sample จังหวัด sample',
            'role' => 'member',
            'status' => 'pending',
            'password' => Hash::make('password'),
        ]);

        // Seed savings
        $loanTypes = LoanType::all();
        foreach ($members as $member) {
            for ($i = 0; $i < 3; $i++) {
                MemberSaving::create([
                    'user_id' => $member->id,
                    'amount' => rand(500, 2000),
                    'month' => now()->subMonths($i)->format('Y-m'),
                    'status' => 'approved',
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                ]);
            }
        }

        // Seed loans
        foreach ($members->slice(0, 3) as $member) {
            $loan = Loan::create([
                'user_id' => $member->id,
                'loan_type_id' => $loanTypes->random()->id,
                'amount' => rand(10000, 50000),
                'terms' => rand(6, 12),
                'purpose' => 'กู้ยืมเพื่อการลงทุน',
                'status' => 'disbursed',
                'approved_by' => $admin->id,
                'approved_amount' => rand(10000, 50000),
                'disbursed_at' => now()->subMonths(2),
            ]);

            for ($i = 1; $i <= $loan->terms; $i++) {
                LoanPayment::create([
                    'loan_id' => $loan->id,
                    'amount' => $loan->approved_amount / $loan->terms,
                    'due_date' => now()->subMonths(2)->addMonths($i),
                    'principal' => $loan->approved_amount / $loan->terms * 0.8,
                    'interest' => $loan->approved_amount / $loan->terms * 0.2,
                    'status' => $i <= 1 ? 'paid' : 'pending',
                    'paid_date' => $i <= 1 ? now()->subMonths(1) : null,
                    'slip_status' => $i <= 1 ? 'verified' : 'pending',
                    'verified_by' => $i <= 1 ? $admin->id : null,
                ]);
            }
        }

        // Seed fund transactions
        for ($i = 0; $i < 10; $i++) {
            FundTransaction::create([
                'type' => 'income',
                'category' => 'เงินสัจจะ',
                'amount' => rand(500, 5000),
                'description' => 'เงินสัจจะจากสมาชิก',
                'recorded_by' => $admin->id,
                'transaction_date' => now()->subDays(rand(0, 90)),
            ]);
        }

        for ($i = 0; $i < 5; $i++) {
            FundTransaction::create([
                'type' => 'expense',
                'category' => 'ค่าใช้จ่าย',
                'amount' => rand(100, 2000),
                'description' => 'ค่าใช้จ่ายในการดำเนินงาน',
                'recorded_by' => $admin->id,
                'transaction_date' => now()->subDays(rand(0, 90)),
            ]);
        }
    }
}
