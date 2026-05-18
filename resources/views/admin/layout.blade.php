<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion stagiare | Admin espace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

        .logo-icon {
            background: linear-gradient(135deg, var(--primary), #a855f7);
            padding: 10px;
            border-radius: 12px;
            display: flex;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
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

        .hamburger {
            display: none;
            background: white;
            border: 1px solid #e2e8f0;
            padding: 10px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .hamburger:hover {
            background: #f1f5f9;
        }

        /* RESPONSIVE */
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

            .hamburger {
                display: block;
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

        /* Conteneur de la pagination */
        .modern-pagination-wrapper .pagination {
            gap: 8px;
            border: none;
        }

        /* Style de base des items */
        .modern-pagination-wrapper .page-item .page-link {
            border: none;
            border-radius: 12px !important;
            /* Coins arrondis modernes */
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

        /* Effet au survol */
        .modern-pagination-wrapper .page-item:not(.active):not(.disabled) .page-link:hover {
            background-color: #f1f5f9;
            color: #6366f1;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
        }

        /* Page Active : Effet de brillance */
        .modern-pagination-wrapper .page-item.active .page-link {
            background: linear-gradient(135deg, #6366f1, #a855f7);
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.35);
            transform: scale(1.05);
            z-index: 3;
        }

        /* Boutons Précédent / Suivant */
        .modern-pagination-wrapper .page-item:first-child .page-link,
        .modern-pagination-wrapper .page-item:last-child .page-link {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
        }

        /* État désactivé */
        .modern-pagination-wrapper .page-item.disabled .page-link {
            background: transparent;
            border: none;
            color: #cbd5e1;
            opacity: 0.6;
        }

        /* Animation d'entrée pour les chiffres */
        .modern-pagination-wrapper .page-item {
            animation: fadeInPagination 0.4s ease forwards;
        }

        @keyframes fadeInPagination {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Conteneur de l'icône avec un effet de brillance */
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

        /* Animation de la main qui fait coucou */
        .waving-hand {
            display: inline-block;
            animation: wave 2.5s infinite;
            transform-origin: 70% 70%;
            /* Point de pivot pour un mouvement naturel */
        }

        @keyframes wave {
            0% {
                transform: rotate(0.0deg)
            }

            10% {
                transform: rotate(14.0deg)
            }

            /* Mouvement rapide au début */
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

            60% {
                transform: rotate(0.0deg)
            }

            /* Pause à la fin */
            100% {
                transform: rotate(0.0deg)
            }
        }

        /* Style du bouton Hamburger */
        .hamburger-custom {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 10px;
            border-radius: 12px;
            color: #64748b;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .hamburger-custom:hover {
            background: #6366f1;
            /* Couleur primaire au survol */
            color: white;
            transform: rotate(90deg);
            /* Rotation fluide de l'icône menu */
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        /* Style du texte de bienvenue */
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

        /* Visible par défaut sur mobile */
        .hamburger {
            display: flex;
        }

        /* Caché dès qu'on dépasse 992px (Desktop) */
        @media (min-width: 992px) {
            .hamburger {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar" id="sidebar">
        <div class="logo-box d-flex align-items-center gap-2">
            <div class="logo-icon-admin">
                <i data-lucide="shield-check" class="text-white" size="22"></i>
            </div>
            <span class="fw-800 h5 mb-0 text-white letter-spacing-tight">ESPACE-ADMINISTRATEUR</span>
        </div>

        <nav>
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-grid" size="20"></i> Dashboard
            </a>
            <div class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dossiers.*') ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#menuDossiers" role="button"
                    aria-expanded="{{ request()->routeIs('admin.dossiers.*') ? 'true' : 'false' }}">
                    <i data-lucide="user-plus" size="20"></i>
                    <span>Inscriptions</span>
                    <i data-lucide="chevron-down" size="14" class="ms-auto"></i>
                </a>

                <div class="collapse {{ request()->routeIs('admin.dossiers.*') ? 'show' : '' }} ps-3" id="menuDossiers">
                    <a href="{{ route('admin.inscriptions') }}"
                        class="nav-link {{ request()->routeIs('admin.inscriptions') ? 'active' : '' }}">
                        <i data-lucide="user-plus" size="20"></i> Inscriptions
                    </a>
                    <a href="{{ route('admin.dossiers.tous') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.tous') ? 'text-white fw-bold' : 'small' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="files" size="16"></i> Tous les dossiers
                    </a>
                    <a href="{{ route('admin.dossiers.attente') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.attente') ? 'text-white fw-bold' : 'small' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="clock" size="16"></i> En attente
                    </a>
                    <a href="{{ route('admin.dossiers.acceptes') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.acceptes') ? 'text-white fw-bold' : 'small' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="check-circle" size="16"></i> Acceptés
                    </a>
                    <a href="{{ route('admin.dossiers.refuses') }}"
                        class="nav-link py-2 {{ request()->routeIs('admin.dossiers.refuses') ? 'text-white fw-bold' : 'small' }}"
                        style="font-size: 0.85rem;">
                        <i data-lucide="x-circle" size="16"></i> Refusés
                    </a>
                </div>
            </div>
            <a href="{{ route('admin.rapports') }}"
                class="nav-link {{ request()->routeIs('admin.rapports') ? 'active' : '' }}">
                <i data-lucide="file-check-2" size="20"></i> Rapports
            </a>
            <a href="{{ route('admin.presences') }}"
                class="nav-link {{ request()->routeIs('admin.presences') ? 'active' : '' }}">
                <i data-lucide="calendar-days" size="20"></i> Présences
            </a>
            <a href="{{ route('admin.scores') }}"
                class="nav-link {{ request()->routeIs('admin.scores') ? 'active' : '' }}">
                <i data-lucide="bar-chart-3" size="20"></i> QCM Scores
            </a>
            <a class="nav-link {{ request()->routeIs('admin.archive') ? 'active' : '' }}"
                href="{{ route('admin.archive') }}">
                <i data-lucide="archive"></i> Archive
            </a>
        </nav>

        <div style="position: absolute; bottom: 30px; width: calc(100% - 40px);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100 rounded-4 border-secondary text-muted py-2 border-opacity-25"
                    style="font-size: 0.9rem;">
                    <i data-lucide="log-out" size="18" class="me-2"></i> Déconnexion
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="hamburger-custom d-lg-none" id="hambBtn">
                    <i data-lucide="menu" size="20"></i>
                </button>
                <h5 class="fw-bold mb-0 d-none d-md-block welcome-text">
                    <i class="bi bi-person-circle me-2 text-primary"></i>
                    Bienvenue, <span class="user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <span class="waving-hand" style="display: inline-block;">👋</span>
                </h5>
            </div>
            <div class="d-flex gap-3 align-items-center">
                <div class="text-end d-none d-sm-block">
                    <div class="small fw-bold text-dark">Espace Admini</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Accès sécurisé</div>
                </div>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm"
                    style="width: 45px; height: 45px;">
                    A
                </div>
            </div>
        </div>

        <div class="content-body" style="animation: slideUp 0.5s ease;">
            @yield('content')
        </div>
    </div>

    <div class="overlay" id="overlay"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:1050;">
    </div>

    <script>
        lucide.createIcons();
        const hambBtn = document.getElementById('hambBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        hambBtn.onclick = () => {
            sidebar.classList.add('show');
            overlay.style.display = 'block';
        }
        overlay.onclick = () => {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        }
    </script>

    <script>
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

                    // recharge les icônes si besoin
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll('.delete-btn').forEach(button => {

                button.addEventListener('click', function() {

                    let form = this.closest('form');

                    Swal.fire({
                        title: "Supprimer ce rapport ?",
                        text: "Déplacer dans archive!",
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

            });

        });

        document.addEventListener("DOMContentLoaded", function() {

            // 🔥 DELETE + ACTION DANGEREUSE
            document.querySelectorAll('.btn-confirm-delete').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();

                    let form = this.closest("form");

                    Swal.fire({
                        title: "Confirmer la suppression ?",
                        text: "Cette action est irréversible !",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#dc3545",
                        cancelButtonColor: "#6c757d",
                        confirmButtonText: "Oui, supprimer",
                        cancelButtonText: "Annuler"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // 🔄 RESTORE
            document.querySelectorAll('.btn-confirm-restore').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();

                    let form = this.closest("form");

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
            });

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll('.btn-confirm-delete').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    let form = this.closest("form");

                    Swal.fire({
                        title: "Supprimer ce stagiaire ?",
                        text: "Archiver le stagiaire !",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#dc3545",
                        cancelButtonColor: "#6c757d",
                        confirmButtonText: "Oui, supprimer",
                        cancelButtonText: "Annuler"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });

                });
            });

        });
    </script>



    @stack('scripts')
</body>

</html>
