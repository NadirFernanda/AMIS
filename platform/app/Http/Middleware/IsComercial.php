<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsComercial
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || (! $request->user()->isComercial() && ! $request->user()->isAdmin())) {
            abort(403, 'Acesso restrito à equipa comercial.');
        }

        return $next($request);
    }
}
