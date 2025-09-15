<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIsLogged
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  public function handle(Request $request, Closure $next): Response
    {
        $user = session('user.tipo');

        if (!$user) {
        
                return redirect('/login-user');
        
        } elseif ($user != 'cliente') {
            return redirect('/login-user');
        }

        return $next($request);
    }


}