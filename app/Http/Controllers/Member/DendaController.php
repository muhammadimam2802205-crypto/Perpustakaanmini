<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DendaController extends Controller
{
    public function index()
    {
        $nisn = Session::get('member.nisn');
        $dataDenda = Pengembalian::with(['buku', 'member', 'admin'])
            ->where('nisn', $nisn)
            ->orderBy('created_at', 'desc') // urut dari terbaru
            ->get();
        
        return view('member.denda.index', compact('dataDenda'));
    }

    public function paymentForm($id)
    {
        $denda = Pengembalian::with(['buku', 'member'])
            ->findOrFail($id);
        
        return view('member.denda.payment', compact('denda'));
    }

    public function pay(Request $request)
    {
        $request->validate([
            'id_pengembalian' => 'required',
            'bayarDenda' => 'required|numeric|min:1',
        ]);

        $pengembalian = Pengembalian::findOrFail($request->id_pengembalian);
        $sisaDenda = $pengembalian->denda - $request->bayarDenda;
        
        if ($sisaDenda < 0) {
            return back()->with('error', 'Bayar denda tidak boleh melebihi total denda!');
        }

        $pengembalian->update(['denda' => $sisaDenda]);

        return redirect()->route('member.denda.index')->with('success', 'Denda berhasil dibayar');
    }
}