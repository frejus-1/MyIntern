@extends('layouts.guest')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg border-0 rounded-4 p-4 animate__animated animate__fadeIn"
            style="max-width: 450px; width:100%;">

            <!-- Header -->
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 d-inline-block p-4 rounded-circle mb-3">
                    <i class="bi bi-shield-lock-fill text-primary fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark">Vérification</h4>
                <p class="text-muted small">Entrez le code envoyé à : <br><strong>{{ session('reset_email') }}</strong></p>
            </div>

            {{-- Message de statut (ex: "Code renvoyé avec succès") --}}
            @if (session('status'))
                <div class="alert alert-success border-0 small py-2 text-center animate__animated animate__fadeIn">
                    {{ session('status') }}
                </div>
            @endif

            <!-- ÉTAPE 1 : VÉRIFICATION DU CODE (AJAX) -->
            <div id="step-otp">
                <div class="mb-3 text-center">
                    <label class="form-label fw-bold text-dark small text-uppercase mb-2">Code OTP</label>
                    <input type="text" id="otp_code" maxlength="6"
                        class="form-control form-control-lg text-center fw-bold border-primary border-opacity-25 shadow-sm rounded-4"
                        placeholder="······" style="letter-spacing: 12px; font-size: 1.5rem;" autocomplete="one-time-code">

                    <div id="otp-error" class="text-danger small mt-2 d-none animate__animated">
                        <!-- Message d'erreur dynamique -->
                    </div>
                </div>

                <button type="button" id="btn-verify" class="btn btn-primary w-100 rounded-3 py-3 fw-bold shadow-sm mt-2">
                    <span id="btn-text">Vérifier le code</span>
                    <span id="btn-spinner" class="spinner-border spinner-border-sm d-none"></span>
                </button>

                {{-- LIEN DE RENVOI DU CODE --}}
                <div class="text-center mt-4">
                    <form method="POST" action="{{ route('password.resend') }}" id="form-resend"
                        class="mt-4 pt-3 border-top">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('reset_email') }}">

                        <p class="text-muted small mb-2">Vous n'avez pas reçu le code ?</p>

                        <button type="submit"
                            class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold transition-all">
                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Renvoyer un nouveau code
                        </button>
                    </form>
                </div>
            </div>

            <!-- ÉTAPE 2 : NOUVEAU MOT DE PASSE (Masqué au départ) -->
            <form method="POST" action="{{ route('password.verify.post') }}" id="step-password"
                class="d-none mt-4 pt-4 border-top animate__animated animate__slideInDown">
                @csrf
                <input type="hidden" name="email" value="{{ session('reset_email') }}">
                <input type="hidden" name="code" id="hidden_otp">

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nouveau mot de passe</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i
                                class="bi bi-key text-muted"></i></span>
                        <input type="password" name="password" id="pass1"
                            class="form-control border-start-0 shadow-none" placeholder="mot de passe" required>
                        <button type="button" class="btn btn-light border-start-0 rounded-end-3"
                            onclick="togglePass('pass1')"><i class="bi bi-eye text-muted"></i></button>
                    </div>

                    <label class="form-label fw-bold small text-uppercase text-muted">Confirmation</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i
                                class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password_confirmation" id="pass2"
                            class="form-control border-start-0 rounded-end-3 shadow-none" placeholder="Confirmez" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 rounded-3 py-3 fw-bold shadow-sm mt-3">
                    Changer le mot de passe
                </button>
            </form>

            <div class="text-center mt-4 border-top pt-3">
                <a href="{{ route('login') }}" class="btn btn-light btn-sm w-100 rounded-3 text-muted fw-medium py-2">
                    <i class="bi bi-arrow-left-circle me-2"></i>
                    Annuler et revenir à la connexion
                </a>
            </div>
        </div>
    </div>

    <script>
        // Logique OTP & AJAX
        const otpInput = document.getElementById('otp_code');
        const verifyBtn = document.getElementById('btn-verify');
        const otpError = document.getElementById('otp-error');
        const passwordStep = document.getElementById('step-password');
        const hiddenOtp = document.getElementById('hidden_otp');

        verifyBtn.addEventListener('click', async function() {
            const code = otpInput.value;
            if (code.length < 6) {
                showError("Le code doit contenir 6 chiffres.");
                return;
            }

            toggleLoading(true);

            try {
                const response = await fetch("{{ route('password.verify.ajax') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        code: code,
                        email: "{{ session('reset_email') }}"
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    hiddenOtp.value = code;
                    document.getElementById('step-otp').classList.add('animate__animated', 'animate__fadeOut');
                    setTimeout(() => {
                        document.getElementById('step-otp').classList.add('d-none');
                        passwordStep.classList.remove('d-none');
                        document.getElementById('pass1').focus();
                    }, 500);
                } else {
                    showError(data.message || "Code invalide.");
                }
            } catch (error) {
                showError("Erreur de connexion.");
            } finally {
                toggleLoading(false);
            }
        });

        function showError(msg) {
            otpError.textContent = msg;
            otpError.classList.remove('d-none');
            otpInput.classList.add('is-invalid', 'border-danger');
            otpError.classList.remove('animate__headShake');
            void otpError.offsetWidth;
            otpError.classList.add('animate__headShake');
        }

        function toggleLoading(isLoading) {
            document.getElementById('btn-text').classList.toggle('d-none', isLoading);
            document.getElementById('btn-spinner').classList.toggle('d-none', !isLoading);
            verifyBtn.disabled = isLoading;
        }

        function togglePass(id) {
            const input = document.getElementById(id);
            const icon = event.currentTarget.querySelector('i');
            input.type = (input.type === "password") ? "text" : "password";
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        }
    </script>
@endsection
