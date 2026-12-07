<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\AdminTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = Admin::updateOrCreate(
            ['email' => 'superadmin@liva.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password123'),
                'phone' => '012000001',
                'gender' => 'Other',
                'address' => 'Phnom Penh, Cambodia',
                'role' => 'Super Admin',
                'status' => true,
            ]
        );

        $admin = Admin::updateOrCreate(
            ['email' => 'admin@liva.com'],
            [
                'name' => 'LIVA Admin',
                'username' => 'admin',
                'password' => Hash::make('123'),
                'phone' => '012000002',
                'gender' => 'Female',
                'address' => 'Phnom Penh, Cambodia',
                'role' => 'Admin',
                'status' => true,
                'created_by' => $superAdmin->id,
                'updated_by' => $superAdmin->id,
            ]
        );

        $translations = [
            [
                'admin_id' => $superAdmin->id,
                'locale' => 'en',
                'name' => 'Super Admin',
                'address' => 'Phnom Penh, Cambodia',
            ],
            [
                'admin_id' => $superAdmin->id,
                'locale' => 'km',
                'name' => 'អ្នកគ្រប់គ្រងជាន់ខ្ពស់',
                'address' => 'រាជធានីភ្នំពេញ កម្ពុជា',
            ],
            [
                'admin_id' => $admin->id,
                'locale' => 'en',
                'name' => 'LIVA Admin',
                'address' => 'Phnom Penh, Cambodia',
            ],
            [
                'admin_id' => $admin->id,
                'locale' => 'km',
                'name' => 'អ្នកគ្រប់គ្រង LIVA',
                'address' => 'រាជធានីភ្នំពេញ កម្ពុជា',
            ],
        ];

        foreach ($translations as $translation) {
            AdminTranslation::updateOrCreate(
                [
                    'admin_id' => $translation['admin_id'],
                    'locale' => $translation['locale'],
                ],
                [
                    'name' => $translation['name'],
                    'address' => $translation['address'],
                ]
            );
        }
    }
}
