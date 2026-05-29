<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Traiter le marquage comme lu d'UNE notification (Via AJAX ou clic direct)
     */
    public function markAsRead($id)
    {
        // On récupère l'utilisateur connecté de manière sécurisée
        $user = auth()->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Non authentifié.'], 401);
        }

        // On cherche la notification uniquement parmi celles de l'utilisateur connecté
        $notification = $user->notifications()->findOrFail($id);

        // Marquage comme lu effectif en BDD
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        // On calcule le nouveau total pour que le JS puisse mettre à jour les badges
        $newCount = $user->notifications()->whereNull('read_at')->count();

        // Si la requête attend du JSON ou est une requête AJAX
        if (request()->ajax() || request()->wantsJson() || request()->headers->get('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme lue.',
                'count' => $newCount // Crucial pour tes badges
            ]);
        }

        // Si c'est un clic sur un lien classique (fallback)
        $data = $notification->data;

        // CORRECTION DYNAMIQUE : Si c'est un stagiaire, on évite de l'envoyer chez l'admin
        $defaultRedirect = $user->stagiaire ? '/dashboard' : '/admin/dashboard';
        $urlRedirection = $data['action_url'] ?? $defaultRedirect;

        return redirect($urlRedirection);
    }

    /**
     * Tout marquer comme lu
     */
    public function markAllRead()
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Non authentifié.'], 401);
        }

        $user->unreadNotifications->markAsRead();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Toutes les notifications ont été marquées comme lues.',
                'count' => 0
            ]);
        }

        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
