<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyIntern</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --accent: #a855f7;
            --bg-light: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* --- 1. AJOUT DU FOND GRADIENT ANIMÉ --- */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: linear-gradient(-45deg, #f8fafc, #eef2ff, #f5f3ff, #fdf4ff);
            background-size: 400% 400%;
            animation: gradientFlow 15s ease infinite;
        }

        @keyframes gradientFlow {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            padding: 18px 0;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -1px;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* HERO SECTION */
        .hero {
            padding: 120px 0 80px;
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent),
                radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.05), transparent);
            text-align: center;
        }

        .hero h1 {
            font-weight: 800;
            font-size: 3.5rem;
            letter-spacing: -2px;
            margin-bottom: 20px;
            color: #8da9e9;
        }

        .hero p {
            font-size: 1.2rem;
            color: #eeeff0;
            max-width: 700px;
            margin: 0 auto 40px;
        }

        /* BUTTONS */
        .btn-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 14px 32px;
            border-radius: 14px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.3);
            color: white;
        }

        .btn-outline-premium {
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 12px 30px;
            border-radius: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-outline-premium:hover {
            background: var(--primary);
            color: white;
        }

        /* --- 2. GLASSMORPHISM SUR LES CARDS --- */
        .feature-card {
            background: rgba(255, 255, 255, 0.5) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 24px;
            padding: 40px 30px;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.8) !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        /* --- 3. ANIMATION SCROLL REVEAL --- */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.9s cubic-bezier(0.17, 0.55, 0.34, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }

        /* STEPS */
        .step-pill {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 25px;
            position: relative;
            z-index: 1;
        }

        .step-number {
            width: 35px;
            height: 35px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin-bottom: 15px;
        }

        /* FOOTER */
        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 60px 0 30px;
            margin-top: 100px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
        }

        .custom-navbar {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            padding: 12px 0;
            transition: all 0.3s ease;
        }

        .brand-text {
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-box {
            background: #6366f1;
            color: white;
            padding: 8px;
            border-radius: 10px;
            display: flex;
        }

        .nav-link {
            font-weight: 600;
            color: #64748b !important;
            padding: 8px 16px !important;
            transition: 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #6366f1 !important;
        }

        .btn-premium-nav {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white !important;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
            transition: 0.3s;
        }

        .btn-premium-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                background: white;
                margin-top: 15px;
                padding: 20px;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .navbar-nav {
                text-align: center;
            }

            .btn-premium-nav {
                display: block;
                margin-top: 10px;
            }
        }

        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            color: white;
        }

        .hero-slideshow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .hero-slideshow::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out, transform 6s linear;
            transform: scale(1);
        }

        .slide.active {
            opacity: 1;
            transform: scale(1.1);
        }

        .bg-animation-wrapper {
            position: relative;
            background: transparent;
            overflow: hidden;
            padding-top: 50px;
        }

        .blob-shape {
            position: absolute;
            filter: blur(80px);
            z-index: 1;
            opacity: 0.18;
            border-radius: 50%;
            animation: moveBlobs 25s infinite alternate ease-in-out;
        }

        .blob-1 {
            width: 500px;
            height: 500px;
            background: #6366f1;
            top: -100px;
            left: -100px;
        }

        .blob-2 {
            width: 400px;
            height: 400px;
            background: #20c997;
            top: 30%;
            right: -50px;
            animation-delay: -5s;
        }

        .blob-3 {
            width: 450px;
            height: 450px;
            background: #f72585;
            bottom: 0;
            left: 20%;
            animation-delay: -10s;
        }

        @keyframes moveBlobs {
            0% {
                transform: translate(0, 0) rotate(0deg) scale(1);
            }

            50% {
                transform: translate(50px, 100px) rotate(90deg) scale(1.2);
            }

            100% {
                transform: translate(-30px, 20px) rotate(180deg) scale(1);
            }
        }

        .bg-glass-white {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }

        .step-pill-animate {
            text-align: center;
            transition: all 0.3s ease;
        }

        .step-number {
            width: 45px;
            height: 45px;
            background: var(--accent);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-weight: 800;
            transition: 0.3s;
        }

        .step-pill-animate:hover .step-number {
            transform: scale(1.2) rotate(10deg);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .bg-indigo-soft {
            background: rgba(99, 102, 241, 0.1);
        }

        .bg-danger-soft {
            background: rgba(220, 53, 69, 0.1);
        }

        .bg-success-soft {
            background: rgba(25, 135, 84, 0.1);
        }

        .text-indigo {
            color: #6366f1;
        }

        .footer-links a:hover {
            color: #0d6efd !important;
            padding-left: 5px;
            transition: all 0.3s ease;
        }

        .social-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .social-icon:hover {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white !important;
            transform: translateY(-3px);
        }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
            will-change: opacity, transform;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal {
            opacity: 0;
            transition: all 0.9s cubic-bezier(0.17, 0.55, 0.34, 1);
            will-change: transform, opacity;
        }

        /* FADE UP (déjà utilisé) */
        .reveal-up {
            transform: translateY(50px);
        }

        /* FADE LEFT */
        .reveal-left {
            transform: translateX(-60px);
        }

        /* FADE RIGHT */
        .reveal-right {
            transform: translateX(60px);
        }

        /* ZOOM */
        .reveal-zoom {
            transform: scale(0.8);
        }

        .reveal.active {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }

        footer p,
        footer li {
            font-size: 0.9rem;
        }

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
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255, 255, 255, 0.2);
            border-top: 5px solid #6366f1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        .hero {
            position: relative;
            overflow: hidden;
        }

        .parallax-layer {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-position: center;
            background-size: cover;
            transform: translateY(0px);
            will-change: transform;
        }

        .float {
            animation: float 1s ease-in-out infinite;
        }

        @keyframes float {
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

        .pulse-glow {
            animation: pulseGlow 20s infinite;
        }

        @keyframes pulseGlow {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4);
            }

            70% {
                transform: scale(1.03);
                box-shadow: 0 0 0 20px rgba(99, 102, 241, 0);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0);
            }
        }

        .breathe {
            animation: breathe 3s ease-in-out infinite;
        }

        @keyframes breathe {
            0% {
                opacity: 0.6;
                transform: scale(0.98);
            }

            50% {
                opacity: 1;
                transform: scale(1);
            }

            100% {
                opacity: 0.6;
                transform: scale(0.98);
            }
        }
    </style>
</head>

<body>
    <div id="loader">
        <div class="spinner"></div>
        <h5 class="mt-3 text-white">Chargement...</h5>
    </div>
    <nav class="navbar navbar-expand-lg sticky-top custom-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                <div class="logo-box">
                    <i data-lucide="graduation-cap" size="24"></i>
                </div>
                <span class="brand-text">MyIntern</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link active" href="#accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#steps">Parcours</a>
                    </li>
                    <li class="nav-item me-lg-3">
                        <a class="nav-link text-dark fw-bold" href="{{ route('login') }}">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-premium-nav">
                            Inscription
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="hero position-relative overflow-hidden">
        <div class="hero-slideshow">
            <div class="parallax-layer" data-speed="0.3"
                style="background-image:url('https://images.unsplash.com/photo-1522071820081-009f0129c71c');"></div>
            <div class="slide active"
                style="background-image: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80');">
            </div>
            <div class="slide"
                style="background-image: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80');">
            </div>
            <div class="slide"
                style="background-image: url('https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80');">
            </div>
        </div>

        <div class="container position-relative reveal" style="z-index: 2;" id="accueil">
            <h1> Gérez vos stages avec <br>une interface d'avance.</h1>
            <p>Optimisez le suivi de vos stagiaires : de l'inscription au score final. Une plateforme tout-en-un fluide,
                rapide et moderne.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-premium">Créer mon compte</a>
                <a href="#steps" class="btn btn-outline-premium">Comment ça marche ?</a>
            </div>
        </div>
    </section>

    <div class="bg-animation-wrapper">
        <div class="blob-shape blob-1"></div>
        <div class="blob-shape blob-2"></div>
        <div class="blob-shape blob-3"></div>

        <section class="container position-relative mb-5 py-5" style="z-index: 2;">
            <div class="text-center mb-5 reveal reveal-left">
                <h2 class="fw-800">Côté Stagiaire</h2>
                <p class="text-muted">Tout ce dont vous avez besoin pour réussir votre stage.</p>
            </div>

            <div class="row g-4 text-center">
                <div class="col-md-4 reveal reveal-up">
                    <div class="feature-card float pulse-glow glass-morphism animate-indigo">
                        <div class="icon-box-animate bg-indigo-soft text-indigo">
                            <i class="bi bi-patch-check fs-2 rotate-soft"></i>
                        </div>
                        <h5 class="fw-bold mt-3">Passage de QCM</h5>
                        <p class="text-muted mb-0">Validez vos compétences grâce à nos tests interactifs de niveau.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal reveal-right">
                    <div class="feature-card float pulse-glow glass-morphism animate-danger">
                        <div class="icon-box-animate bg-danger-soft text-danger">
                            <i class="bi bi-geo-alt fs-2 rotate-soft"></i>
                        </div>
                        <h5 class="fw-bold mt-3">Présence Quotidienne</h5>
                        <p class="text-muted mb-0">Marquez votre présence en un clic chaque matin avec géolocalisation.
                        </p>
                    </div>
                </div>
                <div class="col-md-4 reveal reveal-zoom">
                    <div class="feature-card float pulse-glow glass-morphism animate-success">
                        <div class="icon-box-animate bg-success-soft text-success">
                            <i class="bi bi-file-earmark-text fs-2"></i>
                        </div>
                        <h5 class="fw-bold mt-3">Rapports d'activité</h5>
                        <p class="text-muted mb-0">Rédigez et soumettez vos accomplissements du jour facilement.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="steps" class="py-5 bg-glass-white shadow-sm position-relative"
            style="border-radius: 60px 60px 0 0; z-index: 2;">
            <div class="container py-5">
                <h2 class="text-center fw-800 mb-5 reveal">Le parcours d'inscription</h2>
                <div class="row g-4">
                    <div class="col-md-3 reveal">
                        <div class="step-pill-animate" style="--accent: #0d6efd;">
                            <div class="step-number shadow-sm">1</div>
                            <h6 class="fw-bold text-dark mt-3">Inscription Rapide</h6>
                            <p class="text-muted small mb-0">Rejoignez la plateforme en 30 secondes.</p>
                        </div>
                    </div>
                    <div class="col-md-3 reveal">
                        <div class="step-pill-animate" style="--accent: #6610f2;">
                            <div class="step-number shadow-sm">2</div>
                            <h6 class="fw-bold text-dark mt-3">Test de Niveau</h6>
                            <p class="text-muted small mb-0">Évaluez vos prérequis techniques.</p>
                        </div>
                    </div>
                    <div class="col-md-3 reveal">
                        <div class="step-pill-animate" style="--accent: #ffc107;">
                            <div class="step-number shadow-sm">3</div>
                            <h6 class="fw-bold text-dark mt-3">Validation Admin</h6>
                            <p class="text-muted small mb-0">Vérification de votre profil.</p>
                        </div>
                    </div>
                    <div class="col-md-3 reveal">
                        <div class="step-pill-animate" style="--accent: #198754;">
                            <div class="step-number shadow-sm">4</div>
                            <h6 class="fw-bold text-dark mt-3">Dashboard Prêt</h6>
                            <p class="text-muted small mb-0">Commencez officiellement !</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <section class="container py-5 reveal">
        <div class="p-5 bg-dark text-white shadow-lg"
            style="border-radius: 35px; background: linear-gradient(135deg, #0f172a, #1e1b4b);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-800 mb-3"><i data-lucide="info" class="me-2 text-primary rotate-soft"></i> Rappels
                        Importants
                    </h3>
                    <ul class="list-unstyled opacity-75">
                        <li class="mb-2">✅ Votre compte doit être validé pour soumettre des rapports.</li>
                        <li class="mb-2">✅ Présence obligatoire chaque jour ouvré.</li>
                        <li>✅ Les scores QCM influent sur l'acceptation finale.</li>
                    </ul>
                </div>
                <div class="col-md-4 text-md-end mt-4 mt-md-0">
                    <a href="{{ route('register') }}"
                        class="btn btn-light btn-lg rounded-4 fw-bold text-primary">C'est parti !</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-light mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row gx-4">
                <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                    <h5 class="d-inline-flex align-items-center fw-bold text-white mb-3 text-uppercase"
                        style="letter-spacing: 1px;">
                        <i data-lucide="graduation-cap" width="22" height="22" class="me-2"></i>
                        MyIntern
                    </h5>
                    <p class="text-secondary pe-lg-5" style="line-height: 1.6;">
                        La plateforme de référence pour le suivi des présences, l'évaluation des compétences et
                        l'accompagnement des futurs talents du Bénin.
                    </p>
                </div>

                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="fw-bold text-white mb-3">Plateforme</h6>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('about') }}"
                                class="text-secondary text-decoration-none">Notre
                                mission</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}"
                                class="text-secondary text-decoration-none">Qui
                                sommes-nous</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 mb-4">
                    <h6 class="fw-bold text-white mb-3">Légal</h6>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('privacy') }}"
                                class="text-secondary text-decoration-none">Confidentialité</a></li>
                        <li class="mb-2"><a href="{{ route('terms') }}"
                                class="text-secondary text-decoration-none">Conditions
                                d'utilisation</a></li>
                        <li class="mb-2"><a href="{{ route('legal') }}"
                                class="text-secondary text-decoration-none">Mentions
                                Légales</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 mb-4">
                    <h6 class="fw-bold text-white mb-3">Contactez-nous</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2 d-flex align-items-center">
                            <i class="bi bi-envelope-fill me-2 text-primary"></i> support@gestion.com
                        </li>
                        <li class="mb-2 d-flex align-items-center">
                            <i class="bi bi-telephone-fill me-2 text-primary"></i> +229 01 52 90 53 10
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-geo-alt-fill me-2 text-primary"></i> Cotonou, Bénin
                        </li>
                    </ul>

                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle social-icon"><i
                                class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle social-icon"><i
                                class="bi bi-linkedin"></i></a>
                        <a href="https://wa.me/0152905310"
                            class="btn btn-outline-secondary btn-sm rounded-circle social-icon"><i
                                class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <hr class="my-4 border-secondary opacity-25">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="small text-secondary mb-0">
                        &copy; {{ date('Y') }} <strong>MyIntern</strong>. Tous droits réservés.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        // SLIDESHOW
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            let currentSlide = 0;

            function nextSlide() {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }

            setInterval(nextSlide, 5000);
        });

        // FADE IN SCROLL (PROPRE)
        document.addEventListener("DOMContentLoaded", function() {
            const elements = document.querySelectorAll(".reveal");

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("active");
                        observer.unobserve(entry.target); // animation une seule fois
                    }
                });
            }, {
                threshold: 0.15
            });

            elements.forEach(el => observer.observe(el));
        });
    </script>

    <script>
        window.addEventListener("load", function() {
            const loader = document.getElementById("loader");
            loader.style.opacity = "0";
            setTimeout(() => loader.style.display = "none", 300);
        });
    </script>

    <script>
        window.addEventListener("scroll", function() {
            document.querySelectorAll(".parallax-layer").forEach(layer => {
                let speed = layer.getAttribute("data-speed");
                let yPos = -(window.scrollY * speed);
                layer.style.transform = `translateY(${yPos}px)`;
            });
        });
    </script>

</body>

</html>
