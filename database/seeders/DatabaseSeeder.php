<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run all seeders
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            BranchSeeder::class,
            SettingSeeder::class,
        ]);

        // Delete test user if exists
        User::where('email', 'test@example.com')->delete();

        // Create Super Admin user
        User::updateOrCreate(
            ['email' => 'admin@loancompany.ug'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'role_id' => 1, // Super Admin role
                'branch_id' => 1, // Head Office
                'phone' => '+256700000000',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        echo "\n✅ Database seeded successfully!\n";
        echo "📧 Email: admin@loancompany.ug\n";
        echo "🔑 Password: password\n\n";
    }
}