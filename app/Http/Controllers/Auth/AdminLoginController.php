<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nama_admin' => 'required',
            'password' => 'required',
        ]);

        $admin = DB::table('admin')
            ->where('nama_admin', $request->nama_admin)
            ->where('password', $request->password)
            ->first();

        if ($admin) {
            Session::put('signIn', true);
            Session::put('admin', (array) $admin);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Nama atau Password Salah!');
    }
}