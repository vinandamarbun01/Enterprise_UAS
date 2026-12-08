<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'SmartStock Admin', 'username' => 'admin', 'email' => 'admin@smartstock.local', 'password' => 'Admin!2026', 'role' => 'admin'],
            ['name' => 'Staf Gudang', 'username' => 'gudang', 'email' => 'gudang@smartstock.local', 'password' => 'Gudang!2026', 'role' => 'gudang'],
            ['name' => 'Staf Kasir', 'username' => 'kasir', 'email' => 'kasir@smartstock.local', 'password' => 'Kasir!2026', 'role' => 'kasir'],
        ] as $account) {
            User::firstOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                ]
            );
        }
    }
}