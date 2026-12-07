<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\RolesDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    //
    public function index(RolesDataTable $dataTable): View|JsonResponse
    {
        return $dataTable->render('backend.roles.index');
    }
}
