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
            ->where('denda', '>', 0)
            ->get();
        
        return view('admin.denda.index', compact('dataDenda'));
    }
}