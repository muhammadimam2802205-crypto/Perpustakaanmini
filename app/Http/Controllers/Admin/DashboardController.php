<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Buku;
use App\Models\Member;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        $day = date('l');
        $dayOfMonth = date('d');
        $month = date('F');
        $year = date('Y');
        $adminName = Session::get('admin.nama_admin');

        // Statistik dashboard
        $totalBuku = Buku::count();
        $totalMember = Member::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();

        return view('admin.dashboard', compact(
            'day', 'dayOfMonth', 'month', 'year', 'adminName',
            'totalBuku', 'totalMember', 'totalPeminjaman', 'totalPengembalian'
        ));
    }
}