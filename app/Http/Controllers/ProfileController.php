<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function archive(Request $request)
    {
        $user = auth()->user();

        $rapports = $user->rapports()
            ->latest()
            ->paginate(2, ['*'], 'rapports_page');

        $presences = $user->presences()
            ->latest()
            ->paginate(1, ['*'], 'presences_page');

        // AJAX pagination (IMPORTANT)
        if ($request->ajax()) {
            return view('archive.index', compact('rapports', 'presences'))->render();
        }

        return view('archive.index', compact('rapports', 'presences'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // Sécurité : Si l'utilisateur n'a pas de profil stagiaire
        if (!$user->stagiaire) {
            return response()->json([
                'errors' => ['global' => ['Profil stagiaire introuvable pour cet utilisateur.']]
            ], 422);
        }

        $stagiaire = $user->stagiaire;

        // Validation robuste
        $request->validate([
            'prenom'       => 'required|string|max:255',
            'nom'          => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'number_phone' => 'required|min:8|unique:stagiaires,number_phone,' . $stagiaire->id,
            'niveau'       => 'required',
            'avatar'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        // 🔍 ÉTAPE 1 : On mémorise si le niveau a changé avant de sauvegarder
        $niveauAChange = $stagiaire->niveau != $request->niveau;

        // ✅ Mise à jour de la table Users
        $user->update([
            'email' => $request->email,
        ]);

        // ✅ Gestion de la table Stagiaires
        $updateData = [
            'prenom'       => $request->prenom,
            'nom'          => $request->nom,
            'number_phone' => $request->number_phone,
            'niveau'       => $request->niveau,
        ];

        // Si le niveau change, le stagiaire doit à nouveau valider son statut par le test
        if ($niveauAChange) {
            $updateData['statut'] = 'en_attente';
        }

        // Traitement de l'image
        if ($request->hasFile('avatar')) {
            if ($stagiaire->avatar && Storage::disk('public')->exists($stagiaire->avatar)) {
                Storage::disk('public')->delete($stagiaire->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $updateData['avatar'] = $path;
        }

        // Application des modifications en base de données
        $stagiaire->update($updateData);

        // Récupération de l'URL de l'avatar
        $avatarUrl = $stagiaire->avatar
            ? asset('storage/' . $stagiaire->avatar)
            : null;

        // 🔍 ÉTAPE 2 : Préparer la réponse de redirection si le niveau a changé
        $responseData = [
            'success'          => true,
            'avatar_url'       => $avatarUrl,
            'redirect_to_test' => $niveauAChange,
        ];

        if ($niveauAChange) {
            $responseData['redirect_url'] = route('qcm.index');
        }

        return response()->json($responseData);
    }
}
