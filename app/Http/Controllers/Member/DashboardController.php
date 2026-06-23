<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        $day = date('l');
        $dayOfMonth = date('d');
        $month = date('F');
        $year = date('Y');
        $memberName = Session::get('member.nama');
        $nisn = Session::get('member.nisn');

        // Statistik peminjaman
        $totalPernahDipinjam = Peminjaman::where('nisn', $nisn)->count();

        // Masih dipinjam: belum ada entri di pengembalian
        $totalMasihDipinjam = Peminjaman::where('nisn', $nisn)
            ->whereDoesntHave('pengembalian')
            ->count();

        // Sudah dikembalikan: sudah ada entri di pengembalian
        $totalDikembalikan = Peminjaman::where('nisn', $nisn)
            ->whereHas('pengembalian')
            ->count();

        // Total denda dari tabel pengembalian
        $totalDenda = Pengembalian::where('nisn', $nisn)->sum('denda') ?? 0;

        // Riwayat peminjaman terbaru (gunakan created_at untuk urutan)
        $riwayatPeminjaman = Peminjaman::with(['buku', 'pengembalian'])
            ->where('nisn', $nisn)
            ->orderBy('created_at', 'desc') // fallback, bisa juga 'id' desc
            ->get();

        return view('member.dashboard', compact(
            'day', 'dayOfMonth', 'month', 'year', 'memberName',
            'totalPernahDipinjam', 'totalMasihDipinjam', 'totalDikembalikan', 'totalDenda',
            'riwayatPeminjaman'
        ));
    }
}
