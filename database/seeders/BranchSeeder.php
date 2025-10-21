<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            [
                'name' => 'Head Office',
                'code' => 'HO001',
                'phone' => '+256700000000',
                'email' => 'headoffice@loancompany.ug',
                'address' => 'Kampala, Uganda',
                'manager_name' => 'Main Manager',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kampala Branch',
                'code' => 'KB001',
                'phone' => '+256700000001',
                'email' => 'kampala@loancompany.ug',
                'address' => 'City Center, Kampala',
                'manager_name' => 'Branch Manager',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('branches')->insert($branches);
    }
}