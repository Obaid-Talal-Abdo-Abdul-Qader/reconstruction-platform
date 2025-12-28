<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class QuickFixUsers extends Command
{
    protected $signature = 'fix:quick';
    protected $description = 'حل سريع لمشكلة تسجيل الدخول';

    public function handle()
    {
        $this->info('🔄 تحديث كلمات مرور المستخدمين...');

        // تحديث أو إنشاء المستخدمين الأربعة
        $users = [
            [
                'email' => 'admin@reconstruction.com',
                'data' => [
                    'name' => 'المشرف',
                    'password' => Hash::make('password123'),
                    'user_type' => 'admin',
                    'phone' => '1234567890',
                    'email_verified_at' => now(),
                ]
            ],
            [
                'email' => 'institution@reconstruction.com',
                'data' => [
                    'name' => 'المؤسسة',
                    'password' => Hash::make('password123'),
                    'user_type' => 'institution',
                    'institution_name' => 'مؤسسة الإعمار',
                    'phone' => '0987654321',
                    'email_verified_at' => now(),
                ]
            ],
            [
                'email' => 'volunteer@reconstruction.com',
                'data' => [
                    'name' => 'المتطوع',
                    'password' => Hash::make('password123'),
                    'user_type' => 'volunteer',
                    'phone' => '5555555555',
                    'email_verified_at' => now(),
                ]
            ],
            [
                'email' => 'citizen@reconstruction.com',
                'data' => [
                    'name' => 'المواطن',
                    'password' => Hash::make('password123'),
                    'user_type' => 'citizen',
                    'phone' => '4444444444',
                    'email_verified_at' => now(),
                ]
            ],
        ];

        foreach ($users as $userInfo) {
            $user = User::updateOrCreate(
                ['email' => $userInfo['email']],
                $userInfo['data']
            );

            // تعيين الدور
            $user->assignRole($userInfo['data']['user_type']);

            $this->info("✅ " . $userInfo['email'] . " / password123");
        }

        $this->info("\n🎉 تم التحديث!");
        $this->info("🔗 http://127.0.0.1:8000/login");
        $this->info("🔑 password123 للجميع");

        return Command::SUCCESS;
    }
}
