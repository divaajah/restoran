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
                'nama' => 'Manajer Restoran',
                'email' => 'manajer@restoran.com',
                'password' => Hash::make('password'),
                'role' => 'manajer',
                'status' => 1,
            ],
            [
                'nama' => 'Kasir Satu',
                'email' => 'kasir@restoran.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'status' => 1,
            ],
            [
                'nama' => 'Purwanto Gudang',
                'email' => 'gudang@restoran.com',
                'password' => Hash::make('password'),
                'role' => 'gudang',
                'status' => 1,
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
