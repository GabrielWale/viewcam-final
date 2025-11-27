<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        // ⚡ Allow access to profile completion routes
        if ($request->routeIs('user.complete-profile') ||
            $request->routeIs('user.complete-profile.store')) {
            return $next($request);
        }

        $user = Auth::user();

        if ($user) {

            // ⚡ Check required profile fields
            $incomplete = empty($user->alamat)
                || empty($user->no_hp)
                || empty($user->foto_ktp)
                || empty($user->foto_wajah);

            if ($incomplete) {
                session(['redirect_after_verify' => url()->current()]);

                return redirect()
                    ->route('user.complete-profile')
                    ->with('warning', 'Lengkapi data diri terlebih dahulu.');
            }
        }

        return $next($request);
    }
}
