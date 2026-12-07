<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuTranslation;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_seeder_populates_all_demo_menus_and_translations(): void
    {
        $this->seed(MenuSeeder::class);

        $this->assertSame(8, Menu::whereNull('parent_id')->count());
        $this->assertSame(19, Menu::whereNotNull('parent_id')->count());
        $this->assertSame(27, Menu::count());
        $this->assertSame(54, MenuTranslation::count());

        $products = Menu::where('slug', 'products')->firstOrFail();
        $this->assertSame(8, $products->children()->count());
        $this->assertSame('ផលិតផល', $products->translation('km')?->name);
    }
}
