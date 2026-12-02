<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EmployeePerformanceRetailRecord;
use App\Models\EmployeePerformanceRetailParty;
use App\Models\EmployeePerformanceRetailCash;
use App\Models\EmployeePerformanceRetailCrew;
use App\Models\EmployeePerformanceRetailSupply;
use App\Models\EmployeePerformanceRetailDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Ridgelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000044',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@employee-performance-retail.test'],
            [
                'name' => 'Hana Chen Ridgelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000000441',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@employee-performance-retail.test'],
            [
                'name' => 'Kenji Wong Ridgelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000000442',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgelane',
            'legal_name' => 'Ridgelane Employee Performance Retail',
            'tagline' => 'Employee Performance Retail in Manila',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '144 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000044',
            'company_email' => 'hello@employee-performance-retail.test',
            'whatsapp' => '6300000044',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'RIDG-0044',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EmployeePerformanceRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Employee Performance Retail record 1 · Hana Chen · Ridgelane'],
            [
                'counter_name' => 'Employee Performance Retail record 1 · Hana Chen · Ridgelane',
                'sku_code' => 'Manila SKU 1',
                'aisle_code' => 'Manila Aisle 1',
                'sold_on' => '2026-12-18',
                'window_end' => '2026-12-18 08:15:00',
                'sequence_no' => 46
            ]
        );
        EmployeePerformanceRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Employee Performance Retail record 2 · Kenji Wong · Ridgelane'],
            [
                'counter_name' => 'Employee Performance Retail record 2 · Kenji Wong · Ridgelane',
                'sku_code' => 'Manila SKU 2',
                'aisle_code' => 'Manila Aisle 2',
                'sold_on' => '2026-12-19',
                'window_end' => '2026-12-19 09:15:00',
                'sequence_no' => 51
            ]
        );
        EmployeePerformanceRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Employee Performance Retail record 3 · Mei Chen · Ridgelane'],
            [
                'counter_name' => 'Employee Performance Retail record 3 · Mei Chen · Ridgelane',
                'sku_code' => 'Manila SKU 3',
                'aisle_code' => 'Manila Aisle 3',
                'sold_on' => '2026-12-20',
                'window_end' => '2026-12-20 10:15:00',
                'sequence_no' => 56
            ]
        );
        EmployeePerformanceRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Employee Performance Retail record 4 · Sora Wong · Ridgelane'],
            [
                'counter_name' => 'Employee Performance Retail record 4 · Sora Wong · Ridgelane',
                'sku_code' => 'Manila SKU 4',
                'aisle_code' => 'Manila Aisle 4',
                'sold_on' => '2026-12-21',
                'window_end' => '2026-12-21 11:15:00',
                'sequence_no' => 61
            ]
        );
        EmployeePerformanceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Employee Performance Retail party 1 · Minh Chen · Ridgelane'],
            [
                'shopper_name' => 'Employee Performance Retail party 1 · Minh Chen · Ridgelane',
                'loyalty_code' => 'Manila Loyalty code 1',
                'visit_count' => 46,
                'preferred_aisle' => 'Manila Preferred aisle 1',
                'channel_name' => 'Minh Chen',
                'tax_amount' => 887.00
            ]
        );
        EmployeePerformanceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Employee Performance Retail party 2 · Aya Wong · Ridgelane'],
            [
                'shopper_name' => 'Employee Performance Retail party 2 · Aya Wong · Ridgelane',
                'loyalty_code' => 'Manila Loyalty code 2',
                'visit_count' => 51,
                'preferred_aisle' => 'Manila Preferred aisle 2',
                'channel_name' => 'Aya Wong',
                'tax_amount' => 911.00
            ]
        );
        EmployeePerformanceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Employee Performance Retail party 3 · Wei Chen · Ridgelane'],
            [
                'shopper_name' => 'Employee Performance Retail party 3 · Wei Chen · Ridgelane',
                'loyalty_code' => 'Manila Loyalty code 3',
                'visit_count' => 56,
                'preferred_aisle' => 'Manila Preferred aisle 3',
                'channel_name' => 'Wei Chen',
                'tax_amount' => 935.00
            ]
        );
        EmployeePerformanceRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Employee Performance Retail party 4 · Haruto Wong · Ridgelane'],
            [
                'shopper_name' => 'Employee Performance Retail party 4 · Haruto Wong · Ridgelane',
                'loyalty_code' => 'Manila Loyalty code 4',
                'visit_count' => 61,
                'preferred_aisle' => 'Manila Preferred aisle 4',
                'channel_name' => 'Haruto Wong',
                'tax_amount' => 959.00
            ]
        );
        EmployeePerformanceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Employee Performance Retail cash 1 · Linh Chen · Ridgelane'],
            [
                'money_title' => 'Employee Performance Retail cash 1 · Linh Chen · Ridgelane',
                'payer_name' => 'Linh Chen',
                'chase_on' => '2026-12-18',
                'currency_code' => 'Manila Currency 1',
                'late_fee' => 898.00,
                'money_note' => 'Employee Performance Retail cash 1 · Linh Chen · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 898.00 PHP. It belongs on the Money · Ridgelane book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Employee Performance Retail cash 2 · Jiwoo Wong · Ridgelane'],
            [
                'money_title' => 'Employee Performance Retail cash 2 · Jiwoo Wong · Ridgelane',
                'payer_name' => 'Jiwoo Wong',
                'chase_on' => '2026-12-19',
                'currency_code' => 'Manila Currency 2',
                'late_fee' => 922.00,
                'money_note' => 'Employee Performance Retail cash 2 · Jiwoo Wong · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 922.00 PHP. It belongs on the Money · Ridgelane book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Employee Performance Retail cash 3 · An Chen · Ridgelane'],
            [
                'money_title' => 'Employee Performance Retail cash 3 · An Chen · Ridgelane',
                'payer_name' => 'An Chen',
                'chase_on' => '2026-12-20',
                'currency_code' => 'Manila Currency 3',
                'late_fee' => 946.00,
                'money_note' => 'Employee Performance Retail cash 3 · An Chen · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 946.00 PHP. It belongs on the Money · Ridgelane book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailCash::query()->updateOrCreate(
            ['money_title' => 'Employee Performance Retail cash 4 · Riku Wong · Ridgelane'],
            [
                'money_title' => 'Employee Performance Retail cash 4 · Riku Wong · Ridgelane',
                'payer_name' => 'Riku Wong',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Manila Currency 4',
                'late_fee' => 970.00,
                'money_note' => 'Employee Performance Retail cash 4 · Riku Wong · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 970.00 PHP. It belongs on the Money · Ridgelane book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Performance Retail crew 1 · Hana Chen Ridgelane · Ridgelane'],
            [
                'crew_name' => 'Employee Performance Retail crew 1 · Hana Chen Ridgelane · Ridgelane',
                'shift_name' => 'open',
                'hourly_rate' => 909.00,
                'hours_week' => 46,
                'review_on' => '2026-12-18',
                'crew_note' => 'Employee Performance Retail crew 1 · Hana Chen Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 909.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Performance Retail crew 2 · Kenji Wong Ridgelane · Ridgelane'],
            [
                'crew_name' => 'Employee Performance Retail crew 2 · Kenji Wong Ridgelane · Ridgelane',
                'shift_name' => 'mid',
                'hourly_rate' => 933.00,
                'hours_week' => 51,
                'review_on' => '2026-12-19',
                'crew_note' => 'Employee Performance Retail crew 2 · Kenji Wong Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 933.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Performance Retail crew 3 · Mei Chen Ridgelane · Ridgelane'],
            [
                'crew_name' => 'Employee Performance Retail crew 3 · Mei Chen Ridgelane · Ridgelane',
                'shift_name' => 'close',
                'hourly_rate' => 957.00,
                'hours_week' => 56,
                'review_on' => '2026-12-20',
                'crew_note' => 'Employee Performance Retail crew 3 · Mei Chen Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 957.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Performance Retail crew 4 · Sora Wong Ridgelane · Ridgelane'],
            [
                'crew_name' => 'Employee Performance Retail crew 4 · Sora Wong Ridgelane · Ridgelane',
                'shift_name' => 'night',
                'hourly_rate' => 981.00,
                'hours_week' => 61,
                'review_on' => '2026-12-21',
                'crew_note' => 'Employee Performance Retail crew 4 · Sora Wong Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 981.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.'
            ]
        );
        EmployeePerformanceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Performance Retail supply 1 · Minh Chen Ridgelane · Ridgelane'],
            [
                'supplier_name' => 'Employee Performance Retail supply 1 · Minh Chen Ridgelane · Ridgelane',
                'sku_code' => 'Manila Supplier SKU 1',
                'last_cost' => 920.00,
                'lead_days' => 46,
                'contract_until' => '2026-12-18',
                'currency_code' => 'Manila Currency 1'
            ]
        );
        EmployeePerformanceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Performance Retail supply 2 · Aya Wong Ridgelane · Ridgelane'],
            [
                'supplier_name' => 'Employee Performance Retail supply 2 · Aya Wong Ridgelane · Ridgelane',
                'sku_code' => 'Manila Supplier SKU 2',
                'last_cost' => 944.00,
                'lead_days' => 51,
                'contract_until' => '2026-12-19',
                'currency_code' => 'Manila Currency 2'
            ]
        );
        EmployeePerformanceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Performance Retail supply 3 · Wei Chen Ridgelane · Ridgelane'],
            [
                'supplier_name' => 'Employee Performance Retail supply 3 · Wei Chen Ridgelane · Ridgelane',
                'sku_code' => 'Manila Supplier SKU 3',
                'last_cost' => 968.00,
                'lead_days' => 56,
                'contract_until' => '2026-12-20',
                'currency_code' => 'Manila Currency 3'
            ]
        );
        EmployeePerformanceRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Performance Retail supply 4 · Haruto Wong Ridgelane · Ridgelane'],
            [
                'supplier_name' => 'Employee Performance Retail supply 4 · Haruto Wong Ridgelane · Ridgelane',
                'sku_code' => 'Manila Supplier SKU 4',
                'last_cost' => 992.00,
                'lead_days' => 61,
                'contract_until' => '2026-12-21',
                'currency_code' => 'Manila Currency 4'
            ]
        );
        EmployeePerformanceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Performance Retail diary 1 · Linh Chen Ridgelane · Ridgelane'],
            [
                'entry_title' => 'Employee Performance Retail diary 1 · Linh Chen Ridgelane · Ridgelane',
                'happened_at' => '2026-12-18 08:15:00',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => true,
                'entry_body' => 'Employee Performance Retail diary 1 · Linh Chen Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 931.00 PHP. It belongs on the Diary · Ridgelane book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        EmployeePerformanceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Performance Retail diary 2 · Jiwoo Wong Ridgelane · Ridgelane'],
            [
                'entry_title' => 'Employee Performance Retail diary 2 · Jiwoo Wong Ridgelane · Ridgelane',
                'happened_at' => '2026-12-19 09:15:00',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => false,
                'entry_body' => 'Employee Performance Retail diary 2 · Jiwoo Wong Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 955.00 PHP. It belongs on the Diary · Ridgelane book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        EmployeePerformanceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Performance Retail diary 3 · An Chen Ridgelane · Ridgelane'],
            [
                'entry_title' => 'Employee Performance Retail diary 3 · An Chen Ridgelane · Ridgelane',
                'happened_at' => '2026-12-20 10:15:00',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => true,
                'entry_body' => 'Employee Performance Retail diary 3 · An Chen Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 979.00 PHP. It belongs on the Diary · Ridgelane book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        EmployeePerformanceRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Performance Retail diary 4 · Riku Wong Ridgelane · Ridgelane'],
            [
                'entry_title' => 'Employee Performance Retail diary 4 · Riku Wong Ridgelane · Ridgelane',
                'happened_at' => '2026-12-21 11:15:00',
                'follow_up_on' => '2026-12-21',
                'closed_flag' => false,
                'entry_body' => 'Employee Performance Retail diary 4 · Riku Wong Ridgelane · Ridgelane is a retail row for Ridgelane in Manila, Philippines. The amount on this row is 1003.00 PHP. It belongs on the Diary · Ridgelane book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'employee-performance-retail-open'],
            [
                'title' => 'How Ridgelane opens Employee Performance Retail',
                'excerpt' => 'Employee Performance Retail at Ridgelane is how a Manila shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Ridgelane in Manila runs Employee Performance Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'employee-performance-retail-monday'],
            [
                'title' => 'Employee Performance Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Employee Performance Retail, then Money · Ridgelane, then Diary · Ridgelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
