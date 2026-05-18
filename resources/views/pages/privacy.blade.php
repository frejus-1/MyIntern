<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>MyIntern | Confidentialité</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent-color: #a855f7;
            --primary-color: #6366f1;
            --slate-600: #475569;
            --slate-900: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: var(--slate-900);
            scroll-behavior: smooth;
        }

        .hero {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.03);
            margin-top: -60px;
        }

        .data-item {
            background: #f1f5f9;
            border-radius: 12px;
            padding: 15px;
            height: 100%;
            transition: 0.3s;
        }

        .data-item:hover {
            background: #e2e8f0;
            transform: translateY(-5px);
        }

        .icon-circle {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin-bottom: 15px;
        }

        h2 {
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--slate-900);
        }

        .section-title {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            display: block;
        }

        p, li {
            line-height: 1.8;
            color: var(--slate-600);
        }

        .contact-panel {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <div class="hero">
        <div class="container">
            <h1 class="fw-bold display-5">Politique de Confidentialité</h1>
            <p class="lead opacity-75">Votre vie privée est notre priorité absolue.</p>
        </div>
    </div>

    <!-- CONTENU -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-card p-4 p-md-5">

                    <!-- 1. Introduction -->
                    <div class="mb-5">
                        <span class="section-title">01. Introduction</span>
                        <h2>Pourquoi cette politique ?</h2>
                        <p>
                            Chez <strong>MyIntern</strong>, nous traitons vos informations avec le plus grand respect. Cette politique décrit en toute transparence comment nous gérons vos données personnelles lors de votre navigation et de l'utilisation de nos outils de gestion.
                        </p>
                    </div>

                    <hr class="my-5 opacity-25">

                    <!-- 2. Données collectées -->
                    <div class="mb-5">
                        <span class="section-title">02. Collecte</span>
                        <h2>Quelles données collectons-nous ?</h2>
                        <div class="row g-4 mt-2">
                            <div class="col-md-4">
                                <div class="data-item">
                                    <div class="icon-circle"><i class="bi bi-person-circle fs-4"></i></div>
                                    <h6 class="fw-bold text-dark">Identité</h6>
                                    <p class="small mb-0">Nom, prénom et informations de profil nécessaires à votre compte.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="data-item">
                                    <div class="icon-circle"><i class="bi bi-envelope-at fs-4"></i></div>
                                    <h6 class="fw-bold text-dark">Contact</h6>
                                    <p class="small mb-0">Adresse email professionnelle et numéro de téléphone.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="data-item">
                                    <div class="icon-circle"><i class="bi bi-calendar-check fs-4"></i></div>
                                    <h6 class="fw-bold text-dark">Activité</h6>
                                    <p class="small mb-0">Données de présence, pointages et évaluations de stage.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Utilisation -->
                    <div class="mb-5">
                        <span class="section-title">03. Utilisation</span>
                        <h2>Usage des données</h2>
                        <p>Vos informations sont strictement limitées aux finalités suivantes :</p>
                        <ul class="list-group list-group-flush border-0">
                            <li class="list-group-item border-0 px-0 d-flex align-items-start">
                                <i class="bi bi-check2-circle text-success me-3 mt-1 fs-5"></i>
                                Gestion administrative des stagiaires et encadrants.
                            </li>
                            <li class="list-group-item border-0 px-0 d-flex align-items-start">
                                <i class="bi bi-check2-circle text-success me-3 mt-1 fs-5"></i>
                                Suivi précis des présences et des horaires.
                            </li>
                            <li class="list-group-item border-0 px-0 d-flex align-items-start">
                                <i class="bi bi-check2-circle text-success me-3 mt-1 fs-5"></i>
                                Sécurisation des accès à la plateforme.
                            </li>
                        </ul>
                    </div>

                    <hr class="my-5 opacity-25">

                    <!-- 4. Sécurité -->
                    <div class="mb-5">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <span class="section-title">04. Sécurité</span>
                                <h2>Comment nous protégeons-nous ?</h2>
                                <p>
                                    Nous utilisons des technologies de pointe, notamment le <strong>chiffrement SSL/TLS</strong> et le hashage de mots de passe via <strong>Bcrypt</strong> pour garantir que vos données restent inaccessibles aux tiers non autorisés.
                                </p>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="bi bi-shield-lock text-primary display-1 opacity-25"></i>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Vos Droits -->
                    <div class="mb-5">
                        <span class="section-title">05. Vos Droits</span>
                        <h2>Vous gardez le contrôle</h2>
                        <p>
                            Conformément aux lois sur la protection des données, vous disposez des droits suivants :
                        </p>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="badge bg-light text-dark border px-3 py-2">Droit d'accès</span>
                            <span class="badge bg-light text-dark border px-3 py-2">Droit de rectification</span>
                            <span class="badge bg-light text-dark border px-3 py-2">Droit à l'oubli</span>
                            <span class="badge bg-light text-dark border px-3 py-2">Droit à la portabilité</span>
                        </div>
                    </div>

                    <!-- 6. Contact -->
                    <div class="contact-panel mt-5">
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <h4 class="fw-bold mb-3">Une question ?</h4>
                                <p class="small mb-0">Notre équipe est là pour vous répondre sur toute question concernant la gestion de vos données personnelles.</p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <a href="mailto:support@gestion.com" class="btn btn-primary rounded-pill px-4 me-2">
                                    <i class="bi bi-envelope me-2"></i>Email Support
                                </a>
                                <a href="/" class="btn btn-outline-secondary rounded-pill px-4">Accueil</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Footer Simple -->
    <footer class="py-4 text-center">
        <p class="small text-muted">&copy; 2026 MyIntern • Politique de Confidentialité • </p>
    </footer>

</body>
</html>