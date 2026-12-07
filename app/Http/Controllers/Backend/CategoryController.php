<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(CategoryDataTable $dataTable): View|JsonResponse
    {
        return $dataTable->render('backend.categories.index');
    }

    public function create(): View
    {
        $parents = Category::with('translations')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        return view('backend.categories.create', compact('parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'name_km' => ['nullable', 'string', 'max:255'],
            'description_km' => ['nullable', 'string'],
            'name_zh' => ['nullable', 'string', 'max:255'],
            'description_zh' => ['nullable', 'string'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:categories,slug'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'status' => ['nullable', 'boolean'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('categories', 'public')
            : null;

        $category = Category::create([
            'name' => $validated['name_en'],
            'parent_id' => $validated['parent_id'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name_en']),
            'image' => $imagePath,
            'status' => $request->boolean('status'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'created_by' => Auth::guard('admin')->id(),
        ]);

        $category->translations()->createMany([
            [
                'locale' => 'en',
                'name' => $validated['name_en'],
                'description' => $validated['description_en'] ?? null,
            ],
            [
                'locale' => 'km',
                'name' => $validated['name_km'] ?: $validated['name_en'],
                'description' => $validated['description_km'] ?? null,
            ],
            [
                'locale' => 'zh',
                'name' => $validated['name_zh'] ?: $validated['name_en'],
                'description' => $validated['description_zh'] ?? null,
            ],
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        $category->load('translations');

        $parents = Category::with('translations')
            ->whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->get();

        return view('backend.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'name_km' => ['nullable', 'string', 'max:255'],
            'description_km' => ['nullable', 'string'],
            'name_zh' => ['nullable', 'string', 'max:255'],
            'description_zh' => ['nullable', 'string'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category->id)],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', Rule::notIn([$category->id])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'status' => ['nullable', 'boolean'],
        ]);

        $imagePath = $category->image;
        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'name' => $validated['name_en'],
            'parent_id' => $validated['parent_id'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name_en']),
            'image' => $imagePath,
            'status' => $request->boolean('status'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'updated_by' => Auth::guard('admin')->id(),
        ]);

        $category->translations()->updateOrCreate(
            ['locale' => 'en'],
            [
                'name' => $validated['name_en'],
                'description' => $validated['description_en'] ?? null,
            ]
        );

        $category->translations()->updateOrCreate(
            ['locale' => 'km'],
            [
                'name' => $validated['name_km'] ?: $validated['name_en'],
                'description' => $validated['description_km'] ?? null,
            ]
        );

        $category->translations()->updateOrCreate(
            ['locale' => 'zh'],
            [
                'name' => $validated['name_zh'] ?: $validated['name_en'],
                'description' => $validated['description_zh'] ?? null,
            ]
        );

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->update(['deleted_by' => Auth::guard('admin')->id()]);
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
