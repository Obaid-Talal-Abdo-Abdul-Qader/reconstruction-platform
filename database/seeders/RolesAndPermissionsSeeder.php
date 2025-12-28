<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // إنشاء الأدوار فقط إذا لم تكن موجودة
        $this->createRoles();

        // إنشاء المستخدمين
        $this->createUsers();
    }

    private function createRoles()
    {
        $roles = [
            ['name' => 'admin', 'guard_name' => 'web'],
            ['name' => 'institution', 'guard_name' => 'web'],
            ['name' => 'volunteer', 'guard_name' => 'web'],
            ['name' => 'citizen', 'guard_name' => 'web'],
        ];

        foreach ($roles as $role) {
            if (!Role::where('name', $role['name'])->exists()) {
                Role::create($role);
                $this->command->info("✅ تم إنشاء دور: {$role['name']}");
            } else {
                $this->command->info("⚠️  الدور موجود مسبقاً: {$role['name']}");
            }
        }
    }

    private function createUsers()
    {
        // إنشاء المستخدم الإداري الافتراضي
        if (!User::where('email', 'admin@reconstruction.com')->exists()) {
            $admin = User::create([
                'name' => 'المشرف العام',
                'email' => 'admin@reconstruction.com',
                'phone' => '1234567890',
                'password' => Hash::make('password123'),
                'user_type' => 'admin',
                'status' => 'active',
            ]);
            $admin->assignRole('admin');
            $this->command->info("✅ تم إنشاء المشرف: admin@reconstruction.com");
        }

        // إنشاء مؤسسة اختبارية
        if (!User::where('email', 'institution@reconstruction.com')->exists()) {
            $institution = User::create([
                'name' => 'مؤسسة إعادة الإعمار الوطنية',
                'email' => 'institution@reconstruction.com',
                'phone' => '0987654321',
                'password' => Hash::make('password123'),
                'user_type' => 'institution',
                'institution_name' => 'مؤسسة إعادة الإعمار الوطنية',
                'address' => 'الرياض - المملكة العربية السعودية',
                'bio' => 'مؤسسة وطنية تعمل على إعادة إعمار المناطق المتضررة',
                'status' => 'active',
            ]);
            $institution->assignRole('institution');
            $this->command->info("✅ تم إنشاء المؤسسة: institution@reconstruction.com");
        }

        // إنشاء متطوع اختباري
        if (!User::where('email', 'volunteer@reconstruction.com')->exists()) {
            $volunteer = User::create([
                'name' => 'أحمد المتطوع',
                'email' => 'volunteer@reconstruction.com',
                'phone' => '1122334455',
                'password' => Hash::make('password123'),
                'user_type' => 'volunteer',
                'status' => 'active',
            ]);
            $volunteer->assignRole('volunteer');
            $this->command->info("✅ تم إنشاء المتطوع: volunteer@reconstruction.com");
        }

        // إنشاء مواطن اختباري
        if (!User::where('email', 'citizen@reconstruction.com')->exists()) {
            $citizen = User::create([
                'name' => 'محمد المواطن',
                'email' => 'citizen@reconstruction.com',
                'phone' => '5566778899',
                'password' => Hash::make('password123'),
                'user_type' => 'citizen',
                'status' => 'active',
            ]);
            $citizen->assignRole('citizen');
            $this->command->info("✅ تم إنشاء المواطن: citizen@reconstruction.com");
        }

        $this->command->info("\n🎉 تم إعداد النظام بنجاح!");
        $this->command->info("🔑 بيانات الدخول:");
        $this->command->info("   المشرف: admin@reconstruction.com / password123");
        $this->command->info("   المؤسسة: institution@reconstruction.com / password123");
        $this->command->info("   المتطوع: volunteer@reconstruction.com / password123");
        $this->command->info("   المواطن: citizen@reconstruction.com / password123");
    }
}
