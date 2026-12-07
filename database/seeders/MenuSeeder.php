<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuTranslation;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Dashboard',
                'slug' => 'dashboard',
                'icon' => 'bi bi-speedometer2',
                'route_name' => 'admin.dashboard',
                'sort_order' => 1,
                'km' => 'ផ្ទាំងគ្រប់គ្រង',
                'children' => [],
            ],
            [
                'name' => 'Products',
                'slug' => 'products',
                'icon' => 'bi bi-box-seam',
                'route_name' => null,
                'sort_order' => 2,
                'km' => 'ផលិតផល',
                'children' => [
                    ['name' => 'All Products', 'slug' => 'all-products', 'route_name' => null, 'sort_order' => 1, 'km' => 'ផលិតផលទាំងអស់'],
                    ['name' => 'Categories', 'slug' => 'categories', 'route_name' => null, 'sort_order' => 2, 'km' => 'ប្រភេទផលិតផល'],
                    ['name' => 'Sub Categories', 'slug' => 'sub-categories', 'route_name' => null, 'sort_order' => 3, 'km' => 'ប្រភេទរង'],
                    ['name' => 'Brand', 'slug' => 'brand', 'route_name' => null, 'sort_order' => 4, 'km' => 'ម៉ាកផលិតផល'],
                    ['name' => 'Type skin', 'slug' => 'type-skin', 'route_name' => null, 'sort_order' => 5, 'km' => 'ប្រភេទស្បែក'],
                    ['name' => 'Units', 'slug' => 'units', 'route_name' => null, 'sort_order' => 6, 'km' => 'ឯកតា'],
                    ['name' => 'Labels', 'slug' => 'labels', 'route_name' => null, 'sort_order' => 7, 'km' => 'ស្លាកសញ្ញា'],
                    ['name' => 'Coupons', 'slug' => 'coupons', 'route_name' => null, 'sort_order' => 8, 'km' => 'គូប៉ុង'],
                ],
            ],
            [
                'name' => 'Orders',
                'slug' => 'orders',
                'icon' => 'bi bi-cart3',
                'route_name' => null,
                'sort_order' => 3,
                'km' => 'ការបញ្ជាទិញ',
                'children' => [
                    ['name' => 'All Orders', 'slug' => 'all-orders', 'route_name' => null, 'sort_order' => 1, 'km' => 'ការបញ្ជាទិញទាំងអស់'],
                    ['name' => 'Shipping Method', 'slug' => 'shipping-method', 'route_name' => null, 'sort_order' => 2, 'km' => 'វិធីសាស្ត្រដឹកជញ្ជូន'],
                ],
            ],
            [
                'name' => 'Reports',
                'slug' => 'reports',
                'icon' => 'bi bi-bar-chart',
                'route_name' => null,
                'sort_order' => 4,
                'km' => 'របាយការណ៍',
                'children' => [
                    ['name' => 'Sales Record', 'slug' => 'sales-record', 'route_name' => null, 'sort_order' => 1, 'km' => 'កំណត់ត្រាលក់'],
                    ['name' => 'Stock Balance', 'slug' => 'stock-balance', 'route_name' => null, 'sort_order' => 2, 'km' => 'សមតុល្យស្តុក'],
                ],
            ],
            [
                'name' => 'Users',
                'slug' => 'users',
                'icon' => 'bi bi-people',
                'route_name' => null,
                'sort_order' => 5,
                'km' => 'អ្នកប្រើប្រាស់',
                'children' => [
                    ['name' => 'All Users', 'slug' => 'all-users', 'route_name' => 'admin.admins.index', 'sort_order' => 1, 'km' => 'អ្នកប្រើប្រាស់ទាំងអស់'],
                    ['name' => 'Add User', 'slug' => 'add-user', 'route_name' => null, 'sort_order' => 2, 'km' => 'បន្ថែមអ្នកប្រើប្រាស់'],
                    ['name' => 'User Roles', 'slug' => 'user-roles', 'route_name' => 'admin.roles.index', 'sort_order' => 3, 'km' => 'តួនាទីអ្នកប្រើប្រាស់'],
                ],
            ],
            [
                'name' => 'Settings',
                'slug' => 'settings',
                'icon' => 'bi bi-gear',
                'route_name' => null,
                'sort_order' => 6,
                'km' => 'ការកំណត់',
                'children' => [
                    ['name' => 'General', 'slug' => 'general-settings', 'route_name' => null, 'sort_order' => 1, 'km' => 'ទូទៅ'],
                    ['name' => 'Security', 'slug' => 'security', 'route_name' => null, 'sort_order' => 2, 'km' => 'សុវត្ថិភាព'],
                ],
            ],
            [
                'name' => 'Customers',
                'slug' => 'customers',
                'icon' => 'bi bi-person-badge',
                'route_name' => null,
                'sort_order' => 7,
                'km' => 'អតិថិជន',
                'children' => [
                    ['name' => 'Users Register', 'slug' => 'users-register', 'route_name' => null, 'sort_order' => 1, 'km' => 'អតិថិជនចុះឈ្មោះ'],
                    ['name' => 'User Walkins', 'slug' => 'user-walkins', 'route_name' => null, 'sort_order' => 2, 'km' => 'អតិថិជនទិញផ្ទាល់'],
                ],
            ],
            [
                'name' => 'Profile',
                'slug' => 'profile',
                'icon' => 'bi bi-person-circle',
                'route_name' => null,
                'sort_order' => 8,
                'km' => 'ប្រវត្តិរូប',
                'children' => [],
            ],
        ];

        foreach ($menus as $menuData) {
            $parent = $this->upsertMenu($menuData);

            foreach ($menuData['children'] as $childData) {
                $this->upsertMenu($childData, $parent->id);
            }
        }
    }

    /**
     * Create or update a menu item and its English/Khmer translations.
     *
     * @param  array<string, mixed>  $data
     */
    private function upsertMenu(array $data, ?int $parentId = null): Menu
    {
        $menu = Menu::updateOrCreate(
            ['slug' => $data['slug']],
            [
                'parent_id' => $parentId,
                'name' => $data['name'],
                'icon' => $data['icon'] ?? null,
                'route_name' => $data['route_name'] ?? null,
                'url' => $data['url'] ?? null,
                'type' => $data['type'] ?? 'menu',
                'sort_order' => $data['sort_order'],
                'is_active' => true,
            ]
        );

        foreach (['en' => $data['name'], 'km' => $data['km']] as $locale => $translatedName) {
            MenuTranslation::updateOrCreate(
                [
                    'menu_id' => $menu->id,
                    'locale' => $locale,
                ],
                [
                    'name' => $translatedName,
                ]
            );
        }

        return $menu;
    }
}
