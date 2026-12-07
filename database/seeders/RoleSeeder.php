<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\RoleTranslation;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'description' => 'Full system access',
                'translations' => [
                    'en' => ['name' => 'Super Admin', 'description' => 'Full system access'],
                    'km' => ['name' => 'អ្នកគ្រប់គ្រងជាន់ខ្ពស់', 'description' => 'សិទ្ធិគ្រប់គ្រងប្រព័ន្ធទាំងមូល'],
                ],
            ],
            [
                'name' => 'Admin',
                'description' => 'Manage overall store operations',
                'translations' => [
                    'en' => ['name' => 'Admin', 'description' => 'Manage overall store operations'],
                    'km' => ['name' => 'អ្នកគ្រប់គ្រង', 'description' => 'គ្រប់គ្រងប្រតិបត្តិការហាងទូទៅ'],
                ],
            ],
            [
                'name' => 'Manager',
                'description' => 'Manage products, orders and staff',
                'translations' => [
                    'en' => ['name' => 'Manager', 'description' => 'Manage products, orders and staff'],
                    'km' => ['name' => 'ប្រធានគ្រប់គ្រង', 'description' => 'គ្រប់គ្រងផលិតផល ការបញ្ជាទិញ និងបុគ្គលិក'],
                ],
            ],
            [
                'name' => 'Product Manager',
                'description' => 'Manage products, categories and brands',
                'translations' => [
                    'en' => ['name' => 'Product Manager', 'description' => 'Manage products, categories and brands'],
                    'km' => ['name' => 'អ្នកគ្រប់គ្រងផលិតផល', 'description' => 'គ្រប់គ្រងផលិតផល ប្រភេទ និងម៉ាក'],
                ],
            ],
            [
                'name' => 'Order Manager',
                'description' => 'Manage customer orders',
                'translations' => [
                    'en' => ['name' => 'Order Manager', 'description' => 'Manage customer orders'],
                    'km' => ['name' => 'អ្នកគ្រប់គ្រងការបញ្ជាទិញ', 'description' => 'គ្រប់គ្រងការបញ្ជាទិញរបស់អតិថិជន'],
                ],
            ],
            [
                'name' => 'Inventory Manager',
                'description' => 'Manage stock and inventory',
                'translations' => [
                    'en' => ['name' => 'Inventory Manager', 'description' => 'Manage stock and inventory'],
                    'km' => ['name' => 'អ្នកគ្រប់គ្រងស្តុក', 'description' => 'គ្រប់គ្រងស្តុក និងទំនិញ'],
                ],
            ],
            [
                'name' => 'Customer Support',
                'description' => 'Manage customer inquiries',
                'translations' => [
                    'en' => ['name' => 'Customer Support', 'description' => 'Manage customer inquiries'],
                    'km' => ['name' => 'ផ្នែកគាំទ្រអតិថិជន', 'description' => 'គ្រប់គ្រងសំណួរ និងជំនួយអតិថិជន'],
                ],
            ],
            [
                'name' => 'Marketing Manager',
                'description' => 'Manage promotions, coupons and banners',
                'translations' => [
                    'en' => ['name' => 'Marketing Manager', 'description' => 'Manage promotions, coupons and banners'],
                    'km' => ['name' => 'អ្នកគ្រប់គ្រងទីផ្សារ', 'description' => 'គ្រប់គ្រងការផ្សព្វផ្សាយ គូប៉ុង និងបដា'],
                ],
            ],
            [
                'name' => 'Accountant',
                'description' => 'Manage payments and sales reports',
                'translations' => [
                    'en' => ['name' => 'Accountant', 'description' => 'Manage payments and sales reports'],
                    'km' => ['name' => 'គណនេយ្យករ', 'description' => 'គ្រប់គ្រងការទូទាត់ និងរបាយការណ៍លក់'],
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::updateOrCreate(
                ['name' => $roleData['name']],
                [
                    'description' => $roleData['description'],
                    'status' => true,
                ]
            );

            foreach ($roleData['translations'] as $locale => $translation) {
                RoleTranslation::updateOrCreate(
                    [
                        'role_id' => $role->id,
                        'locale' => $locale,
                    ],
                    [
                        'name' => $translation['name'],
                        'description' => $translation['description'],
                    ]
                );
            }
        }
    }
}
