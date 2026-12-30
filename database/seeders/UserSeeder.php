<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => '山田 花子',
                'email' => 'user1@example.com',
                'admin_status' => false,
            ],
            [
                'name' => '佐藤 次郎',
                'email' => 'user2@example.com',
                'admin_status' => false,
            ],
            [
                'name' => '管理者 太郎',
                'email' => 'user3@example.com',
                'admin_status' => true,
            ],
        ];

        foreach ($users as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'admin_status' => $data['admin_status'],
                    'attendance_status' => '勤務外',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}