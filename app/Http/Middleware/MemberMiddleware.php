<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MemberMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('signIn') || !Session::has('member')) {
            return redirect('/sign/member');
        }
        return $next($request);
    }
}