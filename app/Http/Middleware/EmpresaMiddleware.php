<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmpresaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            if (!$user->activo) {
                auth()->logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Su cuenta ha sido desactivada.']);
            }

            if ($user->empresa_id && $user->empresa && !$user->empresa->activo) {
                auth()->logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Su empresa ha sido desactivada.']);
            }
        }

        return $next($request);
    }
}
