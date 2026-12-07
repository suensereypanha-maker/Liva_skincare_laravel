<?php

namespace App\DataTables;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CategoryDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('image', function (Category $category): string {
                if (! $category->image) {
                    return '<span class="text-muted">-</span>';
                }

                $url = asset('storage/'.$category->image);

                return '<img src="'.$url.'"
                    alt="Category"
                    width="50"
                    height="50"
                    class="rounded border"
                    style="object-fit: cover;">';
            })

            ->editColumn('name', fn ($category): string => $category->name ?? '-')

            ->editColumn('parent_name', fn ($category): string => $category->parent_name ?? '-')

            ->editColumn('status', fn (Category $category): string => $category->status ? 'Active' : 'Inactive')

            ->editColumn('created_at', fn (Category $category): string => $category->created_at?->format('Y-m-d H:i') ?? '-')

            ->addColumn('action', 'backend.categories.partials.action')

            ->rawColumns(['image', 'action'])

            ->setRowId('id');
    }

    public function query(Category $model): QueryBuilder
    {
        $locale = app()->getLocale();

        return $model->newQuery()

            ->leftJoin('category_translations as translation', function ($join) use ($locale) {
                $join->on('categories.id', '=', 'translation.category_id')
                    ->where('translation.locale', $locale);
            })

            ->leftJoin('categories as parents', 'categories.parent_id', '=', 'parents.id')

            ->leftJoin('category_translations as parent_translation', function ($join) use ($locale) {
                $join->on('parents.id', '=', 'parent_translation.category_id')
                    ->where('parent_translation.locale', $locale);
            })

            ->select([
                'categories.id',
                'categories.parent_id',
                'categories.name as category_name',
                'categories.image',
                'categories.slug',
                'categories.status',
                'categories.sort_order',
                'categories.created_at',
                'categories.updated_at',
                'translation.name as name',
                'parent_translation.name as parent_name',
            ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('category-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'asc');
    }

    /**
     * DataTable columns.
     *
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->orderable(false)
                ->width(40),

            Column::make('id')
                ->title('ID'),

            Column::make('image')
                ->title('Image')
                ->searchable(false)
                ->orderable(false)
                ->width(80),

            Column::make('name')
                ->title('Category Name')
                ->name('translation.name'),

            Column::make('parent_name')
                ->title('Parent Category')
                ->name('parent_translation.name'),

            Column::make('slug')
                ->title('Slug'),

            Column::make('status')
                ->title('Status'),

            Column::make('sort_order')
                ->title('Sort Order'),

            Column::make('created_at')
                ->title('Created At'),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->width(100)
                ->addClass('text-center'),
        ];
    }

    /**
     * Export filename.
     */
    protected function filename(): string
    {
        return 'Categories_'.date('YmdHis');
    }
}
