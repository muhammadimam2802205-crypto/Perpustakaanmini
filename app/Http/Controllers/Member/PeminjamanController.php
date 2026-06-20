<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $nisn = Session::get('member.nisn');
        $dataPinjam = Peminjaman::with(['buku', 'member', 'admin'])
            ->where('nisn', $nisn)
            ->get();
        
        return view('member.peminjaman.index', compact('dataPinjam'));
    }

    public function create($idBuku)
    {
        $buku = Buku::findOrFail($idBuku);
        $dataSiswa = Session::get('member');
        $admin = Admin::all();
        
        return view('member.peminjaman.create', compact('buku', 'dataSiswa', 'admin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required',
            'nisn' => 'required',
            'id_admin' => 'required',
            'tgl_peminjaman' => 'required|date',
            'tgl_pengembalian' => 'required|date',
        ]);

        // Cek denda
        $cekDenda = Pengembalian::where('nisn', $request->nisn)
            ->where('denda', '>', 0)
            ->exists();
            
        if ($cekDenda) {
            return back()->with('error', 'Anda belum melunasi denda!');
        }
        
        // Cek peminjaman aktif
        $cekPinjam = Peminjaman::where('nisn', $request->nisn)->exists();
        if ($cekPinjam) {
            return back()->with('error', 'Anda sudah meminjam buku!');
        }

        Peminjaman::create([
            'id_buku' => $request->id_buku,
            'nisn' => $request->nisn,
            'id_admin' => $request->id_admin,
            'tgl_peminjaman' => $request->tgl_peminjaman,
            'tgl_pengembalian' => $request->tgl_pengembalian,
        ]);

        return redirect()->route('member.peminjaman.index')->with('success', 'Buku berhasil dipinjam');
    }

    public function returnForm($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'member', 'admin'])
            ->findOrFail($id);
        
        return view('member.peminjaman.return', compact('peminjaman'));
    }

    public function returnBook(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required',
            'id_buku' => 'required',
            'nisn' => 'required',
            'id_admin' => 'required',
            'buku_kembali' => 'required|date',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);
        $tenggat = Carbon::parse($peminjaman->tgl_pengembalian);
        $bukuKembali = Carbon::parse($request->buku_kembali);
        
        $keterlambatan = $bukuKembali->gt($tenggat) ? 'YA' : 'TIDAK';
        $denda = $keterlambatan === 'YA' ? 10000 : 0;

        Pengembalian::create([
            'id_peminjaman' => $request->id_peminjaman,
            'id_buku' => $request->id_buku,
            'nisn' => $request->nisn,
            'id_admin' => $request->id_admin,
            'buku_kembali' => $request->buku_kembali,
            'keterlambatan' => $keterlambatan,
            'denda' => $denda,
        ]);

        $peminjaman->delete();

        return redirect()->route('member.pengembalian.index')->with('success', 'Buku berhasil dikembalikan');
    }
}