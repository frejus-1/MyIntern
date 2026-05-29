<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>MyIntern | Mentions Légales</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-color: #6366f1;
            --dark-blue: #0f172a;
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
            background: linear-gradient(135deg, var(--dark-blue), var(--primary-color));
            color: white;
            padding: 100px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .badge-soft {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(4px);
            color: #fff;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.03);
            margin-top: -60px;
        }

        .sticky-nav {
            position: sticky;
            top: 40px;
        }

        .nav-link-legal {
            color: var(--slate-600);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px 15px;
            border-radius: 12px;
            transition: 0.3s;
            font-weight: 500;
        }

        .nav-link-legal:hover,
        .nav-link-legal.active {
            background: rgba(99, 102, 241, 0.08);
            color: var(--primary-color);
        }

        h2 {
            font-weight: 800;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
            color: var(--dark-blue);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        h5 {
            font-weight: 700;
            color: var(--dark-blue);
            margin-top: 2rem;
        }

        p,
        li {
            line-height: 1.8;
            color: var(--slate-600);
            font-size: 1.05rem;
        }

        .section-separator {
            height: 1px;
            background: linear-gradient(to right, #e2e8f0, transparent);
            margin: 40px 0;
        }

        .contact-box {
            background: #f1f5f9;
            border-radius: 16px;
            padding: 25px;
            border-left: 4px solid var(--primary-color);
        }
    </style>
</head>

<body>

    <!-- HERO SECTION -->
    <header class="hero">
        <div class="container">
            <span class="badge-soft text-uppercase tracking-wider">Transparence</span>
            <h1 class="display-4 fw-800 mt-3">Mentions Légales</h1>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row g-5">

            <!-- SIDE NAVIGATION (Sommaire) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="sticky-nav">
                    <h6 class="text-uppercase fw-bold small text-muted mb-3">Sommaire</h6>
                    <nav class="d-flex flex-column gap-1">
                        <a href="#editeur" class="nav-link-legal"><i class="bi bi-person me-2"></i> Éditeur</a>
                        <a href="#hebergement" class="nav-link-legal"><i class="bi bi-hdd-network me-2"></i>
                            Hébergement</a>
                        <a href="#propriete" class="nav-link-legal"><i class="bi bi-shield-check me-2"></i>
                            Propriété</a>
                        <a href="#donnees" class="nav-link-legal"><i class="bi bi-database me-2"></i> Données</a>
                        <a href="#contact" class="nav-link-legal"><i class="bi bi-envelope me-2"></i> Contact</a>
                    </nav>
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <div class="col-lg-9">
                <div class="content-card p-4 p-md-5">

                    <!-- Section 1 -->
                    <section id="editeur">
                        <h2><i class="bi bi-info-circle text-primary"></i> 1. Édition du site</h2>
                        <p>
                            Le site <strong>MyIntern</strong> est une application de gestion administrative.
                            En vertu de l'article 6 de la loi n° 2004-575 du 21 juin 2004 pour la confiance dans
                            l'économie numérique, il est précisé aux utilisateurs l'identité des intervenants :
                        </p>
                        <div class="mt-4">
                            <h5>Responsable de publication</h5>
                            <p><strong>Équipe de Développement MyIntern</strong><br>
                                Cotonou, Bénin<br>
                                Email : <a href="mailto:support@gestion.com"
                                    class="text-primary text-decoration-none">support@gestion.com</a></p>
                        </div>
                    </section>

                    <div class="section-separator"></div>

                    <!-- Section 2 -->
                    <section id="hebergement">
                        <h2><i class="bi bi-server text-primary"></i> 2. Hébergement</h2>
                        <p>
                            L'application est hébergée sur les serveurs de la société :<br>
                            <strong>Hébergeur Cloud Sécurisé</strong><br>
                            Adresse de l'hébergeur<br>
                            Site web : <a href="#" class="text-primary text-decoration-none">www.hebergeur.com</a>
                        </p>
                    </section>

                    <div class="section-separator"></div>

                    <!-- Section 3 -->
                    <section id="propriete">
                        <h2><i class="bi bi-vector-pen text-primary"></i> 3. Propriété intellectuelle</h2>
                        <p>
                            L’Éditeur est propriétaire exclusif de tous les droits de propriété intellectuelle ou
                            détient les droits d’usage sur tous les éléments accessibles sur le site, tant sur la
                            structure que sur les textes, images, graphismes, logo, icônes, sons, logiciels.
                        </p>
                        <p class="mb-0">
                            Toute reproduction, représentation, modification, publication, adaptation de tout ou partie
                            des éléments du site est interdite, sauf autorisation écrite préalable.
                        </p>
                    </section>

                    <div class="section-separator"></div>

                    <!-- Section 4 -->
                    <section id="donnees">
                        <h2><i class="bi bi-lock text-primary"></i> 4. Protection des données (RGPD)</h2>
                        <p>
                            Conformément aux réglementations en vigueur, l'utilisateur dispose d'un droit d'accès, de
                            rectification et d'opposition aux données personnelles le concernant.
                        </p>
                        <ul class="mt-3">
                            <li><strong>Finalité :</strong> Gestion des présences et évaluations.</li>
                            <li><strong>Conservation :</strong> Les données sont conservées pour la durée du stage.</li>
                            <li><strong>Sécurité :</strong> Accès restreint par authentification sécurisée (Hashage des
                                mots de passe).</li>
                        </ul>
                    </section>

                    <div class="section-separator"></div>

                    <!-- Section 5 -->
                    <section id="contact" class="mb-4">
                        <h2><i class="bi bi-chat-dots text-primary"></i> 5. Contact</h2>
                        <p>Pour tout signalement de contenu illicite ou question relative à l'utilisation du site :</p>
                        <div class="contact-box">
                            <p class="mb-1"><strong>Support Technique :</strong></p>
                            <span class="d-block mb-2 text-dark fw-bold">support@gestion.com</span>
                            <p class="small text-muted mb-0">Réponse sous 48h ouvrées.</p>
                        </div>
                    </section>

                    <div class="text-center mt-5 pt-4">
                        <a href="/" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-house-door me-2"></i> Retour à l'accueil
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Footer Simple -->
    <footer class="py-4 text-center">
        <p class="small text-muted">&copy; 2026 MyIntern • Tous droits réservés.</p>
    </footer>

</body>

</html>
