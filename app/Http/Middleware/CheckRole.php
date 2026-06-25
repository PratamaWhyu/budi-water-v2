<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!in_array(Auth::user()->role, $roles)) {
            return match(Auth::user()->role) {
                'owner'            => redirect()->route('owner.dashboard'),
                'kurir','produksi' => redirect()->route('kurir.dashboard'),
                default            => redirect()->route('login'),
            };
        }

        return $next($request);
    }
}