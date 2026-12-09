<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $user->isPending()
                ? 'Akun Anda masih menunggu persetujuan Admin.'
                : 'Akun Anda telah dinonaktifkan. Hubungi Administrator.';

            return redirect()->route('login')->withErrors(['login' => $message]);
        }

        return $next($request);
    }
}
