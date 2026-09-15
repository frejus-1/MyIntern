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
use App\Notifications\ReportFeedbackNotification; // Importé pour notifier les rapports
use App\Notifications\DossierStatusNotification;  // À créer pour notifier les dossiers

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
            'presencesAujourdhui' => Presence::whereDate('date', Carbon::today())->count(),
            'moyenneQcm' => Result::avg('score') ?? 0,
        ]);
    }

    /* =========================
       👥 INSCRIPTIONS ET STATUT STAGIAIRE
    ========================= */
    public function inscriptions()
    {
        // On récupère tous les stagiaires triés par niveau pour alimenter le groupBy de Blade
        $stagiaires = User::where('users.role', 'stagiaire')
            ->join('stagiaires', 'users.id', '=', 'stagiaires.user_id')
            ->with(['stagiaire' => fn($q) => $q->withTrashed()])
            ->orderBy('stagiaires.niveau', 'asc') // Tri par ordre croissant de niveau (Niveau 1, Niveau 2...)
            ->select('users.*') // Évite l'écrasement des IDs de la table users
            ->get();

        return view('admin.inscriptions', compact('stagiaires'));
    }

    public function showStagiaire($id)
    {
        $user = User::with('stagiaire')->findOrFail($id);
        return view('admin.dossiers.show', compact('user'));
    }

    public function activerStagiaire($id)
    {
        $user = User::with('dossier')->findOrFail($id);

        if (!$user->dossier || $user->dossier->statut !== 'accepte') {
            return back()->with(
                'inscription_error',
                'Impossible d\'activation ce stagiaire : son dossier d\'inscription doit d\'abord être accepté.'
            );
        }

        $user->stagiaire()->updateOrCreate(
            ['user_id' => $user->id],
            ['statut' => 'actif']
        );

        return back()->with('inscription_success', 'Stagiaire activé avec succès.');
    }

    public function desactiverStagiaire($id)
    {
        $user = User::with('stagiaire')->findOrFail($id);

        if (!$user->stagiaire) {
            return back()->with('inscription_error', 'Stagiaire introuvable');
        }

        $user->stagiaire->update([
            'statut' => 'inactif'
        ]);

        return back()->with('inscription_success', 'Stagiaire désactivé avec succès.');
    }

    public function presences()
    {
        $today = Carbon::today();

        $presences = Presence::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed(),
        ])
            ->whereDate('date', $today)
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'presences_page');

        return view('admin.presences.index', compact('presences'));
    }

    public function presenceByUser($id)
    {
        $presences = Presence::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed(),
        ])
            ->where('user_id', $id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.presences.user', compact('presences'));
    }

    public function archivePresences()
    {
        $today = Carbon::today();

        $presences = Presence::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed(),
        ])
            ->whereDate('date', '<', $today)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.presences.archive', compact('presences'));
    }

    /* =========================
        📝 RAPPORTS (MIS À JUOR AVEC NOTIFICATIONS)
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
        $rapport = Rapport::with('user.stagiaire')->findOrFail($id);
        return view('admin.rapports.show', compact('rapport'));
    }

    public function validerRapport(Request $request, $id)
    {
        $rapport = Rapport::findOrFail($id);

        $request->validate([
            'feedback' => 'nullable|string|max:1000',
        ]);

        $feedback = $request->input('feedback') ?? 'Bon travail 👍';

        $rapport->update([
            'statut' => 'validé',
            'feedback' => $feedback
        ]);

        // NOTIFICATION : On alerte le stagiaire que son rapport est validé
        $stagiaire = User::findOrFail($rapport->user_id);
        $stagiaire->notify(new ReportFeedbackNotification($rapport));

        return back()->with('success', 'Le rapport a été validé avec succès.');
    }

    public function rejeterRapport(Request $request, $id)
    {
        $rapport = Rapport::findOrFail($id);

        $request->validate([
            'feedback' => 'required|string|min:5|max:1000',
        ], [
            'feedback.required' => 'Vous devez fournir un motif ou des pistes d\'amélioration pour rejeter ce rapport.',
        ]);

        $rapport->update([
            'statut' => 'rejeté',
            'feedback' => $request->input('feedback')
        ]);

        // NOTIFICATION : On alerte le stagiaire que son rapport est rejeté avec les corrections demandées
        $stagiaire = User::findOrFail($rapport->user_id);
        $stagiaire->notify(new ReportFeedbackNotification($rapport));

        return back()->with('error', 'Le rapport a été rejeté.');
    }

    /* =========================
        📊 QCM / SCORES
    ========================= */
    public function scores()
    {
        $scores = Result::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed()
        ])
            ->orderByDesc('score')
            ->paginate(10, ['*'], 'scores_page');

        $allScores = Result::with([
            'user' => fn($q) => $q->withTrashed(),
            'user.stagiaire' => fn($q) => $q->withTrashed()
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

    /* =========================
        ⚙️ ACTIONS GLOBALES & ARCHIVES
    ========================= */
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

        if ($user->stagiaire) {
            $user->stagiaire->delete();
        }
        $user->delete();

        return back()->with('delete_success', 'Stagiaire supprimé avec succès');
    }

    public function deleteRapport($id)
    {
        $rapport = Rapport::findOrFail($id);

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
                ->with(['stagiaire' => fn($q) => $q->withTrashed()])
                ->latest()
                ->get(),

            'rapports' => Rapport::onlyTrashed()
                ->with(['user' => fn($q) => $q->withTrashed(), 'user.stagiaire'])
                ->latest()
                ->get(),

            'presences' => Presence::onlyTrashed()
                ->with([
                    'user' => fn($q) => $q->withTrashed(),
                    'user.stagiaire' => fn($q) => $q->withTrashed()
                ])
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
            if ($user->stagiaire) {
                $user->stagiaire->forceDelete();
            }
            $user->forceDelete();
        });

        return back()->with('success', 'Utilisateur supprimé définitivement');
    }

    public function restoreUser($id)
    {
        $user = User::onlyTrashed()
            ->with(['stagiaire' => fn($q) => $q->withTrashed()])
            ->findOrFail($id);

        $user->restore();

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
    /* ============================================================
        📁 GESTION DES DOSSIERS (MIS À JOUX AVEC PASSAGE ACTIF)
    ============================================================ */
    public function dossiersTous()
    {
        $stagiaires = User::where('role', 'stagiaire')->with(['dossier', 'stagiaire'])->latest()->paginate(10);
        return view('admin.dossiers.tous', compact('stagiaires'));
    }

    public function dossiersEnAttente()
    {
        $stagiaires = User::where('role', 'stagiaire')
            ->whereHas('dossier', function ($q) {
                $q->where('statut', 'en_attente');
            })
            ->with(['dossier', 'stagiaire'])
            ->latest()
            ->paginate(10);

        return view('admin.dossiers.en-attente', compact('stagiaires'));
    }

    public function dossiersAcceptes()
    {
        $stagiaires = User::where('role', 'stagiaire')
            ->whereHas('dossier', fn($q) => $q->where('statut', 'accepte'))
            ->with(['dossier', 'stagiaire'])
            ->latest()
            ->paginate(10);

        return view('admin.dossiers.acceptes', compact('stagiaires'));
    }

    public function dossiersRefuses()
    {
        $stagiaires = User::where('role', 'stagiaire')
            ->whereHas('dossier', fn($q) => $q->where('statut', 'rejete'))
            ->with(['dossier', 'stagiaire'])
            ->latest()
            ->paginate(10);

        return view('admin.dossiers.refuses', compact('stagiaires'));
    }

    /* ============================================================
        📁 GESTION DES DOSSIERS (WORKFLOW AVEC TEST QCM)
    ============================================================ */

    public function accepterDossier($id)
    {
        $user = User::with(['dossier', 'stagiaire'])->findOrFail($id);

        if ($user->dossier) {
            // 1. On accepte le dossier administratif
            $user->dossier->update([
                'statut' => 'accepte',
                'motif_rejet' => null
            ]);

            // 2. RÈGLE COMMANDE : Après acceptation du dossier, le stagiaire reste "en_attente"
            // Il devra passer le QCM ou être activé manuellement plus tard.
            $user->stagiaire()->updateOrCreate(
                ['user_id' => $user->id],
                ['statut' => 'en_attente']
            );

            // Liaison explicite pour la notification
            $user->dossier->setRelation('user', $user);

            // NOTIFICATION (Le mail informera le stagiaire que son dossier est OK, place au test !)
            $user->notify(new DossierStatusNotification($user->dossier));

            session()->flash('dossier_success', 'Le dossier a été accepté. Le stagiaire est maintenant en attente de validation de son test QCM.');

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => true]);
            }

            return back();
        }

        if (request()->wantsJson() || request()->ajax()) {
            session()->flash('dossier_error', 'Aucun dossier trouvé pour cet utilisateur.');
            return response()->json(['success' => false], 404);
        }

        return back()->with('dossier_error', 'Aucun dossier trouvé pour cet utilisateur.');
    }

    public function rejeterDossier(Request $request, $id)
    {
        $request->validate([
            'motif_rejet' => 'required|string|min:10|max:500',
        ], [
            'motif_rejet.required' => 'Vous devez obligatoirement fournir un motif de rejet.',
            'motif_rejet.min' => 'Le motif doit faire au moins 10 caractères pour guider le stagiaire.',
        ]);

        $user = User::with(['dossier', 'stagiaire'])->findOrFail($id);

        if ($user->dossier) {
            // 1. Le dossier passe à 'rejete'
            $user->dossier->update([
                'statut' => 'rejete',
                'motif_rejet' => $request->input('motif_rejet')
            ]);

            // 2. Si le dossier est rejeté, le profil stagiaire devient d'office 'inactif'
            if ($user->stagiaire) {
                $user->stagiaire->update([
                    'statut' => 'inactif'
                ]);
            }

            $user->dossier->setRelation('user', $user);
            $user->notify(new DossierStatusNotification($user->dossier));

            session()->flash('dossier_success', 'Le dossier a été rejeté et le motif a été enregistré.');

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => true]);
            }

            return back();
        }

        return back()->with('dossier_error', 'Aucun dossier trouvé pour cet utilisateur.');
    }

    public function reexaminerDossier($id)
    {
        $user = User::with(['dossier', 'stagiaire'])->findOrFail($id);

        if ($user->dossier) {
            $user->dossier->update(['statut' => 'en_attente']);

            if ($user->stagiaire) {
                $user->stagiaire->update(['statut' => 'en_attente']);
            }

            // CORRECTION TECHNIQUE : Liaison de la relation pour la notification
            $user->dossier->setRelation('user', $user);

            // NOTIFICATION
            $user->notify(new DossierStatusNotification($user->dossier));

            session()->flash('dossier_success', 'Le dossier a été remis en attente pour réexamen.');

            return back();
        }

        return back()->with('dossier_error', 'Aucun dossier trouvé pour cet utilisateur.');
    }

    public function showDossier($id)
    {
        $user = User::with(['dossier', 'stagiaire'])->findOrFail($id);
        $origine = request()->query('from', 'tous');

        return view('admin.dossiers.show', compact('user', 'origine'));
    }
}
