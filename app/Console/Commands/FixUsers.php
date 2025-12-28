<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class FixUsers extends Command
{
    protected $signature = 'fix:users';
    protected $description = 'إصلاح وإعادة إنشاء المستخدمين الاختبارين';

    public function handle()
    {
        $this->info('🔧 بدء إصلاح المستخدمين...');

        // 1. تعطيل فحص الـ Foreign Keys مؤقتاً
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // 2. حذف جميع المستخدمين
        User::query()->delete();
        $this->info('🗑️ تم حذف جميع المستخدمين');

        // 3. إعادة تعيين الـ ID
        DB::statement('ALTER TABLE users AUTO_INCREMENT = 1');

        // 4. تأكد من وجود الأدوار
        $roles = ['admin', 'institution', 'volunteer', 'citizen'];
        foreach ($roles as $role) {
            if (!Role::where('name', $role)->exists()) {
                Role::create(['name' => $role, 'guard_name' => 'web']);
                $this->info("✅ تم إنشاء دور: $role");
            }
        }

        // 5. إنشاء المستخدمين الجدد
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
            $user->assignRole($userData['user_type']);
            $this->info("✅ تم إنشاء: " . $user->email . " / password123");
        }

        // 6. إعادة تفعيل فحص الـ Foreign Keys
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->info("\n🎉 تم الانتهاء!");
        $this->info("🔑 جميع كلمات المرور: password123");
        $this->info("\n🔗 رابط الدخول: http://127.0.0.1:8000/login");
        $this->info("👤 الحسابات:");
        $this->info("   - admin@reconstruction.com");
        $this->info("   - institution@reconstruction.com");
        $this->info("   - volunteer@reconstruction.com");
        $this->info("   - citizen@reconstruction.com");

        return Command::SUCCESS;
    }
}
