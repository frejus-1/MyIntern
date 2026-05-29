<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presence;
use Carbon\Carbon;

class PresenceController extends Controller
{
    public function index()
    {
        $presences = Presence::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('presences.index', compact('presences'));
    }

    public function store()
    {
        $user = auth()->user();
        // On récupère l'instant T sur le serveur
        $now = now();
        $today = $now->toDateString();
        $currentTime = $now->format('H:i');

        $presence = Presence::firstOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today
            ]
        );

        // 🟢 ARRIVÉE
        if (!$presence->heure_arrivee) {
            // Comparaison basée sur l'heure du serveur
            if ($currentTime > '09:00') {
                return back()->with('presence_error', 'Trop tard pour pointer l\'arrivée (limite 09:00)');
            }

            $presence->update([
                'heure_arrivee' => $currentTime
            ]);

            return back()->with('presence_success', 'Arrivée enregistrée à ' . $currentTime);
        }

        // 🔴 DÉPART
        if (!$presence->heure_depart) {
            // Comparaison basée sur l'heure du serveur
            if ($currentTime < '17:30') {
                return back()->with('presence_error', 'Trop tôt pour pointer le départ (minimum 17:30)');
            }

            $presence->update([
                'heure_depart' => $currentTime
            ]);

            return back()->with('presence_success', 'Départ enregistré à ' . $currentTime);
        }

        return back()->with('presence_error', 'Vous avez déjà pointé votre arrivée et votre départ aujourd\'hui.');
    }
}