<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class MenuController extends Controller
{
    //
    public function getMenus()
    {
        $locale = app()->getLocale();

        return Menu::with([
            'translations' => function ($query) use ($locale) {
                $query->where('locale', $locale);
            },

            'children' => function ($query) use ($locale) {

                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with([
                        'translations' => function ($q) use ($locale) {
                            $q->where('locale', $locale);
                        },
                    ]);
            },
        ])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function index()
    {

        $menus = $this->getMenus();

        return view('backend.partials.sidebar', compact('menus'));
    }
}
