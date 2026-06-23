<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Admin;
use App\Models\Member;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['buku', 'member', 'admin']);
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('nisn') && $request->nisn != '') {
            $query->where('nisn', 'like', '%' . $request->nisn . '%');
        }
        
        if ($request->has('id_buku') && $request->id_buku != '') {
            $query->where('id_buku', 'like', '%' . $request->id_buku . '%');
        }
        
        $dataPeminjam = $query->orderBy('created_at', 'desc')->get();
        $statusList = ['Dipinjam', 'Dikembalikan'];
        
        return view('admin.peminjaman.index', compact('dataPeminjam', 'statusList'));
    }

    public function create()
    {
        $bukuList = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        $memberList = Member::orderBy('nama')->get();
        $adminList = Admin::orderBy('nama_admin')->get();
        
        return view('admin.peminjaman.create', compact('bukuList', 'memberList', 'adminList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
            'nisn' => 'required|exists:member,nisn',
            'id_admin' => 'required|exists:admin,id',
            'tgl_peminjaman' => 'required|date',
            'tgl_pengembalian' => 'required|date|after:tgl_peminjaman',
        ]);

        // Cek apakah member sudah pinjam aktif
        $cekPinjam = Peminjaman::where('nisn', $request->nisn)
            ->where('status', 'Dipinjam')
            ->exists();
            
        if ($cekPinjam) {
            return back()->with('error', 'Member ini masih memiliki buku yang dipinjam!')->withInput();
        }

        // Cek stok buku
        $buku = Buku::findOrFail($request->id_buku);
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis!')->withInput();
        }

        // Kurangi stok dan update status
        $buku->stok = $buku->stok - 1;
        $this->updateStatusBuku($buku);
        $buku->save();

        // Buat peminjaman
        $peminjaman = Peminjaman::create([
            'id_buku' => $request->id_buku,
            'nisn' => $request->nisn,
            'id_admin' => $request->id_admin,
            'tgl_peminjaman' => $request->tgl_peminjaman,
            'tgl_pengembalian' => $request->tgl_pengembalian,
            'status' => 'Dipinjam',
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'member', 'admin', 'pengembalian'])
            ->findOrFail($id);
        
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $bukuList = Buku::orderBy('judul')->get();
        $memberList = Member::orderBy('nama')->get();
        $adminList = Admin::orderBy('nama_admin')->get();
        
        return view('admin.peminjaman.edit', compact('peminjaman', 'bukuList', 'memberList', 'adminList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
            'nisn' => 'required|exists:member,nisn',
            'id_admin' => 'required|exists:admin,id',
            'tgl_peminjaman' => 'required|date',
            'tgl_pengembalian' => 'required|date|after:tgl_peminjaman',
            'status' => 'required|in:Dipinjam,Dikembalikan',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $bukuLama = Buku::findOrFail($peminjaman->id_buku);
        $bukuBaru = Buku::findOrFail($request->id_buku);

        // Jika status berubah dari Dipinjam ke Dikembalikan
        if ($request->status == 'Dikembalikan' && $peminjaman->status == 'Dipinjam') {
            $bukuLama->stok = $bukuLama->stok + 1;
            $this->updateStatusBuku($bukuLama);
            $bukuLama->save();
        }
        // Jika status berubah dari Dikembalikan ke Dipinjam
        elseif ($request->status == 'Dipinjam' && $peminjaman->status == 'Dikembalikan') {
            if ($bukuBaru->stok <= 0) {
                return back()->with('error', 'Stok buku habis!')->withInput();
            }
            $bukuBaru->stok = $bukuBaru->stok - 1;
            $this->updateStatusBuku($bukuBaru);
            $bukuBaru->save();
        }
        // Jika buku diganti
        elseif ($peminjaman->id_buku != $request->id_buku) {
            if ($peminjaman->status == 'Dipinjam') {
                // Kembalikan stok buku lama
                $bukuLama->stok = $bukuLama->stok + 1;
                $this->updateStatusBuku($bukuLama);
                $bukuLama->save();
                
                // Kurangi stok buku baru
                if ($bukuBaru->stok <= 0) {
                    return back()->with('error', 'Stok buku baru habis!')->withInput();
                }
                $bukuBaru->stok = $bukuBaru->stok - 1;
                $this->updateStatusBuku($bukuBaru);
                $bukuBaru->save();
            }
        }

        // Update data peminjaman
        $peminjaman->update([
            'id_buku' => $request->id_buku,
            'nisn' => $request->nisn,
            'id_admin' => $request->id_admin,
            'tgl_peminjaman' => $request->tgl_peminjaman,
            'tgl_pengembalian' => $request->tgl_pengembalian,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diupdate!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Jika masih dipinjam, kembalikan stok
        if ($peminjaman->status == 'Dipinjam') {
            $buku = Buku::findOrFail($peminjaman->id_buku);
            $buku->stok = $buku->stok + 1;
            $this->updateStatusBuku($buku);
            $buku->save();
        }
        
        // Hapus data peminjaman (soft delete)
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function returnBook(Request $request, $id)
    {
        $request->validate([
            'buku_kembali' => 'required|date',
        ]);

        $peminjaman = Peminjaman::with(['buku'])->findOrFail($id);
        
        if ($peminjaman->status == 'Dikembalikan') {
            return back()->with('error', 'Buku ini sudah dikembalikan!');
        }

        $tenggat = Carbon::parse($peminjaman->tgl_pengembalian);
        $bukuKembali = Carbon::parse($request->buku_kembali);
        $tenggat->setTime(0, 0, 0);
        $bukuKembali->setTime(0, 0, 0);
        
        $keterlambatan = $bukuKembali->gt($tenggat) ? 'YA' : 'TIDAK';
        $denda = $keterlambatan === 'YA' ? 10000 : 0;

        // Update status peminjaman
        $peminjaman->status = 'Dikembalikan';
        $peminjaman->save();

        // Tambah stok buku
        $buku = $peminjaman->buku;
        if ($buku) {
            $buku->stok = $buku->stok + 1;
            $this->updateStatusBuku($buku);
            $buku->save();
        }

        // Buat record pengembalian
        $adminId = Auth::check() ? Auth::user()->id : $peminjaman->id_admin;
        
        $pengembalian = Pengembalian::create([
            'id_peminjaman' => $peminjaman->id,
            'id_buku' => $peminjaman->id_buku,
            'nisn' => $peminjaman->nisn,
            'id_admin' => $adminId,
            'buku_kembali' => $request->buku_kembali,
            'keterlambatan' => $keterlambatan,
            'denda' => $denda,
            'status_denda' => $denda > 0 ? 'Belum Lunas' : 'Lunas',
        ]);

        if ($denda > 0) {
            return redirect()->route('admin.peminjaman.index')
                ->with('warning', 'Buku berhasil dikembalikan! Member terkena denda Rp ' . number_format($denda, 0, ',', '.'));
        }

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Update status buku berdasarkan stok
     * 
     * @param \App\Models\Buku $buku
     * @return void
     */
    private function updateStatusBuku($buku)
    {
        if ($buku->stok > 0) {
            $buku->status = 'Tersedia';
        } else {
            $buku->status = 'Sedang Dipinjam';
        }
    }
}