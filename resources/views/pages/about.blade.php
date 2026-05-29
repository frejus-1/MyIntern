<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyIntern | À propos</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #6366f1;
            --accent: #a855f7;
            --bg: #f8fafc;
        }

        body {
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            overflow-x: hidden;
        }

        /* Hero Animation */
        .hero-section {
            padding: 120px 0 80px;
            background: radial-gradient(circle at top right, rgba(168, 85, 247, 0.1), transparent),
                radial-gradient(circle at bottom left, rgba(99, 102, 241, 0.1), transparent);
        }

        /* Glassmorphism Cards */
        .card-custom {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 24px;
            padding: 30px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card-custom:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            background: #fff;
        }

        /* Team Image Effects */
        .team-wrapper {
            position: relative;
            display: inline-block;
        }

        .team-img {
            width: 100px;
            height: 100px;
            border-radius: 30px;
            object-fit: cover;
            transform: rotate(-5deg);
            transition: 0.3s;
            border: 4px solid white;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card-custom:hover .team-img {
            transform: rotate(0deg) scale(1.1);
            border-color: var(--primary);
        }

        /* Stats Counter Animation */
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(to right, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0;
        }

        /* Scroll Reveal Utility */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-1 {
            transition-delay: 0.2s;
        }

        .delay-2 {
            transition-delay: 0.4s;
        }

        .delay-3 {
            transition-delay: 0.6s;
        }

        /* Floating Icon Animation */
        .float-icon {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .btn-grad {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 15px 35px;
            border-radius: 15px;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .btn-grad:hover {
            color: white;
            transform: scale(1.05);
            box-shadow: 0 15px 25px rgba(99, 102, 241, 0.4);
        }

        /* Bouton Retour Accueil */
        .btn-back {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            border-radius: 12px;
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(99, 102, 241, 0.1);
        }

        .btn-back:hover {
            transform: translateX(-5px);
            background: var(--primary);
            color: white;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
        }
    </style>
</head>

<body>

    <a href="/" class="btn-back">
        <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
        Retour à l'accueil
    </a>

    <section class="hero-section">
        <div class="container">
            <div class="text-center reveal">
                <span class="badge bg-soft-primary text-primary mb-3 px-3 py-2 rounded-pill"
                    style="background: rgba(99,102,241,0.1)">L'innovation au service du RH</span>
                <h1 class="fw-800 display-4 mb-3">Propulser la gestion des talents</h1>
                <p class="lead text-muted mx-auto" style="max-width: 600px;">
                    MyIntern réinvente le suivi administratif pour permettre aux entreprises de se concentrer
                    sur l'essentiel : l'humain.
                </p>
            </div>
        </div>
    </section>

    <div class="container pb-5">

        <!-- MISSION -->
        <div class="row align-items-center mb-5 pb-5">
            <div class="col-lg-6 reveal">
                <div class="p-2 text-primary mb-3"><i data-lucide="zap" class="float-icon"></i></div>
                <h2 class="fw-bold mb-4">Une mission, <span class="text-primary">trois piliers</span>.</h2>
                <div class="d-flex mb-4">
                    <div class="me-3"><i class="bi bi-check-circle-fill text-success fs-4"></i></div>
                    <div>
                        <h5 class="fw-bold">Automatisation</h5>
                        <p class="text-muted">Fini les registres papier. Tout est numérique, sécurisé et instantané.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="me-3"><i class="bi bi-check-circle-fill text-success fs-4"></i></div>
                    <div>
                        <h5 class="fw-bold">Transparence</h5>
                        <p class="text-muted">Un accès clair pour les stagiaires et les encadrants en temps réel.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center reveal delay-1">
                <div class="card-custom">
                    <i data-lucide="rocket" style="width:120px;height:120px;color:var(--primary);"
                        class="float-icon"></i>
                </div>
            </div>
        </div>

        <!-- STATS -->
        <div class="row g-4 mb-5 pb-5 text-center">
            <div class="col-md-4 reveal">
                <div class="card-custom">
                    <p class="stat-number">500+</p>
                    <p class="text-uppercase fw-bold small text-muted letter-spacing-1">Utilisateurs actifs</p>
                </div>
            </div>
            <div class="col-md-4 reveal delay-1">
                <div class="card-custom">
                    <p class="stat-number">15k</p>
                    <p class="text-uppercase fw-bold small text-muted letter-spacing-1">Pointages validés</p>
                </div>
            </div>
            <div class="col-md-4 reveal delay-2">
                <div class="card-custom">
                    <p class="stat-number">99%</p>
                    <p class="text-uppercase fw-bold small text-muted letter-spacing-1">Uptime Serveur</p>
                </div>
            </div>
        </div>

        <!-- TEAM -->
        <div class="mb-5">
            <div class="text-center mb-5 reveal">
                <h2 class="fw-bold">Les visages derrière le code</h2>
                <p class="text-muted">Des passionnés basés au Bénin pour une tech locale et mondiale.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4 reveal">
                    <div class="card-custom text-center">
                        <div class="team-wrapper mb-4">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" class="team-img">
                        </div>
                        <h5 class="fw-bold mb-1">Fréjus</h5>
                        <p class="text-primary small fw-bold mb-3">CEO & Lead Architect</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-light btn-sm rounded-circle"><i
                                    class="bi bi-github"></i></a>
                            <a href="#" class="btn btn-light btn-sm rounded-circle"><i
                                    class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal delay-1">
                    <div class="card-custom text-center">
                        <div class="team-wrapper mb-4">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" class="team-img"
                                style="transform: rotate(5deg);">
                        </div>
                        <h5 class="fw-bold mb-1">Amina</h5>
                        <p class="text-primary small fw-bold mb-3">Head of Design</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-light btn-sm rounded-circle"><i
                                    class="bi bi-behance"></i></a>
                            <a href="#" class="btn btn-light btn-sm rounded-circle"><i
                                    class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal delay-2">
                    <div class="card-custom text-center">
                        <div class="team-wrapper mb-4">
                            <img src="https://randomuser.me/api/portraits/men/75.jpg" class="team-img">
                        </div>
                        <h5 class="fw-bold mb-1">Kossi</h5>
                        <p class="text-primary small fw-bold mb-3">Cybersecurity Expert</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-light btn-sm rounded-circle"><i
                                    class="bi bi-shield-lock"></i></a>
                            <a href="#" class="btn btn-light btn-sm rounded-circle"><i
                                    class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-5 py-5 reveal">
            <div class="card-custom bg-dark text-white p-5 border-0">
                <h2 class="fw-bold mb-3">Prêt à transformer votre gestion ?</h2>
                <p class="opacity-75 mb-4">Rejoignez les entreprises qui nous font déjà confiance.</p>
                <a href="/register" class="btn btn-grad">Commencer l'aventure</a>
            </div>
        </div>

    </div>

    <script>
        // Initialisation des icônes
        lucide.createIcons();

        // Fonction Scroll Reveal
        function reveal() {
            var reveals = document.querySelectorAll(".reveal");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 150;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        }

        window.addEventListener("scroll", reveal);

        // Déclencher une fois au chargement
        window.onload = reveal;
    </script>

</body>

</html>
