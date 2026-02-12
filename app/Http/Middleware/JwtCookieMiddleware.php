<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class JwtCookieMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($token = $request->cookie('jwt_token')) {
            $request->headers->set('Authorization', 'Bearer ' . $token);

            try {
                $user = JWTAuth::parseToken()->authenticate();
                Auth::setUser($user);
            } catch (\Exception $e) {
                return redirect()->route('login')->withErrors(['error' => 'Session expired, please login again.']);
            }
        } else {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
