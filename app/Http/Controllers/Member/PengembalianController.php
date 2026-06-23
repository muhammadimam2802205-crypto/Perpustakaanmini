<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PengembalianController extends Controller
{
    public function index()
    {
        $nisn = Session::get('member.nisn');
        $dataPengembalian = Pengembalian::with(['buku', 'member', 'admin'])
            ->where('nisn', $nisn)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('member.pengembalian.index', compact('dataPengembalian'));
    }
}