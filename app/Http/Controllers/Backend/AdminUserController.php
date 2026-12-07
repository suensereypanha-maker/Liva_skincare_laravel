<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\AdminDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(AdminDataTable $dataTable): View|JsonResponse
    {
        return $dataTable->render('backend.admins.index');
    }

    public function create(): View
    {
        return view('backend.admins.create');
    }
}
