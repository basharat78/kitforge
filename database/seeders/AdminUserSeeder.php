<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Creates the super admin if it doesn't already exist.
        // firstOrCreate prevents a duplicate if you run the seeder twice.
        // The User model's 'hashed' cast on password means we don't need Hash::make().
        User::firstOrCreate(
            ['email' => 'admin@taskpilot.test'],
            [
                'name'              => 'Super Admin',
                'password'          => 'password',
                'role'              => 'super_admin',
                'email_verified_at' => now(),
                'timezone'          => 'UTC',
            ]
        );

        // Also seed 10 regular demo users for testing
        User::factory()->count(10)->create(['role' => 'user']);

        $this->command->info('✓ Super admin → admin@taskpilot.test / password');
        $this->command->info('✓ 10 demo users created');
    }
}
