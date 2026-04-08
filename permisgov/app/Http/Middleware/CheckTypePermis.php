<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Vérifie que l'agent connecté a bien accès au type de permis demandé.
 * Usage: middleware('type_permis:conduire') ou ('type_permis:arme,conduire')
 */
class CheckTypePermis
{
    public function handle(Request $request, Closure $next, string ...$codes)
    {
        $user = auth()->user();

        if (!$user || !$user->isAgent()) {
            return $next($request);
        }

        $accessibles = $user->typesPermisAccessibles();

        // Si aucun code spécifié, on vérifie juste que l'agent a accès à la route
        if (empty($codes)) {
            return $next($request);
        }

        foreach ($codes as $code) {
            if (!in_array($code, $accessibles)) {
                abort(403, 'Vous n\'êtes pas autorisé à accéder à ce type de permis.');
            }
        }

        return $next($request);
    }
}
