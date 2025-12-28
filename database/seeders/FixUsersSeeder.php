<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FixUsersSeeder extends Seeder
{
    public function run()
    {
        // حذف المستخدمين الحاليين
        User::truncate();

        // إنشاء المستخدمين الجدد
        $users = [
            [
                'name' => 'المشرف الرئيسي',
                'email' => 'admin@reconstruction.com',
                'password' => Hash::make('password123'),
                'phone' => '1234567890',
                'user_type' => 'admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'مؤسسة الإعمار',
                'email' => 'institution@reconstruction.com',
                'password' => Hash::make('password123'),
                'phone' => '0987654321',
                'user_type' => 'institution',
                'institution_name' => 'مؤسسة الإعمار الوطنية',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'أحمد المتطوع',
                'email' => 'volunteer@reconstruction.com',
                'password' => Hash::make('password123'),
                'phone' => '5555555555',
                'user_type' => 'volunteer',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'محمد المواطن',
                'email' => 'citizen@reconstruction.com',
                'password' => Hash::make('password123'),
                'phone' => '4444444444',
                'user_type' => 'citizen',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);

            // تعيين الدور
            try {
                $user->assignRole($userData['user_type']);
                echo "✅ تم إنشاء: " . $user->email . "\n";
            } catch (\Exception $e) {
                echo "⚠️ تم إنشاء المستخدم ولكن: " . $e->getMessage() . "\n";
            }
        }

        echo "\n🎉 جاهز! كلمات المرور: password123\n";
    }
}
