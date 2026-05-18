<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class RapportController extends Controller
{
    /* ======================
        ENVOI RAPPORT TEXTE + FICHIER
    ====================== */
    public function store(Request $request)
    {
        $request->validate([
            'contenu' => 'nullable|string|min:10',
            'fichier' => 'nullable|mimes:pdf|max:2048'
        ]);

        $path = null;

        if ($request->hasFile('fichier') && $request->file('fichier')->isValid()) {
            $path = $request->file('fichier')->store('rapports_pdf', 'public');
        }

        if (!$request->contenu && !$path) {
            return back()->with('rapport_error', 'Veuillez envoyer un texte ou un PDF(ou les deux)  ');
        }

        Rapport::create([
            'user_id' => auth()->id(),
            'date' => now()->toDateString(),
            'contenu' => $request->contenu,
            'fichier' => $path,
            'statut' => 'en_attente'
        ]);

        return back()->with('rapport_success', 'Rapport envoyé avec succès');
    }

    /* ======================
        UPLOAD PDF SEUL
    ====================== */
    public function uploadPdf(Request $request)
    {
        $request->validate([
            'fichier' => 'required|mimes:pdf|max:2048'
        ]);

        $path = $request->file('fichier')->store('rapports_pdf', 'public');

        Rapport::create([
            'user_id' => auth()->id(),
            'date' => now()->toDateString(),
            'contenu' => null,
            'fichier' => $path,
            'statut' => 'en_attente'
        ]);

        return back()->with('rapport_success', 'PDF envoyé avec succès');
    }

    /* ======================
        GENERER PDF
    ====================== */
    public function pdf($id)
    {
        $rapport = Rapport::findOrFail($id);

        $pdf = Pdf::loadView('pdf.rapport', compact('rapport'));

        return $pdf->download('rapport_'.$id.'.pdf');
    }

    /* ======================
        TELECHARGER PDF (ADMIN)
    ====================== */
    public function viewPdf($id)
    {
        $rapport = Rapport::findOrFail($id);

        if (!$rapport->fichier) {
            abort(404, 'Aucun PDF disponible');
        }

        return Storage::disk('public')->download($rapport->fichier);
    }

    public function show($id)
{
    $rapport = Rapport::where('user_id', auth()->id())
        ->findOrFail($id);

    return view('rapports.show', compact('rapport'));
}
}