<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $member = Member::query();
        
        if ($request->has('search')) {
            $keyword = $request->keyword;
            $member->where('nama', 'LIKE', "%$keyword%")
                   ->orWhere('nisn', 'LIKE', "%$keyword%")
                   ->orWhere('kode_member', 'LIKE', "%$keyword%")
                   ->orWhere('jurusan', 'LIKE', "%$keyword%");
        }
        
        $member = $member->get();
        return view('admin.member.index', compact('member'));
    }

    public function destroy($nisn)
    {
        Member::findOrFail($nisn)->delete();
        return redirect()->route('admin.member.index')->with('success', 'Member berhasil dihapus');
    }
}