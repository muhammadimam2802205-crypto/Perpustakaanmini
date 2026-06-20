<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class MemberLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.member.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nisn' => 'required|numeric',
            'password' => 'required',
        ]);

        $member = Member::where('nama', $request->nama)
            ->where('nisn', $request->nisn)
            ->first();

        if ($member && Hash::check($request->password, $member->password)) {
            Session::put('signIn', true);
            Session::put('member', $member->toArray());
            return redirect()->route('member.dashboard');
        }

        return back()->with('error', 'Nama / Nisn / Password tidak sesuai!');
    }
}