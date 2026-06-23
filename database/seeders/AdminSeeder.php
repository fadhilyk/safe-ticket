<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@safeticket.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'role' => 'admin',
            'status' => 'active',
        ]);
    }
}
