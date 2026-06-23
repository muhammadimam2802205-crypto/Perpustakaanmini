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
            ->orderBy('created_at', 'desc')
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
            'id_buku' => 'required|exists:buku,id_buku',
            'nisn' => 'required',
            'id_admin' => 'required',
            'tgl_peminjaman' => 'required|date',
            'tgl_pengembalian' => 'required|date|after:tgl_peminjaman',
        ]);

        // Cek denda
        $cekDenda = Pengembalian::where('nisn', $request->nisn)
            ->where('denda', '>', 0)
            ->where('status_denda', 'Belum Lunas')
            ->exists();
            
        if ($cekDenda) {
            return back()->with('error', 'Anda belum melunasi denda! Silahkan lunasi denda terlebih dahulu.');
        }
        
        // Cek peminjaman aktif
        $cekPinjam = Peminjaman::where('nisn', $request->nisn)
            ->where('status', 'Dipinjam')
            ->exists();
            
        if ($cekPinjam) {
            return back()->with('error', 'Anda masih memiliki buku yang dipinjam! Kembalikan terlebih dahulu.');
        }

        // Cek stok buku
        $buku = Buku::findOrFail($request->id_buku);
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        // Kurangi stok buku
        $buku->stok = $buku->stok - 1;
        $this->updateStatusBuku($buku);
        $buku->save();

        // Buat peminjaman
        Peminjaman::create([
            'id_buku' => $request->id_buku,
            'nisn' => $request->nisn,
            'id_admin' => $request->id_admin,
            'tgl_peminjaman' => $request->tgl_peminjaman,
            'tgl_pengembalian' => $request->tgl_pengembalian,
            'status' => 'Dipinjam',
        ]);

        return redirect()->route('member.peminjaman.index')->with('success', 'Buku berhasil dipinjam!');
    }

    public function returnForm($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'member', 'admin'])
            ->where('status', 'Dipinjam')
            ->findOrFail($id);
        
        return view('member.peminjaman.return', compact('peminjaman'));
    }

    public function returnBook(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id',
            'id_buku' => 'required|exists:buku,id_buku',
            'nisn' => 'required',
            'id_admin' => 'required',
            'buku_kembali' => 'required|date',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);
        
        if ($peminjaman->status === 'Dikembalikan') {
            return back()->with('error', 'Buku ini sudah dikembalikan!');
        }

        $tenggat = Carbon::parse($peminjaman->tgl_pengembalian);
        $bukuKembali = Carbon::parse($request->buku_kembali);
        $tenggat->setTime(0, 0, 0);
        $bukuKembali->setTime(0, 0, 0);
        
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
            'status_denda' => $denda > 0 ? 'Belum Lunas' : 'Lunas',
        ]);

        $peminjaman->status = 'Dikembalikan';
        $peminjaman->save();

        $buku = Buku::findOrFail($request->id_buku);
        $buku->stok = $buku->stok + 1;
        $this->updateStatusBuku($buku);
        $buku->save();

        if ($denda > 0) {
            return redirect()->route('member.pengembalian.index')
                ->with('warning', 'Buku berhasil dikembalikan! Anda terkena denda Rp ' . number_format($denda, 0, ',', '.'));
        }

        return redirect()->route('member.pengembalian.index')->with('success', 'Buku berhasil dikembalikan!');
    }

    private function updateStatusBuku($buku)
    {
        if ($buku->stok > 0) {
            $buku->status = 'Tersedia';
        } else {
            $buku->status = 'Sedang Dipinjam';
        }
    }
}