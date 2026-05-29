<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapport;
use App\Models\User; // Ajouté pour récupérer les administrateurs à notifier
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Notifications\NouveauRapportNotification; // Import de la notification vers l'admin

class RapportController extends Controller
{
    /* =========================================================================
        1. ENVOI OU MISE À JOUR DU RAPPORT JOURNALIER (TEXTE + FICHIER)
       ========================================================================= */
    public function store(Request $request)
    {
        $request->validate([
            'contenu' => 'nullable|string|min:10',
            'fichier' => 'nullable|mimes:pdf|max:2048'
        ]);

        if (!$request->contenu && !$request->hasFile('fichier')) {
            return back()->with('rapport_error', 'Veuillez rédiger un texte ou joindre un fichier PDF (ou les deux).');
        }

        $userId = auth()->id();
        $user = auth()->user(); // Le stagiaire connecté
        $aujourdhui = now()->toDateString();

        // Sécurité : On cherche si un rapport a déjà été initié aujourd'hui
        $rapport = Rapport::where('user_id', $userId)
            ->where('date', $aujourdhui)
            ->first();

        $path = $rapport ? $rapport->fichier : null;

        // Si un nouveau fichier est téléchargé, on supprime l'ancien pour ne pas encombrer le serveur
        if ($request->hasFile('fichier') && $request->file('fichier')->isValid()) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('fichier')->store('rapports_pdf', 'public');
        }

        // On utilise un updateOrCreate pour éviter les doublons de ligne la même journée
        $rapportMisAJour = Rapport::updateOrCreate(
            ['user_id' => $userId, 'date' => $aujourdhui],
            [
                'contenu' => $request->contenu,
                'fichier' => $path,
                'statut' => 'en_attente', // Repasse en attente si le stagiaire corrige son travail
                'feedback' => null        // On nettoie l'ancien feedback de l'admin
            ]
        );

        // NOTIFICATION : On alerte tous les administrateurs du dépôt/mise à jour du rapport
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NouveauRapportNotification($user, $rapportMisAJour));
        }

        return back()->with('rapport_success', 'Rapport enregistré avec succès et transmis à l\'administration.');
    }

    /* =========================================================================
        2. UPLOAD RAPPORT PDF SEUL (RAPIDE)
       ========================================================================= */
    public function uploadPdf(Request $request)
    {
        $request->validate([
            'fichier' => 'required|mimes:pdf|max:2048'
        ]);

        $userId = auth()->id();
        $user = auth()->user(); // Le stagiaire connecté
        $aujourdhui = now()->toDateString();

        $rapport = Rapport::where('user_id', $userId)
            ->where('date', $aujourdhui)
            ->first();

        if ($rapport && $rapport->fichier) {
            Storage::disk('public')->delete($rapport->fichier);
        }

        $path = $request->file('fichier')->store('rapports_pdf', 'public');

        $rapportMisAJour = Rapport::updateOrCreate(
            ['user_id' => $userId, 'date' => $aujourdhui],
            [
                'fichier' => $path,
                'statut' => 'en_attente',
                'feedback' => null
            ]
        );

        // NOTIFICATION : On alerte tous les administrateurs du dépôt rapide du PDF
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NouveauRapportNotification($user, $rapportMisAJour));
        }

        return back()->with('rapport_success', 'Fichier PDF téléversé avec succès et transmis à l\'administration.');
    }

    /* =========================================================================
        4. CONSULTATION & TÉLÉCHARGEMENT
       ========================================================================= */
    public function show($id)
    {
        // Sécurité renforcée : Un stagiaire ne peut voir que ses propres rapports
        $rapport = Rapport::where('user_id', auth()->id())->findOrFail($id);

        return view('rapports.show', compact('rapport'));
    }

    public function pdf($id)
    {
        $rapport = Rapport::findOrFail($id);
        $pdf = Pdf::loadView('pdf.rapport', compact('rapport'));

        return $pdf->download('rapport_' . $rapport->date . '.pdf');
    }

    public function viewPdf($id)
    {
        $rapport = Rapport::findOrFail($id);

        if (!$rapport->fichier || !Storage::disk('public')->exists($rapport->fichier)) {
            abort(404, 'Le document PDF demandé est introuvable.');
        }

        return Storage::disk('public')->download($rapport->fichier);
    }
}
