<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'John Smith', 'Jane Doe', 'Ram Sharma', 'Sita Thapa', 'Hari Gurung',
            'Gita Rai', 'Bikash Karki', 'Anita Shrestha', 'Suman Adhikari', 'Puja Basnet',
            'Rohan Khadka', 'Nisha Tamang', 'Kiran Magar', 'Sabina Lama', 'Prakash Joshi',
            'Maya Pandey', 'Dipesh Bhandari', 'Rita Poudel', 'Sanjay Koirala', 'Laxmi Acharya',
            'Johnny Bhatta', 'Sarita Neupane', 'Binod Subedi', 'Kabita Oli', 'Aayush Regmi',
        ];

        foreach ($names as $i => $name) {
            $slug = strtolower(str_replace(' ', '.', $name));

            Student::firstOrCreate(
                ['email' => "{$slug}@example.com"],
                [
                    'name' => $name,
                    'phone' => '98'.str_pad((string) (10000000 + $i * 137), 8, '0', STR_PAD_LEFT),
                    'address' => 'Kathmandu',
                    'date_of_birth' => now()->subYears(18 + $i % 10)->subDays($i * 11)->toDateString(),
                ]
            );
        }
    }
}
