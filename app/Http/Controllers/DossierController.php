<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\User; // Import indispensable pour chercher les admins
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification; // Facade pour l'envoi groupé
use App\Notifications\NouveauDossierNotification; // Alerte pour l'admin

class DossierController extends Controller
{
    // Affiche la page selon le statut du dossier
    public function index()
    {
        $dossier = Dossier::where('user_id', auth()->id())->latest()->first();
        return view('stagiaire.dossier', compact('dossier'));
    }

    // Soumet le dossier pour la première fois
    public function store(Request $request)
    {
        $request->validate([
            'ecole'             => 'required|string|max:255',
            'piece_identite'    => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'cv'                => 'required|file|mimes:pdf|max:5120',
            'portfolio'         => 'nullable|url|max:255',
            'lettre_motivation' => 'required|file|mimes:pdf|max:5120',
        ]);

        $dossier = new Dossier();
        $dossier->user_id   = auth()->id();
        $dossier->ecole     = $request->ecole;
        $dossier->portfolio = $request->portfolio;
        $dossier->statut    = 'en_attente'; // Sécurité : On s'assure du statut initial

        // Boucle uniquement sur les vrais fichiers
        foreach (['piece_identite', 'cv', 'lettre_motivation'] as $champ) {
            if ($request->hasFile($champ)) {
                $dossier->$champ = $request->file($champ)
                    ->store("dossiers/{$champ}", 'public');
            }
        }

        $dossier->save();

        // NOTIFICATION : Alerter tous les admins qu'un nouveau dossier est en attente
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NouveauDossierNotification(auth()->user(), $dossier, 'creation'));

        return back()->with('dossier_success', 'Dossier soumis avec succès ! En attente de validation.');
    }

    public function show()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour accéder à votre dossier.');
        }

        $dossier = auth()->user()->dossier;

        if (!$dossier) {
            return redirect()->route('dossier.create')->with('info', 'Vous n\'avez pas encore déposé de dossier. Veuillez remplir le formulaire.');
        }

        return view('stagiaire.dossier.show', compact('dossier'));
    }

    // 🔄 MODIFIER le dossier existant
    public function update(Request $request, $id)
    {
        $dossier = Dossier::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        $request->validate([
            'ecole'             => 'required|string|max:255',
            'piece_identite'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'cv'                => 'nullable|file|mimes:pdf|max:5120',
            'portfolio'         => 'nullable|url|max:255',
            'lettre_motivation' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $dossier->ecole     = $request->ecole;
        $dossier->portfolio = $request->portfolio;

        // Traitement des nouveaux fichiers uniquement
        foreach (['piece_identite', 'cv', 'lettre_motivation'] as $champ) {
            if ($request->hasFile($champ)) {
                if ($dossier->$champ) {
                    Storage::disk('public')->delete($dossier->$champ);
                }

                $dossier->$champ = $request->file($champ)
                    ->store("dossiers/{$champ}", 'public');
            }
        }

        // On réactive le statut en 'en_attente' si le stagiaire corrige son travail suite à un rejet
        $dossier->statut = 'en_attente';
        $dossier->save();

        // NOTIFICATION : Alerter les admins qu'un dossier a été modifié/corrigé
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NouveauDossierNotification(auth()->user(), $dossier, 'modification'));

        return back()->with('dossier_success', 'Votre dossier a été mis à jour avec succès ! En attente de revalidation.');
    }
}
