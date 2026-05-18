<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Rapport;
use App\Models\Presence;
use App\Models\Result;
use App\Models\Stagiaire;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /* =========================
       📊 DASHBOARD ADMIN
    ========================= */
    public function index()
    {
        return view('admin.dashboard', [
            'totalStagiaires' => User::where('role', 'stagiaire')->count(),
            'actifs' => Stagiaire::where('statut', 'actif')->count(),
            'inactifs' => Stagiaire::where('statut', '!=', 'actif')->count(),
            'rapportsEnAttente' => Rapport::where('statut', 'en_attente')->count(),
            'presencesAujourdhui' => Presence::whereDate('date', now())->count(),
            'moyenneQcm' => Result::avg('score') ?? 0,
        ]);
    }

    /* =========================
       👥 INSCRIPTIONS
    ========================= */
    public function inscriptions()
    {
        $stagiaires = User::where('role', 'stagiaire')
            ->with(['stagiaire' => fn($q) => $q->withTrashed()]) // Ajout de withTrashed
            ->latest()
            ->paginate(5, ['*'], 'stagiaires_page');

        return view('admin.inscriptions', compact('stagiaires'));
    }

    public function showStagiaire($id)
    {
        $user = User::with('stagiaire')->findOrFail($id);

        return view('admin.dossiers.show', compact('user'));
    }

    public function activerStagiaire($id)
    {
        // On récupère l'utilisateur avec ses deux relations
        $user = User::with(['dossier', 'stagiaire'])->findOrFail($id);

        // 1. Mise à jour de la table 'dossiers' (pour l'affichage du statut au stagiaire)
        if ($user->dossier) {
            $user->dossier->update([
                'statut' => 'accepte' // Utilise le mot que ton stagiaire attend dans sa vue
            ]);
        }

        // 2. Mise à jour de la table 'stagiaires' (pour la gestion administrative)
        $user->stagiaire()->updateOrCreate(
            ['user_id' => $user->id],
            ['statut' => 'en_attente']
        );

        return back()->with('success', 'Le dossier est validé et le stagiaire est actif !');
    }

    public function desactiverStagiaire($id)
    {
        $user = User::with('stagiaire')->findOrFail($id);

        if (!$user->stagiaire) {
            return back()->with('error', 'Stagiaire introuvable');
        }

        $user->stagiaire->update([
            'statut' => 'inactif'
        ]);

        return back()->with('success', 'Stagiaire désactivé avec succès');
    }

    /* =========================
       📍 PRESENCES
    ========================= */

    public function presences()
    {
        $today = \Carbon\Carbon::today();

        $presences = Presence::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed(),
        ])
            // On affiche uniquement les pointages dont la DATE est aujourd'hui
            ->whereDate('date', $today)
            ->orderByDesc('created_at')
            ->paginate(5, ['*'], 'presences_page');

        return view('admin.presences.index', compact('presences'));
    }
    public function presenceByUser($id)
    {
        $presences = Presence::with('user.stagiaire')
            ->where('user_id', $id)
            ->get();

        return view('admin.presences.user', compact('presences'));
    }

    /* ============================================================
    📍 ARCHIVES (Toutes les présences des jours précédents)
   ============================================================ */
    public function archivePresences()
    {
        $today = \Carbon\Carbon::today();

        $presences = Presence::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed(),
        ])
            // On affiche tout ce qui est strictement INFÉRIEUR à la date d'aujourd'hui
            ->whereDate('date', '<', $today)
            ->orderByDesc('date') // Trier par jour d'abord
            ->orderByDesc('created_at') // Puis par heure de pointage
            ->paginate(10);

        return view('admin.presences.archive', compact('presences'));
    }
    /* =========================
       📝 RAPPORTS
    ========================= */
    public function rapports()
    {
        $rapports = Rapport::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed(),
        ])
            ->latest()
            ->paginate(5, ['*'], 'rapports_page');

        return view('admin.rapports.index', compact('rapports'));
    }

    public function showRapport($id)
    {
        $rapport = Rapport::with('user.stagiaire')
            ->findOrFail($id);

        return view('admin.rapports.show', compact('rapport'));
    }

    public function validerRapport($id)
    {
        $rapport = Rapport::findOrFail($id);
        $rapport->update([
            'statut' => 'validé',
            'feedback' => 'Bon travail 👍'
        ]);


        return back()->with('success', 'Rapport validé');
    }

    public function rejeterRapport($id)
    {
        $rapport = Rapport::findOrFail($id);

        $rapport->update([
            'statut' => 'rejeté',
            'feedback' => 'À améliorer ❗'
        ]);

        return back()->with('error', 'Rapport rejeté');
    }

    /* =========================
       📊 QCM / SCORES
    ========================= */
    public function scores()
    {
        // Tableau (pagination)
        $scores = Result::with([
            'user' => function ($q) {
                $q->withTrashed();
            },
            'user.stagiaire' => function ($q) {
                $q->withTrashed();
            }
        ])
            ->orderByDesc('score')
            ->paginate(10, ['*'], 'scores_page');

        // Graphique (tous les résultats)
        $allScores = Result::with([
            'user' => function ($q) {
                $q->withTrashed();
            },
            'user.stagiaire' => function ($q) {
                $q->withTrashed();
            }
        ])
            ->orderByDesc('score')
            ->get();

        return view('admin.scores.index', compact('scores', 'allScores'));
    }

    public function statsQcm()
    {
        return view('admin.stats.qcm', [
            'moyenne' => Result::avg('score') ?? 0,
            'max' => Result::max('score') ?? 0,
            'min' => Result::min('score') ?? 0,
        ]);
    }

    public function downloadPdf($id)
    {
        $rapport = Rapport::findOrFail($id);

        if (!$rapport->fichier) {
            abort(404, "Fichier PDF introuvable");
        }
        return Storage::disk('public')->download($rapport->fichier);
    }

    public function deleteStagiaire($id)
    {
        $user = User::with('stagiaire')->findOrFail($id);

        // Supprimer stagiaire lié (si existe)
        if ($user->stagiaire) {
            $user->stagiaire->delete();
        }

        // Supprimer user
        $user->delete();

        return back()->with('delete_success', 'Stagiaire supprimé avec succès');
    }

    public function deleteRapport($id)
    {
        $rapport = Rapport::findOrFail($id);

        // supprimer fichier si existe
        if ($rapport->fichier) {
            Storage::disk('public')->delete($rapport->fichier);
        }

        $rapport->delete();

        return back()->with('rapport_success', 'Rapport supprimé avec succès');
    }

    public function archive()
    {
        return view('admin.archive.index', [
            'stagiaires' => User::onlyTrashed()
                ->where('role', 'stagiaire')
                ->with(['stagiaire' => function ($q) {
                    $q->withTrashed();
                }])
                ->latest()
                ->get(),

            'rapports' => Rapport::onlyTrashed()
                ->with(['user' => function ($q) {
                    $q->withTrashed();
                }, 'user.stagiaire'])
                ->latest()
                ->get(),

            'presences' => Presence::onlyTrashed()
                ->with(['user' => fn($q) => $q->withTrashed(), 'user.stagiaire' => fn($q) => $q->withTrashed()])
                ->latest()
                ->paginate(10, ['*'], 'presences_page')
        ]);
    }

    public function restoreRapport($id)
    {
        $rapport = Rapport::withTrashed()->findOrFail($id);

        $rapport->restore();

        return back()->with('success', 'Rapport restauré avec succès');
    }

    public function forceDeleteRapport($id)
    {
        $rapport = Rapport::withTrashed()->findOrFail($id);

        // supprimer fichier si existe
        if ($rapport->fichier) {
            Storage::disk('public')->delete($rapport->fichier);
        }

        $rapport->forceDelete();

        return back()->with('success', 'Rapport supprimé définitivement');
    }

    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()
            ->with('stagiaire')
            ->findOrFail($id);

        DB::transaction(function () use ($user) {

            // supprimer stagiaire si existe
            if ($user->stagiaire) {
                $user->stagiaire->forceDelete();
            }

            // supprimer user définitivement
            $user->forceDelete();
        });

        return back()->with('success', 'Utilisateur supprimé définitivement');
    }
    public function restoreUser($id)
    {
        $user = User::onlyTrashed()
            ->with(['stagiaire' => function ($q) {
                $q->withTrashed();
            }])
            ->findOrFail($id);

        // restaurer user
        $user->restore();

        // restaurer stagiaire si existant
        if ($user->stagiaire) {
            $user->stagiaire->restore();
        }

        return back()->with('success', 'Utilisateur restauré avec succès');
    }

    public function dashboardData()
    {
        return response()->json([
            'totalStagiaires' => User::where('role', 'stagiaire')->count(),
            'rapportsEnAttente' => Rapport::where('statut', 'en_attente')->count(),
            'presencesAujourdhui' => Presence::whereDate('date', now())->count(),
        ]);
    }

    /* =========================
    👥 GESTION DES DOSSIERS
   ========================= */

    // 1. Tous les dossiers
    public function dossiersTous()
    {
        $stagiaires = User::where('role', 'stagiaire')->with('stagiaire')->latest()->paginate(10);
        return view('admin.dossiers.tous', compact('stagiaires'));
    }

    // 2. Dossiers en attente
    public function dossiersEnAttente()
    {
        $stagiaires = User::where('role', 'stagiaire')
            ->whereHas('dossier', function ($q) {
                $q->where('statut', 'en attente');
            })
            ->with('dossier') // CRUCIAL : charger la table dossiers
            ->latest()
            ->paginate(10);

        return view('admin.dossiers.en-attente', compact('stagiaires'));
    }

    // 3. Dossiers acceptés (Note : change 'accepter' par 'actif' si tu veux qu'ils soient activés direct)
    public function dossiersAcceptes()
    {
        $stagiaires = User::where('role', 'stagiaire')
            ->whereHas('stagiaire', fn($q) => $q->where('statut', 'actif'))
            ->with('dossier')
            ->latest()
            ->paginate(10);
        return view('admin.dossiers.acceptes', compact('stagiaires'));
    }

    // 4. Dossiers refusés
    public function dossiersRefuses()
    {
        $stagiaires = User::where('role', 'stagiaire')
            ->whereHas('stagiaire', fn($q) => $q->where('statut', 'rejeter'))
            ->with('dossier')->latest()->paginate(10);
        return view('admin.dossiers.refuses', compact('stagiaires'));
    }
}
