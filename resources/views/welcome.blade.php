<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class FixUsersSeeder extends Seeder
{
    public function run()
    {
        echo "🔧 بدء إصلاح المستخدمين...\n";

        // 1. تعطيل فحص الـ Foreign Keys مؤقتاً
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // 2. حذف جميع المستخدمين الحاليين
        User::query()->delete();
        echo "🗑️  تم حذف جميع المستخدمين\n";

        // 3. إعادة تعيين الـ ID (اختياري)
        DB::statement('ALTER TABLE users AUTO_INCREMENT = 1');

        // 4. تأكد من وجود الأدوار
        $this->ensureRolesExist();

        // 5. إنشاء المستخدمين
        $this->createUsers();

        // 6. إعادة تفعيل فحص الـ Foreign Keys
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        echo "\n🎉 تم الانتهاء! يمكنك تسجيل الدخول الآن.\n";
    }

    private function ensureRolesExist()
    {
        $roles = ['admin', 'institution', 'volunteer', 'citizen'];

        foreach ($roles as $role) {
            if (!Role::where('name', $role)->exists()) {
                Role::create(['name' => $role, 'guard_name' => 'web']);
                echo "✅ تم إنشاء دور: $role\n";
            }
        }
    }

    private function createUsers()
    {
        $users = [
            [
                'name' => 'المشرف الرئيسي',
                'email' => 'admin@reconstruction.com',
                'password' => 'password123',
                'phone' => '1234567890',
                'user_type' => 'admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'مؤسسة الإعمار',
                'email' => 'institution@reconstruction.com',
                'password' => 'password123',
                'phone' => '0987654321',
                'user_type' => 'institution',
                'institution_name' => 'مؤسسة الإعمار الوطنية',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'أحمد المتطوع',
                'email' => 'volunteer@reconstruction.com',
                'password' => 'password123',
                'phone' => '5555555555',
                'user_type' => 'volunteer',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'محمد المواطن',
                'email' => 'citizen@reconstruction.com',
                'password' => 'password123',
                'phone' => '4444444444',
                'user_type' => 'citizen',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            // إنشاء المستخدم باستخدام create لتفعيل mutators
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $userData['password'], // سيقوم mutator بتشفيره
                'phone' => $userData['phone'],
                'user_type' => $userData['user_type'],
                'institution_name' => $userData['institution_name'] ?? null,
                'email_verified_at' => $userData['email_verified_at'],
            ]);

            // تعيين الدور
            $user->assignRole($userData['user_type']);

            echo "✅ تم إنشاء: {$user->email} / password123\n";
        }
    }
}
