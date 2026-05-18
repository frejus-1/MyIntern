<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Http\Request;

class DossierController extends Controller
{
    // Affiche la page selon le statut du dossier
    public function index()
    {
        $dossier = Dossier::where('user_id', auth()->id())->latest()->first();
        return view('stagiaire.dossier', compact('dossier'));
    }

    // Soumet le dossier
    public function store(Request $request)
    {
        $request->validate([
            'ecole'             => 'required|string|max:255',
            'piece_identite'    => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'cv'                => 'required|file|mimes:pdf|max:5120',
            'portfolio'         => 'nullable|file|mimes:pdf,zip|max:10240',
            'lettre_motivation' => 'required|file|mimes:pdf|max:5120',
        ]);

        $dossier = new Dossier();
        $dossier->user_id = auth()->id();
        $dossier->ecole   = $request->ecole;

        foreach (['piece_identite', 'cv', 'portfolio', 'lettre_motivation'] as $champ) {
            if ($request->hasFile($champ)) {
                $dossier->$champ = $request->file($champ)
                    ->store("dossiers/{$champ}", 'public');
            }
        }

        $dossier->save();

        return back()->with('dossier_success', 'Dossier soumis avec succès ! En attente de validation.');
    }

    public function show()
    {
        $dossier = auth()->user()->dossier;

        if (!$dossier) {
            return redirect()->route('dashboard')->with('error', 'Aucun dossier trouvé.');
        }

        return view('stagiaire.dossier.show', compact('dossier'));
    }
}
