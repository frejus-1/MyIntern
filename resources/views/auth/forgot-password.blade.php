@extends('layouts.guest')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

        <div class="card shadow-lg border-0 rounded-4 p-4 animate__animated animate__fadeIn"
            style="max-width: 420px; width:100%;">

            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 d-inline-block p-4 rounded-circle mb-3">
                    <i class="bi bi-shield-lock-fill text-primary fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark">Mot de passe oublié ?</h4>
                <p class="text-muted small px-3">
                    Entrez votre adresse email. Nous vous enverrons un **code OTP** pour réinitialiser votre accès.
                </p>
            </div>

            {{-- Affichage du message de succès ou d'erreur de session --}}
            @if (session('status'))
                <div class="alert alert-success border-0 shadow-sm text-center small mb-4 py-2">
                    <i class="bi bi-send-check me-2"></i> {{ session('status') }}
                </div>
            @endif

            {{-- Formulaire pointant vers la route nommée pour plus de sécurité --}}
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted" style="letter-spacing: 0.5px;">Adresse
                        email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted px-3">
                            <i class="bi bi-envelope-fill"></i>
                        </span>
                        <input type="email" name="email"
                            class="form-control border-start-0 bg-light rounded-end-3 py-2 @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="ex: frejus@gmail.com" required autofocus>
                    </div>

                    @error('email')
                        <div class="invalid-feedback d-block mt-2 ps-1" style="font-size: 0.75rem;">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-3 py-3 fw-bold shadow-sm mb-3 hover-lift">
                    Envoyer le code OTP
                </button>
            </form>

            <div class="text-center mt-2">
                <a href="{{ route('login') }}" class="text-decoration-none small fw-bold text-primary">
                    <i class="bi bi-arrow-left me-1"></i> Retour à la connexion
                </a>
            </div>
        </div>
    </div>

    <style>
        .hover-lift:hover {
            transform: translateY(-1px);
            filter: brightness(1.1);
            transition: all 0.2s ease;
        }
    </style>
@endsection
