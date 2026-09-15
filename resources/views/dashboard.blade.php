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

        .top-header {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.3s ease;
        }

        .btn-hover-effect {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-hover-effect:hover {
            transform: translateY(-1px);
            background-color: #f1f5f9 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
        }

        .user-pill {
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            transition: all 0.2s ease;
        }

        .user-pill:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .dropdown-animate {
            animation: fadeInDropdown 0.2s ease-out;
        }

        @keyframes fadeInDropdown {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }



        /* Styles pour rendre le rond de l'avatar interactif */
        .avatar-upload-container {
            position: relative;
            width: 85px;
            height: 85px;
            margin: 0 auto 1rem auto;
        }

        .avatar-preview-wrapper {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        /* Le petit badge appareil photo */
        .avatar-edit-badge {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 26px;
            height: 26px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            opacity: 0;
            transform: scale(0.7);
            transition: all 0.2s ease;
            z-index: 5;
        }

        /* Animations déclenchées uniquement lors du clic sur Modifier */
        .edit-mode-active .avatar-edit-badge {
            opacity: 1;
            transform: scale(1);
        }

        .edit-mode-active .avatar-preview-wrapper {
            cursor: pointer;
            filter: brightness(0.85);
        }

        .edit-mode-active .avatar-preview-wrapper:hover {
            filter: brightness(0.75);
        }

        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.3s ease-out;
            opacity: 1;
            /* Forcé par défaut au départ */
        }
    </style>
</head>

<body>

    <div id="loader">
        <div class="spinner"></div>
    </div>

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
        <!-- Application des coins arrondis (rounded-4), de bordures complètes et de marges pour un effet "carte flottante" -->
        <header
            class="top-header w-100 border rounded-4 px-4 py-2 d-flex justify-content-between align-items-center shadow-sm my-2"
            style="height: 70px;">

            {{-- PARTIE GAUCHE : Menu Mobile & Titre --}}
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none border rounded-3" id="menuToggle">
                    <i data-lucide="menu" class="text-primary"></i>
                </button>
                <h3 class="fw-bold mb-0 text-dark">Espace Stagiaire</h3>
            </div>

            {{-- PARTIE DROITE : Actions groupées --}}
            <div class="d-flex align-items-center gap-3">

                {{-- ============================================================
             SYSTÈME DE NOTIFICATIONS (ICONE CLOCHE)
        ============================================================ --}}
                @php
                    $notifications = auth()->user()->notifications()->whereNull('read_at')->latest()->get();
                @endphp

                <div class="dropdown" id="notificationDropdown">
                    <button
                        class="btn btn-white border rounded-circle position-relative p-0 d-flex align-items-center justify-content-center btn-hover-effect"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false" id="bellButton"
                        style="width: 42px; height: 42px; background: #fff;">
                        <i data-lucide="bell" size="20" class="text-muted"></i>
                        @if ($notifications->count() > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger p-1 d-flex align-items-center justify-content-center"
                                id="notificationBadge"
                                style="width: 18px; height: 18px; font-size: 0.65rem; margin-top: 4px; margin-left: -4px;">
                                {{ $notifications->count() }}
                            </span>
                        @endif
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-2 mt-2 rounded-4 dropdown-animate custom-scrollbar"
                        style="width: 340px; max-height: 420px; overflow-y: auto; background: #ffffff;">

                        <div class="px-3 py-2.5 mb-1 d-flex justify-content-between align-items-center border-bottom">
                            <span class="fw-bold text-dark" style="font-size: 0.95rem;">Notifications</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5 py-1"
                                id="textBadgeCount" style="font-size: 0.75rem; font-weight: 600;">
                                {{ $notifications->count() }} nouvelle(s)
                            </span>
                        </div>

                        <div id="notificationList">
                            @forelse($notifications as $notif)
                                <li class="p-2.5 border-bottom rounded-3 my-1 notification-item position-relative"
                                    style="background-color: #f8fafc; cursor: pointer; transition: background 0.2s;"
                                    data-id="{{ $notif->id }}" onmouseover="this.style.backgroundColor='#f1f5f9'"
                                    onmouseout="this.style.backgroundColor='#f8fafc'">

                                    <div class="d-flex gap-2.5" style="padding-right: 22px;">
                                        <div class="p-2 rounded-circle d-flex align-items-center justify-content-center align-self-start {{ $notif->data['statut'] === 'valide' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning' }}"
                                            style="width: 34px; height: 34px; flex-shrink: 0;">
                                            <i data-lucide="{{ $notif->data['statut'] === 'valide' ? 'check' : 'refresh-cw' }}"
                                                size="15"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="small fw-semibold mb-0 text-dark"
                                                style="line-height: 1.3; font-size: 0.85rem;">
                                                {{ $notif->data['title'] ?? ($notif->data['message'] ?? 'Notification') }}
                                            </p>
                                            <p class="text-muted mb-1 mt-0.5"
                                                style="font-size: 0.78rem; line-height: 1.3;">
                                                {{ $notif->data['feedback'] }}
                                            </p>
                                            <span class="text-muted d-block"
                                                style="font-size: 0.68rem; font-weight: 500;">
                                                {{ $notif->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>

                                    <span
                                        class="position-absolute text-muted opacity-25 delete-notif-btn d-flex align-items-center justify-content-center rounded-circle p-1"
                                        style="right: 8px; top: 12px; cursor: pointer; z-index: 10; width: 22px; height: 22px; transition: all 0.2s;"
                                        onmouseover="this.style.opacity='1'; this.style.backgroundColor='#e2e8f0';"
                                        onmouseout="this.style.opacity='0.25'; this.style.backgroundColor='transparent';">
                                        <i data-lucide="x" size="12"></i>
                                    </span>
                                </li>
                            @empty
                                <div class="text-center py-5 text-muted small" id="emptyNotificationMessage">
                                    <i data-lucide="bell-off" class="d-block mx-auto mb-2 text-muted opacity-50"
                                        size="24"></i>
                                    <p class="mb-0 fw-medium">Aucune nouvelle notification</p>
                                </div>
                            @endforelse
                        </div>
                    </ul>
                </div>

                {{-- ============================================================
             MENU DÉROULANT UTILISATEUR
        ============================================================ --}}
                <div class="dropdown user-dropdown">
                    <button
                        class="btn user-pill dropdown-toggle d-flex align-items-center gap-2 p-1 pe-3 rounded-pill shadow-sm"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 42px;">
                        <div class="bg-gradient bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                            style="width: 34px; height: 34px; font-size: 0.85rem; font-weight: 800; background: linear-gradient(135deg, #0d6efd, #0a58ca);">
                            {{ strtoupper(substr(Auth::user()->stagiaire->prenom, 0, 1)) }}
                        </div>
                        <span class="fw-bold text-dark small d-none d-sm-inline"
                            style="font-size: 0.82rem;">{{ Auth::user()->stagiaire->prenom }}</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-1.5 mt-2 rounded-4 dropdown-animate"
                        style="min-width: 200px;">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2.5 py-2 rounded-3 text-secondary"
                                href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
                                <i data-lucide="user-cog" size="16" class="text-primary"></i>
                                <span class="small fw-semibold text-dark">Mon Profil</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider my-1 opacity-25">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    class="dropdown-item text-danger d-flex align-items-center gap-2.5 py-2 rounded-3 border-0 bg-transparent w-100"
                                    type="submit">
                                    <i data-lucide="log-out" size="16"></i>
                                    <span class="small fw-semibold">Déconnexion</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </header>

        <div style="height: 70px;"></div>
        @php
            $dossierAccepte = $dossier && $dossier->statut === 'accepte';
        @endphp

        <div class="row g-4">

            {{-- ============================================================
                 BANNIÈRE STATUT DOSSIER & QCM — Gestion des flux
            ============================================================ --}}
            @if (!$dossier)
                {{-- CAS 1 : Pas de dossier déposé --}}
                <div class="col-12">
                    <div class="card-custom d-flex align-items-center justify-content-between gap-3 flex-wrap"
                        style="border-left: 4px solid #6366f1;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                                <i data-lucide="folder-open" class="text-primary" size="28"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Déposez votre dossier pour accéder à toutes les
                                    fonctionnalités</h6>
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
            @elseif($dossier->statut === 'rejete')
                {{-- CAS 2 : Dossier refusé/rejeté par l'admin --}}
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
            @elseif($dossier->statut === 'en_attente')
                {{-- CAS 3 : Dossier envoyé, en attente d'analyse par l'Admin --}}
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
                                    après validation par l'administration.</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-warning text-nowrap" data-bs-toggle="modal"
                            data-bs-target="#dossierModal">
                            <i class="bi bi-eye me-2"></i> Voir mon dossier
                        </button>
                    </div>
                </div>
            @elseif($dossier->statut === 'accepte' && optional(Auth::user()->stagiaire)->statut === 'en_attente')
                {{-- CAS 4 : DOSSIER ACCEPTÉ MAIS STAGIAIRE EN ATTENTE DU QCM --}}
                <div class="col-12">
                    <div class="card-custom d-flex align-items-center justify-content-between gap-3 flex-wrap"
                        style="border-left: 4px solid #10b981; background-color: #f0fdf4;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded-3">
                                <i data-lucide="brain" class="text-success" size="28"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-success">Dossier accepté ! Passez votre test de
                                    compétences</h6>
                                <p class="text-muted small mb-0">Félicitations ! Votre dossier est validé. Complétez
                                    maintenant le QCM pour activer votre accès complet.</p>
                            </div>
                        </div>
                        <a href="{{ route('qcm.index') }}"
                            class="btn btn-success text-nowrap shadow-sm px-4 py-2 rounded-3">
                            <i class="bi bi-play-circle me-2"></i> Passer le QCM
                        </a>
                    </div>
                </div>
            @elseif($dossier->statut === 'accepte' && optional(Auth::user()->stagiaire)->statut === 'actif')
                {{-- CAS 5 : Dossier accepté ET Stagiaire officiellement actif (QCM validé ou forcé par l'admin) --}}
                <div class="col-12">
                    <div class="card-custom text-center p-4"
                        style="border-left: 4px solid #059669; background: white;">
                        <div class="d-flex align-items-center justify-content-center gap-2 text-success">
                            <i data-lucide="check-circle" size="24"></i>
                            <h5 class="fw-bold mb-0">Félicitations, vous êtes officiellement stagiaire actif !</h5>
                        </div>
                        <p class="text-muted small mb-0 mt-1">Toutes vos fonctionnalités de suivi (pointage, rapports
                            journaliers) sont désormais déverrouillées.</p>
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
                                        <i class="bi bi-link-45deg me-1"></i> Lien du Portfolio
                                        <span
                                            class="badge bg-secondary bg-opacity-10 text-secondary ms-1 rounded-pill">Optionnel</span>
                                    </label>
                                    <input type="url" name="portfolio"
                                        class="form-control border-0 bg-light rounded-4 p-3"
                                        placeholder="Ex: https://behance.net/votre-nom" pattern="https?://.+"
                                        title="Le lien doit commencer par http:// ou https://"
                                        value="{{ old('portfolio', $dossier->portfolio ?? '') }}">
                                    <div class="form-text ps-1">Adresse URL valide commençant par http:// ou https://
                                    </div>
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

    <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Détails du Profil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="profileForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-body p-4 text-center">
                        <div id="profileMessage"></div>

                        {{-- ZONE NOTIFICATION / AVATAR INTERACTIF --}}
                        <div class="avatar-upload-container" id="avatarContainer">
                            <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none"
                                disabled>

                            <label for="avatarInput" class="avatar-edit-badge" title="Changer la photo">
                                <i class="bi bi-camera-fill" style="font-size: 0.8rem;"></i>
                            </label>

                            <div class="avatar-preview-wrapper bg-primary text-white" id="avatarPreview">
                                @if (Auth::user()->stagiaire->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->stagiaire->avatar) }}"
                                        class="w-100 h-100 object-fit-cover" id="avatarImg" alt="Profil">
                                @else
                                    <span class="fw-bold" style="font-size: 1.6rem;">
                                        {{ strtoupper(substr(Auth::user()->stagiaire->prenom, 0, 1)) }}
                                    </span>
                                @endif
                            </div>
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
        // Configuration globale du jeton CSRF pour jQuery
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const editBtn = document.getElementById('editBtn');
        const avatarContainer = document.getElementById('avatarContainer');
        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');

        // 1. Gestion du clic sur le bouton "Modifier"
        if (editBtn) {
            editBtn.addEventListener('click', function() {
                // On active tous les champs du profil
                document.querySelectorAll('.profile-input').forEach(input => {
                    input.disabled = false;
                });

                // On active l'input fichier caché et on anime la zone d'avatar
                if (avatarInput) avatarInput.disabled = false;
                if (avatarContainer) avatarContainer.classList.add('edit-mode-active');

                this.classList.add('d-none');
                document.getElementById('saveBtn').classList.remove('d-none');
            });
        }

        // 2. Clic sur le cercle d'avatar déclenche le choix du fichier (uniquement en mode édition)
        if (avatarPreview) {
            avatarPreview.addEventListener('click', function() {
                if (avatarContainer && avatarContainer.classList.contains('edit-mode-active')) {
                    avatarInput.click();
                }
            });
        }

        // 3. Prévisualisation immédiate à l'écran de la photo choisie
        if (avatarInput) {
            avatarInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.innerHTML =
                            `<img src="${e.target.result}" class="w-100 h-100 object-fit-cover" id="avatarImg" alt="Profil">`;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // 4. Soumission du formulaire via AJAX
        $('#profileForm').on('submit', function(e) {
            e.preventDefault();

            // ÉTAPE SÉCURITÉ : On s'assure que TOUS les champs sont activés AVANT de créer le FormData
            $('.profile-input').prop('disabled', false);
            if (avatarInput) avatarInput.disabled = false;

            // On capture toutes les données du formulaire (fichiers inclus)
            let formData = new FormData(this);

            // On simule le PUT pour Laravel (Requis pour l'envoi de fichiers en AJAX)
            formData.append('_method', 'PUT');

            $.ajax({
                url: "{{ route('profile.update') }}",
                type: "POST", // Requis pour FormData
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#saveBtn').html('⏳ Enregistrement...').prop('disabled', true);
                    $('#profileMessage').html(''); // On nettoie les anciennes alertes
                },
                success: function(response) {
                    // 🔍 INTERCEPTION : Si le niveau a changé, on redirige vers le test
                    if (response.redirect_to_test && response.redirect_url) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Changement de niveau détecté',
                            text: 'Préparation du test de niveau, redirection en cours...',
                            confirmButtonColor: '#6366f1',
                            timer: 1500,
                            showConfirmButton: false
                        });

                        // Redirection après 1,5 seconde
                        setTimeout(function() {
                            window.location.href = response.redirect_url;
                        }, 1500);

                        return; // On stoppe l'exécution ici pour éviter de reverrouiller les champs inutilement
                    }

                    // Traitement normal si le niveau n'a pas changé
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: 'Profil mis à jour avec succès',
                        confirmButtonColor: '#6366f1',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Mise à jour dynamique du nom dans l'interface
                    let prenom = $('input[name="prenom"]').val();
                    let nom = $('input[name="nom"]').val();
                    $('.user-name').text(prenom + ' ' + nom);

                    // Mise à jour dynamique de la miniature si présente
                    if (response.avatar_url && $('.user-pill img').length) {
                        $('.user-pill img').attr('src', response.avatar_url);
                    }

                    // On reverrouille le formulaire
                    $('.profile-input').prop('disabled', true);
                    if (avatarInput) avatarInput.disabled = true;
                    if (avatarContainer) avatarContainer.classList.remove('edit-mode-active');

                    $('#editBtn').removeClass('d-none');
                    $('#saveBtn').addClass('d-none').html(
                        '<i class="bi bi-check-lg me-2"></i> Enregistrer').prop('disabled', false);
                },
                error: function(xhr) {
                    // En cas d'erreur, on remet les champs en état éditable pour que le stagiaire puisse corriger
                    $('.profile-input').prop('disabled', false);
                    if (avatarInput) avatarInput.disabled = false;

                    let errors = xhr.responseJSON?.errors;
                    let errorHtml = '<div class="alert alert-danger rounded-3"><ul class="mb-0">';

                    if (errors) {
                        $.each(errors, function(key, value) {
                            errorHtml += `<li>${value[0]}</li>`;
                        });
                    } else {
                        errorHtml +=
                            `<li>Erreur interne du serveur (Vérifie la console F12 ou Laravel log).</li>`;
                        console.error(xhr.responseText);
                    }
                    errorHtml += '</ul></div>';

                    $('#profileMessage').html(errorHtml);
                    $('#saveBtn').html('<i class="bi bi-check-lg me-2"></i> Enregistrer').prop(
                        'disabled', false);
                }
            });
        });
    </script>

    {{-- ============================================================
         SCRIPT JS POUR GESTION SIDEBAR ET MARQUAGE DES NOTIFICATIONS ASYNC
    ============================================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation des icônes Lucide
            lucide.createIcons();

            // Gestion de la Sidebar Mobile
            const menuToggle = document.getElementById('menuToggle');
            const closeSidebar = document.getElementById('closeSidebar');
            const mainSidebar = document.getElementById('mainSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            if (menuToggle && mainSidebar && sidebarOverlay) {
                menuToggle.addEventListener('click', function() {
                    mainSidebar.classList.add('show');
                    sidebarOverlay.classList.add('show');
                });
            }

            if (closeSidebar && mainSidebar && sidebarOverlay) {
                closeSidebar.addEventListener('click', function() {
                    mainSidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                });
                sidebarOverlay.addEventListener('click', function() {
                    mainSidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                });
            }

            // Système Interactif des Notifications (Marquage comme lu au clic)
            const notificationItems = document.querySelectorAll('.notification-item');

            notificationItems.forEach(item => {
                item.addEventListener('click', function() {
                    const notifId = this.getAttribute('data-id');
                    const targetItem = this;

                    if (!notifId) return;

                    // Appel AJAX asynchrone vers le serveur Laravel
                    fetch(`/notifications/${notifId}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            // Animation de disparition douce de la notification lue
                            targetItem.style.transition =
                                'opacity 0.3s ease, transform 0.3s ease';
                            targetItem.style.opacity = '0';
                            targetItem.style.transform = 'translateX(20px)';

                            setTimeout(() => {
                                targetItem.remove();

                                // Mise à jour dynamique des compteurs et des badges
                                const badge = document.getElementById(
                                    'notificationBadge');
                                const textBadge = document.getElementById(
                                    'textBadgeCount');
                                const listContainer = document.getElementById(
                                    'notificationList');

                                let currentCount = document.querySelectorAll(
                                    '.notification-item').length;

                                if (textBadge) {
                                    textBadge.textContent =
                                        `${currentCount} nouvelle(s)`;
                                }

                                if (currentCount === 0) {
                                    if (badge) badge.remove();
                                    if (listContainer) {
                                        listContainer.innerHTML = `
                                        <div class="text-center py-4 text-muted small" id="emptyNotificationMessage">
                                            <i data-lucide="bell-off" class="d-block mx-auto mb-2 text-muted opacity-50" size="28"></i>
                                            Aucune nouvelle notification.
                                        </div>
                                    `;
                                        lucide.createIcons();
                                    }
                                } else {
                                    if (badge) badge.textContent = currentCount;
                                }
                            }, 300);
                        })
                        .catch(error => {
                            console.error('Erreur lors de la mise à jour de la notification:',
                                error);
                        });
                });
            });
        });
    </script>

    {{-- ============================================================
     SCRIPT SWEETALERT2 : GESTION DES NOTIFICATIONS DE FEEDBACK
============================================================ --}}
    <script>
        $(document).ready(function() {
            // Configuration globale du Toast SweetAlert2 (haut à droite)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            // 1. Flash messages de succès (Présence, Rapport, Dossier, etc.)
            @if (session('presence_success') || session('rapport_success') || session('dossier_success') || session('success'))
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('presence_success') ?? (session('rapport_success') ?? (session('dossier_success') ?? session('success'))) }}"
                });
            @endif

            // 2. Flash messages d'erreur personnalisés (Retards, doubles pointages, etc.)
            @if (session('presence_error') || session('rapport_error') || session('dossier_error') || session('error'))
                Toast.fire({
                    icon: 'error',
                    title: "{{ session('presence_error') ?? (session('rapport_error') ?? (session('dossier_error') ?? session('error'))) }}"
                });
            @endif

            // 3. Gestion des erreurs de validation de formulaires Laravel ($errors)
            @if ($errors->any())
                let errorMessages = "";
                @foreach ($errors->all() as $error)
                    errorMessages += "• {{ $error }}<br>";
                @endforeach

                Swal.fire({
                    icon: 'warning',
                    title: 'Oups... Vérifiez le formulaire',
                    html: `<div class="text-start text-sm small">${errorMessages}</div>`,
                    confirmButtonColor: '#6366f1',
                    customClass: {
                        popup: 'rounded-4'
                    }
                });
            @endif
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const loader = document.getElementById("loader");

            if (loader) {
                // Effet de fondu sortant
                loader.style.opacity = "0";

                // Masquage total après la transition CSS (300ms)
                setTimeout(() => {
                    loader.style.display = "none";
                }, 300);
            }
        });

        // Sécurité de secours : Au cas où DOMContentLoaded a été manqué ou ralenti
        window.addEventListener("load", function() {
            const loader = document.getElementById("loader");
            if (loader && loader.style.display !== "none") {
                loader.style.opacity = "0";
                setTimeout(() => loader.style.display = "none", 300);
            }
        });
    </script>

</body>

</html>
