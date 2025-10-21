<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Customer Management
            ['name' => 'customers.view', 'display_name' => 'View Customers', 'module' => 'customers'],
            ['name' => 'customers.create', 'display_name' => 'Create Customers', 'module' => 'customers'],
            ['name' => 'customers.edit', 'display_name' => 'Edit Customers', 'module' => 'customers'],
            ['name' => 'customers.delete', 'display_name' => 'Delete Customers', 'module' => 'customers'],
            
            // Savings Management
            ['name' => 'savings.view', 'display_name' => 'View Savings', 'module' => 'savings'],
            ['name' => 'savings.deposit', 'display_name' => 'Make Deposits', 'module' => 'savings'],
            ['name' => 'savings.withdraw', 'display_name' => 'Make Withdrawals', 'module' => 'savings'],
            ['name' => 'savings.approve', 'display_name' => 'Approve Transactions', 'module' => 'savings'],
            
            // Loan Management
            ['name' => 'loans.view', 'display_name' => 'View Loans', 'module' => 'loans'],
            ['name' => 'loans.create', 'display_name' => 'Create Loan Applications', 'module' => 'loans'],
            ['name' => 'loans.approve', 'display_name' => 'Approve Loans', 'module' => 'loans'],
            ['name' => 'loans.disburse', 'display_name' => 'Disburse Loans', 'module' => 'loans'],
            ['name' => 'loans.repay', 'display_name' => 'Record Loan Payments', 'module' => 'loans'],
            ['name' => 'loans.restructure', 'display_name' => 'Restructure Loans', 'module' => 'loans'],
            ['name' => 'loans.writeoff', 'display_name' => 'Write Off Loans', 'module' => 'loans'],
            
            // Accounting
            ['name' => 'accounting.view', 'display_name' => 'View Accounting', 'module' => 'accounting'],
            ['name' => 'accounting.journal', 'display_name' => 'Create Journal Entries', 'module' => 'accounting'],
            ['name' => 'accounting.approve', 'display_name' => 'Approve Entries', 'module' => 'accounting'],
            
            // Reports
            ['name' => 'reports.financial', 'display_name' => 'View Financial Reports', 'module' => 'reports'],
            ['name' => 'reports.loans', 'display_name' => 'View Loan Reports', 'module' => 'reports'],
            ['name' => 'reports.savings', 'display_name' => 'View Savings Reports', 'module' => 'reports'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'module' => 'reports'],
            
            // Settings
            ['name' => 'settings.view', 'display_name' => 'View Settings', 'module' => 'settings'],
            ['name' => 'settings.edit', 'display_name' => 'Edit Settings', 'module' => 'settings'],
            
            // Users
            ['name' => 'users.view', 'display_name' => 'View Users', 'module' => 'users'],
            ['name' => 'users.create', 'display_name' => 'Create Users', 'module' => 'users'],
            ['name' => 'users.edit', 'display_name' => 'Edit Users', 'module' => 'users'],
            ['name' => 'users.delete', 'display_name' => 'Delete Users', 'module' => 'users'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->insert(array_merge($permission, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}