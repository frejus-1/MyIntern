<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Dossier;

class CheckDossierAccepte
{
    public function handle(Request $request, Closure $next)
    {
        $dossier = Dossier::where('user_id', auth()->id())->latest()->first();

        // Pas de dossier → page de dépôt
        if (!$dossier) {
            return redirect()->route('dossier.index');
        }

        // Dossier non accepté → page de statut
        if ($dossier->statut !== 'accepte') {
            return redirect()->route('dossier.index');
        }

        return $next($request);
    }
}
