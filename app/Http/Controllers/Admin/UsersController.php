<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\UsersDataTables;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index(UsersDataTables $dataTable)
    {
        return $dataTable->render("admin-views.data-users");
    }
}
