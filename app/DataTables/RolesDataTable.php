<?php

namespace App\DataTables;

use App\Models\Role;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class RolesDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('name', fn (Role $role): string => $role->name ?? '-')
            ->editColumn('description', fn (Role $role): string => $role->description ?? '-')
            ->editColumn('status', fn (Role $role): string => $role->status ? 'Active' : 'Inactive')
            ->editColumn('created_at', fn (Role $role): string => $role->created_at?->format('Y-m-d H:i') ?? '-')
            ->addColumn('action', 'backend.roles.partials.action')
            ->rawColumns(['action'])
            ->setRowId('id');
    }

    public function query(Role $model): QueryBuilder
    {
        return $model->newQuery()->select([
            'id',
            'name',
            'description',
            'status',
            'created_at',
        ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('role-table')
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

            Column::make('name')
                ->title('Role Name'),

            Column::make('description')
                ->title('Description')
                ->orderable(false),

            Column::make('status')
                ->title('Status'),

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
        return 'Roles_'.date('YmdHis');
    }
}
