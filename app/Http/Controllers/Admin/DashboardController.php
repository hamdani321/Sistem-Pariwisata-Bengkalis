<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UsersModel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $dataUser = UsersModel::selectRaw("YEAR(created_at) as tahun, COUNT(username) as jumlah")->groupBy("tahun")->get();
        return view("admin-views.dashboard", compact('dataUser'));
    }
}
