<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyIntern | Connexion </title>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* --- Styles Globaux & Centrage --- */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* --- Navbar (Identique à Inscription) --- */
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
        }

        /* --- Conteneur de Connexion --- */
        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px;
            /* Padding top pour la navbar fixe */
        }

        .auth-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            max-width: 420px;
            width: 100%;
            padding: 40px 35px;
        }

        .logo-icon-circle {
            background: rgba(99, 102, 241, 0.1);
            color: #6366f1;
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        /* --- Inputs & Boutons --- */
        label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
            margin-left: 4px;
        }

        .input-group {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            transition: 0.2s;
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
        }

        .form-control {
            border: none;
            background: transparent;
            padding: 12px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #6366f1, #a855f7);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 800;
            color: white;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
            opacity: 0.95;
        }

        .alert-error {
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            color: #e11d48;
            border-radius: 12px;
            font-size: 0.85rem;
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
                        <a class="nav-link" href="/">Accueil</a>
                    </li>
                    <li class="nav-item me-lg-2">
                        <a class="nav-link active fw-bold text-primary" href="{{ route('login') }}">Connexion</a>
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
            <div class="text-center">
                <div class="logo-icon-circle">
                    <i data-lucide="lock" size="28"></i>
                </div>
                <h3 class="fw-800 mb-1" style="letter-spacing: -1px;">Bon retour !</h3>
                <p class="text-muted small mb-4">Accédez à votre tableau de bord stagiaire.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error mb-4 p-3 shadow-sm">
                    <ul class="mb-0 ps-0 list-unstyled">
                        @foreach ($errors->all() as $error)
                            <li class="d-flex align-items-center gap-2">
                                <i data-lucide="alert-circle" size="14"></i> {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div id="alertBox"></div>
            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label>Adresse Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i data-lucide="mail" size="18"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="exemple@mail.com"
                            value="{{ old('email') }}"autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="mb-0">Mot de passe</label>
                        <a href="/forgot-password" class="text-primary fw-bold"
                            style="font-size: 0.7rem; text-decoration: none;">Oublié ?</a>
                    </div>

                    <div class="input-group mt-1">
                        <span class="input-group-text">
                            <i data-lucide="shield-check" size="18"></i>
                        </span>

                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Mot de passe">

                        <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                            <i data-lucide="eye" id="eyeIcon"></i>
                        </span>
                    </div>

                    <small class="text-danger error-password"></small>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    <span>SE CONNECTER</span>
                    <i data-lucide="arrow-right" size="18"></i>
                </button>

                <div class="text-center mt-4">
                    <p class="small text-muted mb-0">
                        Nouveau ici ?
                        <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Créer un
                            compte</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const form = document.getElementById("loginForm");
        const btn = document.querySelector(".btn-login");
        const alertBox = document.getElementById("alertBox");

        // 🔥 SHOW / HIDE PASSWORD
        const password = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");
        const eyeIcon = document.getElementById("eyeIcon");

        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            eyeIcon.setAttribute("data-lucide", type === "password" ? "eye" : "eye-off");
            lucide.createIcons();
        });

        // 🔥 LOGIN AJAX
        form.addEventListener("submit", async function(e) {
            e.preventDefault();

            alertBox.innerHTML = "";

            btn.innerHTML = "Connexion...";
            btn.disabled = true;

            let formData = new FormData(form);

            try {
                const response = await fetch("{{ route('login') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                        "Accept": "application/json"
                    },
                    body: formData
                });

                const data = await response.json();

                // ❌ ERREURS VALIDATION / LOGIN FAIL
                if (response.status === 422 || response.status === 401) {

                    btn.innerHTML = "SE CONNECTER";
                    btn.disabled = false;

                    let errorsHtml = `
                <div class="alert alert-error mb-4 p-3 shadow-sm">
                    <ul class="mb-0 ps-0 list-unstyled">
            `;

                    if (data.errors) {
                        Object.values(data.errors).forEach(err => {
                            errorsHtml += `<li>❌ ${err[0]}</li>`;
                        });
                    } else if (data.message) {
                        errorsHtml += `<li>❌ ${data.message}</li>`;
                    }

                    errorsHtml += `</ul></div>`;

                    alertBox.innerHTML = errorsHtml;

                    return;
                }

                // ❌ autre erreur
                if (!response.ok) {
                    alertBox.innerHTML = `
                <div class="alert alert-error">Erreur serveur</div>
            `;
                    btn.innerHTML = "SE CONNECTER";
                    btn.disabled = false;
                    return;
                }

                // ✅ SUCCESS
                btn.innerHTML = "Connexion réussie ✔";

                setTimeout(() => {
                    window.location.href = data.redirect ?? "/dashboard";
                }, 1000);

            } catch (error) {
                console.log(error);

                alertBox.innerHTML = `
            <div class="alert alert-error">Erreur réseau</div>
        `;

                btn.innerHTML = "SE CONNECTER";
                btn.disabled = false;
            }
        });
    </script>

</body>

</html>
