<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyIntern | Mon Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ time() }}">
    <style>
        :root {
            --primary: #6366f1;
            --accent: #a855f7;
            --bg: #f8fafc;
        }

        body {
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding-bottom: 50px;
        }

        /* Header de profil avec dégradé */
        .profile-header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            height: 160px;
            border-radius: 0 0 40px 40px;
            position: relative;
            margin-bottom: 80px;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
        }

        .profile-card {
            max-width: 700px;
            margin: auto;
            background: white;
            border-radius: 30px;
            border: none;
            position: relative;
            z-index: 2;
        }

        /* Avatar flottant */
        .avatar-container {
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
        }

        .avatar-circle {
            width: 120px;
            height: 120px;
            background: white;
            padding: 5px;
            border-radius: 35px;
            /* Look moderne légèrement carré-arrondi */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .avatar-inner {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #e0e7ff, #f3e8ff);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: 800;
            color: var(--primary);
        }

        /* Badges de statut */
        .status-badge {
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .bg-active {
            background: #dcfce7;
            color: #15803d;
        }

        .bg-pending {
            background: #fef9c3;
            color: #854d0e;
        }

        /* Grille d'infos */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding: 20px;
        }

        .info-item {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 20px;
            border: 1px solid transparent;
            transition: 0.3s;
        }

        .info-item:hover {
            background: white;
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .info-label {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 0.95rem;
            color: #1e293b;
            font-weight: 700;
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 15px;
            padding: 12px 25px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        @media (max-width: 576px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- Header coloré -->
    <div class="profile-header"></div>

    <div class="container">
        <div class="card profile-card shadow-sm p-4">

            <!-- Avatar -->
            <div class="avatar-container">
                <div class="avatar-circle">
                    <div class="avatar-inner">
                        {{ strtoupper(substr(Auth::user()->stagiaire->prenom, 0, 1)) }}
                    </div>
                </div>
            </div>

            <div class="text-center mt-5 pt-3">
                <h3 class="fw-800 mb-1">{{ Auth::user()->stagiaire->prenom }} {{ Auth::user()->stagiaire->nom }}</h3>
                <p class="text-muted small mb-3">
                    <i data-lucide="mail" size="14" class="me-1"></i> {{ Auth::user()->email }}
                </p>

                <!-- Statut Dynamique -->
                <span
                    class="status-badge {{ Auth::user()->stagiaire->statut == 'actif' ? 'bg-active' : 'bg-pending' }}">
                    ● {{ Auth::user()->stagiaire->statut }}
                </span>
            </div>

            <hr class="my-4 opacity-50">

            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">NOM COMPLET</span>
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="user" size="18" class="text-primary"></i>
                        <span class="info-value">{{ Auth::user()->stagiaire->nom }}
                            {{ Auth::user()->stagiaire->prenom }}</span>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">NIVEAU D'ÉTUDES</span>
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="graduation-cap" size="18" class="text-primary"></i>
                        <span class="info-value">{{ Auth::user()->stagiaire->niveau }}</span>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">CONTACT TÉLÉPHONIQUE</span>
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="phone" size="18" class="text-primary"></i>
                        <span class="info-value">{{ Auth::user()->stagiaire->number_phone ?? 'Non renseigné' }}</span>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">DATE D'INSCRIPTION</span>
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="calendar" size="18" class="text-primary"></i>
                        <span class="info-value">{{ Auth::user()->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="/dashboard" class="btn btn-back d-inline-flex align-items-center gap-2">
                    <i data-lucide="arrow-left" size="18"></i>
                    Retour au Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        // Initialisation des icônes Lucide
        lucide.createIcons();
    </script>
</body>

</html>
