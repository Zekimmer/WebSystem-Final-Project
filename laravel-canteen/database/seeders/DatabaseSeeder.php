<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('loginusers')->insertOrIgnore([
            'Username' => 'superadmin',
            'PasswordHash' => hash('sha256', 'superadmin123!'),
            'Role' => 'SuperAdmin',
            'IsActive' => true,
            'MustChangePassword' => false,
            'CreatedAt' => now(),
        ]);

        DB::table('students')->insertOrIgnore([
            ['student_id' => '308100-00001', 'first_name' => 'Lexter', 'last_name' => 'Evangelista', 'grade_level' => 7, 'section' => 'A', 'is_active' => true],
            ['student_id' => '308100-00002', 'first_name' => 'Dexter', 'last_name' => 'Lanot', 'grade_level' => 8, 'section' => 'B', 'is_active' => true],
        ]);

        DB::table('teachers')->insertOrIgnore([
            ['teacher_id' => 'TCH-2025-001', 'first_name' => 'Raven', 'last_name' => 'Barrientos', 'password_hash' => '', 'department' => 'Filipino', 'is_active' => true],
        ]);

        DB::table('employees')->insertOrIgnore([
            ['employee_id' => 'EMP-001', 'first_name' => 'Paul', 'last_name' => 'Hernandez', 'password_hash' => '', 'position' => 'Cashier', 'is_active' => true],
        ]);

        foreach ([
            ['308100-00001', 'Student', 'Evangelista308100-00001!'],
            ['308100-00002', 'Student', 'Lanot308100-00002!'],
            ['TCH-2025-001', 'Teacher', 'BarrientosTCH-2025-001!'],
            ['EMP-001', 'Staff', 'HernandezEMP-001!'],
        ] as [$username, $role, $password]) {
            DB::table('loginusers')->insertOrIgnore([
                'Username' => $username,
                'PasswordHash' => hash('sha256', $password),
                'Role' => $role,
                'IsActive' => true,
                'MustChangePassword' => true,
                'CreatedAt' => now(),
            ]);
        }

        foreach ([
            ['name' => 'Adobo', 'price' => 60, 'category' => 'Meal', 'stock' => 99, 'image_url' => null],
            ['name' => 'Sisig', 'price' => 65, 'category' => 'Meal', 'stock' => 99, 'image_url' => '/img/menu/aa224788-44c1-4db1-9728-c04c52e4299b.jpg'],
            ['name' => 'Pork Chop with Rice', 'price' => 60, 'category' => 'Rice Meal', 'stock' => 100, 'image_url' => '/img/menu/pork-chop-with-rice.jpg'],
            ['name' => 'Siomai (4pcs)', 'price' => 40, 'category' => 'Snack', 'stock' => 100, 'image_url' => '/img/menu/siomai.jpg'],
            ['name' => 'Iced Tea', 'price' => 20, 'category' => 'Beverage', 'stock' => 86, 'image_url' => '/img/menu/iced-tea.jpg'],
        ] as $item) {
            DB::table('menu_items')->insertOrIgnore($item);
        }

        $itemIds = DB::table('menu_items')->pluck('id');
        foreach (range(1, 7) as $day) {
            foreach ($itemIds as $itemId) {
                DB::table('menu_schedule')->insertOrIgnore(['day_of_week' => $day, 'menu_item_id' => $itemId]);
            }
        }
    }
}
