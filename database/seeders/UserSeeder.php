<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Admin@1234');
        $now      = now();

        $users = [
            ['name' => 'Super Admin',    'email' => 'superadmin@venkattex.com', 'role' => 'superadmin'],
            ['name' => 'Admin',          'email' => 'admin@venkattex.com',      'role' => 'admin'],
            ['name' => 'Loom Manager',   'email' => 'loom@venkattex.com',       'role' => 'staff'],
            ['name' => 'Warp Manager',   'email' => 'warp@venkattex.com',       'role' => 'staff'],
            ['name' => 'Accountant',     'email' => 'accountant@venkattex.com', 'role' => 'staff'],
            ['name' => 'Deena Karan',    'email' => 'deena.karan@gmail.com',    'role' => 'staff'],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                [
                    'name'              => $user['name'],
                    'email'             => $user['email'],
                    'password'          => $password,
                    'role'              => $user['role'],
                    'email_verified_at' => $now,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]
            );
        }

        $this->command->info('Users seeded/updated successfully!');
        $this->command->info('Password for all: Admin@1234');
        $this->command->info('Emails: superadmin@venkattex.com, admin@venkattex.com ...');
    }
}
