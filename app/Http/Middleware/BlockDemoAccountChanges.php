<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * La cuenta de demostración es compartida: nadie puede activarle el MFA
 * (dejaría afuera a todos los demás visitantes) ni tocar su configuración.
 * Cubre las rutas de MFA de Fortify y las propias (two-factor.setup*);
 * el desafío del login (two-factor.login*) no aplica porque la demo no
 * tiene MFA.
 */
class BlockDemoAccountChanges
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->isDemo() && $request->routeIs('two-factor.*') && ! $request->routeIs('two-factor.login*')) {
            abort_if($request->expectsJson(), 403, 'La cuenta de demostración no permite configurar la verificación en dos pasos.');

            return redirect()->route('copagos.index')
                ->with('warning', 'La cuenta de demostración no permite configurar la verificación en dos pasos.');
        }

        return $next($request);
    }
}
