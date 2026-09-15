<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MyIntern | Espace Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --sidebar-width: 280px;
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --dark: #0f172a;
            --light-bg: #f8fafc;
            --glass: rgba(255, 255, 255, 0.9);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* ----------------------------------
           CSS DU LOADER (AJOUTÉ)
        ------------------------------------- */
        #loader {
            position: fixed;
            width: 100%;
            height: 100vh;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.3s ease-out;
        }

        .spinner {
            width: 48px;
            height: 48px;
            border: 5px solid rgba(255, 255, 255, 0.1);
            border-bottom-color: var(--primary);
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* SIDEBAR STYLE SAAS */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--dark);
            color: white;
            padding: 30px 20px;
            z-index: 1100;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.05);
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            margin-bottom: 40px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            color: #94a3b8;
            font-weight: 600;
            border-radius: 14px;
            text-decoration: none;
            transition: 0.3s;
            margin-bottom: 8px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px 50px;
            transition: all 0.4s;
        }

        /* TOPBAR FLOTTANTE */
        .topbar {
            position: relative;
            z-index: 1000;
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            padding: 15px 25px;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        /* RESPONSIVE & MOBILE OVERLAY */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1050;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }

        /* CARDS DESIGN */
        .stat-card {
            border: none;
            border-radius: 24px;
            transition: all 0.3s;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05) !important;
        }

        .pagination {
            justify-content: center;
            margin-top: 20px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Modern Pagination UI */
        .modern-pagination-wrapper .pagination {
            gap: 8px;
            border: none;
        }

        .modern-pagination-wrapper .page-item .page-link {
            border: none;
            border-radius: 12px !important;
            padding: 10px 18px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
        }

        .modern-pagination-wrapper .page-item:not(.active):not(.disabled) .page-link:hover {
            background-color: #f1f5f9;
            color: #6366f1;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
        }

        .modern-pagination-wrapper .page-item.active .page-link {
            background: linear-gradient(135deg, #6366f1, #a855f7);
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.35);
            transform: scale(1.05);
            z-index: 3;
        }

        .modern-pagination-wrapper .page-item.disabled .page-link {
            background: transparent;
            border: none;
            color: #cbd5e1;
            opacity: 0.6;
        }

        .logo-icon-admin {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(4px);
            padding: 8px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .fw-800 {
            font-weight: 800;
        }

        .letter-spacing-tight {
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }

        .waving-hand {
            display: inline-block;
            animation: wave 2.5s infinite;
            transform-origin: 70% 70%;
        }

        @keyframes wave {

            0%,
            60%,
            100% {
                transform: rotate(0.0deg)
            }

            10% {
                transform: rotate(14.0deg)
            }

            20% {
                transform: rotate(-8.0deg)
            }

            30% {
                transform: rotate(14.0deg)
            }

            40% {
                transform: rotate(-4.0deg)
            }

            50% {
                transform: rotate(10.0deg)
            }
        }

        .hamburger-custom {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 10px;
            border-radius: 12px;
            color: #64748b;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .hamburger-custom:hover {
            background: #6366f1;
            color: white;
            transform: rotate(90deg);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .welcome-text {
            color: #1e293b;
            letter-spacing: -0.5px;
        }

        .user-name {
            background: linear-gradient(135deg, #6366f1, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        .hamburger {
            display: flex;
        }

        @media (min-width: 992px) {
            .hamburger {
                display: none;
            }
        }

        .btn-delete-notif {
            z-index: 10;
        }

        .btn-delete-notif * {
            pointer-events: none;
        }

        .btn-delete-notif:hover {
            color: #ef4444 !important;
            background-color: #ffeeef !important;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div id="loader">
        <div class="spinner"></div>
    </div>

    <div class="sidebar" id="sidebar">
        <div class="logo-box d-flex align-items-center gap-2">
            <div class="logo-icon-admin">
                <i data-lucide="shield-check" class="text-white"></i>
            </div>
            <span class="fw-800 h5 mb-0 text-white letter-spacing-tight">ESPACE-ADMIN</span>
        </div>

        <nav>
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-grid"></i> Dashboard
            </a>

            <div class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dossiers.*') || request()->routeIs('admin.inscriptions') ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#menuDossiers" role="button"
                    aria-expanded="{{ request()->routeIs('admin.dossiers.*') || request()->routeIs('admin.inscriptions') ? 'true' : 'false' }}">
                    <i data-lucide="user-plus"></i>
                    <span>Inscriptions</span>
                    <i data-lucide="chevron-down" class="ms-auto"></i>
                </a>

                <div class="collapse {{ request()->routeIs('admin.dossiers.*') || request()->routeIs('admin.inscriptions') ? 'show' : '' }} ps-3"
                    id="menuDossiers">
                    <a href="{{ route('admin.inscriptions') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.inscriptions') ? 'text-white fw-bold' : '' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="user-plus"></i> Nouvelle Inscription
                    </a>
                    <a href="{{ route('admin.dossiers.tous') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.tous') ? 'text-white fw-bold' : '' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="files"></i> Tous les dossiers
                    </a>
                    <a href="{{ route('admin.dossiers.attente') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.attente') ? 'text-white fw-bold' : '' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="clock"></i> En attente
                    </a>
                    <a href="{{ route('admin.dossiers.acceptes') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.acceptes') ? 'text-white fw-bold' : '' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="check-circle"></i> Acceptés
                    </a>
                    <a href="{{ route('admin.dossiers.refuses') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.refuses') ? 'text-white fw-bold' : '' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="x-circle"></i> Refusés
                    </a>
                </div>
            </div>

            <a href="{{ route('admin.rapports') }}"
                class="nav-link {{ request()->routeIs('admin.rapports') ? 'active' : '' }}">
                <i data-lucide="file-check-2"></i> Rapports
            </a>
            <a href="{{ route('admin.presences') }}"
                class="nav-link {{ request()->routeIs('admin.presences') ? 'active' : '' }}">
                <i data-lucide="calendar-days"></i> Présences
            </a>
            <a href="{{ route('admin.scores') }}"
                class="nav-link {{ request()->routeIs('admin.scores') ? 'active' : '' }}">
                <i data-lucide="bar-chart-3"></i> QCM Scores
            </a>
            <a href="{{ route('admin.archive') }}"
                class="nav-link {{ request()->routeIs('admin.archive') ? 'active' : '' }}">
                <i data-lucide="archive"></i> Archive
            </a>
        </nav>

        <div style="position: absolute; bottom: 30px; width: calc(100% - 40px);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 rounded-4 py-2 fw-semibold"
                    style="font-size: 0.9rem;">
                    <i data-lucide="log-out" class="me-2"></i> Déconnexion
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="hamburger-custom d-lg-none" id="hambBtn">
                    <i data-lucide="menu"></i>
                </button>
                <h5 class="fw-bold mb-0 d-none d-md-block welcome-text">
                    <i class="bi bi-person-circle me-2 text-primary"></i>
                    Bienvenue, <span class="user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <span class="waving-hand">👋</span>
                </h5>
            </div>

            <div class="d-flex gap-4 align-items-center">
                <div class="dropdown" id="notificationDropdown">
                    <button class="btn position-relative p-2 rounded-circle bg-white border" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false" style="width: 42px; height: 42px;">
                        <i data-lucide="bell" class="text-secondary"></i>
                        <span id="nav-notif-badge"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ auth()->user()->unreadNotifications->count() == 0 ? 'd-none' : '' }}"
                            style="font-size: 0.7rem; padding: 0.35em 0.5em;">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0 mt-2"
                        style="width: 360px; max-height: 450px; overflow-y: auto; z-index: 1200;">
                        <div id="notif-header-box"
                            class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light rounded-top-4">
                            <h6 class="fw-bold mb-0 text-dark">Notifications</h6>
                            <button id="mark-all-read"
                                class="btn btn-link p-0 text-primary fw-semibold small text-decoration-none {{ auth()->user()->unreadNotifications->count() == 0 ? 'd-none' : '' }}"
                                style="font-size: 0.8rem;">
                                Tout marquer comme lu
                            </button>
                        </div>

                        <div id="notification-list" class="list-group list-group-flush">
                            @forelse(auth()->user()->unreadNotifications as $notification)
                                <div class="list-group-item list-group-item-action p-3 border-bottom notification-item position-relative"
                                    data-id="{{ $notification->id }}" style="cursor: pointer; transition: 0.2s;">
                                    <div class="d-flex gap-3 align-items-start style-wrapper"
                                        style="padding-right: 30px;">
                                        <div
                                            class="p-2 rounded-3 {{ ($notification->data['type'] ?? '') == 'rapport' ? 'bg-info-subtle text-info' : 'bg-primary-subtle text-primary' }}">
                                            <i
                                                data-lucide="{{ ($notification->data['type'] ?? '') == 'rapport' ? 'file-text' : 'user-plus' }}"></i>
                                        </div>
                                        <div class="w-100">
                                            <p class="mb-1 text-dark small fw-semibold">
                                                {{ $notification->data['message'] ?? '' }}
                                            </p>
                                            <span class="text-muted"
                                                style="font-size: 0.7rem;">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <button type="button"
                                        class="btn btn-link p-2 text-muted btn-delete-notif position-absolute top-50 end-0 translate-middle-y me-2"
                                        title="Supprimer">
                                        <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                                    </button>
                                </div>
                            @empty
                                <div class="p-4 text-center text-muted" id="no-notifications">
                                    <i data-lucide="bell-off" class="mb-2 text-opacity-50"></i>
                                    <p class="mb-0 small">Aucune nouvelle notification</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 align-items-center">
                    <div class="text-end d-none d-sm-block">
                        <div class="small fw-bold text-dark">Espace Administrateur</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Accès sécurisé</div>
                    </div>
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm"
                        style="width: 45px; height: 45px;">
                        A
                    </div>
                </div>
            </div>
        </div>

        <div class="content-body" style="animation: slideUp 0.5s ease;">
            @yield('content')
        </div>
    </div>

    <div class="overlay" id="overlay"></div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // 1. Configuration globale de jQuery pour AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // 2. Initialisation des icônes Lucide au chargement initial
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // 3. Menu Mobile Toggle
            const hambBtn = document.getElementById('hambBtn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            if (hambBtn) {
                hambBtn.onclick = () => {
                    sidebar.classList.add('show');
                    overlay.classList.add('show');
                }
            }
            if (overlay) {
                overlay.onclick = () => {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                }
            }

            // 4. Pagination AJAX
            $(document).on('click', '.ajax-pagination a', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                let target = $(this).closest('.ajax-section').find('.ajax-table');

                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(data) {
                        let newContent = $(data).find(target).html();
                        target.html(newContent);
                        if (typeof lucide !== 'undefined') {
                            lucide.createIcons();
                        }
                    }
                });
            });

            // 5. Modales SweetAlert2 pour Suppressions et Restaurations
            $(document).on('click', '.delete-btn, .btn-confirm-delete', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');
                let isStagiaire = $(this).hasClass('btn-confirm-delete') && $(this).text().includes(
                    'stagiaire');

                Swal.fire({
                    title: isStagiaire ? "Supprimer ce stagiaire ?" : "Supprimer cet élément ?",
                    text: isStagiaire ? "Cette action va archiver le stagiaire." :
                        "Cette action déplacera l'élément vers l'archive !",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc3545",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Oui, supprimer",
                    cancelButtonText: "Annuler",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $(document).on('click', '.btn-confirm-restore', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: "Restaurer cet élément ?",
                    text: "Il sera remis dans la liste active.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#198754",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Oui, restaurer",
                    cancelButtonText: "Annuler"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // 6. Gestion Asynchrone des Notifications Admin
            $(document).on('click', '.notification-item', function(e) {
                if ($(e.target).closest('.btn-delete-notif').length) {
                    return;
                }

                let item = $(this);
                let notifId = item.data('id');

                $.ajax({
                    url: `/admin/notifications/${notifId}/mark-as-read`,
                    type: 'POST',
                    success: function(response) {
                        item.fadeOut(300, function() {
                            item.remove();
                            updateBadgeCount();
                        });
                    }
                });
            });

            $(document).on('click', '.btn-delete-notif', function(e) {
                e.preventDefault();
                e.stopPropagation();

                let item = $(this).closest('.notification-item');
                let notifId = item.data('id');

                $.ajax({
                    url: `/admin/notifications/${notifId}/mark-as-read`,
                    type: 'POST',
                    success: function(response) {
                        item.fadeOut(300, function() {
                            item.remove();
                            updateBadgeCount();
                        });
                    },
                    error: function(xhr) {
                        console.error("Erreur lors de la suppression de la notification", xhr);
                    }
                });
            });

            $('#mark-all-read').on('click', function(e) {
                e.preventDefault();
                $.ajax({
                    url: '/admin/notifications/mark-all-read',
                    type: 'POST',
                    success: function(response) {
                        $('.notification-item').remove();
                        updateBadgeCount();
                    }
                });
            });

            function updateBadgeCount() {
                let count = $('.notification-item').length;
                let badge = $('#nav-notif-badge');

                if (count > 0) {
                    badge.text(count).removeClass('d-none');
                    $('#mark-all-read').removeClass('d-none');
                } else {
                    badge.addClass('d-none');
                    $('#mark-all-read').addClass('d-none');
                    $('#notification-list').html(`
                        <div class="p-4 text-center text-muted" id="no-notifications">
                            <i data-lucide="bell-off" class="mb-2"></i>
                            <p class="mb-0 small">Aucune nouvelle notification</p>
                        </div>
                    `);
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                }
            }

            // 7. Temps réel avec Laravel Echo
            if (typeof Echo !== 'undefined') {
                Echo.private('App.Models.User.' + '{{ auth()->id() }}')
                    .notification((notification) => {
                        $('#no-notifications').remove();

                        let icon = notification.type === 'rapport' ? 'file-text' : 'user-plus';
                        let iconClass = notification.type === 'rapport' ? 'bg-info-subtle text-info' :
                            'bg-primary-subtle text-primary';

                        let newNotifHtml = `
                            <div class="list-group-item list-group-item-action p-3 border-bottom notification-item position-relative" data-id="${notification.id}" style="display:none; cursor: pointer;">
                                <div class="d-flex gap-3 align-items-start style-wrapper" style="padding-right: 30px;">
                                    <div class="p-2 rounded-3 ${iconClass}">
                                        <i data-lucide="${icon}"></i>
                                    </div>
                                    <div class="w-100">
                                        <p class="mb-1 text-dark small fw-semibold">${notification.message}</p>
                                        <span class="text-muted" style="font-size: 0.7rem;">À l'instant</span>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-link p-2 text-muted btn-delete-notif position-absolute top-50 end-0 translate-middle-y me-2" title="Supprimer">
                                    <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                                </button>
                            </div>
                        `;

                        $('#notification-list').prepend(newNotifHtml);
                        $('.notification-item').first().fadeIn(300);

                        if (typeof lucide !== 'undefined') {
                            lucide.createIcons();
                        }
                        updateBadgeCount();
                    });
            }
        });
    </script>

    <script>
        window.addEventListener("load", function() {
            const loader = document.getElementById("loader");
            if (loader) {
                loader.style.opacity = "0";
                setTimeout(() => loader.style.display = "none", 300);
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
