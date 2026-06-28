<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForceFirstLoginSetup
{
    /**
     * Se o utilizador ainda não definiu os seus dados pessoais,
     * bloqueia o acesso a qualquer rota que não seja a de definições ou logout.
     */
    public function handle(Request $request, Closure $next)
    {
        if (
            Auth::check() &&
            Auth::user()->is_first_login &&
            !$request->routeIs('settings.*') &&
            !$request->routeIs('logout')
        ) {
            return redirect()->route('settings.index')
                ->with('info', 'Deves definir os teus dados antes de continuar.');
        }

        return $next($request);
    }
}
