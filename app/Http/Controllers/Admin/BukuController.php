<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::query();
        
        if ($request->has('search')) {
            $keyword = $request->keyword;
            $buku->where('judul', 'LIKE', "%$keyword%")
                 ->orWhere('kategori', 'LIKE', "%$keyword%")
                 ->orWhere('id_buku', 'LIKE', "%$keyword%");
        }
        
        $buku = $buku->get();
        return view('admin.buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = KategoriBuku::all();
        return view('admin.buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cover' => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
            'id_buku' => 'required|unique:buku',
            'kategori' => 'required',
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|date',
            'jumlah_halaman' => 'required|integer',
        ]);

        $cover = $request->file('cover');
        $coverName = uniqid() . '.' . $cover->getClientOriginalExtension();
        $cover->move(public_path('imgDB'), $coverName);

        Buku::create([
            'cover' => $coverName,
            'id_buku' => $request->id_buku,
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'jumlah_halaman' => $request->jumlah_halaman,
            'buku_deskripsi' => $request->buku_deskripsi ?? '',
        ]);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = KategoriBuku::all();
        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        
        $request->validate([
            'id_buku' => 'required|unique:buku,id_buku,' . $id . ',id_buku',
            'kategori' => 'required',
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|date',
            'jumlah_halaman' => 'required|integer',
            'cover' => 'image|mimes:jpg,jpeg,png,svg|max:2048'
        ]);

        $data = $request->except('cover');
        
        if ($request->hasFile('cover')) {
            // Hapus cover lama
            if ($buku->cover && file_exists(public_path('imgDB/' . $buku->cover))) {
                unlink(public_path('imgDB/' . $buku->cover));
            }
            
            $cover = $request->file('cover');
            $coverName = uniqid() . '.' . $cover->getClientOriginalExtension();
            $cover->move(public_path('imgDB'), $coverName);
            $data['cover'] = $coverName;
        }

        $buku->update($data);
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        if ($buku->cover && file_exists(public_path('imgDB/' . $buku->cover))) {
            unlink(public_path('imgDB/' . $buku->cover));
        }
        $buku->delete();
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus');
    }
}