<?php

namespace Database\Seeders;

use App\Models\LoanType;
use Illuminate\Database\Seeder;

class LoanTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'เงินกู้ฉุกเฉิน',
                'max_amount' => 50000,
                'interest_rate' => 0.5,
                'max_terms' => 12,
                'description' => 'เงินกู้สำหรับกรณีฉุกเฉิน วงเงินสูงสุด 50,000 บาท',
            ],
            [
                'name' => 'เงินกู้พัฒนาอาชีพ',
                'max_amount' => 100000,
                'interest_rate' => 1.0,
                'max_terms' => 24,
                'description' => 'เงินกู้สำหรับลงทุนพัฒนาอาชีพ วงเงินสูงสุด 100,000 บาท',
            ],
            [
                'name' => 'เงินกู้การศึกษา',
                'max_amount' => 30000,
                'interest_rate' => 0.25,
                'max_terms' => 12,
                'description' => 'เงินกู้สำหรับค่าใช้จ่ายในการศึกษา วงเงินสูงสุด 30,000 บาท',
            ],
            [
                'name' => 'เงินกู้ทั่วไป',
                'max_amount' => 20000,
                'interest_rate' => 0.75,
                'max_terms' => 6,
                'description' => 'เงินกู้ทั่วไป วงเงินสูงสุด 20,000 บาท',
            ],
        ];

        foreach ($types as $type) {
            LoanType::create($type);
        }
    }
}
