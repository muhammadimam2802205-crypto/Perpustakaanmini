<?php

namespace App\Http\Controllers\Member;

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
        $memberName = Session::get('member.nama');
        
        return view('member.dashboard', compact('day', 'dayOfMonth', 'month', 'year', 'memberName'));
    }
}