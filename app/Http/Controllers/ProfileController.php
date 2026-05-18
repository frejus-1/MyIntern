<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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

        $request->validate([
            'prenom' => 'required',
            'nom' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'number_phone' => 'required|min:8|unique:stagiaires,number_phone,' . $user->stagiaire->id,
            'niveau' => 'required'
        ]);

        // ✅ update user (seulement champs user)
        $user->update([
            'email' => $request->email,
        ]);

        // ✅ sécuriser relation stagiaire
        if ($user->stagiaire) {
            $user->stagiaire->update([
                'prenom' => $request->prenom,
                'nom' => $request->nom,
                'number_phone' => $request->number_phone,
                'niveau' => $request->niveau,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
