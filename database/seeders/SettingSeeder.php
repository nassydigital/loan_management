<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Company Settings
            [
                'key' => 'company_name',
                'value' => 'Your Loan & Savings Company',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Company Name',
                'description' => 'Official company name',
            ],
            [
                'key' => 'company_email',
                'value' => 'info@loancompany.ug',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Company Email',
                'description' => 'Primary company email address',
            ],
            [
                'key' => 'company_phone',
                'value' => '+256700000000',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Company Phone',
                'description' => 'Primary company phone number',
            ],
            [
                'key' => 'currency',
                'value' => 'UGX',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Currency',
                'description' => 'Default system currency',
            ],
            [
                'key' => 'currency_symbol',
                'value' => 'UGX',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Currency Symbol',
                'description' => 'Currency symbol for display',
            ],
            
            // Loan Settings
            [
                'key' => 'max_interest_rate',
                'value' => '2.8',
                'type' => 'number',
                'group' => 'loan',
                'label' => 'Maximum Interest Rate (%)',
                'description' => 'Maximum monthly interest rate (UMRA: 2.8%)',
            ],
            [
                'key' => 'allow_compound_interest',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'loan',
                'label' => 'Allow Compound Interest',
                'description' => 'UMRA prohibits compound interest',
            ],
            [
                'key' => 'late_payment_penalty_rate',
                'value' => '1.0',
                'type' => 'number',
                'group' => 'loan',
                'label' => 'Late Payment Penalty (%)',
                'description' => 'Penalty rate for late payments',
            ],
            [
                'key' => 'dormant_account_months',
                'value' => '6',
                'type' => 'number',
                'group' => 'savings',
                'label' => 'Dormant Account Period (months)',
                'description' => 'Months of inactivity before account is marked dormant',
            ],
            
            // SMS Settings
            [
                'key' => 'sms_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'sms',
                'label' => 'Enable SMS',
                'description' => 'Enable or disable SMS notifications',
            ],
            [
                'key' => 'sms_provider',
                'value' => 'africas_talking',
                'type' => 'text',
                'group' => 'sms',
                'label' => 'SMS Provider',
                'description' => 'SMS gateway provider',
            ],
            
            // Email Settings
            [
                'key' => 'email_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'email',
                'label' => 'Enable Email',
                'description' => 'Enable or disable email notifications',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}