<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $day = date('l');
        $dayOfMonth = date('d');
        $month = date('F');
        $year = date('Y');
        $adminName = Session::get('admin.nama_admin');
        
        return view('admin.dashboard', compact('day', 'dayOfMonth', 'month', 'year', 'adminName'));
    }
}