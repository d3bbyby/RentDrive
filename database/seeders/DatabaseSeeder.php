<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rentdrive.com'],
            [
                'name' => 'Administrator',
                'password' => 'Admin12345',
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
