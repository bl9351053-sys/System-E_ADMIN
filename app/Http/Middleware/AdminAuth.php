<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Contracts\Encryption\DecryptException;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
   public function handle(Request $request, Closure $next)
    {
        try {
            $user = Auth::user();
            $userSummary = null;
            if ($user) {
                $userSummary = [
                    'id' => $user->id,
                    'name' => $user->name ?? null,
                    'email' => $user->email ?? null,
                ];
            }
            Log::info('AdminAuth middleware: Auth user', $userSummary ?? []);
        } catch (DecryptException $e) {
            Log::warning('AdminAuth middleware: decrypt exception for cookie payload: '.$e);

            $sessionCookieName = config('session.cookie');
            foreach ($request->cookies->keys() as $cookie) {
                if (Str::startsWith($cookie, ['remember', $sessionCookieName, 'XSRF-TOKEN'])) {
                    Cookie::queue(Cookie::forget($cookie));
                }
            }

            try {
                Auth::logout();
            } catch (\Throwable $t) {
            }
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->with('error', 'Your session cookies were invalid; please login again.');
        }

        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to access this page.');
        }

        return $next($request);
    }


}
