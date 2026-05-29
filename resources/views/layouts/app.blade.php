<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyIntern</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    {{-- Scripts essentiels chargés au début --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --sidebar-width: 280px;
            --bg-main: #f8fafc;
            --primary: #6366f1;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            margin: 0;
            overflow-x: hidden;
        }

        /* Conteneur principal */
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Zone de contenu */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: all 0.3s ease;
            min-width: 0;
        }

        /* Header interne (Top Bar) */
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        /* Styles des alertes */
        .alert-custom {
            border: none;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        /* Overlay pour mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(4px);
            z-index: 1040;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="wrapper">
        @include('layouts.navigation')

        <main class="main-content">

            <header class="top-header">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-white d-lg-none shadow-sm border" id="menuToggle">
                        <i data-lucide="menu" class="text-primary"></i>
                    </button>
                    <h4 class="fw-bold mb-0 text-dark">Tableau de bord</h4>
                </div>

                <div class="dropdown">
                    <button
                        class="btn btn-white shadow-sm border-0 px-3 py-2 rounded-pill d-flex align-items-center gap-2"
                        type="button" data-bs-toggle="dropdown">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 32px; height: 32px; font-size: 0.8rem; font-weight: 800;">
                            {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 1)) : '?' }}
                        </div>
                        <span
                            class="fw-bold d-none d-sm-inline">{{ auth()->check() ? auth()->user()->name : 'Invité' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2 rounded-4">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-3">
                                    <i data-lucide="log-out" size="18"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            @if (session('success'))
                <div class="alert alert-success alert-custom mb-4 shadow-sm">
                    <i data-lucide="check-circle" size="20"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-custom mb-4 shadow-sm">
                    <i data-lucide="alert-circle" size="20"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <div class="content-body">
                @yield('content')
            </div>

        </main>
    </div>

    {{-- Bootstrap unique, chargé une seule fois proprement en bas du document --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialisation globale des icônes Lucide
        lucide.createIcons();

        // Gestion du menu mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                if (sidebar) sidebar.classList.toggle('show');
                if (overlay) overlay.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                if (sidebar) sidebar.classList.remove('show');
                if (overlay) overlay.classList.remove('show');
            });
        }
    </script>

    {{-- CETTE LIGNE MANQUAIT : Elle permet d'injecter les scripts spécifiques de tes pages filles (comme l'aperçu PDF) --}}
    @stack('scripts')
</body>

</html>
