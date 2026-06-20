<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::query();
        
        // Filter kategori
        $kategori = ['informatika', 'bisnis', 'filsafat', 'novel', 'sains'];
        foreach ($kategori as $kat) {
            if ($request->has($kat)) {
                $buku->where('kategori', $kat);
                break;
            }
        }
        
        // Search
        if ($request->has('search') && $request->keyword) {
            $keyword = $request->keyword;
            $buku->where('judul', 'LIKE', "%$keyword%")
                 ->orWhere('kategori', 'LIKE', "%$keyword%");
        }
        
        $buku = $buku->get();
        return view('member.buku.index', compact('buku'));
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('member.buku.show', compact('buku'));
    }
}