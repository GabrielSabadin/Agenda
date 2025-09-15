<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIsLoggedAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('user.tipo');

        if (!$user) {
        
                return redirect('/login');
        
        } elseif ($user != 'admin') {
            return redirect('/login');
        }

        return $next($request);
    }
}