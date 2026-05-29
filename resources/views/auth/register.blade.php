<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyIntern | Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* --- Styles Globaux --- */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* --- Navbar --- */
        .custom-navbar {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            padding: 12px 0;
            z-index: 1050;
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
            align-items: center;
            justify-content: center;
        }

        .nav-link {
            font-weight: 600;
            color: #64748b !important;
            transition: 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #6366f1 !important;
        }

        .btn-premium-nav {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white !important;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
            transition: 0.3s;
            display: inline-block;
        }

        .btn-premium-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
            color: white !important;
        }

        /* --- Conteneur d'Authentification --- */
        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px 20px;
            /* Padding top élevé pour compenser la navbar fixe */
        }

        .auth-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            max-width: 500px;
            width: 100%;
            padding: 30px;
        }

        /* --- Formulaire & Inputs --- */
        label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
            margin-left: 4px;
            display: block;
        }

        .input-group {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            transition: 0.2s ease;
        }

        .input-group:focus-within {
            border-color: #6366f1;
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #94a3b8;
            padding-right: 5px;
        }

        .form-control,
        .form-select {
            border: none;
            background: transparent;
            padding: 10px 12px;
            font-size: 0.95rem;
            color: #1e293b;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none;
            background: transparent;
        }

        .btn-reg {
            background: linear-gradient(135deg, #6366f1, #a855f7);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 800;
            color: white;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-reg:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
        }

        /* Alertes */
        .alert-error {
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            color: #e11d48;
            border-radius: 12px;
            font-size: 0.85rem;
            padding: 12px;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: white;
                margin-top: 15px;
                padding: 20px;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .auth-container {
                padding-top: 120px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top custom-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                <div class="logo-box">
                    <i data-lucide="graduation-cap" width="20" height="20"></i>
                </div>
                <span class="brand-text">MyIntern</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link active" href="/">Accueil</a>
                    </li>
                    <li class="nav-item me-lg-2">
                        <a class="nav-link text-dark fw-bold" href="{{ route('login') }}">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn-premium-nav">Inscription</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="auth-container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h3 class="fw-800 mb-1" style="letter-spacing: -1px;">Inscription</h3>
                <p class="text-muted small">Créez votre compte stagiaire en quelques clics.</p>
            </div>

            <div id="alert-container">
                @if ($errors->any())
                    <div class="alert alert-error mb-4 shadow-sm">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i data-lucide="alert-circle" size="16"></i>
                            <span class="fw-bold">Attention vous devez remplir toutes les lignes</span>
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success shadow-sm rounded-4 mb-4 border-0">
                        <div class="d-flex align-items-center gap-2">
                            <i data-lucide="check-circle"></i>
                            <span class="fw-bold">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif
            </div>
            <form id="registerForm" method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Nom</label>
                        <div class="input-group">
                            <span class="input-group-text"><i data-lucide="user" size="16"></i></span>
                            <input type="text" name="nom" class="form-control" placeholder="Nom">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>Prénom</label>
                        <div class="input-group">
                            <span class="input-group-text"><i data-lucide="user-check" size="16"></i></span>
                            <input type="text" name="prenom" class="form-control" placeholder="Prénom">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label>Email professionnel</label>
                        <div class="input-group">
                            <span class="input-group-text"><i data-lucide="mail" size="16"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="E-mail">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Téléphone</label>
                        <div class="input-group">
                            <span class="input-group-text"><i data-lucide="phone" size="16"></i></span>
                            <input type="text" name="number_phone" class="form-control"
                                placeholder="229 01 52 90 53 10">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Niveau d'étude</label>
                        <div class="input-group">
                            <span class="input-group-text"><i data-lucide="graduation-cap" size="16"></i></span>
                            <select name="niveau" class="form-select">
                                <option value="Première année">1ère année</option>
                                <option value="Deuxième année">2ème année</option>
                                <option value="Troisième année">3ème année</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label>Mot de passe</label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i data-lucide="lock" size="16"></i>
                            </span>

                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Mot de passe">

                            <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                                <i data-lucide="eye" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <button id="registerBtn" type="submit" class="btn btn-reg w-100">CRÉER MON COMPTE</button>

                <div class="text-center mt-4">
                    <small class="text-muted">Déjà inscrit ? <a href="{{ route('login') }}"
                            class="text-primary fw-bold text-decoration-none">Se connecter</a></small>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const form = document.getElementById("registerForm");
        const btn = document.getElementById("registerBtn");
        const alertBox = document.getElementById("alert-container");

        form.addEventListener("submit", async function(e) {
            e.preventDefault();

            btn.innerText = "Création...";
            btn.disabled = true;

            let formData = new FormData(form);

            try {
                const response = await fetch("{{ route('register.store') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                        "Accept": "application/json"
                    },
                    body: formData
                });

                const data = await response.json();

                // ❌ erreurs Laravel
                if (response.status === 422) {

                    btn.innerText = "CRÉER MON COMPTE";
                    btn.disabled = false;

                    let errorsHtml = `
                <div class="alert alert-error mb-4 shadow-sm">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i data-lucide="alert-circle" size="16"></i>
                        <span class="fw-bold">Attention vous devez remplir toutes les lignes</span>
                    </div>
                    <ul class="mb-0 ps-3">
            `;

                    Object.values(data.errors).forEach(err => {
                        errorsHtml += `<li>${err[0]}</li>`;
                    });

                    errorsHtml += `</ul></div>`;

                    alertBox.innerHTML = errorsHtml;
                    lucide.createIcons();

                    return;
                }

                // ❌ autre erreur
                if (!response.ok) {
                    alertBox.innerHTML = `<div class="alert alert-error">Erreur serveur</div>`;
                    btn.innerText = "CRÉER MON COMPTE";
                    btn.disabled = false;
                    return;
                }

                // ✅ SUCCESS
                alertBox.innerHTML = `
            <div class="alert alert-success shadow-sm rounded-4 mb-4 border-0">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="check-circle"></i>
                    <span class="fw-bold">Compte créé avec succès</span>
                </div>
            </div>
        `;

                lucide.createIcons();

                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1200);

            } catch (error) {
                console.log(error);

                alertBox.innerHTML = `<div class="alert alert-error">Erreur réseau</div>`;

                btn.innerText = "CRÉER MON COMPTE";
                btn.disabled = false;
            }
        });


        const password = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");
        const eyeIcon = document.getElementById("eyeIcon");

        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            eyeIcon.setAttribute(
                "data-lucide",
                type === "password" ? "eye" : "eye-off"
            );

            lucide.createIcons();
        });
    </script>

</body>

</html>
