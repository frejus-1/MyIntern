<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Stagiaire</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --sidebar-width: 280px;
            --primary: #6366f1;
            --primary-light: rgba(99, 102, 241, 0.1);
            --bg-main: #f8fafc;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: #1e293b;
            margin: 0;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: white;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1050;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            padding: 1.5rem;
        }

        .logo-icon-box {
            background: linear-gradient(135deg, #6366f1, #a855f7);
            padding: 8px;
            border-radius: 12px;
            display: flex;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .logo-text {
            font-weight: 800;
            font-size: 1.2rem;
            color: #1e293b;
            letter-spacing: -0.5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #64748b;
            font-weight: 600;
            border-radius: 12px;
            transition: var(--transition);
            text-decoration: none;
            margin-bottom: 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        /* --- HEADER --- */
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            transition: var(--transition);
        }

        /* --- USER DROPDOWN --- */
        .user-dropdown .btn-user {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            border-radius: 99px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
        }

        .user-dropdown .btn-user:hover {
            border-color: var(--primary);
            background: #fcfcff;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                backdrop-filter: blur(4px);
                z-index: 1040;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        /* --- CARDS --- */
        .card-custom {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 30px;
            height: 100%;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
        }

        /* --- CARD BLOQUÉE --- */
        .card-locked {
            position: relative;
            overflow: hidden;
        }

        .card-locked-overlay {
            position: absolute;
            inset: 0;
            background: rgba(248, 250, 252, 0.88);
            backdrop-filter: blur(3px);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            z-index: 10;
        }

        .card-locked-overlay .lock-icon {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="mainSidebar">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="logo d-flex align-items-center gap-2">
                <div class="logo-icon-box">
                    <i data-lucide="graduation-cap" class="text-white" size="24"></i>
                </div>
                <span class="logo-text">Dashboard Stagiaire</span>
            </div>
            <button class="btn d-lg-none p-0" id="closeSidebar"><i data-lucide="x"></i></button>
        </div>

        <nav class="nav flex-column flex-grow-1">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" size="20"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('dossier.show') }}"
                class="nav-link {{ request()->routeIs('dossier.show') ? 'active' : '' }}">
                <i data-lucide="folder-open" size="20"></i> <span>Mon Dossier</span>
            </a>
            <a href="{{ route('archive') }}" class="nav-link {{ request()->routeIs('archive') ? 'active' : '' }}">
                <i data-lucide="archive" size="20"></i> <span>Mes Archives</span>
            </a>
        </nav>

        <div class="mt-auto pt-4 border-top">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100 text-start">
                    <i data-lucide="log-out" size="20"></i> <span>Déconnexion</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none border" id="menuToggle">
                    <i data-lucide="menu" class="text-primary"></i>
                </button>
                <h3 class="fw-bold mb-0">Espace Stagiaire</h3>
            </div>

            <div class="dropdown user-dropdown">
                <button class="btn btn-user shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px; font-size: 0.8rem; font-weight: 700;">
                        {{ substr(Auth::user()->stagiaire->prenom, 0, 1) }}
                    </div>
                    <span class="fw-bold">{{ Auth::user()->stagiaire->prenom }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-3" href="#"
                            data-bs-toggle="modal" data-bs-target="#profileModal">
                            <i data-lucide="user-cog" size="18" class="text-primary"></i> Mon Profil
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 border-0 bg-transparent w-100"
                                type="submit">
                                <i data-lucide="log-out" size="18"></i> Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        @php
            $dossierAccepte = $dossier && $dossier->statut === 'accepte';
        @endphp

        <div class="row g-4">

            {{-- ============================================================
                 BANNIÈRE STATUT DOSSIER — toujours visible
            ============================================================ --}}
            @if (!$dossier)
                {{-- CAS 1 : Pas de dossier --}}
                <div class="col-12">
                    <div class="card-custom d-flex align-items-center justify-content-between gap-3 flex-wrap"
                        style="border-left: 4px solid #6366f1;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                                <i data-lucide="folder-open" class="text-primary" size="28"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Déposez votre dossier pour accéder à toutes les fonctionnalités
                                </h6>
                                <p class="text-muted small mb-0">Présence et rapports seront disponibles après
                                    validation de votre dossier.</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary-custom text-nowrap" data-bs-toggle="modal"
                            data-bs-target="#dossierModal">
                            <i class="bi bi-cloud-arrow-up me-2"></i> Déposer mon dossier
                        </button>
                    </div>
                </div>
            @elseif($dossier->statut === 'en_attente')
                {{-- CAS 2 : Dossier envoyé, en attente de l'Admin --}}
                <div class="col-12">
                    <div class="card-custom d-flex align-items-center justify-content-between gap-3 flex-wrap"
                        style="border-left: 4px solid #f59e0b;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                                <i data-lucide="clock" class="text-warning" size="28"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Dossier en cours d'examen</h6>
                                <p class="text-muted small mb-0">Votre dossier a bien été reçu. Vous serez notifié
                                    après validation.</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-warning text-nowrap" data-bs-toggle="modal"
                            data-bs-target="#dossierMod">
                            <i class="bi bi-eye me-2"></i> Voir mon dossier
                        </button>
                    </div>
                </div>
            @elseif($dossier->statut === 'rejete')
                {{-- CAS 3 : Dossier refusé --}}
                <div class="col-12">
                    <div class="card-custom d-flex align-items-center justify-content-between gap-3 flex-wrap"
                        style="border-left: 4px solid #ef4444;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-3">
                                <i data-lucide="alert-circle" class="text-danger" size="28"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Dossier rejeté</h6>
                                <p class="text-muted small mb-0">Motif :
                                    {{ $dossier->motif_rejet ?? 'Aucun motif précisé.' }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-danger text-nowrap" data-bs-toggle="modal"
                            data-bs-target="#dossierModal">
                            <i class="bi bi-arrow-repeat me-2"></i> Resoumettre
                        </button>
                    </div>
                </div>

                {{-- CAS 4 : DOSSIER ACCEPTÉ MAIS STAGIAIRE NON ACTIF (L'étape qui te manquait) --}}
            @elseif($dossier->statut === 'accepte' && optional(Auth::user()->stagiaire)->statut !== 'actif')
                <div class="col-12">
                    <div class="card-custom d-flex align-items-center justify-content-between gap-3 flex-wrap"
                        style="border-left: 4px solid #10b981; background-color: #f0fdf4;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded-3">
                                <i data-lucide="brain" class="text-success" size="28"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Dossier accepté ! Passez le test de compétences</h6>
                                <p class="text-muted small mb-0">Félicitations ! Complétez le QCM pour finaliser votre
                                    intégration.</p>
                            </div>
                        </div>
                        <a href="{{ route('qcm.index') }}" class="btn btn-success text-nowrap shadow-sm">
                            <i class="bi bi-play-circle me-2"></i> Passer le QCM
                        </a>
                    </div>
                </div>
            @else
                {{-- CAS 5 : Dossier accepté ET Stagiaire déjà actif --}}
                <div class="col-12 text-center p-5">
                    <div class="bg-success bg-opacity-10 p-4 rounded-4">
                        <i data-lucide="check-circle" class="text-success mb-3" size="48"></i>
                        <h4 class="fw-bold">Félicitations, vous êtes officiellement stagiaire !</h4>
                        <p class="text-muted">Toutes vos fonctionnalités de suivi sont désormais activées.</p>
                    </div>
                </div>
            @endif

            {{-- ============================================================
                 PRÉSENCE — bloquée si dossier pas accepté
            ============================================================ --}}
            <div class="col-lg-5">
                <div class="card-custom text-center {{ !$dossierAccepte ? 'card-locked' : '' }}">

                    @if (!$dossierAccepte)
                        <div class="card-locked-overlay">
                            <div class="lock-icon">
                                <i data-lucide="lock" size="22" class="text-muted"></i>
                            </div>
                            <p class="text-muted small fw-semibold mb-0">Disponible après acceptation du dossier
                            </p>
                        </div>
                    @endif

                    <i data-lucide="map-pin" class="text-danger mb-3" size="32"></i>
                    <h5 class="fw-bold">Présence</h5>
                    <p class="text-muted small">Pointez votre arrivée et votre départ.</p>

                    @php
                        $presence = \App\Models\Presence::where('user_id', auth()->id())
                            ->whereDate('date', now()->toDateString())
                            ->first();
                    @endphp

                    @if (session('presence_success'))
                        <div
                            class="alert alert-success border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center gap-2">
                            <i data-lucide="check-circle"></i>
                            <span class="fw-semibold">{{ session('presence_success') }}</span>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('presence_error'))
                        <div
                            class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center gap-2">
                            <i data-lucide="alert-circle"></i>
                            <span class="fw-semibold">{{ session('presence_error') }}</span>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i data-lucide="triangle-alert"></i>
                                <span class="fw-bold">Veuillez corriger les erreurs suivantes :</span>
                            </div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li class="small text-dark">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('presence.store') }}" class="mb-2">
                        @csrf
                        <button class="btn btn-success w-100 shadow-sm"
                            {{ ($presence && $presence->heure_arrivee) || !$dossierAccepte ? 'disabled' : '' }}>
                            {{ $presence && $presence->heure_arrivee ? '✔ Arrivée enregistrée' : 'Pointer arrivée' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('presence.store') }}">
                        @csrf
                        <button class="btn btn-danger w-100 shadow-sm"
                            {{ !$presence || !$presence->heure_arrivee || $presence->heure_depart || !$dossierAccepte ? 'disabled' : '' }}>
                            {{ $presence && $presence->heure_depart ? '✔ Départ enregistré' : 'Pointer départ' }}
                        </button>
                    </form>

                </div>
            </div>

            {{-- ============================================================
                 RAPPORT JOURNALIER — bloqué si dossier pas accepté
            ============================================================ --}}
            <div class="col-lg-7">
                <div class="card-custom {{ !$dossierAccepte ? 'card-locked' : '' }}">

                    @if (!$dossierAccepte)
                        <div class="card-locked-overlay">
                            <div class="lock-icon">
                                <i data-lucide="lock" size="22" class="text-muted"></i>
                            </div>
                            <p class="text-muted small fw-semibold mb-0">Disponible après acceptation du dossier
                            </p>
                        </div>
                    @endif

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i data-lucide="clipboard-list" class="text-success"></i>
                        <h5 class="fw-bold mb-0">Rapport journalier</h5>
                    </div>

                    @if (session('rapport_success'))
                        <div
                            class="alert alert-success border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center gap-2">
                            <i data-lucide="check-circle"></i>
                            <span class="fw-semibold">{{ session('rapport_success') }}</span>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('rapport_error'))
                        <div
                            class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center gap-2">
                            <i data-lucide="alert-circle"></i>
                            <span class="fw-semibold">{{ session('rapport_error') }}</span>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('rapport.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <textarea name="contenu" class="form-control border-0 bg-light rounded-4 p-3" rows="4"
                                placeholder="Qu'avez-vous fait aujourd'hui ?" {{ !$dossierAccepte ? 'disabled' : '' }}></textarea>
                        </div>
                        <div class="mb-3">
                            <input type="file" name="fichier" class="form-control border-0 bg-light rounded-4"
                                accept="application/pdf" {{ !$dossierAccepte ? 'disabled' : '' }}>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100"
                            {{ !$dossierAccepte ? 'disabled' : '' }}>
                            Envoyer le rapport
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>

    {{-- ============================================================
         MODAL DÉPÔT / STATUT DOSSIER
    ============================================================ --}}
    <div class="modal fade" id="dossierModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow rounded-4">
                <!-- HEADER -->
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold">
                        <i class="bi bi-folder2-open me-2 text-primary"></i>
                        @if (!$dossier)
                            Dépôt de dossier
                        @elseif($dossier->estEnAttente())
                            Mon dossier — <span class="text-warning">En attente</span>
                        @elseif($dossier->estRejete())
                            Mon dossier — <span class="text-danger">Rejeté</span>
                        @else
                            Mon dossier — <span class="text-success">Accepté</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Message de succès session -->
                    @if (session('dossier_success'))
                        <div
                            class="alert alert-success border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span class="fw-semibold">{{ session('dossier_success') }}</span>
                        </div>
                    @endif

                    {{-- CAS 1 : Pas de dossier ou dossier rejeté (Formulaire de soumission) --}}
                    @if (!$dossier || $dossier->estRejete())

                        @if ($dossier && $dossier->estRejete())
                            <div class="alert alert-danger border-0 rounded-4 mb-4 d-flex align-items-start gap-3">
                                <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                                <div>
                                    <span class="fw-bold d-block mb-1">Dossier rejeté</span>
                                    <span class="small">{{ $dossier->motif_rejet ?? 'Aucun motif précisé.' }}</span>
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('dossier.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-muted small">
                                        <i class="bi bi-building me-1"></i> École / Université
                                    </label>
                                    <input type="text" name="ecole"
                                        class="form-control border-0 bg-light rounded-4 p-3"
                                        placeholder="Ex: Université d'Abomey-Calavi"
                                        value="{{ old('ecole', $dossier->ecole ?? '') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-muted small">
                                        <i class="bi bi-card-image me-1"></i> Pièce d'identité <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="piece_identite"
                                        class="form-control border-0 bg-light rounded-4" accept=".pdf,.jpg,.jpeg,.png"
                                        required>
                                    <div class="form-text ps-1">PDF ou image (JPG, PNG)</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-muted small">
                                        <i class="bi bi-file-person me-1"></i> CV <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="cv"
                                        class="form-control border-0 bg-light rounded-4" accept=".pdf" required>
                                    <div class="form-text ps-1">Format PDF uniquement</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-muted small">
                                        <i class="bi bi-images me-1"></i> Portfolio
                                        <span
                                            class="badge bg-secondary bg-opacity-10 text-secondary ms-1 rounded-pill">Optionnel</span>
                                    </label>
                                    <input type="file" name="portfolio"
                                        class="form-control border-0 bg-light rounded-4" accept=".pdf,.zip">
                                    <div class="form-text ps-1">PDF ou ZIP</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold text-muted small">
                                        <i class="bi bi-envelope-paper me-1"></i> Lettre de motivation <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="lettre_motivation"
                                        class="form-control border-0 bg-light rounded-4" accept=".pdf" required>
                                    <div class="form-text ps-1">Format PDF uniquement</div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold">
                                    <i class="bi bi-cloud-arrow-up me-2"></i>
                                    {{ $dossier && $dossier->estRejete() ? 'Resoumettre le dossier' : 'Soumettre le dossier' }}
                                </button>
                            </div>
                        </form>

                        {{-- CAS 2 : Dossier en attente --}}
                    @elseif($dossier->estEnAttente())
                        <div class="text-center py-4">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 72px; height: 72px;">
                                <i class="bi bi-clock-history text-warning fs-1"></i>
                            </div>
                            <h6 class="fw-bold mb-2">Dossier soumis avec succès</h6>
                            <p class="text-muted small mb-4">
                                Votre dossier est en cours d'examen par l'administration.<br>
                                Vous recevrez une notification dès qu'une décision sera prise.
                            </p>
                            <div class="row g-2 text-start border rounded-4 p-3 bg-light">
                                <div class="col-6 small text-muted">École :</div>
                                <div class="col-6 small fw-bold">{{ $dossier->ecole }}</div>
                                <div class="col-6 small text-muted">Soumis le :</div>
                                <div class="col-6 small fw-bold">{{ $dossier->created_at->format('d/m/Y à H:i') }}
                                </div>
                                <div class="col-6 small text-muted">Statut :</div>
                                <div class="col-6">
                                    <span class="badge bg-warning text-dark rounded-pill">En attente</span>
                                </div>
                            </div>
                        </div>

                        {{-- CAS 3 : Dossier accepté (Statut 'actif' selon ton modèle) --}}
                        {{-- Affichage si ACCEPTÉ --}}
                    @elseif($dossier->estAccepte())
                        <div class="text-center py-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 72px; height: 72px;">
                                <i class="bi bi-check-circle text-success fs-1"></i>
                            </div>
                            <h6 class="fw-bold mb-2 text-success">Dossier accepté !</h6>
                            <p class="text-muted small">Félicitations, votre dossier a été validé. Vous pouvez
                                maintenant accéder à toutes les fonctionnalités.</p>
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-success rounded-pill px-4"
                                    data-bs-dismiss="modal">Continuer</button>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
    {{-- Ouvre le modal automatiquement après soumission --}}
    @if (session('dossier_success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('dossierModal')).show();
            });
        </script>
    @endif

    {{-- ============================================================
         MODAL PROFIL (inchangé)
    ============================================================ --}}
    <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Détails du Profil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="profileForm">
                    @csrf
                    @method('PUT')

                    <div class="modal-body p-4 text-center">
                        <div id="profileMessage"></div>

                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm"
                            style="width: 75px; height: 75px; font-size: 1.6rem; font-weight: 700; border: 3px solid #fff;">
                            {{ substr(Auth::user()->stagiaire->prenom, 0, 1) }}
                        </div>

                        <h4 class="fw-bold mb-1">
                            <input type="text" name="prenom" class="profile-input border-0 text-center fw-bold"
                                value="{{ Auth::user()->stagiaire->prenom }}" disabled style="width: auto;">
                            <input type="text" name="nom" class="profile-input border-0 text-center fw-bold"
                                value="{{ Auth::user()->stagiaire->nom }}" disabled style="width: auto;">
                        </h4>

                        <p class="badge bg-success bg-opacity-10 text-success mb-4 rounded-pill px-3">
                            <i class="bi bi-patch-check-fill me-1"></i> Stagiaire
                            {{ Auth::user()->stagiaire->statut }}
                        </p>

                        <div class="text-start border-top pt-3">
                            <p class="mb-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="bi bi-envelope me-2"></i>Email:</span>
                                <input type="email" name="email"
                                    class="profile-input border-0 text-end text-dark fw-medium"
                                    value="{{ Auth::user()->email }}" disabled>
                            </p>
                            <p class="mb-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="bi bi-telephone me-2"></i>Numéro:</span>
                                <input type="text" name="number_phone"
                                    class="profile-input border-0 text-end text-dark fw-medium"
                                    value="{{ Auth::user()->stagiaire->number_phone }}" disabled>
                            </p>
                            <p class="mb-0 d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="bi bi-mortarboard me-2"></i>Niveau:</span>
                                <select name="niveau"
                                    class="profile-input border-0 text-end text-dark fw-medium bg-transparent"
                                    disabled>
                                    <option
                                        {{ Auth::user()->stagiaire->niveau == 'Première année' ? 'selected' : '' }}>
                                        Première année</option>
                                    <option
                                        {{ Auth::user()->stagiaire->niveau == 'Deuxième année' ? 'selected' : '' }}>
                                        Deuxième année</option>
                                    <option
                                        {{ Auth::user()->stagiaire->niveau == 'Troisième année' ? 'selected' : '' }}>
                                        Troisième année</option>
                                </select>
                            </p>
                        </div>

                        <div class="mt-4 d-flex justify-content-center gap-2">
                            <button type="button" id="editBtn"
                                class="btn btn-outline-primary rounded-pill px-4 d-flex align-items-center">
                                <i class="bi bi-pencil-square me-2"></i> Modifier
                            </button>
                            <button type="submit" id="saveBtn"
                                class="btn btn-success rounded-pill px-4 d-none d-flex align-items-center">
                                <i class="bi bi-check-lg me-2"></i> Enregistrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        document.getElementById('editBtn').addEventListener('click', function() {
            document.querySelectorAll('.profile-input').forEach(input => {
                input.disabled = false;
            });
            this.classList.add('d-none');
            document.getElementById('saveBtn').classList.remove('d-none');
        });

        $('#profileForm').on('submit', function(e) {
            e.preventDefault();
            $('.profile-input').prop('disabled', false);
            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('profile.update') }}",
                type: "POST",
                data: formData + '&_method=PUT',
                beforeSend: function() {
                    $('#saveBtn').html('⏳ Enregistrement...').prop('disabled', true);
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: 'Profil mis à jour avec succès',
                        confirmButtonColor: '#6366f1',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    let prenom = $('input[name="prenom"]').val();
                    let nom = $('input[name="nom"]').val();
                    $('.user-name').text(prenom + ' ' + nom);
                    $('.profile-input').prop('disabled', true);
                    $('#editBtn').removeClass('d-none');
                    $('#saveBtn').addClass('d-none').html(
                        '<i class="bi bi-check-lg me-2"></i> Enregistrer').prop('disabled', false);
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    let errorHtml = '<div class="alert alert-danger rounded-3"><ul>';
                    if (errors) {
                        $.each(errors, function(key, value) {
                            errorHtml += `<li>${value[0]}</li>`;
                        });
                    } else {
                        errorHtml += `<li>Erreur serveur (voir console)</li>`;
                    }
                    errorHtml += '</ul></div>';
                    $('#profileMessage').html(errorHtml);
                    $('#saveBtn').html('<i class="bi bi-check-lg me-2"></i> Enregistrer').prop(
                        'disabled', false);
                }
            });
        });
    </script>

    <script>
        lucide.createIcons();
        const sidebar = document.getElementById('mainSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');
        const closeSidebar = document.getElementById('closeSidebar');

        function toggle() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        menuToggle.onclick = toggle;
        closeSidebar.onclick = toggle;
        overlay.onclick = toggle;
    </script>

</body>

</html>
