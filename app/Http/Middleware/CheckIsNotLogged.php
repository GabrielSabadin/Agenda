<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIsNotLogged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('user.tipo');

        // Se for cliente já logado, redireciona para a home
        if ($user == 'cliente') {
            return redirect('/');
        }

        return $next($request);
    }
}