<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        if (User::where('email', 'admin@solarwise.com.ng')->exists()) {
            return;
        }

        User::create([
            'name' => 'MMI Tech Admin',
            'email' => 'admin@mmitech.com.ng',
            'password' => Hash::make('password123'), // Default password
            'email_verified_at' => now(),
        ]);
    }
}
