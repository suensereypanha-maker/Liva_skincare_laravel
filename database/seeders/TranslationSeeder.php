<?php

namespace Database\Seeders;

use App\Models\Translation;
use Illuminate\Database\Seeder;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            // English
            ['locale' => 'en', 'group' => 'admin', 'key' => 'welcome_title', 'value' => 'Welcome to Admin LIVA Dashboard'],
            ['locale' => 'en', 'group' => 'admin', 'key' => 'sign_in', 'value' => 'Sign in'],
            ['locale' => 'en', 'group' => 'admin', 'key' => 'dashboard', 'value' => 'Dashboard'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'super_admin', 'value' => 'Super Admin'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'admin', 'value' => 'Admin'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'manager', 'value' => 'Manager'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'product_manager', 'value' => 'Product Manager'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'order_manager', 'value' => 'Order Manager'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'inventory_manager', 'value' => 'Inventory Manager'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'customer_support', 'value' => 'Customer Support'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'marketing_manager', 'value' => 'Marketing Manager'],
            ['locale' => 'en', 'group' => 'role', 'key' => 'accountant', 'value' => 'Accountant'],

            // Khmer
            ['locale' => 'km', 'group' => 'admin', 'key' => 'welcome_title', 'value' => 'សូមស្វាគមន៍មកកាន់ផ្ទាំងគ្រប់គ្រង LIVA'],
            ['locale' => 'km', 'group' => 'admin', 'key' => 'sign_in', 'value' => 'ចូលប្រព័ន្ធ'],
            ['locale' => 'km', 'group' => 'admin', 'key' => 'dashboard', 'value' => 'ផ្ទាំងគ្រប់គ្រង'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'super_admin', 'value' => 'អ្នកគ្រប់គ្រងជាន់ខ្ពស់'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'admin', 'value' => 'អ្នកគ្រប់គ្រង'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'manager', 'value' => 'ប្រធានគ្រប់គ្រង'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'product_manager', 'value' => 'អ្នកគ្រប់គ្រងផលិតផល'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'order_manager', 'value' => 'អ្នកគ្រប់គ្រងការបញ្ជាទិញ'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'inventory_manager', 'value' => 'អ្នកគ្រប់គ្រងស្តុក'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'customer_support', 'value' => 'ផ្នែកគាំទ្រអតិថិជន'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'marketing_manager', 'value' => 'អ្នកគ្រប់គ្រងទីផ្សារ'],
            ['locale' => 'km', 'group' => 'role', 'key' => 'accountant', 'value' => 'គណនេយ្យករ'],
        ];

        foreach ($translations as $item) {
            Translation::updateOrCreate(
                [
                    'locale' => $item['locale'],
                    'group' => $item['group'],
                    'key' => $item['key'],
                ],
                [
                    'value' => $item['value'],
                    'status' => true,
                ]
            );
        }
    }
}
