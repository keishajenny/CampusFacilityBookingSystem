<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAccountsSeeder extends Seeder
{
    /**
     * Create shared development accounts for the group.
     */
    public function run(): void
    {
        // Only create these accounts in local/testing environments.
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        // Create or update the administrator account.
        User::updateOrCreate(
            ['email' => 'admin@campus.test'],
            [
                'name' => 'System Administrator',
                'password' => 'password123',
                'role' => 'administrator',
            ]
        );

        // Create or update the student account.
        User::updateOrCreate(
            ['email' => 'student@campus.test'],
            [
                'name' => 'Test Student',
                'password' => 'password123',
                'role' => 'student',
            ]
        );
    }
}
