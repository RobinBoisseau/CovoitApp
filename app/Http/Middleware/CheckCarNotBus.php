<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Voiture;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCarNotBus
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->route('id');
        $voiture = Voiture::find($id);

        if ($voiture && $voiture->nb_places >= 8) {
            // On reste sur la page précédente (profil employé) avec le message rouge
            return redirect()->back()
                             ->with('bus_error', 'Visualisation des bus en cours');
        }

        return $next($request);
    }
}