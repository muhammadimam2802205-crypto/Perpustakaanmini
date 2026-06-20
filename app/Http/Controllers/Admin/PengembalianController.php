<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $dataPeminjam = Pengembalian::with(['buku', 'member', 'admin', 'peminjaman'])
            ->get();
        
        return view('admin.pengembalian.index', compact('dataPeminjam'));
    }

    public function destroy($id)
    {
        Pengembalian::findOrFail($id)->delete();
        return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil dihapus');
    }
}