<?php

namespace App\DataTables;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AdminDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder<Admin>  $query  Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('avatar', function (Admin $admin): string {
                if ($admin->avatar) {
                    $url = e(asset('storage/'.$admin->avatar));

                    return '<img src="'.$url.'" alt="'.e($admin->name).'" class="rounded-circle object-fit-cover" width="36" height="36">';
                }

                return '<span class="text-muted">-</span>';
            })
            ->editColumn('phone', fn (Admin $admin): string => $admin->phone ?? '-')
            ->editColumn('gender', fn (Admin $admin): string => $admin->gender ?? '-')
            ->editColumn('status', fn (Admin $admin): string => $admin->status ? 'Active' : 'Inactive')
            ->editColumn('last_login_at', fn (Admin $admin): string => $admin->last_login_at?->format('Y-m-d H:i') ?? '-')
            ->editColumn('created_at', fn (Admin $admin): string => $admin->created_at?->format('Y-m-d H:i') ?? '-')
            ->addColumn('action', 'backend.admins.partials.action')
            ->rawColumns(['avatar', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Admin>
     */
    public function query(Admin $model): QueryBuilder
    {
        return $model->newQuery()->select([
            'id',
            'avatar',
            'name',
            'username',
            'email',
            'phone',
            'gender',
            'role',
            'status',
            'last_login_at',
            'created_at',
        ]);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('admin-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'desc');
    }

    /**
     * Get the dataTable columns definition.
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
            Column::make('id'),
            Column::make('avatar')
                ->orderable(false)
                ->searchable(false),
            Column::make('name')
                ->visible(false),
            Column::make('username'),
            Column::make('email'),
            Column::make('phone'),
            Column::make('gender'),
            Column::make('role'),
            Column::make('status'),
            Column::make('last_login_at'),
            Column::make('created_at'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(100)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Admin_'.date('YmdHis');
    }
}
