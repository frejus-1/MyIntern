<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>MyIntern | Conditions d'utilisation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --indigo-600: #4f46e5;
            --purple-600: #a855f7;
            --slate-50: #f8fafc;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
            --slate-900: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--slate-50);
            color: var(--slate-900);
            line-height: 1.7;
        }

        .hero {
            background: linear-gradient(135deg, var(--indigo-600), var(--purple-600));
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .badge-update {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            color: white;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: inline-block;
        }

        .main-card {
            background: white;
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.05);
            margin-top: -60px;
            overflow: hidden;
        }

        .cgu-section {
            padding: 40px 0;
            border-bottom: 1px solid var(--slate-200);
        }

        .cgu-section:last-child {
            border-bottom: none;
        }

        h2 {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--slate-900);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.25rem;
        }

        .rule-card {
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            padding: 20px;
            height: 100%;
            transition: all 0.3s ease;
        }

        .rule-card:hover {
            border-color: var(--indigo-600);
            background: var(--slate-50);
        }

        .icon-box {
            width: 40px;
            height: 40px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--indigo-600);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .btn-home {
            background: var(--slate-900);
            color: white;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-home:hover {
            background: #1e293b;
            color: white;
            transform: translateY(-2px);
        }

        .text-accent {
            color: var(--indigo-600);
            font-weight: 700;
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <header class="hero">
        <div class="container">
            <h1 class="fw-800 display-5 mt-3">Conditions d'utilisation</h1>
            <p class="lead opacity-75">Le cadre légal pour une collaboration sereine sur notre plateforme</p>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="main-card p-4 p-md-5">

                    <!-- Section 1 -->
                    <section class="cgu-section pt-0">
                        <h2><i class="bi bi-file-earmark-check text-accent"></i> 1. Acceptation</h2>
                        <p>
                            L'utilisation du service <strong>MyIntern</strong> implique l'acceptation pleine
                            et entière des conditions générales d'utilisation décrites ci-après. Ces conditions sont
                            susceptibles d'être modifiées ou complétées à tout moment, les utilisateurs sont donc
                            invités à les consulter de manière régulière.
                        </p>
                    </section>

                    <!-- Section 2 -->
                    <section class="cgu-section">
                        <h2><i class="bi bi-shield-shaded text-accent"></i> 2. Règles de conduite</h2>
                        <p class="mb-4">En tant qu'utilisateur (Stagiaire ou Administrateur), vous vous engagez à
                            respecter les règles suivantes :</p>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="rule-card">
                                    <div class="icon-box"><i class="bi bi-person-lock"></i></div>
                                    <h6 class="fw-bold">Confidentialité</h6>
                                    <p class="small text-muted mb-0">Ne partagez jamais vos accès personnels. Vous êtes
                                        responsable de toute action effectuée avec votre compte.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="rule-card">
                                    <div class="icon-box"><i class="bi bi-slash-circle"></i></div>
                                    <h6 class="fw-bold">Usage Loyal</h6>
                                    <p class="small text-muted mb-0">Interdiction d'extraire des données massivement ou
                                        de tester la vulnérabilité du système sans autorisation.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="rule-card">
                                    <div class="icon-box"><i class="bi bi-database-check"></i></div>
                                    <h6 class="fw-bold">Exactitude</h6>
                                    <p class="small text-muted mb-0">Vous vous engagez à fournir des informations de
                                        pointage et de rapport sincères et véritables.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="rule-card">
                                    <div class="icon-box"><i class="bi bi-hand-thumbs-up"></i></div>
                                    <h6 class="fw-bold">Respect</h6>
                                    <p class="small text-muted mb-0">Aucun contenu abusif, diffamatoire ou illégal ne
                                        doit être saisi dans les espaces de commentaires.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section 3 -->
                    <section class="cgu-section">
                        <h2><i class="bi bi-cpu text-accent"></i> 3. Disponibilité du service</h2>
                        <p>
                            Nous nous efforçons de fournir un accès <span class="text-accent">24h/24 et 7j/7</span>.
                            Toutefois, nous nous réservons le droit d'interrompre l'accès pour :
                        </p>
                        <ul class="text-muted mt-3">
                            <li>Des opérations de maintenance technique planifiées.</li>
                            <li>Des mises à jour de sécurité critiques.</li>
                            <li>Des cas de force majeure indépendants de notre volonté.</li>
                        </ul>
                    </section>

                    <!-- Section 4 -->
                    <section class="cgu-section">
                        <h2><i class="bi bi-exclamation-triangle text-accent"></i> 4. Limitation de responsabilité</h2>
                        <p>
                            <strong>MyIntern</strong> est une solution de gestion. Bien que nous fassions de
                            notre mieux pour assurer l'intégrité des données, nous ne pourrons être tenus responsables :
                        </p>
                        <p class="small bg-light p-3 border-start border-4 border-warning rounded">
                            Des dommages directs ou indirects causés au matériel de l'utilisateur lors de l'accès au
                            site, ou de l'apparition d'un bug ou d'une incompatibilité.
                        </p>
                    </section>

                    <!-- Section 5 -->
                    <section class="cgu-section pb-0">
                        <h2><i class="bi bi-envelope-paper text-accent"></i> 5. Assistance et Contact</h2>
                        <p>
                            Pour toute question relative à ces conditions ou pour signaler un abus sur la plateforme :
                        </p>
                        <div
                            class="p-4 bg-light rounded-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div>
                                <span class="d-block fw-bold">Support Technique</span>
                                <span class="text-muted">Cotonou, Bénin</span>
                            </div>
                            <a href="mailto:support@gestion.com" class="btn btn-outline-primary rounded-pill">
                                Nous contacter
                            </a>
                        </div>
                    </section>

                    <div class="text-center mt-5">
                        <a href="/" class="btn-home shadow-sm">
                            <i class="bi bi-arrow-left me-2"></i> Accueil
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <footer class="py-4 text-center">
        <p class="small text-muted">&copy; 2026 MyIntern • Tous droits réservés.</p>
    </footer>

</body>

</html>
