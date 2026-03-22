<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Employe;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasCampus
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->route('id');
        $employe = Employe::find($id);

        // On vérifie la relation 'campuses' (Many-to-Many)
        if ($employe && $employe->campuses()->count() == 0) {
            return redirect()->route('employes.index')
                             ->with('error', 'Accès refusé : l’employé n’est rattaché à aucun campus.');
        }

        return $next($request);
    }
}