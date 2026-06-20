<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class MemberRegisterController extends Controller
{
    public function showRegisterForm()
    {
        $jurusan = [
            'Desain Gambar Mesin', 'Teknik Pemesinan', 'Teknik Otomotif',
            'Desain Pemodelan Informasi Bangunan', 'Teknik Konstruksi Perumahan',
            'Teknik Tenaga Listrik', 'Teknik Instalasi Tenaga Listrik',
            'Teknik Komputer Jaringan', 'Sistem Informatika Jaringan dan Aplikasi',
            'Rekayasa Perangkat Lunak', 'Desain Komunikasi Visual'
        ];
        
        return view('auth.member.register', compact('jurusan'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'nisn' => 'required|numeric|unique:member,nisn',
            'kode_member' => 'required|unique:member,kode_member',
            'nama' => 'required',
            'password' => 'required|min:4',
            'confirmPw' => 'required|same:password',
            'jenis_kelamin' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'no_tlp' => 'required',
            'tgl_pendaftaran' => 'required|date',
        ]);

        Member::create([
            'nisn' => $request->nisn,
            'kode_member' => $request->kode_member,
            'nama' => $request->nama,
            'password' => Hash::make($request->password),
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'no_tlp' => $request->no_tlp,
            'tgl_pendaftaran' => $request->tgl_pendaftaran,
        ]);

        return redirect()->route('member.login')->with('success', 'Sign Up berhasil!');
    }
}