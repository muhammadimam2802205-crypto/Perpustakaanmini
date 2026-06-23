<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    public function index()
    {
        $dataDenda = Pengembalian::with(['buku', 'member', 'admin'])
            ->orderBy('created_at', 'desc') // urutkan dari terbaru
            ->get();
        
        $totalDenda = $dataDenda->sum('denda'); // total seluruh denda
        
        return view('admin.denda.index', compact('dataDenda', 'totalDenda'));
    }
}