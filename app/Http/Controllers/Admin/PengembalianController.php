<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengembalian::with(['buku', 'member', 'admin', 'peminjaman']);
        
        if ($request->has('status_denda') && $request->status_denda != '') {
            $query->where('status_denda', $request->status_denda);
        }
        
        if ($request->has('nisn') && $request->nisn != '') {
            $query->where('nisn', 'like', '%' . $request->nisn . '%');
        }
        
        $dataPengembalian = $query->orderBy('created_at', 'desc')->get();
        $statusDendaList = ['Lunas', 'Belum Lunas'];
        
        return view('admin.pengembalian.index', compact('dataPengembalian', 'statusDendaList'));
    }

    public function show($id)
    {
        $pengembalian = Pengembalian::with(['buku', 'member', 'admin', 'peminjaman'])
            ->findOrFail($id);
        
        return view('admin.pengembalian.show', compact('pengembalian'));
    }

    public function edit($id)
    {
        $pengembalian = Pengembalian::with(['buku', 'member', 'admin', 'peminjaman'])
            ->findOrFail($id);
        $statusDendaList = ['Lunas', 'Belum Lunas'];
        
        return view('admin.pengembalian.edit', compact('pengembalian', 'statusDendaList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'buku_kembali' => 'required|date',
            'denda' => 'required|numeric|min:0',
            'status_denda' => 'required|in:Lunas,Belum Lunas',
            'keterlambatan' => 'required|in:YA,TIDAK',
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        
        if ($request->denda == 0 && $request->status_denda == 'Belum Lunas') {
            return back()->with('error', 'Jika denda 0, status denda harus Lunas!')->withInput();
        }
        
        $pengembalian->update([
            'buku_kembali' => $request->buku_kembali,
            'denda' => $request->denda,
            'status_denda' => $request->status_denda,
            'keterlambatan' => $request->keterlambatan,
        ]);

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diupdate!');
    }

    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        
        $peminjaman = Peminjaman::find($pengembalian->id_peminjaman);
        
        if ($peminjaman) {
            $peminjaman->status = 'Dipinjam';
            $peminjaman->save();
            
            $buku = Buku::find($pengembalian->id_buku);
            if ($buku) {
                $buku->stok = $buku->stok - 1;
                if ($buku->stok > 0) {
                    $buku->status = 'Tersedia';
                } else {
                    $buku->status = 'Sedang Dipinjam';
                }
                $buku->save();
            }
        }
        
        $pengembalian->delete();

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil dihapus!');
    }

    public function updateDenda(Request $request, $id)
    {
        $request->validate([
            'status_denda' => 'required|in:Lunas,Belum Lunas',
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->status_denda = $request->status_denda;
        $pengembalian->save();

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Status denda berhasil diupdate!');
    }
}