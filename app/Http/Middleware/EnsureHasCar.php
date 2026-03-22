<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Employe;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasCar
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->route('id');
        $employe = Employe::find($id);

        if ($employe && $employe->voitures()->count() == 0) {
            // Redirection vers une route de création (à définir dans web.php)
            // Remplace la ligne de redirection par celle-ci :
            return redirect()->route('voitures.create', ['id' => $id])
            ->with('info', 'Cet employé n’a pas de voiture.');
        }

        return $next($request);
    }
}