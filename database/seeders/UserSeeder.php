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
                'name'     => 'Admin RawsStudio',
                'email'    => 'admin@rawsstudio.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'phone'    => '081200000001',
            ],
            [
                'name'     => 'Manajer RawsStudio',
                'email'    => 'manajer@rawsstudio.com',
                'password' => Hash::make('password'),
                'role'     => 'manajer',
                'phone'    => '081200000002',
            ],
            [
                'name'     => 'Kru Studio',
                'email'    => 'kru@rawsstudio.com',
                'password' => Hash::make('password'),
                'role'     => 'kru',
                'phone'    => '081200000003',
            ],
            [
                'name'     => 'Customer Demo',
                'email'    => 'customer@rawsstudio.com',
                'password' => Hash::make('password'),
                'role'     => 'customer',
                'phone'    => '081200000004',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
