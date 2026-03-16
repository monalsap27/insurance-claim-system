<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'User Test',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);

        User::create([
            'name' => 'Verifier Test',
            'email' => 'verifier@test.com',
            'password' => Hash::make('password'),
            'role' => 'verifier'
        ]);

        User::create([
            'name' => 'Approver Test',
            'email' => 'approver@test.com',
            'password' => Hash::make('password'),
            'role' => 'approver'
        ]);
    }
}
